<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use App\Models\Withdrawal;
use App\Services\PaystackGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class WithdrawalPaymentController extends Controller
{
    public function callback(Request $request, PaystackGateway $paystack)
    {
        $reference = $request->query('reference')
            ?? $request->query('trxref');

        if (!is_string($reference) || $reference === '') {
            return $this->returnToUser('Invalid payment reference.');
        }

        $withdrawal = Withdrawal::query()
            ->where('checkout_request_id', $reference)
            ->first();

        if (!$withdrawal) {
            return $this->returnToUser('Withdrawal payment record not found.');
        }

        // Already activated: do not process the payment twice.
        if (
            $withdrawal->payment_status === 'paid' &&
            $withdrawal->status === 'pending'
        ) {
            return $this->returnToUser(
                'Your withdrawal has been activated successfully.'
            );
        }

        try {
            // Always verify directly with Paystack.
            $payment = $paystack->verify($reference);

        } catch (Throwable $e) {
            report($e);

            return $this->returnToUser(
                'We could not verify your payment yet. Please check your withdrawal status again.'
            );
        }

        // Check the exact reference.
        if (($payment['reference'] ?? null) !== $reference) {
            Log::warning('Withdrawal Paystack reference mismatch.', [
                'withdrawal_id' => $withdrawal->id,
            ]);

            return $this->returnToUser('Payment verification failed.');
        }

        // Check the exact expected amount.
        if ((int) ($payment['amount'] ?? 0) !== (int) $withdrawal->activation_fee_kobo) {
            Log::warning('Withdrawal Paystack amount mismatch.', [
                'withdrawal_id' => $withdrawal->id,
            ]);

            return $this->returnToUser('Payment amount could not be verified.');
        }

        // Check the currency.
        if (strtoupper($payment['currency'] ?? '') !== 'KES') {
            return $this->returnToUser('Payment currency could not be verified.');
        }

        // Only a verified successful payment activates withdrawal.
        if (($payment['status'] ?? null) !== 'success') {

            if (($payment['status'] ?? null) === 'failed') {
                $this->refundReservation($withdrawal->id);
            }

            return $this->returnToUser(
                'Your activation payment was not completed. Your withdrawal has not been activated.'
            );
        }

        $metadata = $payment['metadata'] ?? [];

        if (
            !is_array($metadata) ||
            ($metadata['purpose'] ?? null) !== 'withdrawal_activation' ||
            (int) ($metadata['withdrawal_id'] ?? 0) !== (int) $withdrawal->id ||
            (int) ($metadata['user_id'] ?? 0) !== (int) $withdrawal->user_id
        ) {
            Log::warning('Withdrawal Paystack metadata mismatch.', [
                'withdrawal_id' => $withdrawal->id,
            ]);

            return $this->returnToUser('Payment ownership could not be verified.');
        }

        $activated = DB::transaction(function () use (
            $withdrawal,
            $payment
        ) {
            $lockedWithdrawal = Withdrawal::query()
                ->lockForUpdate()
                ->findOrFail($withdrawal->id);

            // Prevent duplicate activation.
            if ($lockedWithdrawal->payment_status === 'paid') {
                return true;
            }

            if ($lockedWithdrawal->payment_status !== 'pending') {
                return false;
            }

            if ($lockedWithdrawal->status !== 'awaiting_payment') {
                return false;
            }

            $lockedWithdrawal->update([
                'payment_status' => 'paid',
                'status' => 'pending',
                'activated_at' => now(),
                'mpesa_receipt' => $payment['id'] ?? null,
            ]);

            // Record the separate activation fee.
            Transaction::create([
                'user_id' => $lockedWithdrawal->user_id,
                'type' => 'withdrawal_activation_fee',
                'amount_cents' => 0,
                'amount_kobo' => 0,
                'currency' => 'KES',
                'meta' => [
                    'withdrawal_id' => $lockedWithdrawal->id,
                    'fee_kobo' => $lockedWithdrawal->activation_fee_kobo,
                    'paystack_reference' => $lockedWithdrawal->checkout_request_id,
                    'paystack_transaction_id' => $payment['id'] ?? null,
                    'payment_status' => 'paid',
                ],
            ]);

            return true;
        });

        if (!$activated) {
            return $this->returnToUser(
                'This withdrawal could not be activated. Please contact support.'
            );
        }

        return $this->returnToUser(
            'Payment successful! Your withdrawal request is now awaiting administrator review.'
        );
    }

    /**
     * Return the reserved withdrawal amount after a verified failed payment.
     */
    private function refundReservation(int $withdrawalId): void
    {
        DB::transaction(function () use ($withdrawalId) {

            $withdrawal = Withdrawal::query()
                ->lockForUpdate()
                ->find($withdrawalId);

            if (!$withdrawal || $withdrawal->payment_status !== 'pending') {
                return;
            }

            if ($withdrawal->status !== 'awaiting_payment') {
                return;
            }

            $user = User::query()
                ->lockForUpdate()
                ->findOrFail($withdrawal->user_id);

            $amountKobo = (int) $withdrawal->amount_cents;

            $user->forceFill([
                'earnings_kobo' => (int) $user->earnings_kobo + $amountKobo,
            ])->save();

            $withdrawal->update([
                'status' => 'rejected',
                'payment_status' => 'failed',
            ]);

            Transaction::create([
                'user_id' => $user->id,
                'type' => 'withdrawal_refund',
                'amount_cents' => 0,
                'amount_kobo' => $amountKobo,
                'currency' => 'KES',
                'meta' => [
                    'withdrawal_id' => $withdrawal->id,
                    'reason' => 'Paystack activation payment failed.',
                ],
            ]);
        });
    }

    private function returnToUser(string $message)
    {
        if (Auth::check()) {
            return redirect()
                ->route('withdrawals.index')
                ->with('ok', $message);
        }

        return redirect()
            ->route('login')
            ->with('ok', $message);
    }
}
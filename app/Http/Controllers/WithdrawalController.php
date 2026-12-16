<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use App\Models\Withdrawal;
use App\Services\PaystackGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class WithdrawalController extends Controller
{
    public function index(Request $request)
    {
        return view('withdrawals.index', [
            'earningsKobo' => (int) $request->user()->earnings_kobo,
            'minimumKobo' => (int) config('chatearn.withdrawal_minimum_kobo'),
            'withdrawals' => Withdrawal::query()
                ->where('user_id', $request->user()->id)
                ->latest('id')
                ->limit(20)
                ->get(),
        ]);
    }

    public function store(Request $request, PaystackGateway $paystack)
    {
        $request->merge([
            'payout_details' => preg_replace(
                '/[\s()-]+/',
                '',
                (string) $request->input('payout_details')
            ),
        ]);

        $minimumKsh = (int) (
            config('chatearn.withdrawal_minimum_kobo') / 100
        );

        $validated = $request->validate([
            'amount_ksh' => [
                'required',
                'integer',
                'min:' . $minimumKsh,
            ],
            'payout_details' => [
                'required',
                'string',
                'regex:/^(?:\+?254|0)?[17]\d{8}$/D',
            ],
        ]);

        $userId = $request->user()->id;
        $amountKobo = (int) $validated['amount_ksh'] * 100;
        $feeKobo = (int) config(
            'chatearn.withdrawal_activation_fee_kobo',
            30000
        );

        $phoneNumber = $validated['payout_details'];

        if ($feeKobo <= 0) {
            throw ValidationException::withMessages([
                'amount_ksh' => 'The withdrawal activation fee is not configured correctly.',
            ]);
        }

        if (!$request->user()->email) {
            throw ValidationException::withMessages([
                'amount_ksh' => 'Your account needs a valid email address for payment.',
            ]);
        }

        // Reserve earnings and create an unpaid withdrawal.
        $withdrawal = DB::transaction(function () use (
            $userId,
            $amountKobo,
            $feeKobo,
            $phoneNumber
        ) {
            $user = User::query()
                ->lockForUpdate()
                ->findOrFail($userId);

            if ((int) $user->earnings_kobo < $amountKobo) {
                throw ValidationException::withMessages([
                    'amount_ksh' => 'Your available earnings are not enough for this withdrawal.',
                ]);
            }

            $user->forceFill([
                'earnings_kobo' => (int) $user->earnings_kobo - $amountKobo,
            ])->save();

            $withdrawal = Withdrawal::create([
                'user_id' => $user->id,
                'amount_cents' => $amountKobo,
                'payout_details' => $phoneNumber,
                'status' => 'awaiting_payment',
                'payment_status' => 'pending',
                'activation_fee_kobo' => $feeKobo,
            ]);

            Transaction::create([
                'user_id' => $user->id,
                'type' => 'withdrawal',
                'amount_cents' => 0,
                'amount_kobo' => -$amountKobo,
                'currency' => 'KES',
                'meta' => [
                    'withdrawal_id' => $withdrawal->id,
                    'purpose' => 'withdrawal_reservation',
                ],
            ]);

            return $withdrawal;
        });

        // Generate a unique Paystack reference.
        $reference = 'WD-' . Str::uuid();

        try {
            $checkoutUrl = $paystack->initialize(
                $request->user()->email,
                $feeKobo,
                $reference,
                route('withdrawals.payment.callback'),
                [
                    'purpose' => 'withdrawal_activation',
                    'withdrawal_id' => $withdrawal->id,
                    'user_id' => $userId,
                ]
            );

            $withdrawal->update([
                'checkout_request_id' => $reference,
            ]);

            return redirect()->away($checkoutUrl);

        } catch (Throwable $e) {
            // If checkout initialization fails, return reserved earnings.
            $this->releaseWithdrawalReservation($withdrawal->id);

            report($e);

            return redirect()
                ->route('withdrawals.index')
                ->withErrors([
                    'payment' => 'Unable to initialize the activation payment. Your withdrawal amount has been returned. Please try again.',
                ]);
        }
    }

    /**
     * Return reserved earnings when activation payment fails.
     */
    private function releaseWithdrawalReservation(int $withdrawalId): void
    {
        DB::transaction(function () use ($withdrawalId) {
            $withdrawal = Withdrawal::query()
                ->lockForUpdate()
                ->find($withdrawalId);

            if (!$withdrawal || $withdrawal->payment_status !== 'pending') {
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
                    'reason' => 'Withdrawal activation payment failed.',
                ],
            ]);
        });
    }

    public function adminIndex(Request $request)
    {
        $this->ensureAdmin($request);

        return view('withdrawals.admin', [
            'withdrawals' => Withdrawal::query()
                ->with('user')
                ->latest('id')
                ->paginate(30),
        ]);
    }

    public function creditEarnings(Request $request)
    {
        $this->ensureAdmin($request);

        $validated = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
            'amount_ksh' => ['required', 'integer', 'min:1'],
            'reason' => ['required', 'string', 'max:200'],
        ]);

        DB::transaction(function () use ($request, $validated) {
            $user = User::query()
                ->lockForUpdate()
                ->where('email', $validated['email'])
                ->firstOrFail();

            if ($user->is_admin) {
                throw ValidationException::withMessages([
                    'email' => 'Earnings can only be credited to a non-admin account.',
                ]);
            }

            $amountKobo = (int) $validated['amount_ksh'] * 100;

            $user->forceFill([
                'earnings_kobo' => (int) $user->earnings_kobo + $amountKobo,
            ])->save();

            Transaction::create([
                'user_id' => $user->id,
                'type' => 'earnings_credit',
                'amount_cents' => 0,
                'amount_kobo' => $amountKobo,
                'currency' => 'KES',
                'meta' => [
                    'reason' => $validated['reason'],
                    'credited_by' => $request->user()->id,
                ],
            ]);
        });

        return redirect()
            ->route('admin.withdrawals.index')
            ->with('ok', 'Earnings credited.');
    }

    public function markPaid(Request $request, Withdrawal $withdrawal)
    {
        $this->ensureAdmin($request);

        DB::transaction(function () use ($request, $withdrawal) {
            $lockedWithdrawal = Withdrawal::query()
                ->lockForUpdate()
                ->findOrFail($withdrawal->id);

            if (
                $lockedWithdrawal->status !== 'pending' ||
                $lockedWithdrawal->payment_status !== 'paid'
            ) {
                throw ValidationException::withMessages([
                    'withdrawal' => 'This request has not been activated or has already been reviewed.',
                ]);
            }

            $lockedWithdrawal->update([
                'status' => 'paid',
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.withdrawals.index')
            ->with('ok', 'Withdrawal marked as paid.');
    }

    public function reject(Request $request, Withdrawal $withdrawal)
    {
        $this->ensureAdmin($request);

        DB::transaction(function () use ($request, $withdrawal) {
            $lockedWithdrawal = Withdrawal::query()
                ->lockForUpdate()
                ->findOrFail($withdrawal->id);

            if (
                $lockedWithdrawal->status !== 'pending' ||
                $lockedWithdrawal->payment_status !== 'paid'
            ) {
                throw ValidationException::withMessages([
                    'withdrawal' => 'This request has not been activated or has already been reviewed.',
                ]);
            }

            $user = User::query()
                ->lockForUpdate()
                ->findOrFail($lockedWithdrawal->user_id);

            $amountKobo = (int) $lockedWithdrawal->amount_cents;

            $user->forceFill([
                'earnings_kobo' => (int) $user->earnings_kobo + $amountKobo,
            ])->save();

            $lockedWithdrawal->update([
                'status' => 'rejected',
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);

            Transaction::create([
                'user_id' => $user->id,
                'type' => 'withdrawal_refund',
                'amount_cents' => 0,
                'amount_kobo' => $amountKobo,
                'currency' => 'KES',
                'meta' => [
                    'withdrawal_id' => $lockedWithdrawal->id,
                    'reviewed_by' => $request->user()->id,
                ],
            ]);
        });

        return redirect()
            ->route('admin.withdrawals.index')
            ->with('ok', 'Withdrawal rejected and earnings returned.');
    }

    private function ensureAdmin(Request $request): void
    {
        abort_unless($request->user()->is_admin, 403);
    }
}

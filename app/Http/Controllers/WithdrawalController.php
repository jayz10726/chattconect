<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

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

    public function store(Request $request)
    {
        $request->merge([
            'payout_details' => preg_replace('/[\s()-]+/', '', (string) $request->input('payout_details')),
        ]);
        $minimumKsh = (int) (config('chatearn.withdrawal_minimum_kobo') / 100);
        $validated = $request->validate([
            'amount_ksh' => ['required', 'integer', 'min:'.$minimumKsh],
            'payout_details' => ['required', 'string', 'regex:/^(?:\+?254|0)?[17]\d{8}$/D'],
        ]);

        $phoneNumber = $validated['payout_details'];
        $amountKobo = (int) $validated['amount_ksh'] * 100;

        DB::transaction(function () use ($request, $amountKobo, $phoneNumber) {
            $user = User::query()->lockForUpdate()->findOrFail($request->user()->id);
            if ((int) $user->earnings_kobo < $amountKobo) {
                throw ValidationException::withMessages([
                    'amount_ksh' => 'Your available earnings are not enough for this withdrawal.',
                ]);
            }

            $user->forceFill(['earnings_kobo' => (int) $user->earnings_kobo - $amountKobo])->save();
            $withdrawal = Withdrawal::create([
                'user_id' => $user->id,
                'amount_cents' => $amountKobo,
                'payout_details' => $phoneNumber,
                'status' => 'pending',
            ]);

            Transaction::create([
                'user_id' => $user->id,
                'type' => 'withdrawal',
                'amount_cents' => 0,
                'amount_kobo' => -$amountKobo,
                'currency' => 'KES',
                'meta' => ['withdrawal_id' => $withdrawal->id],
            ]);
        });

        return redirect()->route('withdrawals.index')->with('ok', 'Withdrawal request submitted for manual review.');
    }

    public function adminIndex(Request $request)
    {
        $this->ensureAdmin($request);

        return view('withdrawals.admin', [
            'withdrawals' => Withdrawal::query()->with('user')->latest('id')->paginate(30),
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
            $user = User::query()->lockForUpdate()
                ->where('email', $validated['email'])
                ->firstOrFail();
            if ($user->is_admin) {
                throw ValidationException::withMessages([
                    'email' => 'Earnings can only be credited to a non-admin account.',
                ]);
            }

            $amountKobo = (int) $validated['amount_ksh'] * 100;
            $user->forceFill(['earnings_kobo' => (int) $user->earnings_kobo + $amountKobo])->save();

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

        return redirect()->route('admin.withdrawals.index')->with('ok', 'Earnings credited.');
    }

    public function markPaid(Request $request, Withdrawal $withdrawal)
    {
        $this->ensureAdmin($request);

        DB::transaction(function () use ($request, $withdrawal) {
            $lockedWithdrawal = Withdrawal::query()->lockForUpdate()->findOrFail($withdrawal->id);
            if ($lockedWithdrawal->status !== 'pending') {
                throw ValidationException::withMessages([
                    'withdrawal' => 'This request has already been reviewed.',
                ]);
            }

            $lockedWithdrawal->update([
                'status' => 'paid',
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);
        });

        return redirect()->route('admin.withdrawals.index')->with('ok', 'Withdrawal marked as paid.');
    }

    public function reject(Request $request, Withdrawal $withdrawal)
    {
        $this->ensureAdmin($request);

        DB::transaction(function () use ($request, $withdrawal) {
            $lockedWithdrawal = Withdrawal::query()->lockForUpdate()->findOrFail($withdrawal->id);
            if ($lockedWithdrawal->status !== 'pending') {
                throw ValidationException::withMessages([
                    'withdrawal' => 'This request has already been reviewed.',
                ]);
            }

            $user = User::query()->lockForUpdate()->findOrFail($lockedWithdrawal->user_id);
            $amountKobo = (int) $lockedWithdrawal->amount_cents;
            $user->forceFill(['earnings_kobo' => (int) $user->earnings_kobo + $amountKobo])->save();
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

        return redirect()->route('admin.withdrawals.index')->with('ok', 'Withdrawal rejected and earnings returned.');
    }

    private function ensureAdmin(Request $request): void
    {
        abort_unless($request->user()->is_admin, 403);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WithdrawalTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_request_withdrawal_of_earned_money(): void
    {
        $user = $this->createUser();
        $user->forceFill(['earnings_kobo' => 500000])->save();

        $this->actingAs($user)->post(route('withdrawals.store'), [
            'amount_ksh' => 4000,
            'payout_details' => '+254 712 345 678',
        ])->assertRedirect(route('withdrawals.index'))
            ->assertSessionHas('ok', 'Withdrawal request submitted for manual review.');

        $this->assertSame(100000, (int) $user->fresh()->earnings_kobo);
        $this->assertDatabaseHas('withdrawals', [
            'user_id' => $user->id,
            'amount_cents' => 400000,
            'payout_details' => '+254712345678',
            'status' => 'pending',
        ]);
        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'type' => 'withdrawal',
            'amount_kobo' => -400000,
            'currency' => 'KES',
        ]);

        $this->actingAs($user->fresh())->get(route('withdrawals.index'))
            ->assertOk()
            ->assertSee('Available earnings')
            ->assertSee('KSh 1,000.00')
            ->assertSee('pending');
    }

    public function test_withdrawal_requires_minimum_and_sufficient_funds(): void
    {
        $user = $this->createUser();
        $user->forceFill(['earnings_kobo' => 399999])->save();

        $this->actingAs($user)->post(route('withdrawals.store'), [
            'amount_ksh' => 3999,
            'payout_details' => '0712345678',
        ])->assertSessionHasErrors('amount_ksh');

        $this->post(route('withdrawals.store'), [
            'amount_ksh' => 4000,
            'payout_details' => '0712345678',
        ])->assertSessionHasErrors('amount_ksh');

        $this->assertSame(0, Withdrawal::count());
        $this->assertSame(399999, (int) $user->fresh()->earnings_kobo);
    }

    public function test_admin_can_credit_earnings_and_rejected_request_refunds_user(): void
    {
        $admin = $this->createUser('admin@example.test');
        $admin->forceFill(['is_admin' => true])->save();
        $user = $this->createUser('host@example.test');

        $this->actingAs($admin)->get(route('admin.withdrawals.index'))
            ->assertOk()
            ->assertSee('Withdrawal administration')
            ->assertSee('Add an approved earnings credit');

        $this->actingAs($admin)->post(route('admin.withdrawals.credit'), [
            'email' => $user->email,
            'amount_ksh' => 5000,
            'reason' => 'Verified host earnings',
        ])->assertRedirect(route('admin.withdrawals.index'))
            ->assertSessionHas('ok', 'Earnings credited.');

        $this->assertSame(500000, (int) $user->fresh()->earnings_kobo);
        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'type' => 'earnings_credit',
            'amount_kobo' => 500000,
            'currency' => 'KES',
        ]);

        $this->actingAs($user)->post(route('withdrawals.store'), [
            'amount_ksh' => 4000,
            'payout_details' => '0712345678',
        ])->assertRedirect(route('withdrawals.index'));
        $withdrawal = Withdrawal::firstOrFail();

        $this->actingAs($admin)->post(route('admin.withdrawals.reject', $withdrawal))
            ->assertRedirect(route('admin.withdrawals.index'))
            ->assertSessionHas('ok', 'Withdrawal rejected and earnings returned.');

        $this->assertSame(500000, (int) $user->fresh()->earnings_kobo);
        $this->assertDatabaseHas('withdrawals', [
            'id' => $withdrawal->id,
            'status' => 'rejected',
            'reviewed_by' => $admin->id,
        ]);
        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'type' => 'withdrawal_refund',
            'amount_kobo' => 400000,
        ]);
    }

    public function test_admin_can_mark_a_request_paid_without_refunding_it(): void
    {
        $admin = $this->createUser('admin@example.test');
        $admin->forceFill(['is_admin' => true])->save();
        $user = $this->createUser('user@example.test');
        $withdrawal = Withdrawal::create([
            'user_id' => $user->id,
            'amount_cents' => 400000,
            'payout_details' => '0712345678',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)->post(route('admin.withdrawals.paid', $withdrawal))
            ->assertRedirect(route('admin.withdrawals.index'))
            ->assertSessionHas('ok', 'Withdrawal marked as paid.');

        $this->assertDatabaseHas('withdrawals', [
            'id' => $withdrawal->id,
            'status' => 'paid',
            'reviewed_by' => $admin->id,
        ]);
        $this->assertSame(0, Transaction::where('type', 'withdrawal_refund')->count());
    }

    public function test_non_admin_cannot_credit_or_review_withdrawals(): void
    {
        $user = $this->createUser();
        $withdrawal = Withdrawal::create([
            'user_id' => $user->id,
            'amount_cents' => 400000,
            'payout_details' => '0712345678',
            'status' => 'pending',
        ]);

        $this->actingAs($user)->get(route('admin.withdrawals.index'))->assertForbidden();
        $this->actingAs($user)->post(route('admin.withdrawals.credit'), [
            'email' => $user->email,
            'amount_ksh' => 4000,
            'reason' => 'Unauthorized credit',
        ])->assertForbidden();
        $this->post(route('admin.withdrawals.reject', $withdrawal))->assertForbidden();

        $this->assertDatabaseHas('withdrawals', ['id' => $withdrawal->id, 'status' => 'pending']);
        $this->assertSame(0, Transaction::count());
    }

    private function createUser(string $email = 'member@example.test'): User
    {
        return User::create([
            'name' => 'Withdrawal Test',
            'email' => $email,
            'password' => 'password',
        ]);
    }
}

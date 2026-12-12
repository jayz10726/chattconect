<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperAdminActivityTest extends TestCase
{
    use RefreshDatabase;

    public function test_successful_login_and_logout_are_recorded_without_credentials(): void
    {
        $user = $this->createUser();

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('inbox'));

        $login = ActivityLog::query()->where('action', 'auth.login')->firstOrFail();
        $this->assertSame($user->id, $login->user_id);
        $this->assertArrayNotHasKey('password', $login->meta);
        $this->assertSame('POST', $login->meta['http_method']);

        $this->post(route('logout'))->assertRedirect(route('home'));

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'action' => 'auth.logout',
        ]);
    }

    public function test_failed_login_attempt_is_recorded_without_password_or_email(): void
    {
        $user = $this->createUser();

        $this->from(route('login'))->post(route('login'), [
            'email' => $user->email,
            'password' => 'incorrect-password',
        ])->assertRedirect(route('login'));

        $activity = ActivityLog::query()->where('action', 'auth.login_failed')->firstOrFail();
        $this->assertSame($user->id, $activity->user_id);
        $this->assertSame(['http_method' => 'POST'], $activity->meta);
    }

    public function test_authenticated_activity_is_recorded_without_request_payload(): void
    {
        $user = $this->createUser();

        $this->actingAs($user)->get(route('profile'))->assertOk();

        $activity = ActivityLog::query()->where('action', 'profile')->firstOrFail();
        $this->assertSame($user->id, $activity->user_id);
        $this->assertSame('GET', $activity->meta['http_method']);
        $this->assertArrayNotHasKey('password', $activity->meta);
    }

    public function test_super_admin_dashboard_shows_activity_and_withdrawals_only_to_admins(): void
    {
        $admin = $this->createUser('admin@example.test');
        $admin->forceFill(['is_admin' => true])->save();
        $user = $this->createUser('member@example.test');
        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'auth.login',
            'ip_address' => '192.0.2.10',
            'meta' => ['http_method' => 'POST', 'status_code' => 302],
        ]);
        Withdrawal::create([
            'user_id' => $user->id,
            'amount_cents' => 400000,
            'payout_details' => '0712345678',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)->get(route('super-admin.dashboard'))
            ->assertOk()
            ->assertSee('Activity dashboard')
            ->assertSee('Successful logins')
            ->assertSee('Recent withdrawal activity')
            ->assertSee('Recent account activity')
            ->assertSee('member@example.test')
            ->assertSee('0712345678');

        $this->actingAs($admin)->get(route('home'))
            ->assertOk()
            ->assertSee(route('super-admin.dashboard'));

        $this->actingAs($user)->get(route('super-admin.dashboard'))->assertForbidden();
        $this->actingAs($user)->get(route('home'))
            ->assertOk()
            ->assertDontSee('Super Admin');
    }

    private function createUser(string $email = 'member@example.test'): User
    {
        return User::create([
            'name' => 'Activity Test',
            'email' => $email,
            'password' => 'password',
        ]);
    }
}

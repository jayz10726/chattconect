<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class NavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_homepage_shows_responsive_learning_landing_page(): void
    {
        $response = $this->get(route('home'))->assertOk();
        $content = $response->getContent();

        $this->assertStringContainsString('<title>chattconect | Speak Kiswahili with confidence</title>', $content);
        $this->assertStringContainsString('name="description"', $content);
        $this->assertStringContainsString('Kenya is calling.', $content);
        $this->assertStringContainsString('A sample practice moment', $content);
        $this->assertStringContainsString('Build confidence for the conversations ahead.', $content);
        $this->assertStringContainsString('href="'.route('register').'"', $content);
        $this->assertStringContainsString('href="'.route('login').'"', $content);
    }

    public function test_authenticated_sidebar_has_mobile_dropdown_and_transparent_payout_status(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user)->get(route('home'))->assertOk();
        preg_match('/<aside\b[^>]*>(.*?)<\/aside>/s', $response->getContent(), $matches);
        $sidebar = $matches[1] ?? '';

        $this->assertStringContainsString(
            '<link rel="icon" type="image/svg+xml" href="'.asset('chatearn-logo.svg').'">',
            $response->getContent(),
        );
        $this->assertStringContainsString('src="'.asset('chatearn-logo.svg').'"', $response->getContent());
        $this->assertStringNotContainsString('Laravel', $response->getContent());
        $this->assertNotSame('', $sidebar);
        $this->assertStringContainsString('Chat Sessions', $sidebar);
        $this->assertStringContainsString('data-sidebar-toggle', $sidebar);
        $this->assertStringContainsString('id="sidebar-navigation"', $sidebar);
        $this->assertStringContainsString('href="'.route('inbox').'"', $sidebar);
        $this->assertStringContainsString('href="'.route('profile').'"', $sidebar);
        $this->assertSame(8, preg_match_all('/<a\b/', $sidebar));
        $this->assertStringContainsString('href="'.route('withdrawals.index').'"', $sidebar);
        $this->assertStringContainsString('href="'.route('site-products').'"', $sidebar);
        $this->assertStringContainsString('href="'.route('surveys').'"', $sidebar);
        $this->assertStringContainsString('href="'.route('ai-training').'"', $sidebar);

        foreach ([
            'Profile',
            'My Earnings',
            'Refer &amp; Earn',
            'Site Products',
            'Surveys',
            'AI Training',
            'Withdraw now',
            'Sign Out',
        ] as $availableItem) {
            $this->assertStringContainsString($availableItem, $sidebar);
        }

        foreach ([
            'Main &amp; Community',
            'Gains &amp; Learning',
            'User Account',
            'Dashboard',
            'Finances',
            'Foreigners Chat',
            'Account Details',
            'My Profile',
            'Change Password',
            'My Store',
            'Welcome Bonus',
            'Deposit Funds',
            'Casino Gaming',
            'Spins',
            'Pay for User',
            'Claim User',
            'My Team',
            'Whatsapp Help',
            'Forex Classes',
            'Make Reviews',
            'Hotel Ratings',
            'Y99 Gaming',
        ] as $unavailableLabel) {
            $this->assertStringNotContainsString($unavailableLabel, $sidebar);
        }
    }

    public function test_placeholder_sections_are_accessible_but_unimplemented_portal_routes_remain_unavailable(): void
    {
        $user = $this->createUser();

        $this->actingAs($user)
            ->get('/portal/deposit-funds')
            ->assertNotFound();

        foreach ([
            ['site-products', 'Site Products'],
            ['surveys', 'Surveys'],
            ['ai-training', 'AI Training'],
        ] as [$route, $title]) {
            $this->get(route($route))
                ->assertOk()
                ->assertSee($title)
                ->assertSee('This section is a preview');
        }
    }

    public function test_password_can_be_changed_with_current_password_confirmation(): void
    {
        $user = $this->createUser();

        $this->actingAs($user)
            ->from(route('profile'))
            ->post(route('profile.password'), [
                'current_password' => 'password',
                'password' => 'new-password-123',
                'password_confirmation' => 'new-password-123',
            ])
            ->assertRedirect(route('profile'))
            ->assertSessionHas('ok', 'Password changed.');

        $this->assertTrue(Hash::check('new-password-123', $user->fresh()->password));
    }

    public function test_password_change_rejects_an_incorrect_current_password(): void
    {
        $user = $this->createUser();

        $this->actingAs($user)
            ->post(route('profile.password'), [
                'current_password' => 'incorrect',
                'password' => 'new-password-123',
                'password_confirmation' => 'new-password-123',
            ])
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    private function createUser(): User
    {
        return User::create([
            'name' => 'Navigation Test',
            'email' => 'navigation-'.uniqid().'@example.test',
            'password' => 'password',
            'role' => 'user',
        ]);
    }
}

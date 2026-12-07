<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_seeding_is_idempotent_without_creating_host_accounts(): void
    {
        $this->seed();
        $initialCount = User::count();

        $this->seed();

        $this->assertSame($initialCount, User::count());
        $this->assertSame(0, User::where('role', 'host')->count());
        $this->assertTrue(User::where('email', 'admin@example.com')->firstOrFail()->is_demo);
    }
}

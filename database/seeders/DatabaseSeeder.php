<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new RuntimeException('Demo accounts can only be seeded in local or testing environments.');
        }

        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'password' => 'password']
        );
        $admin->forceFill(['is_admin' => true, 'is_demo' => true])->save();

        $client = User::firstOrCreate(
            ['email' => 'user@example.com'],
            ['name' => 'Demo User', 'password' => 'password']
        );
        if ($client->wasRecentlyCreated) {
            $client->forceFill(['balance_cents' => 2000])->save();
        }
        $client->forceFill(['is_demo' => true])->save();
    }
}

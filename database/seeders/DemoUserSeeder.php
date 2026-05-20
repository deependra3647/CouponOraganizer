<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    /**
     * Create a demo account for local testing.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'demo@couponorganizer.com'],
            [
                'name' => 'Demo User',
                'password' => Hash::make('password123'),
                'theme' => 'light',
                'notifications_enabled' => true,
            ]
        );

        $this->command?->info('Demo user ready: demo@couponorganizer.com / password123');
    }
}

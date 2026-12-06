<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Create (or update) the administrator account used for the dashboard.
     */
    public function run(): void
    {
        $email = (string) env('ADMIN_EMAIL', 'admin@shelly-maroc.ma');
        $password = (string) env('ADMIN_PASSWORD', 'password');

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => (string) env('ADMIN_NAME', 'Administrateur Shelly Maroc'),
                'password' => $password,
                'is_admin' => true,
                'email_verified_at' => now(),
            ],
        );

        $this->command?->info(sprintf('Admin account ready: %s', $email));

        if ($password === 'password') {
            $this->command?->warn('Using the default password. Set ADMIN_PASSWORD in .env before going live.');
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@hms.com'],
            [
                'name' => 'HMS Admin',
                'password' => 'Admin123',
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Ensure this account has the admin role.
        if ($admin->role !== 'admin') {
            $admin->update(['role' => 'admin']);
        }
    }
}

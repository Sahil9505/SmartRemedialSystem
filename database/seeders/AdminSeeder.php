<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('FIRST_ADMIN_EMAIL');
        $name = env('FIRST_ADMIN_NAME', 'Super Admin');
        $password = env('FIRST_ADMIN_PASSWORD');

        if (! $email || ! $password) {
            throw new RuntimeException('FIRST_ADMIN_EMAIL and FIRST_ADMIN_PASSWORD must be set to seed an admin user.');
        }

        User::updateOrCreate([
            'email' => $email,
        ], [
            'name' => $name,
            'role' => User::ROLE_ADMIN,
            'password' => Hash::make($password),
            'email_verified_at' => now(),
            'is_active' => true,
            'status' => 'active',
        ]);
    }
}

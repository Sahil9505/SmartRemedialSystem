<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateFirstAdmin extends Command
{
    protected $signature = 'admin:create-first';

    protected $description = 'Create the first admin user (interactive or via env vars)';

    public function handle(): int
    {
        $email = env('FIRST_ADMIN_EMAIL');
        $name = env('FIRST_ADMIN_NAME');
        $password = env('FIRST_ADMIN_PASSWORD');

        if (! $email) {
            $email = $this->ask('Admin email');
        }

        if (! $name) {
            $name = $this->ask('Admin name', 'Super Admin');
        }

        if (! $password) {
            $password = $this->secret('Admin password (will be hidden)');
            if (! $password) {
                $this->error('Password is required.');
                return 1;
            }
        }

        $user = User::firstOrCreate([
            'email' => $email,
        ], [
            'name' => $name,
            'role' => User::ROLE_ADMIN,
            'password' => Hash::make($password),
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        $this->info('Admin created: ' . $user->email);

        return 0;
    }
}

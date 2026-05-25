<?php

namespace App\Services;

use App\Models\User;
use App\Models\PasswordSetupToken;
use App\Mail\PasswordSetupMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CredentialProvisioningService
{
    /**
     * Generate password setup token and return raw URL.
     */
    public function generateSetupUrl(User $user): string
    {
        $rawToken = Str::random(64);

        PasswordSetupToken::create([
            'user_id' => $user->id,
            'token' => Hash::make($rawToken),
            'expires_at' => now()->addHours(48),
            'used_at' => null,
        ]);

        return url('/auth/setup-password?token=' . $rawToken);
    }

    /**
     * Generate secure token and send setup password link.
     */
    public function sendSetupLink(User $user): void
    {
        $rawToken = Str::random(64);

        PasswordSetupToken::create([
            'user_id' => $user->id,
            'token' => Hash::make($rawToken),
            'expires_at' => now()->addHours(48),
            'used_at' => null,
        ]);

        Mail::to($user->email)->send(new PasswordSetupMail($user, $rawToken));
    }

    /**
     * Revoke previous tokens and send a new link.
     */
    public function resendLink(User $user): void
    {
        PasswordSetupToken::where('user_id', $user->id)
            ->whereNull('used_at')
            ->delete();

        $this->sendSetupLink($user);
    }
}

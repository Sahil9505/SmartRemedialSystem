<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OtpMail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OtpVerificationController extends Controller
{
    /**
     * Show the OTP verification form.
     */
    public function show(Request $request): RedirectResponse|View
    {
        $email = session('register_email') ?? $request->query('email');

        if (!$email) {
            return redirect()->route('register');
        }

        return view('auth.verify-otp', ['email' => $email]);
    }

    /**
     * Verify the submitted OTP.
     *
     * @throws ValidationException
     */
    public function verify(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => ['required', 'string', 'size:6'],
        ]);

        $email = session('register_email') ?? $request->input('email');

        if (!$email) {
            return redirect()->route('register');
        }

        $record = DB::table('email_otps')
            ->where('email', $email)
            ->whereNull('verified_at')
            ->latest()
            ->first();

        if (!$record || $record->otp !== $request->otp) {
            throw ValidationException::withMessages([
                'otp' => ['The verification code is invalid.'],
            ]);
        }

        if (now()->greaterThan($record->expires_at)) {
            throw ValidationException::withMessages([
                'otp' => ['The verification code has expired. Please request a new one.'],
            ]);
        }

        DB::transaction(function () use ($record, $email) {
            // Mark OTP as verified
            DB::table('email_otps')
                ->where('id', $record->id)
                ->update(['verified_at' => now()]);

            // Set user status to pending
            User::where('email', $email)->update(['status' => 'pending']);
        });

        return redirect()->route('pending-approval');
    }

    /**
     * Resend the verification OTP.
     *
     * @throws ValidationException
     */
    public function resend(Request $request): RedirectResponse
    {
        $email = session('register_email') ?? $request->input('email');

        if (!$email) {
            return redirect()->route('register');
        }

        $lastOtp = DB::table('email_otps')
            ->where('email', $email)
            ->latest()
            ->first();

        if ($lastOtp) {
            // Check if created_at is within the last 60 seconds
            $createdAt = \Carbon\Carbon::parse($lastOtp->created_at);
            $diffInSeconds = now()->diffInSeconds($createdAt);
            if ($diffInSeconds < 60) {
                $waitSeconds = 60 - $diffInSeconds;
                throw ValidationException::withMessages([
                    'resend' => ["Please wait {$waitSeconds} seconds before requesting a new code."],
                ]);
            }
        }

        // Generate new 6-digit OTP
        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        DB::table('email_otps')->insert([
            'email' => $email,
            'otp' => $otp,
            'expires_at' => now()->addMinutes(15),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        app(\App\Services\NotificationDispatchService::class)->dispatchOtpVerification($email, $otp);

        return redirect()->route('verification.otp')
            ->with('status', 'A new verification code has been sent to your email.');
    }
}

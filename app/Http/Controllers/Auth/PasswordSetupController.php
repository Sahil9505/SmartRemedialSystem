<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PasswordSetupToken;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class PasswordSetupController extends Controller
{
    /**
     * Display the password setup view.
     */
    public function show(Request $request): View
    {
        $rawToken = $request->query('token');

        if (blank($rawToken)) {
            return view('auth.setup-password-expired');
        }

        $setupToken = null;
        $tokens = PasswordSetupToken::whereNull('used_at')
            ->where('expires_at', '>', now())
            ->get();

        foreach ($tokens as $t) {
            if (Hash::check($rawToken, $t->token)) {
                $setupToken = $t;
                break;
            }
        }

        if (!$setupToken || !$setupToken->user) {
            return view('auth.setup-password-expired');
        }

        return view('auth.setup-password', [
            'token' => $rawToken,
            'user' => $setupToken->user,
        ]);
    }

    /**
     * Handle updating user's password using setup token.
     */
    public function store(Request $request, ActivityLogService $logs): RedirectResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'regex:/[A-Z]/', 'regex:/[0-9]/'],
        ], [
            'password.regex' => 'The password must contain at least one uppercase letter and one number.',
        ]);

        $rawToken = $request->input('token');
        $setupToken = null;
        $tokens = PasswordSetupToken::whereNull('used_at')
            ->where('expires_at', '>', now())
            ->get();

        foreach ($tokens as $t) {
            if (Hash::check($rawToken, $t->token)) {
                $setupToken = $t;
                break;
            }
        }

        if (!$setupToken || !$setupToken->user) {
            return redirect()->back()
                ->withErrors(['token' => 'This link has expired. Contact your administrator.']);
        }

        $user = $setupToken->user;

        $user->update([
            'password' => Hash::make($request->password),
            'must_change_password' => false,
        ]);

        $setupToken->update([
            'used_at' => now(),
        ]);

        $guard = match ($user->role) {
            'admin' => 'admin',
            'teacher' => 'teacher',
            'student' => 'student',
            default => 'web',
        };

        Auth::guard($guard)->login($user);
        Auth::shouldUse($guard);

        $user->update(['last_login_at' => now()]);

        $logs->record($guard . '.password_setup_complete', $user, [
            'email' => $user->email,
            'guard' => $guard,
        ], $request);

        return redirect()->route('setup.profile');
    }
}

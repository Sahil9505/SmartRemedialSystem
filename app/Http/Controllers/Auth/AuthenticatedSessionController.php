<?php

namespace App\Http\Controllers\Auth;

use App\Services\ActivityLogService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login', [
            'guard' => request()->route('guard') ?? 'web',
        ]);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request, ActivityLogService $logs): RedirectResponse
    {
        // Ensure a consistent default guard (web) when none provided
        $request->merge(['guard' => $request->route('guard') ?? $request->input('guard', 'web')]);

        $user = $request->authenticate();

        if (($user->status ?? 'active') !== 'active') {
            $status = $user->status;
            $guards = ['admin', 'teacher', 'student', 'web'];
            foreach ($guards as $g) {
                Auth::guard($g)->logout();
            }
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $logs->record('auth.login.blocked', $user, [
                'email' => $user->email,
                'guard' => $request->authenticatedGuardName() ?? $request->guardName(),
                'status' => $status,
            ], $request);

            if ($status === 'pending') {
                return redirect()->route('pending-approval');
            }

            throw \Illuminate\Validation\ValidationException::withMessages([
                'email' => ["Your account is {$status}."],
            ]);
        }

        $request->session()->regenerate();

        // Update last login timestamp
        $user->update(['last_login_at' => now()]);

        $guard = $request->authenticatedGuardName() ?? $request->guardName();
        $logs->record($guard . '.login.success', $user, [
            'email' => $user->email,
            'guard' => $guard,
        ], $request);

        if (! Auth::guard($guard)->check()) {
            foreach (['admin', 'teacher', 'student', 'web'] as $fallbackGuard) {
                if (Auth::guard($fallbackGuard)->check()) {
                    $guard = $fallbackGuard;
                    break;
                }
            }
        }

        Auth::shouldUse($guard);

        return $guard === 'web'
            ? redirect()->route('dashboard')
            : redirect()->route($guard . '.dashboard');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request, ActivityLogService $logs): RedirectResponse
    {
        // Determine the intended guard from route or input. Fall back to 'web'.
        $guard = $request->route('guard') ?? $request->input('guard') ?? 'web';
        $guard = in_array($guard, ['web', 'admin', 'teacher', 'student'], true) ? $guard : 'web';

        $user = $request->user();

        if ($user) {
            $user->forceFill([
                'remember_token' => Str::random(60),
            ])->save();

            $logs->record($guard . '.logout', $user, [
                'email' => $user->email,
                'guard' => $guard,
            ], $request);
        }

        // Logout the specific guard
        Auth::guard($guard)->logout();

        // Fully invalidate the session to ensure the user is logged out
        $request->session()->invalidate();

        // Generate a new CSRF token for the next request
        $request->session()->regenerateToken();

        // Always redirect to home portal page after logout
        return redirect('/');
    }
}

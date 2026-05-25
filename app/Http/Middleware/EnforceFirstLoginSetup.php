<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnforceFirstLoginSetup
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip check for: /setup/*, logout routes, and /api/*
        if ($request->is('setup/*') || $request->is('logout') || $request->is('api/*')) {
            return $next($request);
        }

        $user = $request->user();

        if ($user) {
            if ($user->must_change_password) {
                return $next($request);
            }

            if (!$user->profile_completed) {
                return redirect()->route('setup.profile');
            }
        }

        return $next($request);
    }
}

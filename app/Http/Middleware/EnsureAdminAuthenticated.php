<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::guard('admin')->check()) {
            Auth::shouldUse('admin');

            return $next($request);
        }

        foreach (['web', 'teacher', 'student'] as $guard) {
            if (Auth::guard($guard)->check()) {
                abort(403);
            }
        }

        return redirect()->route('admin.login');
    }
}

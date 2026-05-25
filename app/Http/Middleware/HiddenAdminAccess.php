<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HiddenAdminAccess
{
    /**
     * Require either a header `X-Admin-Key` or a query param `admin_key` matching env('APP_ADMIN_SECRET').
     */
    public function handle(Request $request, Closure $next, string $mode1 = 'header', string $mode2 = 'query'): Response
    {
        $secret = env('APP_ADMIN_SECRET');

        if (empty($secret)) {
            // If no secret configured, deny access by default
            abort(403, 'Admin access is not available.');
        }

        $ok = false;

        if ($mode1 === 'header') {
            $ok = $ok || hash_equals($secret, (string) $request->header('X-Admin-Key', ''));
        }

        if ($mode2 === 'query') {
            $ok = $ok || hash_equals($secret, (string) $request->query('admin_key', ''));
        }

        if (! $ok) {
            abort(403);
        }

        return $next($request);
    }
}

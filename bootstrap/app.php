<?php

use App\Http\Middleware\EnsureUserRole;
use App\Http\Middleware\EnsureAdminAuthenticated;
use App\Http\Middleware\EnsureTeacherAuthenticated;
use App\Http\Middleware\EnsureStudentAuthenticated;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Auth;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => EnsureUserRole::class,
            'admin.guard' => EnsureAdminAuthenticated::class,
            'teacher.guard' => EnsureTeacherAuthenticated::class,
            'student.guard' => EnsureStudentAuthenticated::class,
            'hidden.admin' => \App\Http\Middleware\HiddenAdminAccess::class,
            'first.login.setup' => \App\Http\Middleware\EnforceFirstLoginSetup::class,
        ]);

        $middleware->prependToPriorityList(Authenticate::class, EnsureAdminAuthenticated::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (AuthenticationException $e, $request) {
            if ($request->is('admin/*')) {
                foreach (['web', 'teacher', 'student'] as $guard) {
                    if (Auth::guard($guard)->check()) {
                        abort(403);
                    }
                }
            }

            return null;
        });
    })->create();

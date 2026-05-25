<?php

namespace App\Providers;

use App\Auth\RoleScopedUserProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Use our custom dark-mode Tailwind pagination view
        Paginator::defaultView('vendor.pagination.tailwind');
        Paginator::defaultSimpleView('vendor.pagination.tailwind');

        Auth::provider('role-scoped', function ($app, array $config) {
            return new RoleScopedUserProvider(
                $app['hash'],
                $config['model'],
                $config['role'] ?? null
            );
        });

        // Simple policies for provisioning actions
        Gate::define('manage-teachers', function ($user) {
            return $user?->isAdmin();
        });

        Gate::define('manage-students', function ($user) {
            return $user?->isAdmin() || $user?->isTeacher();
        });
    }
}

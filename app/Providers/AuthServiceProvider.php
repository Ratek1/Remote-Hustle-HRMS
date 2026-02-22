<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // HR panel: admin or HR role
        Gate::define('access-hr-panel', function ($user) {
            return $user->hasRole('admin') || $user->hasRole('HR');
        });

        // Employee panel: admin or Employee role
        Gate::define('access-employee-panel', function ($user) {
            return $user->hasRole('admin') || $user->hasRole('Employee');
        });
    }
}
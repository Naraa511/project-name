<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
       Gate::define('manage-schools', function ($user) {
            // Role relationship байх ёстой: $user->role->name
            return $user->role?->name === 'admin';
        });
    }
}

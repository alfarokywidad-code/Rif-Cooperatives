<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }
    
    public function boot(): void
    {
        // Only administrators can access admin features.
        Gate::define('admin', function ($user): bool {
            return $user->role === 'admin';
        });

        // Only approved cooperatives can access cooperative features.
        Gate::define('cooperative', function ($user): bool {
            return $user->role === 'cooperative'
                && $user->is_approved === true;
        });

        // Only customers can access customer features.
        Gate::define('customer', function ($user): bool {
            return $user->role === 'customer';
        });
    }
}


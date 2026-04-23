<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Get the path to the "home" route based on user role.
     *
     * Typically, users are redirected here after authentication.
     *
     * @return string
     */
    public static function redirectTo()
    {
        if (auth()->check() && auth()->user()->role === 'admin') {
            return '/admin/panel';
        }
        
        return '/dashboard';
    }

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        $this->routes(function () {
            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }
}

<?php

namespace App\Providers;

use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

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
        // Al iniciar sesión, guardamos en qué servidor se hizo, para compararlo luego
        Event::listen(Login::class, function (Login $event) {
            session([
                'login_server' => config('app.server_name'),
                'login_time'   => now()->format('Y-m-d H:i:s'),
            ]);
        });
    }
}

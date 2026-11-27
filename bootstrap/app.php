<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Confiar en el balanceador para obtener la IP real del cliente y el esquema (http/https)
        $middleware->trustProxies(at: '*');

        // Añade la cabecera X-Served-By con el nombre del servidor
        $middleware->append(\App\Http\Middleware\AddServedByHeader::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

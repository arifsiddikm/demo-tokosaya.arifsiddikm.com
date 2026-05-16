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
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
        ]);

        // Routes yang dipanggil via JS fetch dari browser (butuh CSRF header, tapi kita exempt agar tidak error)
        // Callback server-to-server pakai ->withoutMiddleware() di routes/web.php
        $middleware->validateCsrfTokens(except: [
            'payment/snap-token',
            'payment/midtrans-success',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();

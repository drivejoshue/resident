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
        // Aliases propios
        $middleware->alias([
            'ensure.admin' => \App\Http\Middleware\EnsureAdmin::class,
            'ensure.guard' => \App\Http\Middleware\EnsureGuard::class,
            'device.link'  => \App\Http\Middleware\DeviceLinkMiddleware::class,
        ]);
    })
    ->withProviders([])
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();

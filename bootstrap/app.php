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
        // Register your admin middleware alias
        $middleware->alias([
            'admin' => App\Http\Middleware\AdminMiddleware::class,
        ]);

        // You can also add middleware to groups if needed
        $middleware->web(append: [
            // Add middleware to web group if needed
        ]);

        $middleware->api(append: [
            // Add middleware to api group if needed
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
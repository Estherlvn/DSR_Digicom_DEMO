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
            'logout.if.authenticated' => \App\Http\Middleware\LogoutIfAuthenticated::class,
            'demo' => \App\Http\Middleware\EnsureDemoMode::class,
        ]);

        // Mode démo : bloque les modifications sur tout le site (voir config/demo.php)
        $middleware->web(append: [
            \App\Http\Middleware\DemoReadOnly::class,
        ]);
    })    
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();

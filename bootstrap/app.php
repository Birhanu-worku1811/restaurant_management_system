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
        $middleware->encryptCookies(except: [
            'waiter_logged_in',
            'chef_logged_in',
            'barman_logged_in',
            'butcher_logged_in',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();

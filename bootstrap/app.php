<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\IsAdmin;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //$middleware->register('isAdmin', \App\Http\Middleware\IsAdmin::class);

        // WORKS THis is Global Declaration before the routes
        //$middleware->append(IsAdmin::class);
       //$middleware->alias('is_Admin', IsAdmin::class); // why is shows an 500 Internal server error?


    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();

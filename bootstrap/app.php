<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use App\Http\Middleware\SetLocale;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\GuideMiddleware;
use App\Http\Middleware\DriverMiddleware; // We will create this
use Illuminate\Broadcasting\BroadcastServiceProvider;
use Illuminate\Foundation\Http\Kernel;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        channels: __DIR__.'/../routes/channels.php', // Important for private channels
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'setlocale' => SetLocale::class,
            'admin' => AdminMiddleware::class,
            'guide' => GuideMiddleware::class,
            'driver' => DriverMiddleware::class, // We will create this
        ]);

        $middleware->validateCsrfTokens(except: [
            'stripe/webhook',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->withBroadcasting() // This enables broadcasting
    ->create();

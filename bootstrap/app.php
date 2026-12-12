<?php

use App\Http\Middleware\LogAuthenticatedActivity;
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
        $middleware->appendToGroup('web', LogAuthenticatedActivity::class);
        // Payment providers call these URLs from outside, so they cannot send a CSRF token.
        $middleware->validateCsrfTokens(except: ['stripe/webhook', 'paystack/webhook']);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();

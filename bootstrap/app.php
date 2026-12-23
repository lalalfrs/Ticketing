<?php

use App\Http\Middleware\RecordUserActivity;
use App\Support\DatabaseErrorWarning;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Trust reverse-proxy headers (X-Forwarded-Proto/Host) so HTTPS tunnels resolve assets and routes properly.
        $middleware->trustProxies(at: '*');

        // Lets Blade pages call /api/* with the logged-in session cookie (Sanctum SPA auth).
        $middleware->statefulApi();

        $middleware->web(append: [
            RecordUserActivity::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (Throwable $exception, Request $request) {
            return DatabaseErrorWarning::render($exception, $request);
        });
    })->create();

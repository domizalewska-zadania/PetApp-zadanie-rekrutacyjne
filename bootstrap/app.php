<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (RequestException $e, $request) {
            return response()->json([
                'message' => 'Upstream Petstore API error.',
                'status' => $e->response->status(),
                'body' => $e->response->json() ?? $e->response->body(),
            ], $e->response->status());
        });

        $exceptions->render(function (ConnectionException $e, $request) {
            return response()->json([
                'message' => 'Could not reach Petstore API.',
            ], 502);
        });
    })->create();

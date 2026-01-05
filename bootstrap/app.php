<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;
use Laravel\Sanctum\Http\Middleware\CheckAbilities;
use Laravel\Sanctum\Http\Middleware\CheckForAnyAbility;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        apiPrefix: 'api',
        commands: __DIR__.'/../routes/console.php',
        health: '/up'
    )
    ->withMiddleware(function (\Illuminate\Foundation\Configuration\Middleware $middleware): void {
        // 1) Alias para middlewares de Sanctum (abilities)
        $middleware->alias([
            'abilities' => CheckAbilities::class,
            'ability'   => CheckForAnyAbility::class,
            'api.log' => \App\Http\Middleware\ApiRequestLogger::class,
        ]);
        
        // 2) (Opcional para SPA con cookies) añadir el middleware stateful al grupo 'api'
        //    Lo puedes descomentar cuando integres tu Vue3 como SPA:
        //$middleware->appendToGroup('api', EnsureFrontendRequestsAreStateful::class);

        // 3) (Opcional) rate limiting por grupo si quieres endurecer:
        // $middleware->appendToGroup('api', 'throttle:100,1'); // 100 req/min

        $middleware->appendToGroup('api', 'api.log');
    })
    ->withExceptions(function (\Illuminate\Foundation\Configuration\Exceptions $exceptions): void {
        // Respuestas JSON consistentes para API:
        $exceptions->render(function (AuthenticationException $e, $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'No autenticado',
                    'error' => 'unauthenticated'
                ], 401);
            }
        });

        $exceptions->render(function (ValidationException $e, $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'Datos inválidos',
                    'errors' => $e->errors(),
                ], 422);
            }
        });
    })
    ->create();

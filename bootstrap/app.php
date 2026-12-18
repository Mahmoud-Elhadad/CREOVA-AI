<?php

use App\Helpers\ApiSchemaStatic;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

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

        // 422 — Validation errors: wrap in ApiSchemaStatic envelope for API requests
        $exceptions->render(function (ValidationException $e, Request $request) {
            if ($request->is('api/*')) {
                return ApiSchemaStatic::Schema(
                    422,
                    false,
                    null,
                    $e->errors(),
                    'The given data was invalid.',
                );
            }
        });

        // 401 — Unauthenticated: return JSON instead of redirect for API requests
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*')) {
                return ApiSchemaStatic::Schema(
                    401,
                    false,
                    null,
                    'Unauthenticated.',
                    'You must be logged in to access this resource.',
                );
            }
        });

        // 404 — Model or route not found: return JSON for API requests
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return ApiSchemaStatic::Schema(
                    404,
                    false,
                    null,
                    'Resource not found.',
                    'The requested resource could not be found.',
                );
            }
        });

    })->create();

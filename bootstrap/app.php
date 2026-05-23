<?php

use App\Exceptions\AppException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Validation\ValidationException;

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
        
    $exceptions->render(function (ValidationException $e, $request) {

        return response()->json([
            'message' => 'Validation error',
            'errors' => $e->errors()
        ], 422);
    });

    $exceptions->render(function (Throwable $e, $request) {

        if ($e instanceof AppException) {
            return response()->json([
                'message' => $e->getMessage(),
            ], $e->getCode());
        }

        logger()->error($e);

        return response()->json([
            'message' => 'Internal server error'
        ], 500);
    });
    })->create();

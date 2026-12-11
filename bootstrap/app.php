<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

use Illuminate\Validation\ValidationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (Throwable $e, $request) {
            // Keep Laravel’s detailed page in local dev if you prefer
            if (config('app.debug')) {
                return null; // let Laravel handle normally in debug
            }

            // Preserve default behavior for these (redirects, flashes, etc.)
            if ($e instanceof ValidationException ||
                $e instanceof AuthenticationException) {
                return null;
            }

            // Decide a sensible status code
            $status = 500;
            if ($e instanceof ModelNotFoundException) {
                $status = 404;
            } elseif ($e instanceof HttpExceptionInterface) {
                $status = $e->getStatusCode();
            }

            // Log error with a reference ID you can show the user
            $errorId = (string) Str::uuid();
            Log::error($e->getMessage(), ['error_id' => $errorId, 'exception' => $e]);

            // JSON for APIs / AJAX
            if ($request->expectsJson()) {
                return response()->json([
                    'message'  => __('Something went wrong.'),
                    'error_id' => $errorId,
                ], $status);
            }

            // Universal fallback page
            return response()->view('errors.fallback', [
                'status'   => $status,
                'error_id' => $errorId,
            ], $status);
        });
    })->create();

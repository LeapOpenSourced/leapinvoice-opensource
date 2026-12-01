<?php

use App\Http\Middleware\TrackPageView;
use Bugsnag\BugsnagLaravel\Facades\Bugsnag;
use Bugsnag\BugsnagLaravel\OomBootstrapper;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Validation\ValidationException;

/*
|--------------------------------------------------------------------------
| Bugsnag OOM Bootstrap (Laravel 11+ Required)
|--------------------------------------------------------------------------
*/

(new OomBootstrapper)->bootstrap();

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->appendToGroup('web', TrackPageView::class);

        // Optional features must answer 404 before authentication runs: the
        // OAuth guard throws when Passport isn't set up (no keys).
        $middleware->prependToPriorityList(
            \Illuminate\Contracts\Auth\Middleware\AuthenticatesRequests::class,
            \App\Http\Middleware\EnsureFeatureEnabled::class,
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->report(function (Throwable $e) {
            // Bugsnag is optional; it throws when no API key is configured.
            if (filled(config('bugsnag.api_key'))) {
                Bugsnag::notifyException($e);
            }
        });

        $exceptions->render(function (Throwable $e, $request) {
            Log::error('Custom Error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'url' => $request->fullUrl(),
            ]);
            if (! app()->isProduction()) {
                return null;
            }
            // If API → return JSON
            if ($request->expectsJson()) {
                return null; // let Laravel handle JSON normally
            }

            if ($e instanceof ValidationException) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Validation failed',
                        'errors' => $e->errors(),
                    ], 422);
                }

                // For web requests, let Laravel handle it (redirect back with errors)
                return null;
            }
            $status = 500;

            if ($e instanceof TokenMismatchException) {
                $status = 419;
            }

            if ($e instanceof AuthenticationException) {
                $status = 401;
            }

            if ($e instanceof ValidationException) {
                $status = 422;
            }

            if ($e instanceof AuthenticationException) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Authentication failed',
                        'errors' => $e->errors(),
                    ], 401);
                }
                // For web requests, let Laravel handle it (redirect back with errors)
                $status = 401;
            }

            if ($e->getMessage() === 'CSRF token mismatch.') {
                $status = 419;

            }

            if ($status === 401) {
                return redirect()
                    ->route('login')
                    ->with('error', 'Unauthorized access. Please log in.');
            }
            // Get HTTP status code

     

            return null; // fallback to Laravel default
        });
    })->create();

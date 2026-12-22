<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('web')
                ->prefix('admin')
                ->name('admin.')
                ->group(base_path('routes/admin.php'));
        }
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            \App\Http\Middleware\DetectUserGeo::class,
        ]);
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Illuminate\Http\Exceptions\ThrottleRequestsException $e, \Illuminate\Http\Request $request) {
            $headers = $e->getHeaders();
            $retryAfter = (int) ($headers['Retry-After'] ?? 60);
            $minutes = max(1, (int) ceil($retryAfter / 60));
            $message = "Too many attempts. Please try again in {$minutes} " . ($minutes === 1 ? 'minute' : 'minutes') . '.';

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['message' => $message], 429, $headers);
            }

            if (!$request->isMethod('GET') && !$request->isMethod('HEAD') && $request->hasSession()) {
                return back()
                    ->withInput($request->except(['password', 'password_confirmation', 'current_password', '_token']))
                    ->with('error', $message)
                    ->withErrors(['throttle' => $message])
                    ->withHeaders($headers);
            }

            return response()->view('errors.429', ['exception' => $e], 429, $headers);
        });
    })->create();

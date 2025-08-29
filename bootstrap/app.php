<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;
use Illuminate\Auth\AuthenticationException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',

        then: function () {
            // Admin routes
            Route::middleware('web')
                ->prefix('admin')
                ->as('admin.')
                ->group(base_path('routes/admin.php'));

            // User routes
            Route::middleware('web')
                ->prefix('')
                ->as('user.')
                ->group(base_path('routes/user.php'));
        }
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'auth' => \App\Http\Middleware\Authenticate::class, // override default
            'auth.jwt' => \Tymon\JWTAuth\Http\Middleware\Authenticate::class,
            'guest.user' => \App\Http\Middleware\RedirectIfUserAuthenticated::class,
            'guest.admin' => \App\Http\Middleware\RedirectIfAdminAuthenticated::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // 👇 handle unauthenticated exceptions here
        $exceptions->render(function (AuthenticationException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            // check which guard failed
            $guard = $e->guards()[0] ?? null;

            switch ($guard) {
                case 'admin':
                    return redirect()->route('admin.login');
                default:
                    return redirect()->route('user.login');
            }
        });
    })->create();
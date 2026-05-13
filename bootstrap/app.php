<?php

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
        // Alias middleware
        $middleware->alias([
            'role'        => \App\Http\Middleware\RoleMiddleware::class,
            'check.owner' => \App\Http\Middleware\CheckKegiatanOwner::class,
        ]);

        // Global web middleware tambahan (opsional)
        // $middleware->web(append: [...]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Custom 403 handler
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpException $e, $request) {
            if ($e->getStatusCode() === 403) {
                return response()->view('errors.403', [
                    'message' => $e->getMessage() ?: 'Anda tidak memiliki akses ke halaman ini.',
                ], 403);
            }
        });
    })->create();

<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

// Middleware
use App\Http\Middleware\BackendAccess;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        // Default Laravel middleware alias
        $middleware->alias([
            'auth'               => \App\Http\Middleware\Authenticate::class,
            'guest'              => \App\Http\Middleware\RedirectIfAuthenticated::class,
            'verified'           => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
        ]);

        // Custom RBAC Middleware
        $middleware->alias([
            'backend'            => \App\Http\Middleware\BackendAccess::class,
            'permission'         => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role'               => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();

<?php
// bootstrap/app.php — aumenta 'role' alias no 'SetAuditContext' iha grupu 'web'

use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\SetAuditContext;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => EnsureUserHasRole::class,
        ]);

        // Aplika ba web group tomak — atu trigger audit hatene "se mak muda"
        $middleware->appendToGroup('web', SetAuditContext::class);
    })
    ->withExceptions(function ($exceptions) {
        //
    })->create();

// ============================================================
// LARAVEL 10 no menus — tau ida-ne'e iha app/Http/Kernel.php
// ============================================================
//
// Iha array $middlewareAliases (ka $routeMiddleware iha versaun tuan liu),
// aumenta liña ida-ne'e:

protected $middlewareAliases = [
    // ... aliases seluk ita-nian ona
    'role' => \App\Http\Middleware\EnsureUserHasRole::class,
];

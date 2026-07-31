<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Uza: Route::middleware('role:diretor,presidente,conselheiro')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! $user->hasRole(...$roles)) {
            abort(403, 'Ita-boot la iha permisaun atu asesu pájina ida-ne\'e.');
        }

        return $next($request);
    }
}

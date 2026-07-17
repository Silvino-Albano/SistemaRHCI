<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

/**
 * Seta session variable PostgreSQL "myapp.current_user_id" no
 * "myapp.client_ip" kada request, atu trigger audit (fn_audit_trigger)
 * bele hatene SE mak halo mudansa ba dadus.
 */
class SetAuditContext
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            DB::statement("SELECT set_config('myapp.current_user_id', ?, false)", [(string) auth()->id()]);
            DB::statement("SELECT set_config('myapp.client_ip', ?, false)", [$request->ip()]);
        }

        return $next($request);
    }
}

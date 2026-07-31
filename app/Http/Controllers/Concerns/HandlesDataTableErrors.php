<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Support\Facades\Log;

/**
 * Kada método "*_data()" ba DataTable (employees.data, leaves.data, etc)
 * uza trait ida-ne'e atu:
 *   1. Kaptura erru (view mamuk, Yajra la instala, kolona sala, etc)
 *   2. Rai erru kompletu iha storage/logs/laravel.log
 *   3. Fó resposta JSON ho mensajen erru KLARU (la'ós 500 sein razaun),
 *      atu ita bele haree loloos iha DevTools > Network > Response,
 *      SEIN presiza buka iha laravel.log kada dala.
 */
trait HandlesDataTableErrors
{
    protected function safeDataTable(callable $callback)
    {
        try {
            return $callback();
        } catch (\Throwable $e) {
            Log::error('DataTable error: ' . $e->getMessage(), [
                'file'  => $e->getFile(),
                'line'  => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            // SEGURANSA: detallu erru (mensajen, file, liña) MESAK hatudu se
            // APP_DEBUG=true (dezenvolvimentu). Iha produsaun (APP_DEBUG=false),
            // mensajen jenériku deit — evita expoin caminho file/estrutura
            // sistema ba atakante.
            return response()->json([
                'error'   => true,
                'message' => config('app.debug')
                    ? $e->getMessage()
                    : 'Erru sistema mosu — favor kontaktu administradór se kontinua.',
                'file'    => config('app.debug') ? basename($e->getFile()) . ':' . $e->getLine() : null,
            ], 500);
        }
    }
}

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

            // APAGA ida-ne'e ka troka condisaun bainhira ba produsaun,
            // se ita la hakarak espoe detallu erru ba klienti.
            return response()->json([
                'error'   => true,
                'message' => $e->getMessage(),
                'file'    => basename($e->getFile()) . ':' . $e->getLine(),
            ], 500);
        }
    }
}

<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\Facades\DataTables;

/**
 * Service jerál atu kria DataTable server-side (Yajra) husi kualker query.
 * Kada tabela foun (funsionáriu, lisensa, atividade, audit, saláriu) mesak
 * uza método "make()" ida-ne'e, la presiza hakerek boilerplate Yajra
 * kada dala kria tabela foun.
 *
 * EZEMPLU UZA:
 *
 *   return DataTableService::make(
 *       query: Employee::query(),
 *       columns: [
 *           'full_name_display' => fn ($row) => '<b>'.e($row->full_name).'</b>',
 *       ],
 *       rawColumns: ['full_name_display'],
 *       searchColumns: [
 *           'full_name_display' => fn ($query, $keyword) =>
 *               $query->where('full_name', 'ilike', "%{$keyword}%"),
 *       ],
 *   );
 */
class DataTableService
{
    /**
     * @param  Builder|\Illuminate\Database\Query\Builder  $query        Query base (Eloquent ka Query Builder)
     * @param  array<string, callable>  $columns        Kolona kalkuladu — naran => callback($row)
     * @param  array<int, string>  $rawColumns          Naran kolona ne'ebé kontein HTML (la eskapa)
     * @param  array<string, callable>  $searchColumns   Kolona kalkuladu ne'ebé presiza lójika buka kustomizadu
     * @param  array<string, callable>  $editColumns     Kolona existente ne'ebé presiza transforma (ezemplu formata data)
     */
    public static function make(
        $query,
        array $columns = [],
        array $rawColumns = [],
        array $searchColumns = [],
        array $editColumns = [],
    ): JsonResponse {
        $dataTable = DataTables::of($query);

        foreach ($columns as $name => $callback) {
            $dataTable->addColumn($name, $callback);
        }

        foreach ($editColumns as $name => $callback) {
            $dataTable->editColumn($name, $callback);
        }

        foreach ($searchColumns as $column => $callback) {
            $dataTable->filterColumn($column, $callback);
        }

        if (! empty($rawColumns)) {
            $dataTable->rawColumns($rawColumns);
        }

        return $dataTable->make(true);
    }
}

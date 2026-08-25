<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use App\Models\Direcao;
use App\Models\PerformanceEvaluation;
use Illuminate\Http\Request;

class PerformanceEvaluationReportController extends Controller
{
    public function index(Request $request)
    {
        $year = $request->year ?? now()->year;
        $direcaoId = $request->direcao_id ? (int) $request->direcao_id : null;
        $type = $request->type ?? 'ordinaria';

        $query = PerformanceEvaluation::with(['employee.direcao', 'employee.department', 'evaluator'])
            ->where('type', $type);

        if ($year) {
            $query->where('year', $year);
        }
        if ($direcaoId) {
            $query->whereHas('employee', fn ($q) => $q->where('direcao_id', $direcaoId));
        }

        $evaluations = $query->orderByDesc('total_score')->get();

        // Distribuisaun tuir klasifikasaun (ba gráfiku pie)
        $byClassification = $evaluations->groupBy('classification')->map->count();

        // Tendénsia tuir tinan (ba gráfiku linha) — média total_score kada tinan, hotu-hotu tipu 'ordinaria'
        $trend = PerformanceEvaluation::where('type', 'ordinaria')
            ->selectRaw('year, ROUND(AVG(total_score)) as avg_score, COUNT(*) as total')
            ->groupBy('year')
            ->orderBy('year')
            ->get();

        // Distribuisaun tuir Diresaun
        $byDirecao = $evaluations->groupBy(fn ($e) => $e->employee->direcao->name ?? $e->employee->department->name ?? '—')
            ->map->count();

        // Total progresaun escalão tinan ne'e
        $progressionCount = $evaluations->where('triggered_progression', true)->count();

        $direcoes = Direcao::orderBy('name')->get();
        $years = PerformanceEvaluation::selectRaw('DISTINCT year')->orderByDesc('year')->pluck('year');

        return view('reports.avaliasaun-dezempenho', compact(
            'evaluations', 'byClassification', 'trend', 'byDirecao', 'progressionCount',
            'direcoes', 'years', 'year', 'direcaoId', 'type'
        ));
    }
}

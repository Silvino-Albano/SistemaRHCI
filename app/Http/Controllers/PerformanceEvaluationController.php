<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\PerformanceEvaluation;
use App\Models\PerformanceEvaluationFactor;
use App\Services\PerformanceEvaluationService;
use Illuminate\Http\Request;

class PerformanceEvaluationController extends Controller
{
    public function store(Request $request, Employee $employee, PerformanceEvaluationService $service)
    {
        $user = $request->user();
        abort_if($user->isFuncionario(), 403, 'Ita la iha permisaun atu rejista avaliasaun dezempeñu.');

        $factorSet = $service->factorSetForEmployee($employee);
        $factors = PerformanceEvaluationFactor::forSet($factorSet);

        $validated = $this->validateEvaluation($request, $factors);

        if ($validated['type'] === 'ordinaria') {
            $exists = PerformanceEvaluation::where('employee_id', $employee->id)
                ->where('type', 'ordinaria')->where('year', $validated['year'])->exists();
            abort_if($exists, 422, "Ona iha AD Ordinária ba funsionáriu ida-ne'e tinan {$validated['year']}.");
        }

        $validated['factor_set'] = $factorSet;
        $validated['evaluator_id'] = $employee->manager_id;

        $evaluation = $service->createEvaluation($employee, $validated, $request->scores, $user->employee_id);

        return back()->with('status', $this->resultMessage($evaluation, 'rejistadu'));
    }

    public function update(Request $request, Employee $employee, PerformanceEvaluation $evaluation, PerformanceEvaluationService $service)
    {
        $user = $request->user();
        abort_if($user->isFuncionario(), 403);
        abort_unless($evaluation->employee_id === $employee->id, 404);

        $factors = PerformanceEvaluationFactor::forSet($evaluation->factor_set);
        $validated = $this->validateEvaluation($request, $factors);

        if ($validated['type'] === 'ordinaria') {
            $exists = PerformanceEvaluation::where('employee_id', $employee->id)
                ->where('type', 'ordinaria')->where('year', $validated['year'])
                ->where('id', '!=', $evaluation->id)->exists();
            abort_if($exists, 422, "Ona iha AD Ordinária seluk ba tinan {$validated['year']}.");
        }

        $evaluation = $service->updateEvaluation($evaluation, $validated, $request->scores);

        return back()->with('status', $this->resultMessage($evaluation, 'atualiza'));
    }

    public function destroy(Request $request, Employee $employee, PerformanceEvaluation $evaluation, PerformanceEvaluationService $service)
    {
        $user = $request->user();
        abort_if($user->isFuncionario(), 403);
        abort_unless($evaluation->employee_id === $employee->id, 404);

        $wasProgression = $evaluation->triggered_progression;
        $service->deleteEvaluation($evaluation);

        $msg = 'Avaliasaun Dezempeñu hasai ona.';
        if ($wasProgression) {
            $msg .= ' ⚠ Progresaun escalão ne\'ebé avaliasaun ida-ne\'e "gatilhu" mós REVERTE automátiku.';
        }

        return back()->with('status', $msg);
    }

    /**
     * Export PDF — replika Ficha de Avaliação de Desempenho ofisiál (CFP),
     * asinatura avaliador + avaliadu foti automátiku husi sistema (se rejistadu).
     */
    public function exportPdf(Request $request, Employee $employee, PerformanceEvaluation $evaluation, PerformanceEvaluationService $service)
    {
        abort_unless($evaluation->employee_id === $employee->id, 404);

        $evaluation->load('scores', 'evaluator');
        $config = $service->getConfig();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.avaliasaun-dezempenho', [
            'evaluation' => $evaluation,
            'employee'   => $employee,
            'evaluator'  => $evaluation->evaluator,
            'config'     => $config,
        ])->setPaper('a4', 'portrait');

        $filename = 'AD_' . str_replace(' ', '_', $employee->full_name) . '_' . $evaluation->year . '.pdf';

        return $pdf->stream($filename);
    }

    protected function validateEvaluation(Request $request, $factors): array
    {
        $rules = [
            'type'                  => 'required|in:ordinaria,extraordinaria',
            'year'                  => 'required|integer|min:2000|max:2100',
            'period_start'          => 'nullable|date',
            'period_end'            => 'nullable|date',
            'extraordinaria_reason' => 'nullable|required_if:type,extraordinaria|string|max:500',
            'appreciation'          => 'nullable|string|max:3000',
            'recommendations'       => 'nullable|string|max:2000',
            'evaluated_at'          => 'nullable|date',
        ];
        foreach ($factors as $factor) {
            $rules['scores.' . $factor->code] = 'required|integer|min:1|max:4';
        }

        return $request->validate($rules);
    }

    protected function resultMessage(PerformanceEvaluation $evaluation, string $verb): string
    {
        $msg = "Avaliasaun Dezempeñu {$verb} — Klasifikasaun: " . $evaluation->classificationLabel() . '.';
        if ($evaluation->triggered_progression) {
            $msg .= " 🎉 Progresaun escalão automátiku: {$evaluation->escalao_before} → {$evaluation->escalao_after}!";
        }

        return $msg;
    }
}

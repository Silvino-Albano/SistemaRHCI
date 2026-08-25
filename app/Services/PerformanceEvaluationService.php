<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\PerformanceEvaluation;
use Illuminate\Support\Facades\DB;

/**
 * Motór Avaliasaun Dezempeñu (AD) — bazeia formuláriu ofisiál CFP.
 *
 * v2: adisiona Update/Delete SEGURU (reverte progresaun escalão automátiku
 * se avaliasaun ne'ebé "gatilhu" progresaun edita/apaga — evita balansu
 * escalão sala se DRH hakerek numeru sala uluk).
 */
class PerformanceEvaluationService
{
    /** Config ATIVU — mesak 1 iha tempu ida-ne'e (`is_active = true`) */
    public function getConfig(): object
    {
        return DB::table('performance_evaluation_config')->where('is_active', true)->first()
            ?? DB::table('performance_evaluation_config')->orderByDesc('id')->first()
            ?? (object) ['muito_bom_min' => 33, 'bom_min' => 24, 'suficiente_min' => 15, 'muito_bom_streak_years' => 2, 'bom_streak_years' => 3];
    }

    public function classify(int $totalScore): string
    {
        $c = $this->getConfig();

        return match (true) {
            $totalScore >= $c->muito_bom_min  => 'muito_bom',
            $totalScore >= $c->bom_min        => 'bom',
            $totalScore >= $c->suficiente_min => 'suficiente',
            default                           => 'insuficiente',
        };
    }

    public function factorSetForEmployee(Employee $employee): string
    {
        $leadershipRoles = ['xefe_departamento', 'diretor', 'diretor_executivo', 'presidente', 'conselheiro', 'fiskal_unico'];

        return in_array($employee->role?->code, $leadershipRoles) ? 'direcao_chefia' : 'sem_cargo';
    }

    /**
     * @param  array<string,int>  $factorScores
     */
    public function createEvaluation(Employee $employee, array $data, array $factorScores, int $createdBy): PerformanceEvaluation
    {
        $totalScore = array_sum($factorScores);
        $classification = $this->classify($totalScore);

        $evaluation = DB::transaction(function () use ($employee, $data, $factorScores, $totalScore, $classification, $createdBy) {
            $evaluation = PerformanceEvaluation::create([
                'employee_id'           => $employee->id,
                'evaluator_id'          => $data['evaluator_id'] ?? $employee->manager_id,
                'type'                  => $data['type'],
                'year'                  => $data['year'],
                'period_start'          => $data['period_start'] ?? null,
                'period_end'            => $data['period_end'] ?? null,
                'extraordinaria_reason' => $data['extraordinaria_reason'] ?? null,
                'factor_set'            => $data['factor_set'],
                'total_score'           => $totalScore,
                'classification'        => $classification,
                'appreciation'          => $data['appreciation'] ?? null,
                'recommendations'       => $data['recommendations'] ?? null,
                'escalao_before'        => $employee->escalao,
                'escalao_after'         => $employee->escalao,
                'evaluated_at'          => $data['evaluated_at'] ?? now()->toDateString(),
                'created_by'            => $createdBy,
            ]);

            $this->saveScores($evaluation, $data['factor_set'], $factorScores);

            return $evaluation;
        });

        if ($data['type'] === 'ordinaria') {
            $this->checkAndApplyProgression($employee->fresh(), $evaluation);
        }

        return $evaluation->fresh(['scores']);
    }

    /**
     * Update SEGURU — se avaliasaun antigu ona "gatilhu" progresaun, REVERTE
     * uluk (hasai rejistu istória, restaura escalão antigu), depois rekalkula
     * ho dadus foun no verifika progresaun fila-fali (bele "gatilhu" fila-fali
     * ho valór foun, ka lae, tuir kondisaun atuál).
     */
    public function updateEvaluation(PerformanceEvaluation $evaluation, array $data, array $factorScores): PerformanceEvaluation
    {
        $employee = $evaluation->employee;

        if ($evaluation->triggered_progression) {
            $this->revertProgression($evaluation);
            $employee = $employee->fresh();
        }

        $totalScore = array_sum($factorScores);
        $classification = $this->classify($totalScore);

        DB::transaction(function () use ($evaluation, $data, $factorScores, $totalScore, $classification) {
            $evaluation->update([
                'type'                  => $data['type'],
                'year'                  => $data['year'],
                'period_start'          => $data['period_start'] ?? null,
                'period_end'            => $data['period_end'] ?? null,
                'extraordinaria_reason' => $data['extraordinaria_reason'] ?? null,
                'total_score'           => $totalScore,
                'classification'        => $classification,
                'appreciation'          => $data['appreciation'] ?? null,
                'recommendations'       => $data['recommendations'] ?? null,
                'evaluated_at'          => $data['evaluated_at'] ?? $evaluation->evaluated_at,
            ]);

            $evaluation->scores()->delete();
            $this->saveScores($evaluation, $evaluation->factor_set, $factorScores);
        });

        if ($evaluation->type === 'ordinaria') {
            $this->checkAndApplyProgression($employee->fresh(), $evaluation->fresh());
        }

        return $evaluation->fresh(['scores']);
    }

    /** Delete SEGURU — reverte progresaun uluk se aplikável, depois apaga */
    public function deleteEvaluation(PerformanceEvaluation $evaluation): void
    {
        if ($evaluation->triggered_progression) {
            $this->revertProgression($evaluation);
        }

        $evaluation->delete(); // scores apaga automátiku (ON DELETE CASCADE)
    }

    protected function saveScores(PerformanceEvaluation $evaluation, string $factorSet, array $factorScores): void
    {
        foreach ($factorScores as $code => $score) {
            $factor = \App\Models\PerformanceEvaluationFactor::where('factor_set', $factorSet)
                ->where('code', $code)->first();

            \App\Models\PerformanceEvaluationScore::create([
                'evaluation_id' => $evaluation->id,
                'factor_code'   => $code,
                'factor_name'   => $factor->name ?? $code,
                'score'         => $score,
            ]);
        }
    }

    protected function checkAndApplyProgression(Employee $employee, PerformanceEvaluation $evaluation): void
    {
        if ($employee->employment_type !== 'permanente') {
            return;
        }
        if (($employee->escalao ?? 1) >= 7) {
            return;
        }

        $config = $this->getConfig();

        $sequence = PerformanceEvaluation::where('employee_id', $employee->id)
            ->where('type', 'ordinaria')
            ->orderByDesc('year')
            ->limit(max($config->muito_bom_streak_years, $config->bom_streak_years))
            ->pluck('classification')
            ->all();

        $muitoBomStreak = 0;
        foreach ($sequence as $c) {
            if ($c === 'muito_bom') {
                $muitoBomStreak++;
            } else {
                break;
            }
        }

        $bomStreak = 0;
        foreach ($sequence as $c) {
            if ($c === 'bom') {
                $bomStreak++;
            } else {
                break;
            }
        }

        $shouldProgress = $muitoBomStreak >= $config->muito_bom_streak_years
            || $bomStreak >= $config->bom_streak_years;

        if (! $shouldProgress) {
            return;
        }

        $reason = $muitoBomStreak >= $config->muito_bom_streak_years
            ? "Progresaun automátiku — Muito Bom {$config->muito_bom_streak_years}× tinan tuir-malu (AD)"
            : "Progresaun automátiku — Bom {$config->bom_streak_years}× tinan tuir-malu (AD)";

        DB::transaction(function () use ($employee, $evaluation, $reason) {
            $oldEscalao = $employee->escalao ?? 1;
            $newEscalao = $oldEscalao + 1;

            DB::table('employee_grade_history')
                ->where('employee_id', $employee->id)
                ->whereNull('end_date')
                ->update(['end_date' => now()->toDateString()]);

            $historyId = DB::table('employee_grade_history')->insertGetId([
                'employee_id' => $employee->id,
                'grade_code'  => $employee->grade_code,
                'escalao'     => $newEscalao,
                'start_date'  => now()->toDateString(),
                'reason'      => $reason,
                'changed_by'  => $evaluation->evaluator_id ?? $evaluation->created_by,
                'created_at'  => now(),
            ]);

            $employee->update(['escalao' => $newEscalao]);

            $evaluation->update([
                'escalao_after'         => $newEscalao,
                'triggered_progression' => true,
                'grade_history_id'      => $historyId,
            ]);
        });
    }

    /** Reverte progresaun escalão ne'ebé avaliasaun ida-ne'e "gatilhu" — uzadu antes edit/delete */
    protected function revertProgression(PerformanceEvaluation $evaluation): void
    {
        if (! $evaluation->triggered_progression || ! $evaluation->grade_history_id) {
            return;
        }

        DB::transaction(function () use ($evaluation) {
            $historyEntry = DB::table('employee_grade_history')->find($evaluation->grade_history_id);

            if ($historyEntry) {
                DB::table('employee_grade_history')->where('id', $historyEntry->id)->delete();

                // Loke fila-fali rejistu ne'ebé ona taka (end_date = start_date husi rejistu ne'ebé hasai)
                DB::table('employee_grade_history')
                    ->where('employee_id', $evaluation->employee_id)
                    ->where('end_date', $historyEntry->start_date)
                    ->update(['end_date' => null]);
            }

            DB::table('employees')->where('id', $evaluation->employee_id)
                ->update(['escalao' => $evaluation->escalao_before]);

            $evaluation->update([
                'triggered_progression' => false,
                'grade_history_id'      => null,
                'escalao_after'         => $evaluation->escalao_before,
            ]);
        });
    }

    public function history(Employee $employee)
    {
        return PerformanceEvaluation::where('employee_id', $employee->id)
            ->with(['scores', 'evaluator'])
            ->orderByDesc('year')
            ->orderByDesc('created_at')
            ->get();
    }

    /* ================= CONFIG CRUD (versionadu) ================= */

    public function allConfigs()
    {
        return DB::table('performance_evaluation_config')->orderByDesc('is_active')->orderByDesc('id')->get();
    }

    public function createConfig(array $data, int $userId): int
    {
        if (! empty($data['is_active'])) {
            DB::table('performance_evaluation_config')->update(['is_active' => false]);
        }

        return DB::table('performance_evaluation_config')->insertGetId([
            ...$data,
            'updated_by' => $userId,
            'updated_at' => now(),
            'created_at' => now(),
        ]);
    }

    public function updateConfig(int $id, array $data, int $userId): void
    {
        if (! empty($data['is_active'])) {
            DB::table('performance_evaluation_config')->where('id', '!=', $id)->update(['is_active' => false]);
        }

        DB::table('performance_evaluation_config')->where('id', $id)->update([
            ...$data,
            'updated_by' => $userId,
            'updated_at' => now(),
        ]);
    }

    public function deleteConfig(int $id): void
    {
        $config = DB::table('performance_evaluation_config')->find($id);
        abort_if($config && $config->is_active, 422, 'La bele hasai konfigurasaun ATIVU — favor ativa konfigurasaun seluk uluk.');

        DB::table('performance_evaluation_config')->where('id', $id)->delete();
    }

    public function setActiveConfig(int $id): void
    {
        DB::transaction(function () use ($id) {
            DB::table('performance_evaluation_config')->update(['is_active' => false]);
            DB::table('performance_evaluation_config')->where('id', $id)->update(['is_active' => true]);
        });
    }
}

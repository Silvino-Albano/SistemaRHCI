<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerformanceEvaluation extends Model
{
    protected $table = 'performance_evaluations';

    protected $fillable = [
        'employee_id', 'evaluator_id', 'type', 'year', 'period_start', 'period_end',
        'extraordinaria_reason', 'factor_set', 'total_score', 'classification',
        'appreciation', 'recommendations', 'escalao_before', 'escalao_after',
        'triggered_progression', 'grade_history_id', 'evaluated_at', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'period_start'          => 'date',
            'period_end'            => 'date',
            'evaluated_at'          => 'date',
            'triggered_progression' => 'boolean',
        ];
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function evaluator()
    {
        return $this->belongsTo(Employee::class, 'evaluator_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(Employee::class, 'created_by');
    }

    public function scores()
    {
        return $this->hasMany(PerformanceEvaluationScore::class, 'evaluation_id');
    }

    public function typeLabel(): string
    {
        return $this->type === 'ordinaria' ? 'Ordinária' : 'Extraordinária';
    }

    public function classificationLabel(): string
    {
        return match ($this->classification) {
            'muito_bom'    => 'Muito Bom',
            'bom'          => 'Bom',
            'suficiente'   => 'Suficiente',
            'insuficiente' => 'Insuficiente',
            default        => '—',
        };
    }

    public function classificationColor(): string
    {
        return match ($this->classification) {
            'muito_bom'    => 'success',
            'bom'          => 'primary',
            'suficiente'   => 'warning',
            'insuficiente' => 'danger',
            default        => 'secondary',
        };
    }
}

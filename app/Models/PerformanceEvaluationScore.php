<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerformanceEvaluationScore extends Model
{
    protected $table = 'performance_evaluation_scores';
    public $timestamps = false;

    protected $fillable = ['evaluation_id', 'factor_code', 'factor_name', 'score'];

    public function evaluation()
    {
        return $this->belongsTo(PerformanceEvaluation::class, 'evaluation_id');
    }
}

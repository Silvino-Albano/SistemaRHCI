<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerformanceEvaluationFactor extends Model
{
    protected $table = 'performance_evaluation_factors';
    public $timestamps = false;

    protected $fillable = ['factor_set', 'code', 'name', 'description', 'sort_order'];

    public static function forSet(string $factorSet)
    {
        return static::where('factor_set', $factorSet)->orderBy('sort_order')->get();
    }
}

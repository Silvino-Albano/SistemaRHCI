<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeGradeHistory extends Model
{
    protected $table = 'employee_grade_history';
    public $timestamps = false;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = ['employee_id', 'grade_code', 'escalao', 'start_date', 'end_date', 'reason', 'changed_by'];

    protected function casts(): array
    {
        return ['start_date' => 'date', 'end_date' => 'date'];
    }

    public function employee() { return $this->belongsTo(Employee::class, 'employee_id'); }
    public function grade() { return $this->belongsTo(CivilServiceGrade::class, 'grade_code', 'code'); }
    public function changedBy() { return $this->belongsTo(Employee::class, 'changed_by'); }
}

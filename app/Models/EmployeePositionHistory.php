<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeePositionHistory extends Model
{
    protected $table = 'employee_position_history';
    public $timestamps = false;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'employee_id', 'position_title', 'role_id', 'department_id',
        'direcao_id', 'start_date', 'end_date', 'reason', 'changed_by',
    ];

    protected function casts(): array
    {
        return ['start_date' => 'date', 'end_date' => 'date'];
    }

    public function employee() { return $this->belongsTo(Employee::class, 'employee_id'); }
    public function role() { return $this->belongsTo(Role::class, 'role_id'); }
    public function department() { return $this->belongsTo(Departamento::class, 'department_id'); }
    public function direcao() { return $this->belongsTo(Direcao::class, 'direcao_id'); }
    public function changedBy() { return $this->belongsTo(Employee::class, 'changed_by'); }
}

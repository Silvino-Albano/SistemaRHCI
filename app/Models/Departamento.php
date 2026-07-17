<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Departamento extends Model
{
    protected $table = 'departamentos';
    public $timestamps = false; // mesak iha created_at

    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = ['direcao_id', 'code', 'name', 'head_employee_id'];

    public function direcao()
    {
        return $this->belongsTo(Direcao::class, 'direcao_id');
    }

    public function head()
    {
        return $this->belongsTo(Employee::class, 'head_employee_id');
    }

    public function employees()
    {
        return $this->hasMany(Employee::class, 'department_id');
    }
}

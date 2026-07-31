<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Direcao extends Model
{
    protected $table = 'direcoes';
    public $timestamps = false; // mesak iha created_at

    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = ['code', 'name', 'head_employee_id'];

    public function head()
    {
        return $this->belongsTo(Employee::class, 'head_employee_id');
    }

    public function departamentos()
    {
        return $this->hasMany(Departamento::class, 'direcao_id');
    }

    public function employees()
    {
        return $this->hasMany(Employee::class, 'direcao_id');
    }
}

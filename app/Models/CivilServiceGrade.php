<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CivilServiceGrade extends Model
{
    protected $table = 'civil_service_grades';
    protected $primaryKey = 'code';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['code', 'category', 'sort_order', 'description'];
}

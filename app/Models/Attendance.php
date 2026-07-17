<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $table = 'attendances'; // Naran tabela iha database

    protected $fillable = [
        'employee_id',
        'date',
        'status',
        'check_in', // se kria duni koluna nee
    ];
}
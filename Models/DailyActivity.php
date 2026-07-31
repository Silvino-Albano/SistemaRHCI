<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyActivity extends Model
{
    protected $table = 'daily_activities';

    protected $fillable = [
        'employee_id', 'activity_date', 'title', 'description',
        'start_time', 'end_time', 'status',
    ];

    protected function casts(): array
    {
        return ['activity_date' => 'date'];
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}

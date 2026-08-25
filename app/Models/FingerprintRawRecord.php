<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FingerprintRawRecord extends Model
{
    protected $table = 'fingerprint_raw_records';
    public $timestamps = false;

    protected $fillable = [
        'batch_id', 'emp_no', 'employee_id', 'record_date', 'timetable',
        'scheduled_on_duty', 'scheduled_off_duty', 'clock_in', 'clock_out',
        'is_absent', 'raw_department',
    ];

    protected function casts(): array
    {
        return [
            'record_date' => 'date',
            'is_absent'   => 'boolean',
        ];
    }

    public function batch()
    {
        return $this->belongsTo(FingerprintImportBatch::class, 'batch_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}

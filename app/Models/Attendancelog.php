<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceLog extends Model
{
    protected $table = 'attendance_logs';
    public $timestamps = false;

    const CREATED_AT = null;
    const UPDATED_AT = null;

    protected $fillable = [
        'employee_id', 'id_card_id', 'device_id', 'scan_type', 'scanned_at',
        'session_label', 'is_late', 'is_early_leave', 'is_overtime',
        'source', 'raw_record_id',
    ];

    protected function casts(): array
    {
        return [
            'scanned_at'     => 'datetime',
            'is_late'        => 'boolean',
            'is_early_leave' => 'boolean',
            'is_overtime'    => 'boolean',
        ];
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function device()
    {
        return $this->belongsTo(ScanDevice::class, 'device_id');
    }

    public function rawRecord()
    {
        return $this->belongsTo(FingerprintRawRecord::class, 'raw_record_id');
    }

    public function sessionLabelText(): string
    {
        return app(\App\Services\AttendanceClassifierService::class)->sessionLabelText($this->session_label);
    }

    public function sourceLabel(): string
    {
        return match ($this->source) {
            'fingerprint_import' => 'Import Fingerprint',
            'manual'             => 'Manuál (Web)',
            default              => 'Kiosk QR',
        };
    }
}

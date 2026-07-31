<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScanDevice extends Model
{
    protected $table = 'scan_devices';
    public $timestamps = false;

    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = ['device_code', 'location', 'api_key', 'is_active', 'device_type', 'ip_address'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function attendanceLogs()
    {
        return $this->hasMany(AttendanceLog::class, 'device_id');
    }
}

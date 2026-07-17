<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $table = 'employees';

    public $timestamps = true; // employees iha created_at/updated_at

    protected $fillable = [
        'employee_code',
        'full_name',
        'email',
        'phone',
        'birth_date',
        'gender',
        'address',
        'position',
        'role_id',
        'department_id',
        'direcao_id',
        'manager_id',
        'monthly_salary',
        'hired_at',
        'status',
        'photo_url',
    ];

    protected function casts(): array
    {
        return [
            'birth_date'     => 'date',
            'hired_at'       => 'date',
            'monthly_salary' => 'decimal:2',
        ];
    }

    /* ================= Relasaun ================= */

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function department()
    {
        return $this->belongsTo(Departamento::class, 'department_id');
    }

    public function direcao()
    {
        return $this->belongsTo(Direcao::class, 'direcao_id');
    }

    public function manager()
    {
        return $this->belongsTo(Employee::class, 'manager_id');
    }

    public function subordinates()
    {
        return $this->hasMany(Employee::class, 'manager_id');
    }

    public function user()
    {
        return $this->hasOne(User::class, 'employee_id');
    }

    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class, 'employee_id');
    }

    public function dailyActivities()
    {
        return $this->hasMany(DailyActivity::class, 'employee_id');
    }

    public function attendanceLogs()
    {
        return $this->hasMany(AttendanceLog::class, 'employee_id');
    }

    public function idCards()
    {
        return $this->hasMany(IdCard::class, 'employee_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'recipient_id');
    }
}

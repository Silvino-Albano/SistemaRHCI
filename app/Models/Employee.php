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
        'signature_path',
        'grade_category',
        'grade_level',
        'grade_code',
        'escalao',
        'employment_type',
        'nu_bi',
        'nu_eleitoral',
        'passport_number',
        'sigapnet_number',
        'fingerprint_id',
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

    /**
     * Departamentu ne'ebé funsionáriu ida-ne'e xefia (uza "head_employee_id"
     * nu'udar fonte primárriu — la'ós mesak "department_id" própriu, tanba
     * balu Xefe Departamentu nia rejistu rasik la seta department_id loos).
     */
    public function headedDepartmentId(): ?int
    {
        return \App\Models\Departamento::where('head_employee_id', $this->id)->value('id') ?? $this->department_id;
    }

    /** Diresaun ne'ebé funsionáriu ida-ne'e xefia (mesmu lójika hanesan leten) */
    public function headedDirecaoId(): ?int
    {
        return \App\Models\Direcao::where('head_employee_id', $this->id)->value('id') ?? $this->direcao_id;
    }

    public function educations()
    {
        return $this->hasMany(EmployeeEducation::class, 'employee_id')->orderByDesc('graduation_year');
    }

    /* =========================================================
     * GRAU/ESCALÃO — tuir Estatutu Funsaun Públika
     * ========================================================= */

    public function currentGrade()
    {
        return $this->belongsTo(CivilServiceGrade::class, 'grade_code', 'code');
    }

    public function gradeHistory()
    {
        return $this->hasMany(EmployeeGradeHistory::class, 'employee_id')->orderByDesc('start_date');
    }

    /** So "permanente" mak bele muda ESCALÃO (contratado/casual/agente = escalão 1 sempre) */
    public function canProgressEscalao(): bool
    {
        return $this->employment_type === 'permanente';
    }

    public function employmentTypeLabel(): string
    {
        return match ($this->employment_type) {
            'contratado'            => 'Kontratadu',
            'casual'                 => 'Kazuál',
            'agente_admin_publica'  => 'Ajente Administrasaun Públika',
            default                  => 'Permanente',
        };
    }

    /**
     * Muda Grau/Escalão — feka rejistu istória atuál (end_date = ohin)
     * no kria rejistu foun, depois update kolona denormalizadu.
     */
    public function changeGrade(string $gradeCode, int $escalao, ?string $reason, ?int $changedBy): void
    {
        \Illuminate\Support\Facades\DB::transaction(function () use ($gradeCode, $escalao, $reason, $changedBy) {
            $this->gradeHistory()->whereNull('end_date')->update(['end_date' => today()]);

            EmployeeGradeHistory::create([
                'employee_id' => $this->id,
                'grade_code'  => $gradeCode,
                'escalao'     => $escalao,
                'start_date'  => today(),
                'reason'      => $reason,
                'changed_by'  => $changedBy,
            ]);

            $this->update(['grade_code' => $gradeCode, 'escalao' => $escalao]);
        });
    }

    /* =========================================================
     * POZISAUN — istória xefe/diretor/kargu
     * ========================================================= */

    public function positionHistory()
    {
        return $this->hasMany(EmployeePositionHistory::class, 'employee_id')->orderByDesc('start_date');
    }

    public function changePosition(string $positionTitle, ?int $roleId, ?int $departmentId, ?int $direcaoId, ?string $reason, ?int $changedBy): void
    {
        \Illuminate\Support\Facades\DB::transaction(function () use ($positionTitle, $roleId, $departmentId, $direcaoId, $reason, $changedBy) {
            $this->positionHistory()->whereNull('end_date')->update(['end_date' => today()]);

            EmployeePositionHistory::create([
                'employee_id'   => $this->id,
                'position_title'=> $positionTitle,
                'role_id'       => $roleId,
                'department_id' => $departmentId,
                'direcao_id'    => $direcaoId,
                'start_date'    => today(),
                'reason'        => $reason,
                'changed_by'    => $changedBy,
            ]);

            $this->update([
                'position'      => $positionTitle,
                'role_id'       => $roleId ?? $this->role_id,
                'department_id' => $departmentId,
                'direcao_id'    => $direcaoId,
            ]);
        });
    }

    /* =========================================================
     * FOTO + ASINATURA — rai/haree binário (bytea) liu SQL
     * encode/decode, atu evita problema symlink Windows no
     * PDO pgsql resource/stream ba kolona bytea.
     * ========================================================= */

    public function hasPhoto(): bool
    {
        return \Illuminate\Support\Facades\DB::table('employee_photos')->where('employee_id', $this->id)->exists();
    }

    public function hasSignature(): bool
    {
        return \Illuminate\Support\Facades\DB::table('employee_signatures')->where('employee_id', $this->id)->exists();
    }

    /** Retorna "data:image/png;base64,...." prontu ba <img src="..."> */
    public function photoDataUri(): ?string
    {
        $row = \Illuminate\Support\Facades\DB::selectOne(
            "SELECT encode(photo_data, 'base64') AS data, mime_type FROM employee_photos WHERE employee_id = ?",
            [$this->id]
        );

        return $row ? "data:{$row->mime_type};base64,{$row->data}" : null;
    }

    public function signatureDataUri(): ?string
    {
        $row = \Illuminate\Support\Facades\DB::selectOne(
            "SELECT encode(signature_data, 'base64') AS data, mime_type FROM employee_signatures WHERE employee_id = ?",
            [$this->id]
        );

        return $row ? "data:{$row->mime_type};base64,{$row->data}" : null;
    }

    /** Rai/update foto — $base64 mak string base64 PUR (sein prefixu "data:image/...;base64,") */
    public function savePhotoBase64(string $base64, string $mimeType = 'image/png'): void
    {
        \Illuminate\Support\Facades\DB::statement(
            "INSERT INTO employee_photos (employee_id, photo_data, mime_type, updated_at)
             VALUES (?, decode(?, 'base64'), ?, now())
             ON CONFLICT (employee_id) DO UPDATE
             SET photo_data = EXCLUDED.photo_data, mime_type = EXCLUDED.mime_type, updated_at = now()",
            [$this->id, $base64, $mimeType]
        );
    }

    public function saveSignatureBase64(string $base64, string $mimeType = 'image/png'): void
    {
        \Illuminate\Support\Facades\DB::statement(
            "INSERT INTO employee_signatures (employee_id, signature_data, mime_type, updated_at)
             VALUES (?, decode(?, 'base64'), ?, now())
             ON CONFLICT (employee_id) DO UPDATE
             SET signature_data = EXCLUDED.signature_data, mime_type = EXCLUDED.mime_type, updated_at = now()",
            [$this->id, $base64, $mimeType]
        );
    }

    /* =========================================================
     * DOKUMENTU — BI, Eleitoral, Passaporte, Sertifikadu (PDF scan)
     * ========================================================= */

    public function documents()
    {
        return $this->hasMany(Documento::class, 'employee_id');
    }

    public function document(string $type): ?Documento
    {
        return $this->documents()->where('document_type', $type)->first();
    }

    public function hasDocument(string $type): bool
    {
        return $this->documents()->where('document_type', $type)->exists();
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'recipient_id');
    }

    /**
     * Aprovador ba pedidu lisensa funcionáriu ida-ne'e — mesak "manager"
     * diretu nia (manager_id), ne'ebé automátikamente resolve tuir
     * estrutura organizasaun:
     *   funcionario → xefe_departamento (ka diretor se laiha xefe)
     *   xefe_departamento → diretor
     *   diretor / fiskal_unico → prezidente
     */
    public function leaveApprover(): ?self
    {
        return $this->manager;
    }

    /**
     * Balansu lisensa ba tipu lisensa espesífiku, tinan atuál.
     * Uza view "v_leave_balance" (kalkula automátiku husi SQL).
     */
    public function leaveBalance(int $leaveTypeId): ?object
    {
        return \Illuminate\Support\Facades\DB::table('v_leave_balance')
            ->where('employee_id', $this->id)
            ->where('leave_type_id', $leaveTypeId)
            ->first();
    }

    /** Balansu lisensa ba TODU tipu lisensa (ba pájina perfil funcionáriu) */
    public function allLeaveBalances()
    {
        return \Illuminate\Support\Facades\DB::table('v_leave_balance')
            ->where('employee_id', $this->id)
            ->get();
    }
}

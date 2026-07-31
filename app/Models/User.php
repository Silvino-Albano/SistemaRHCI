<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Laravel\Fortify\TwoFactorAuthenticatable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

    protected $table = 'users';

    protected $fillable = [
        'employee_id',
        'username',
        'password_hash',
        'is_active',
    ];

    protected $hidden = [
        'password_hash',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    protected function casts(): array
    {
        return [
            'is_active'      => 'boolean',
            'password_hash'  => 'hashed',   // Laravel auto-hash bainhira ita seta atributu ida-ne'e
            'last_login_at'  => 'datetime',
        ];
    }

    /**
     * Laravel Auth/Fortify buka kolona ida-ne'e nu'udar "password".
     * Tanba tabela ita-nian uza naran "password_hash", ita tenke aponta
     * método ida-ne'e atu Auth::attempt() / Hash::check() funciona.
     */
    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    /**
     * IMPORTANTE: Laravel (SessionGuard/EloquentUserProvider) automátikamente
     * "rehash" password bainhira cost bcrypt la match ho config/hashing.php,
     * no nia uza kolona husi método ida-ne'e (la'ós getAuthPassword()) atu
     * hatene NARAN KOLONA saida atu update. Sein ida-ne'e, Laravel sei
     * tenta update kolona "password" (default) ne'ebé la existe iha ita-nian.
     */
    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    /* ================= Relasaun ================= */

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    /* ================= Accessor — atu view/blade la presiza muda ================= */

    public function getNameAttribute(): ?string
    {
        return $this->employee?->full_name;
    }

    public function getEmailAttribute(): ?string
    {
        return $this->employee?->email;
    }

    /* ================= Role helpers (delegasaun liu husi employee->role) ================= */

    public function roleCode(): ?string
    {
        return $this->employee?->role?->code;
    }

    public function hasRole(string ...$codes): bool
    {
        return in_array($this->roleCode(), $codes, true);
    }

    public function isFuncionario(): bool
    {
        return $this->hasRole('funcionario');
    }

    public function isXefeDepartamento(): bool
    {
        return $this->hasRole('xefe_departamento');
    }

    public function isDiretor(): bool
    {
        return $this->hasRole('diretor');
    }

    public function isDiretorExecutivo(): bool
    {
        return $this->hasRole('diretor_executivo');
    }

    public function isConselheiro(): bool
    {
        return $this->hasRole('conselheiro');
    }

    public function isPresidente(): bool
    {
        return $this->hasRole('presidente');
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function isFiskalUnico(): bool
    {
        return $this->hasRole('fiskal_unico');
    }

    public function isDiretorRH(): bool
    {
        return $this->hasRole('diretor_rh');
    }

    public function isFuncionarioExperiente(): bool
    {
        return $this->hasRole('funcionario_experiente');
    }

    /** DRH/Diretor Ezekutivu/admin iha "override" — bele aprova lisensa KUALKER funsionáriu, la'ós mesak subordinadu direta. */
    public function canApproveAnyLeave(): bool
    {
        return $this->hasRole('diretor_rh', 'diretor_executivo', 'admin');
    }

    /** Xefe departamentu, diretor, diretor ezekutivu, prezidente, konsellu, fiskal único, diretor RH no admin hotu konsidera "jestaun". */
    public function isManagement(): bool
    {
        return $this->hasRole('xefe_departamento', 'diretor', 'diretor_executivo', 'presidente', 'conselheiro', 'fiskal_unico', 'diretor_rh', 'admin');
    }

    /** So Prezidente/Konsellu/Fiskal Único/Diretor RH/Diretor Ezekutivu mak iha aksesu "topo" (relatóriu jerál). */
    public function isTopLevel(): bool
    {
        return $this->hasRole('presidente', 'conselheiro', 'fiskal_unico', 'diretor_rh', 'diretor_executivo');
    }

    public function roleLabel(): string
    {
        return match ($this->roleCode()) {
            'xefe_departamento' => 'Xefe Departamentu',
            'diretor'           => 'Diretór',
            'conselheiro'       => 'Konsellu',
            'presidente'        => 'Prezidente',
            'admin'             => 'Administradór',
            default             => 'Funsionáriu',
        };
    }

    /**
     * Verifika permissaun espesífiku (ezemplu: 'leave.approve') liu husi
     * tabela role_permissions. Naran "hasPermission" atu la konflitu ho
     * método "can()" Laravel nian rasik (Gate/Policy).
     */
    public function hasPermission(string $permissionCode): bool
    {
        if (! $this->employee) {
            return false;
        }

        return DB::table('role_permissions')
            ->join('permissions', 'permissions.id', '=', 'role_permissions.permission_id')
            ->where('role_permissions.role_id', $this->employee->role_id)
            ->where('permissions.code', $permissionCode)
            ->exists();
    }
}

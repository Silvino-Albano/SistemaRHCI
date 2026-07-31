<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DisciplinaryCase extends Model
{
    protected $table = 'disciplinary_cases';

    protected $fillable = [
        'case_number', 'employee_id', 'reported_by', 'infraction_type_id',
        'description', 'opened_date', 'status', 'instructor_id',
        'final_sanction', 'sanction_detail', 'decided_by', 'decided_at',
        'has_appeal', 'appeal_result',
    ];

    protected function casts(): array
    {
        return [
            'opened_date' => 'date',
            'decided_at'  => 'datetime',
            'has_appeal'  => 'boolean',
        ];
    }

    /* ================= Relasaun ================= */

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function reportedBy()
    {
        return $this->belongsTo(Employee::class, 'reported_by');
    }

    public function infractionType()
    {
        return $this->belongsTo(DisciplinaryInfractionType::class, 'infraction_type_id');
    }

    public function instructor()
    {
        return $this->belongsTo(Employee::class, 'instructor_id');
    }

    public function decidedBy()
    {
        return $this->belongsTo(Employee::class, 'decided_by');
    }

    public function actions()
    {
        return $this->hasMany(DisciplinaryCaseAction::class, 'case_id')->orderBy('action_date');
    }

    public function documents()
    {
        return $this->hasMany(DisciplinaryDocument::class, 'case_id');
    }

    /* ================= Helpers ================= */

    /** Jera numeru kazu ÚNIKU: "PD-{tinan}-{sequência 4 dijitu}" */
    public static function generateCaseNumber(): string
    {
        $year = now()->year;

        $count = static::whereYear('created_at', $year)->count() + 1;

        return sprintf('PD-%d-%04d', $year, $count);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'aberta'              => 'Aberta',
            'em_investigacao'     => 'Em Investigasaun',
            'defesa_apresentada'  => 'Defeza Apresentadu',
            'parecer_drh'         => 'Hein Parecer DRH',
            'decidida'            => 'Decidida',
            'recurso'             => 'Recursu',
            'arquivada'           => 'Arquivadu',
            default               => ucfirst((string) $this->status),
        };
    }

    public function sanctionLabel(): ?string
    {
        return match ($this->final_sanction) {
            'sem_sancao'           => 'Sein Sansaun',
            'advertencia_verbal'   => 'Advertênsia Verbál',
            'advertencia_escrita'  => 'Advertênsia Eskrita',
            'multa'                => 'Multa',
            'suspensao'            => 'Suspensaun',
            'demissao'             => 'Demissaun',
            default                => null,
        };
    }

    /** Kazu ne'ebé mos konsidera "aberta" (la'ós decidida/arquivada) */
    public function isOpen(): bool
    {
        return ! in_array($this->status, ['decidida', 'arquivada'], true);
    }
}

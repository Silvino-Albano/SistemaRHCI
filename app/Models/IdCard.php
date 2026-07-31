<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IdCard extends Model
{
    protected $table = 'id_cards';
    public $timestamps = false;

    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = ['employee_id', 'card_number', 'qr_code', 'issued_at', 'expires_at', 'status'];

    protected function casts(): array
    {
        return ['issued_at' => 'date', 'expires_at' => 'date'];
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function attendanceLogs()
    {
        return $this->hasMany(AttendanceLog::class, 'id_card_id');
    }

    /**
     * Garante id_cards rejistu ATIVU ba funsionáriu — kria se seidauk iha.
     * Método PARTILHADU (IdCardController + IdCardManagementController uza
     * ida-ne'e deit) — evita duplika lójika ne'ebé bele "eskapa" bug.
     *
     * card_number jera ÚNIKU kada dala (uza sequence + timestamp), la'ós
     * mesak "CIP-CARD-{kódigu}" fixu — se lae, bainhira "Jera QR Foun"
     * (regenerate) kria rejistu foun, card_number sei koliza ho rejistu
     * antigu (revogadu) ne'ebé uza mesmu kódigu funsionáriu.
     */
    public static function ensureForEmployee(Employee $employee): self
    {
        $card = static::where('employee_id', $employee->id)->where('status', 'ativu')->first();

        if ($card) {
            return $card;
        }

        $sequence = static::where('employee_id', $employee->id)->count() + 1;

        return static::create([
            'employee_id' => $employee->id,
            'card_number' => 'CIP-CARD-' . $employee->employee_code . '-' . str_pad($sequence, 2, '0', STR_PAD_LEFT),
            'qr_code'     => (string) \Illuminate\Support\Str::uuid(),
            'issued_at'   => today(),
            'expires_at'  => today()->addYears(3),
            'status'      => 'ativu',
        ]);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DisciplinaryInfractionType extends Model
{
    protected $table = 'disciplinary_infraction_types';
    public $timestamps = false;

    protected $fillable = ['code', 'name', 'severity', 'legal_reference', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function cases()
    {
        return $this->hasMany(DisciplinaryCase::class, 'infraction_type_id');
    }

    public function severityLabel(): string
    {
        return match ($this->severity) {
            'grave'       => 'Grave',
            'muito_grave' => 'Kat Boot (Muito Grave)',
            default       => 'Leve',
        };
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table = 'notifications';
    public $timestamps = false;

    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'recipient_id', 'type', 'title', 'message',
        'related_table', 'related_id', 'is_read',
    ];

    protected function casts(): array
    {
        return [
            'is_read'    => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    public function recipient()
    {
        return $this->belongsTo(Employee::class, 'recipient_id');
    }

    /**
     * URL destinu bainhira user click notifikasaun ida-ne'e — tuir
     * `related_table` (jenériku, la presiza muda kada dala modulu foun
     * aumenta notifikasaun, mesak adisiona case foun iha match() ida-ne'e).
     */
    public function linkUrl(): ?string
    {
        return match ($this->related_table) {
            'leave_requests'      => route('leaves.index'),
            'disciplinary_cases'  => $this->related_id ? route('disciplinary.show', $this->related_id) : route('disciplinary.index'),
            default                => null,
        };
    }

    /** Ikone Bootstrap Icons tuir tipu notifikasaun */
    public function iconClass(): string
    {
        return match ($this->type) {
            'lisensa_submete', 'lisensa_pendente_drh', 'lisensa_eskalada' => 'bi-hourglass-split text-warning',
            'lisensa_aprovadu'  => 'bi-check-circle-fill text-success',
            'lisensa_rejeitadu' => 'bi-x-circle-fill text-danger',
            'atividade_lembra'  => 'bi-clock-history text-info',
            default             => 'bi-info-circle-fill text-primary',
        };
    }
}

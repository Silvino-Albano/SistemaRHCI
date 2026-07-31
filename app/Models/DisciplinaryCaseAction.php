<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DisciplinaryCaseAction extends Model
{
    protected $table = 'disciplinary_case_actions';
    public $timestamps = false;

    protected $fillable = [
        'case_id', 'action_type', 'actor_id', 'action_date', 'comment',
    ];

    protected function casts(): array
    {
        return ['action_date' => 'datetime'];
    }

    public function case()
    {
        return $this->belongsTo(DisciplinaryCase::class, 'case_id');
    }

    public function actor()
    {
        return $this->belongsTo(Employee::class, 'actor_id');
    }

    public function actionLabel(): string
    {
        return match ($this->action_type) {
            'notificacao'  => 'Notifikasaun',
            'investigacao' => 'Investigasaun',
            'defesa'       => 'Defeza',
            'parecer'      => 'Parecer',
            'decisao'      => 'Desizaun',
            'recurso'      => 'Recursu',
            'arquivamento' => 'Arquivamentu',
            default        => ucfirst((string) $this->action_type),
        };
    }
}

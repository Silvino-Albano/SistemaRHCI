<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Documento extends Model
{
    protected $table = 'documentos';
    public $timestamps = false;

    const CREATED_AT = 'uploaded_at';
    const UPDATED_AT = null;

    protected $fillable = ['employee_id', 'document_type', 'file_name', 'mime_type', 'uploaded_by'];

    protected function casts(): array
    {
        return ['uploaded_at' => 'datetime'];
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function uploadedBy()
    {
        return $this->belongsTo(Employee::class, 'uploaded_by');
    }

    public static function typeLabel(string $type): string
    {
        return match ($type) {
            'bi'                      => 'Bilhete Identidade (BI)',
            'eleitoral'               => 'Kartaun Eleitorál',
            'passaporte'              => 'Pasaporte',
            'certificado_habilitacao' => 'Sertifikadu Habilitasaun Akadémika',
            default                   => ucfirst($type),
        };
    }
}

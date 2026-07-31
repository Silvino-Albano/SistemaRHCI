<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class DisciplinaryDocument extends Model
{
    protected $table = 'disciplinary_documents';
    public $timestamps = false;

    protected $fillable = [
        'case_id', 'document_type', 'file_name', 'mime_type', 'uploaded_by', 'uploaded_at',
    ];

    protected function casts(): array
    {
        return ['uploaded_at' => 'datetime'];
    }

    public function case()
    {
        return $this->belongsTo(DisciplinaryCase::class, 'case_id');
    }

    public function uploadedBy()
    {
        return $this->belongsTo(Employee::class, 'uploaded_by');
    }

    /**
     * Rai dokumentu (binário bytea) — mesmu padraun ho Documento/Employee
     * photo/signature: uza raw SQL decode/encode base64.
     */
    public static function storeFile(int $caseId, string $documentType, string $base64, string $fileName, string $mimeType, ?int $uploadedBy): void
    {
        DB::statement(
            "INSERT INTO disciplinary_documents (case_id, document_type, file_name, mime_type, file_data, uploaded_by, uploaded_at)
             VALUES (?, ?, ?, ?, decode(?, 'base64'), ?, now())",
            [$caseId, $documentType, $fileName, $mimeType, $base64, $uploadedBy]
        );
    }

    /** Retorna "data:mime;base64,...." prontu ba <a href="...target=_blank"> ka <img> */
    public function dataUri(): ?string
    {
        $row = DB::selectOne(
            "SELECT encode(file_data, 'base64') AS data, mime_type FROM disciplinary_documents WHERE id = ?",
            [$this->id]
        );

        return $row ? "data:{$row->mime_type};base64,{$row->data}" : null;
    }
}

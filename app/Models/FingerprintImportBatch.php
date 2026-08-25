<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FingerprintImportBatch extends Model
{
    protected $table = 'fingerprint_import_batches';
    public $timestamps = false;

    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'file_name', 'imported_by', 'total_rows', 'imported_count',
        'skipped_absent_count', 'skipped_duplicate_count', 'unmatched_emp_no_count',
    ];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public function importedBy()
    {
        return $this->belongsTo(Employee::class, 'imported_by');
    }

    public function rawRecords()
    {
        return $this->hasMany(FingerprintRawRecord::class, 'batch_id');
    }
}

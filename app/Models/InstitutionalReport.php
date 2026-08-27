<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstitutionalReport extends Model
{
    protected $table = 'institutional_reports';

    protected $fillable = [
        'direcao_id', 'submitted_by', 'report_type', 'year', 'month', 'quarter',
        'title', 'description', 'content',
        'file_name', 'file_mime', 'file_size', 'file_data',
        'status', 'reviewed_by', 'reviewed_at', 'review_comment', 'submitted_at',
        'original_file_name', 'original_file_mime', 'converted_to_pdf',
    ];

    protected $hidden = ['file_data'];

    protected function casts(): array
    {
        return [
            'submitted_at'     => 'datetime',
            'reviewed_at'      => 'datetime',
            'converted_to_pdf' => 'boolean',
        ];
    }

    public function direcao()
    {
        return $this->belongsTo(Direcao::class, 'direcao_id');
    }

    public function submittedBy()
    {
        return $this->belongsTo(Employee::class, 'submitted_by');
    }

    public function reviewedBy()
    {
        return $this->belongsTo(Employee::class, 'reviewed_by');
    }

    /** Content-based (testu copy-paste) ka file-based (upload)? */
    public function isContentBased(): bool
    {
        return ! empty($this->content);
    }

    public function typeLabel(): string
    {
        return match ($this->report_type) {
            'mensal'     => 'Mensál',
            'trimestral' => 'Trimestral',
            'anual'      => 'Anuál',
            default      => '—',
        };
    }

    public function periodLabel(): string
    {
        $months = [1=>'Janeiru',2=>'Fevereiru',3=>'Marsu',4=>'Abríl',5=>'Maiu',6=>'Junhu',
                   7=>'Jullu',8=>'Agustu',9=>'Setembru',10=>'Outubru',11=>'Novembru',12=>'Dezembru'];

        return match ($this->report_type) {
            'mensal'     => ($months[$this->month] ?? $this->month) . ' ' . $this->year,
            'trimestral' => 'Trimestre ' . $this->quarter . ' — ' . $this->year,
            'anual'      => (string) $this->year,
            default      => (string) $this->year,
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'aprovadu'  => 'Aprovadu',
            'rejeitadu' => 'Rejeitadu',
            default     => 'Hein Aprovasaun',
        };
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            'aprovadu'  => 'success',
            'rejeitadu' => 'danger',
            default     => 'warning',
        };
    }

    public function fileSizeLabel(): string
    {
        if (! $this->file_size) {
            return '—';
        }
        if ($this->file_size >= 1048576) {
            return round($this->file_size / 1048576, 1) . ' MB';
        }

        return round($this->file_size / 1024) . ' KB';
    }
}

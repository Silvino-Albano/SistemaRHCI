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
        return ['is_read' => 'boolean'];
    }

    public function recipient()
    {
        return $this->belongsTo(Employee::class, 'recipient_id');
    }
}

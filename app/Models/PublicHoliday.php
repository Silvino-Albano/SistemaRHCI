<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PublicHoliday extends Model
{
    protected $table = 'public_holidays';
    public $timestamps = false;

    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = ['holiday_date', 'name', 'is_recurring'];

    protected function casts(): array
    {
        return [
            'holiday_date' => 'date',
            'is_recurring' => 'boolean',
        ];
    }

    /**
     * Buka naran feriadu ba data espesífiku (null se la'ós feriadu).
     * Konsidera "recurring" (mês+loron deit) no "la recurring" (data exatu).
     */
    public static function nameForDate(Carbon $date): ?string
    {
        $holiday = static::query()
            ->where(function ($q) use ($date) {
                $q->where(function ($q2) use ($date) {
                    $q2->where('is_recurring', true)
                       ->whereRaw('EXTRACT(MONTH FROM holiday_date) = ?', [$date->month])
                       ->whereRaw('EXTRACT(DAY FROM holiday_date) = ?', [$date->day]);
                })->orWhere(function ($q2) use ($date) {
                    $q2->where('is_recurring', false)
                       ->whereDate('holiday_date', $date->toDateString());
                });
            })
            ->first();

        return $holiday?->name;
    }
}

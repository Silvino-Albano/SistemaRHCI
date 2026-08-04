<?php

return [
    // Horáriu ofisiál servisu (24h format) — Segunda-Sexta
    // Dader: 07:30-12:00 | Deskansa: 12:00-13:30 | Tarde: 13:30-17:30
    'morning_start' => env('ATTENDANCE_MORNING_START', '07:30'),
    'lunch_start'   => env('ATTENDANCE_LUNCH_START', '12:00'),
    'lunch_end'     => env('ATTENDANCE_LUNCH_END', '13:30'),
    'day_end'       => env('ATTENDANCE_DAY_END', '17:30'),

    // Minutu tolerânsia molok marka "atrasadu" (tama dader/tarde)
    'late_grace_minutes' => env('ATTENDANCE_LATE_GRACE_MINUTES', 10),

    // Minutu tolerânsia bainhira "sai" molok oras ofisiál (sai meiodia/loron).
    // 0 = kualker sai molok oras ofisiál konsidera "sai sedu".
    'early_leave_grace_minutes' => env('ATTENDANCE_EARLY_LEAVE_GRACE_MINUTES', 0),

    // Loron servisu ofisiál — Carbon dayOfWeekIso (1=Segunda...5=Sexta).
    // Sábadu(6)/Domingu(7) NÁLA iha lista ida-ne'e → AUTOMÁTIKAMENTE
    // konsidera "Oras Extra" (overtime), sein aplika deteksaun atrasu/sai sedu.
    'workdays' => [1, 2, 3, 4, 5],
];

<?php

return [
    // Horáriu ofisiál servisu (24h format)
    'morning_start' => env('ATTENDANCE_MORNING_START', '07:30'),
    'lunch_start'   => env('ATTENDANCE_LUNCH_START', '12:00'),
    'lunch_end'     => env('ATTENDANCE_LUNCH_END', '13:30'),
    'day_end'       => env('ATTENDANCE_DAY_END', '17:30'),

    // Minutu tolerânsia molok marka "atrasadu"
    'late_grace_minutes' => env('ATTENDANCE_LATE_GRACE_MINUTES', 10),
];

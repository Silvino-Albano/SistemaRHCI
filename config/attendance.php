<?php

return [
    // Horáriu ofisiál servisu (24h format) — Segunda-Sexta
    // Dader: 07:30-12:00 | Deskansa: 12:00-13:30 | Tarde: 13:30-17:30
    'morning_start' => env('ATTENDANCE_MORNING_START', '07:30'),
    'lunch_start'   => env('ATTENDANCE_LUNCH_START', '12:00'),
    'lunch_end'     => env('ATTENDANCE_LUNCH_END', '13:30'),
    'day_end'       => env('ATTENDANCE_DAY_END', '17:30'),

    // Minutu tolerânsia molok marka "atrasadu" (tama dader/tarde) — uzadu
    // husi módulu Prezensa kiosk/manuál (padrão jerál, 2-nível).
    'late_grace_minutes' => env('ATTENDANCE_LATE_GRACE_MINUTES', 10),
    'early_leave_grace_minutes' => env('ATTENDANCE_EARLY_LEAVE_GRACE_MINUTES', 0),

    'workdays' => [1, 2, 3, 4, 5],

    // ============================================================
    // REGRA DRH — Relatóriu Mensál Oras Servisu (3-NÍVEL, konfirmadu
    // husi DRH, la'ós regra jerál 2-nível iha leten). Uzadu MESAK husi
    // MonthlyHoursReportService (relatóriu automátiku "hanesan Excel").
    // ============================================================
    'monthly_hours' => [
        // 1) 07:30-08:30 = TOLERÂNSIA (la konsidera atrasu)
        'tolerance_end' => env('MONTHLY_HOURS_TOLERANCE_END', '08:30'),
        // 2) 08:30-10:00 = ATRASADU (maibe kontinua prezente)
        // 3) liu 10:00 = "OTL" → status FALTA (loron tomak konsidera falta)
        'otl_threshold' => env('MONTHLY_HOURS_OTL_THRESHOLD', '10:00'),
        // Target oras: 8/loron, 40/semana, 160/fulan (nota: "160" DRH nian
        // mak média/target padrão — sistema kalkula loloos tuir kuantu
        // loron servisu REAL iha fulan ne'e, la'ós hardcode 160 sempre).
        'hours_per_day' => 8,
    ],
];

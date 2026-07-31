<?php

return [
    // Loron servisu — Carbon::dayOfWeek() 1=Segunda ... 5=Sexta
    'workdays' => [1, 2, 3, 4, 5],

    // Janela oras atu bele rejistra atividade (24h format) — 08:00 to'o 16:00
    'start_time' => env('ACTIVITY_START_TIME', '08:00'),
    'end_time'   => env('ACTIVITY_END_TIME', '16:00'),

    // Bele edita/hasai atividade to'o X minutu hafoin rejista (0 = la limita)
    'edit_grace_minutes' => env('ACTIVITY_EDIT_GRACE_MINUTES', 60),
];

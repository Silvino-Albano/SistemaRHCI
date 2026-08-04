# Hadi'a Kompletu Módulu Prezensa — Horáriu Ofisiál + Oras Extra

## Regra négósiu implementadu (tuir espesifikasaun ita nian)

- **Segunda–Sexta**: Dader 07:30–12:00, deskansa, Tarde 13:30–17:30.
- **Sábadu–Domingu**: kualker prezensa konsidera **Oras Extra** automátiku
  (sein deteksaun atrasu/sai sedu — tanba laiha "horáriu ofisiál" weekend).

## Problema ne'ebé korrije

1. **`attendance/index.blade.php` antes "adivinha" sesaun** uza hour krude
   (`$hour < 10` etc) — la fiável (se funsionáriu scan iha oras "estranhu",
   label sala). Agora `session_label` **kalkuladu loloos bainhira scan
   mosu** no **rai iha database** — la presiza "adivinha" fila-fali kada
   dala hatudu.
2. **Deteksaun atrasu antes la persiste** — mesak aparese iha JSON response
   kiosk nia, hafoin ne'e "lakon". Agora `is_late` rai permanente, entaun
   bele jera relatóriu istóriku.
3. **`checkIn()`/`checkOut()` manuál (web) antes hardcode** `scan_type`,
   la iha deteksaun atrasu/sai sedu/oras extra ida — la konsistente ho
   kiosk QR. Agora rua-rua kanal (kiosk + manuál web) uza **lójika
   sentralizadu hanesan** (`AttendanceClassifierService`).
4. **Kampu `lunch_start`/`lunch_end`/`day_end` iha `config/attendance.php`
   antes "mortu"** (defini, nunka uzadu) — agora hotu-hotu 4 kampu horáriu
   uzadu loloos.
5. **Laiha relatóriu mensál/export** (kompara ho `DailyActivity` ne'ebé ona
   iha) — agora iha `attendance.monthly` + export Excel/PDF, mirror
   padrão `DailyActivity`.

## Arkitetura foun

**`AttendanceClassifierService`** — fatin ÚNIKU determina:
- `session_label` (tama_dader/sai_meiodia/tama_tarde/sai_loron, ka
  tama_extra/sai_extra ba weekend)
- `is_late` (tama liu husi horáriu + tolerânsia `late_grace_minutes`)
- `is_early_leave` (sai molok horáriu - tolerânsia `early_leave_grace_minutes`)
- `is_overtime` (Sábadu/Domingu = automátiku `true`)

Uzadu husi **`AttendanceScanController`** (kiosk QR) NO **`AttendanceController`**
(check-in/check-out manuál web) — konsisténsia total, la importa kanal kaptura.

## Pasu instalasaun

### 1) Database (kola iha pgAdmin uluk)
```
database/attendance_late_overtime_patch.sql
```
Hatama 4 kolona foun ba `attendance_logs` (`session_label`, `is_late`,
`is_early_leave`, `is_overtime`). Rejistu antigu sei hetan default (`false`/`NULL`)
— la afeta dadus istóriku, mesak sei hatudu "—" iha relatóriu.

### 2) Rota
Kola `routes/attendance-monthly-snippet.php` hafoin liña `attendance.check-out`
existente iha `routes/web.php`.

### 3) Kopia file (substitui direta hotu-hotu)
| Husi zip | Ba fatin |
|---|---|
| `config/attendance.php` | Substitui |
| `app/Services/AttendanceClassifierService.php` | Foun — kopia |
| `app/Models/AttendanceLog.php` | Substitui |
| `app/Http/Controllers/AttendanceScanController.php` | Substitui |
| `app/Http/Controllers/AttendanceController.php` | Substitui |
| `app/Exports/AttendanceMonthlyExport.php` | Foun — kopia |
| `resources/views/pdf/attendance-monthly.blade.php` | Foun — kopia |
| `resources/views/attendance/monthly.blade.php` | Foun — kopia |
| `resources/views/attendance/index.blade.php` | Substitui |
| `resources/views/attendance/scan-station.blade.php` | Substitui (aumenta badge "Sai Sedu"/"Oras Extra") |

### 4) Limpa cache config
```bash
php artisan config:clear
```

## Testa

1. **Simula tama atrasadu**: se ohin loron servisu no oras liu 07:40 (07:30+10min
   tolerânsia), tenta scan/check-in dahuluk ohin → sei hatudu badge "Atrasadu".
2. **Simula sai sedu**: check-out molok 17:30 (loron servisu, scan pozisaun 4)
   → badge "Sai Sedu".
3. **Simula oras extra**: tenta scan/check-in iha Sábadu/Domingu → sei hatudu
   badge "Oras Extra" (sein "atrasadu", tanba weekend laiha horáriu ofisiál).
4. **Relatóriu mensál**: bá `/attendance/monthly` → haree kalendáriu kompletu
   fulan ida, ho loron falta (mermelhu), feriadu (kinza), oras servisu total,
   oras extra total, no export Excel/PDF.
5. **Konsisténsia kiosk vs manuál**: konfirma check-in husi web no scan husi
   kiosk QR hotu-hotu rezulta `session_label`/`is_late` konsistente (mesmu
   lójika, `AttendanceClassifierService`).

## Ajusta horáriu (se muda futuru)
Kualker mudansa horáriu ofisiál (ez: `.env`):
```env
ATTENDANCE_MORNING_START=07:30
ATTENDANCE_LUNCH_START=12:00
ATTENDANCE_LUNCH_END=13:30
ATTENDANCE_DAY_END=17:30
ATTENDANCE_LATE_GRACE_MINUTES=10
ATTENDANCE_EARLY_LEAVE_GRACE_MINUTES=0
```
La presiza toka kódigu — mesak `.env` + `php artisan config:clear`.

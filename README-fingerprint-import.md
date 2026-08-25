# Import Prezensa Fingerprint (Excel) — Análize + Implementasaun

## ✅ Konfirmadu husi Conselho (atualizasaun)

Ita konfirma **hotu-hotu Diresaun (inklui DRH) uza horáriu hanesan** (07:30-12:00 /
13:30-17:30). Ida-ne'e signifika horáriu `On duty`/`Off duty` iha file (08:30-12:00
/ 14:00-18:00) **sala/la sinkronizadu** ho horáriu ofisiál real — posivelmente
konfigurasaun antigu/la atualiza iha software fingerprint.

**Kódigu ona ajusta**: `FingerprintImportService` agora **IGNORA** kolona `On duty`/
`Off duty` husi file, uza **horáriu ofisiál fixu `config/attendance.php`** deit
(07:30/12:00/13:30/17:30) atu kalkula atrasu/sai sedu — tuir `Timetable`
(Dader/Tarde) husi kada liña. Ida-ne'e garante konsisténsia total ho módulu
Prezensa seluk iha sistema (kiosk QR, check-in manuál).

## Análize file `draf__finger_print.xls`

**Formatu**: standard software fingerprint **ZKTeco/ZKTime** (kolona `Emp No.`,
`AC-No.`, `Must C/In`, `Must C/Out`, `NDays_OT`, `WeekEnd_OT` mak "assinatura"
software ida-ne'e). Estrutura: **1 liña = 1 funsionáriu + 1 loron + 1 turnu**
(Dader/Tarde separadu) — loron ida normalmente iha 2 liña.

**Konteúdu file ne'ebé ita fó**: 248 liña, 4 funsionáriu (Nelson Philomeno, Aniceto
dos Santos, Rosalina P. da Rocha, Adelina A. Gusmao), períodu Janeiru 2026,
departamentu DRH.

⚠️ **2 Deskoberta importante**:
1. File ida-ne'e **100% `Absent=True`**, `Clock In`/`Clock Out` VAZIU tomak — la iha
   dadus prezensa real (konfirma husi naran file "draf" = teste/template).
2. **Horáriu `On duty`/`Off duty` iha file (08:30-12:00 / 14:00-18:00) DIFERENTE**
   husi horáriu ofisiál ne'ebé ita fó uluk (07:30-12:00 / 13:30-17:30). **Favor
   konfirma**: DRH loloos iha horáriu diferente, ka sala konfigurasaun iha
   máquina fingerprint?

## Solusaun ne'ebé implementa

### `FingerprintImportService`
- Parse file `.xls`/`.xlsx` (uza PhpSpreadsheet, ona parte husi Laravel Excel).
- Mapeia `Emp No.` → `employees.fingerprint_id` (kampu **ona iha** sistema,
  ona uzadu iha `FingerprintSyncController`).
- **Uza `On duty`/`Off duty` HUSI FILE RASIK** (la'ós horáriu fixu sistema) atu
  kalkula atrasu/sai sedu — respeita konfigurasaun real ba grupu/departamentu
  ne'ebé software fingerprint uza (importante tanba deskoberta #2 iha leten).
- Liña `Absent=True` sein Clock In/Out → **la kria rejistu** (sistema deteta
  "falta" automátiku husi kalendáriu servisu/relatóriu mensál ne'ebé ona iha).
- **Proteje duplikadu** — verifika `employee_id`+`scanned_at` exatu antes kria,
  entaun import dala barak seguru (la kria rejistu dobra).
- `session_label` determina diretu husi kolona `Timetable` (Morning/Afternoon)
  — liu fiável duke "adivinha" parity/ordem scan.

### `Admin\FingerprintImportController` + pájina `/admin/fingerprint-import`
Upload form + rezultadu import (total liña, importadu, falta, duplikadu-skip,
**lista "Emp No." la hetan mapeamentu** — atu admin bele hatama `fingerprint_id`
loos iha perfil funsionáriu).

## Pasu instalasaun

### 1) Rota
Hatama `use App\Http\Controllers\Admin\FingerprintImportController;` iha leten
`routes/web.php`, kola konteúdu `routes/fingerprint-import-snippet.php`.

### 2) Kopia file
| Husi zip | Ba fatin |
|---|---|
| `app/Services/FingerprintImportService.php` | Foun — kopia |
| `app/Http/Controllers/Admin/FingerprintImportController.php` | Foun — kopia |
| `resources/views/admin/fingerprint-import/index.blade.php` | Foun — kopia |
| `resources/views/partials/sidebar.blade.php` | Substitui (adisiona 1 link menu iha Administrasaun) |

### 3) Konfigura `fingerprint_id` kada funsionáriu
Antes import, favor konfirma perfil funsionáriu (Nelson, Aniceto, Rosalina,
Adelina, no seluk) iha kampu **Fingerprint ID** hatama ho valór hanesan
"Emp No." iha file (3, 19, 20, 21, etc).

## Testa
1. Bá `/admin/fingerprint-import` (mesak Admin bele aksesu).
2. Upload file `.xls` teste — konfirma rezultadu hatudu "Total Liña: 248",
   "Falta (Absent): 248", "Importadu: 0" (tanba file ida-ne'e la iha dadus real).
3. Bainhira ita hetan file REAL (ho Clock In/Out popularizadu), tenta import →
   konfirma `attendance_logs` foun kria, hatudu iha `/attendance` no
   `/reports` (relatóriu ezekutivu).
4. Tenta import file HANESAN 2 dala → konfirma "Duplikadu (skip)" sobe, la
   kria rejistu dobra.

## Pergunta ba ita (seidauk responde)
1. Ita hakarak import ida-ne'e sai **rotina mensál manuál** (upload Excel kada
   fulan), ka ita prefere automátiku liu husi `fingerprint_sync.py` (ponte
   live ne'ebé ona iha) — se ida-ne'e, favor avisa, hau bele explika
   diferensa/vantajen kada abordajen.

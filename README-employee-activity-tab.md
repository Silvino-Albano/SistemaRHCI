# Tab "Atividade Diária" iha Perfil Funsionáriu + Naran Clickable

## Ideia (tuir imajem ita fó)

Antes, lista "Atividade Diária" hatudu dadus hotu-hotu funsionáriu **misturadu
iha tabela ida** (la organizadu tuir ema ida-idak) — Diretor difísil kontrola
atividade funsionáriu espesífiku nia. Agora:

1. **Naran funsionáriu iha lista sai *clickable*** → click diretu ba perfil
   funsionáriu ne'e, **tab "Atividade Diária" automátiku ativu**.
2. **Tab foun** iha perfil funsionáriu (`employees/show`) — hatudu
   kalendáriu atividade **fulan ida** ba funsionáriu ne'e deit (organizadu,
   la misturadu ho funsionáriu seluk), ho seletor fulan + link ba
   "Relatóriu Kompletu" (pájina export Excel/PDF ne'ebé ona iha).

## Saida mak muda

1. **`app/Services/ActivityCalendarService.php`** (FOUN) — lójika "kalendáriu
   servisu" (loron Seg-Sex + marka loron LAIHA rejistu) ekstrai husi
   `DailyActivityController` ba fatin **sentralizadu** — uzadu husi rua-rua
   `DailyActivityController` (relatóriu mensál standalone, ona iha) NO
   `EmployeeController` (tab foun, iha profil) — evita duplika lójika.
2. **`app/Http/Controllers/DailyActivityController.php`** — refatora `monthly()`/
   `exportPdf()` atu uza `ActivityCalendarService` (la muda komportamentu,
   mesak organizasaun kódigu).
3. **`app/Http/Controllers/EmployeeController.php`** — `tabContent()` agora
   suporta tab `atividade-diaria` (permisaun ona kontroladu husi checagem
   ne'ebé ona iha — funcionário mesak an-rasik, xefe/diretor mesak ekipa
   sira-nian, hanesan tab seluk).
4. **`resources/views/employees/tabs/atividade-diaria.blade.php`** (FOUN) —
   konteúdu tab: kalendáriu fulan ida, stat mini (Loron Servisu/Rejistadu/Falta),
   seletor fulan (troka sein reload pájina inteiru).
5. **`resources/views/employees/show.blade.php`** — hatama tab nav "Atividade
   Diária" + rejista iha lista `ALLOWED_TABS`.
6. **`resources/views/activities/index.blade.php`** — naran funsionáriu iha
   kolona "Funsionáriu" agora link ba `employees.show?tab=atividade-diaria`.

## Pasu instalasaun

Substitui hotu-hotu file iha zip diretamente:

| Husi zip | Ba fatin |
|---|---|
| `app/Services/ActivityCalendarService.php` | Foun — kopia |
| `app/Http/Controllers/DailyActivityController.php` | Substitui |
| `app/Http/Controllers/EmployeeController.php` | Substitui |
| `resources/views/activities/index.blade.php` | Substitui |
| `resources/views/employees/show.blade.php` | Substitui |
| `resources/views/employees/tabs/atividade-diaria.blade.php` | Foun — kopia |

⚠️ `EmployeeController.php` no `show.blade.php` mak file **kompletu** — se
ita ona halo kustomizasaun rasik iha 2 file boot ida-ne'e, favor kompara
antes substitui.

Laiha mudansa database.

## Testa

1. Login nu'udar Diretor → bá `/activities` → click naran funsionáriu ida
   (ez: "Silvino de Jesus Albano") → sei loke perfil funsionáriu, tab
   "Atividade Diária" automátiku ativu, hatudu kalendáriu fulan ohin.
2. Iha tab, troka seletor fulan (ez: fulan kotuk) → kalendáriu reload
   AJAX sein reload pájina inteiru.
3. Click "Relatóriu Kompletu" → loke pájina export standalone (PDF/Excel
   disponivel).
4. Login nu'udar Funcionário komún → bá perfil an-rasik → tab "Atividade
   Diária" hatudu kalendáriu an-rasik nian (normál).
5. Tenta Funcionário aksesu perfil KOLEGA (la'ós rasik) → sistema continua
   bloka (403), hanesan tab seluk.

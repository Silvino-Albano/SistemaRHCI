# Modulu Prosesu Disiplinár — Guia Instalasaun

## 1) Database
Loke **pgAdmin → Query Tool** iha database Conselho de Imprensa, kola no RUN kompletu:
```
database/disciplinary_module.sql
```
Ida ne'e kria: 3 ENUM type, 4 tabela (`disciplinary_infraction_types`, `disciplinary_cases`,
`disciplinary_case_actions`, `disciplinary_documents`), 6 tipu infrasaun inisiál, 2 trigger
auditoria, no 4 permissaun foun (`disciplinary.*`) ho asosiasaun role automátiku.

**Favor ajusta lista infrasaun** (`disciplinary_infraction_types`) tuir Estatutu Funsaun
Públika/regulamentu internu Conselho — sira ne'ebé hau hatama mesak sujestaun jenériku.

## 2) Kopia file Laravel
Kopia file sira husi zip ida-ne'e ba fatin hanesan iha ita nia projetu:

| Husi zip | Ba fatin (iha projetu) |
|---|---|
| `app/Models/Disciplinary*.php` (4 file) | `app/Models/` |
| `app/Http/Controllers/DisciplinaryController.php` | `app/Http/Controllers/` |
| `resources/views/disciplinary/*.blade.php` (2 file) | `resources/views/disciplinary/` |

## 3) Rota
Loke `routes/web.php`, hatama iha leten:
```php
use App\Http\Controllers\DisciplinaryController;
```
Depois kopia konteúdu `routes/disciplinary-snippet.php` ba **laran** grupu
`Route::middleware(['auth', 'verified'])->group(function () { ... });`
ne'ebé ona iha — favor haree komentáriu iha file snippet ba detallu kada bloku.

## 4) Menu Sidebar
Loke `resources/views/partials/sidebar.blade.php`, kola konteúdu husi
`resources/views/partials/sidebar-disciplinary-snippet.blade.php` **antes**
bloku `{{-- GRUPU: ADMINISTRASAUN --}}`.

## 5) Testa
- Login nu'udar `xefe_departamento` ka `diretor` → loke kazu ba funsionáriu iha ekipa nia rasik.
- Login nu'udar `diretor_rh` → haree hotu-hotu kazu, halo desizaun (sansaun leve/grave).
- Login nu'udar `diretor_executivo`/`presidente` → mesak sira mak bele desidi sansaun "demissao".
- Login nu'udar `funcionario` (akuzadu) → haree deit kazu an-nia rasik, bele apresenta "defeza"
  no submete "rekursu" hafoin desizaun.

## Regra Permisaun (rezumu)

| Aksaun | Xefe Dep. | Diretor | DRH | Diretor Ezekutivu | Prezidente | Admin | Funcionário |
|---|:---:|:---:|:---:|:---:|:---:|:---:|:---:|
| Haree kazu (eskopu sira-nian) | ✅ | ✅ | ✅ (hotu) | ✅ (hotu) | ✅ (hotu) | ✅ (hotu) | ✅ (an-nia rasik) |
| Loke kazu foun | ✅ (ekipa) | ✅ (ekipa) | ✅ | ✅ | ✅ | ✅ | ❌ |
| Aumenta investigasaun/parecer | ✅ | ✅ | ✅ | — | — | ✅ | ❌ |
| Apresenta defeza | — | — | — | — | — | — | ✅ (an-nia rasik) |
| Decide sansaun leve/grave | ❌ | ❌ | ✅ | ✅ | ✅ | ✅ | ❌ |
| Decide sansaun **demissaun** | ❌ | ❌ | ❌ | ✅ | ✅ | ✅ | ❌ |
| Arquiva kazu | ❌ | ❌ | ✅ | — | — | ✅ | ❌ |
| Submete rekursu | — | — | — | — | — | — | ✅ (kazu an-nia rasik) |

Nota: tabela permissaun ida-ne'e reflete lójika iha `DisciplinaryController` (método
`canView`, `canReportOn`, `canAddAction`, `canDecide`) — se ita hakarak muda, edita
método sira-ne'e, la presiza toka database.

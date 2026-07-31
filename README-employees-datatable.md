# Hadi'a Tabela Funsionáriu — Guia Instalasaun

## Saida mak muda

1. **Filtru konsolidadu** — antes iha 2 sistema filtru (dropdown iha leten + column-header
   search ba Direção/Departamento) ne'ebé konfuzu. Agora **mesak 1 sistema**, organizadu
   tuir 3 grupu: *Organizasaun* (Diresaun/Departamentu/Kargu/Grau), *Kontratu & Status*
   (Tipu Kontratu/Status/Sexo/Role), *Períodu Admissaun* (data husi–to'o).
2. **Stat cards** iha leten tabela — Total, Ativu, Lisensa/Folga, Kontratadu/Kazuál, Mane, Feto
   (tuir eskopu role user, la afetadu husi filtru).
3. **Kolona foun**: Foto/avatar (inisiál se laiha foto), Grau+Escalão hamutuk, Supervisor
   (manager), Data Admissaun, Antiguidade (tempu servisu automátiku kalkula).
4. **Column visibility toggle** (butaun "Kolona") — user bele hatudu/subar kolona (ez: Supervisor,
   Antiguidade subar tuir default, atu tabela la luan liu; user bele hatudu fila se presiza).
5. **Export Excel/PDF** ona atualiza ho kolona foun (Sexo, Grau/Escalão, Supervisor) no filtru
   foun (kompatível ho filtru foun iha tabela).

## Pasu instalasaun

### 1) Database — patch view (kola iha pgAdmin)
```
database/employee_directory_view_patch.sql
```
Ida-ne'e hatama `escalao`, `nu_bi`, `birth_date` ba `v_employee_directory` (CREATE OR REPLACE VIEW,
la afeta dadus, mesak dizponibiliza kolona foun ba query).

### 2) Kopia file
| Husi zip | Ba fatin |
|---|---|
| `app/Http/Controllers/EmployeeController.php` | Substitui file kompletu |
| `app/Exports/EmployeesExport.php` | Substitui file kompletu |
| `resources/views/employees/index.blade.php` | Substitui file kompletu |
| `resources/views/pdf/employees-list.blade.php` | Substitui file kompletu |

⚠️ `EmployeeController.php` **file kompletu** (la'ós snippet) — mesmu métodu seluk
(`show`, `store`, `update`, `updateGrade`, etc.) hela hanesan, mesak `index()`,
`scopedQuery()`, `data()` mak muda. Se ita ona halo kustomizasaun rasik iha
file ne'e, favor kompara antes substitui.

### 3) Testa
- Loke `/employees` → stat cards aparese, filtru organizadu iha 3 grupu.
- Tenta filtru "Grau" + "Períodu Admissaun" hamutuk → tabela reload tuir kombinasaun.
- Click butaun "Kolona" (kanto tuir Export) → hatudu/subar "Supervisor"/"Antiguidade".
- Export Excel/PDF → konfirma kolona foun (Sexo, Grau/Escalão, Supervisor) aparese.

## Nota téknika
- `EmployeeController::index()` agora kalkula `$stats` uza `scopedQuery(new Request())` —
  ida-ne'e la'ós dadus sensitive, mesak COUNT() tuir eskopu role (hanesan ne'ebé user ona
  bele haree iha tabela).
- `scopedQuery()` troka `$request->user()` ba `auth()->user()` — ida-ne'e permite funsaun
  kalkula stats ho `Request` "mamuk" (sein request HTTP real) sein erru.

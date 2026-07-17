# RH Painel — Blade Layout + Login/2FA (Laravel Fortify)

## 1. Estrutura fiér sira (kopia ba projeitu Laravel ita-nia)

```
resources/views/layouts/app.blade.php        <- master layout (head, CSS, sidebar/main shell)
resources/views/partials/sidebar.blade.php   <- sidebar (dinámiku, tuir rota atual)
resources/views/partials/topbar.blade.php    <- topbar (título/subtítulu via @yield)
resources/views/dashboard.blade.php          <- pájina dashboard (uza @extends)
resources/views/auth/login.blade.php         <- login view ba Fortify
resources/views/auth/two-factor-challenge.blade.php <- pájina hakerek kódigu 2FA
resources/views/security/two-factor.blade.php <- pájina "Konfigurasaun" atu ativa/dizativa 2FA
app/Http/Controllers/DashboardController.php
app/Providers/FortifyServiceProvider.php
app/Models/User.php.snippet                  <- trait ida deit atu tau iha User.php ita-nia
routes/web-snippet.php                       <- rota sira atu merge ba routes/web.php
```

Kopia sira-ne'e ba folder hanesan iha projeitu Laravel ita-nia (halo backup file oin-oin uluk se presiza).

## 2. Instala Laravel Fortify

```bash
composer require laravel/fortify
php artisan vendor:publish --provider="Laravel\Fortify\FortifyServiceProvider"
php artisan migrate
```

Komando `vendor:publish` sei:
- publika `config/fortify.php`
- publika migration ida atu aumenta kolona `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at` ba tabela `users` ita-nia (SQL nebe ita hein iha ona)

## 3. Rejistu FortifyServiceProvider

Iha `bootstrap/providers.php` (Laravel 11+) ka `config/app.php` (Laravel <11), troka provider default husi Fortify ho file ne'ebé hau kria (`app/Providers/FortifyServiceProvider.php`):

```php
App\Providers\FortifyServiceProvider::class,
```

(Se ita-boot seidauk iha file `FortifyServiceProvider` ruma, ida ne'e mak substitui.)

## 4. Ativa feature 2FA iha `config/fortify.php`

```php
'features' => [
    Features::updateProfileInformation(),
    Features::updatePasswords(),
    Features::twoFactorAuthentication([
        'confirm' => true,
        'confirmPassword' => true,
    ]),
],
```

## 5. Aumenta trait ba User model

Haree `app/Models/User.php.snippet` — tau `use Laravel\Fortify\TwoFactorAuthenticatable;` no `use TwoFactorAuthenticatable;` iha `app/Models/User.php` ita-nia (la substitui file tomak, hanesan mesak aumenta liña rua ne'e).

## 6. Merge rota sira

Kopia konteudu husi `routes/web-snippet.php` ba `routes/web.php` ita-nia (ajusta liu husi rota ne'ebé ita-boot iha ona atu la duplika).

Fortify automatikamente rejistu rota hirak-ne'e ba ita:
- `POST /login`, `POST /logout`
- `GET/POST /two-factor-challenge`
- `POST /user/two-factor-authentication` (ativa)
- `GET /user/two-factor-qr-code` (buka QR)
- `POST /user/confirmed-two-factor-authentication` (konfirma kódigu)
- `GET /user/two-factor-recovery-codes`
- `DELETE /user/two-factor-authentication` (dizativa)

Sira-ne'e mak uza husi pájina `resources/views/security/two-factor.blade.php`.

## 7. Konekta Dashboard Controller ho SQL database ita-nia

Iha `app/Http/Controllers/DashboardController.php`, muda naran model (`Employee`, `LeaveRequest`) no kampu tabela sira tuir eskema SQL ita-nia mesak. Hau uza Eloquent hanesan ezemplu — se ita-boot iha tabela ho naran seluk, troka nune'e.

## 8. Aumenta role-based access (funcionario / diretor / presidente / conselheiro)

1. **Migration**: `database/migrations/2026_07_16_000001_add_role_to_users_table.php` — aumenta kolona `role` ba `users`.
2. **Model**: `app/Models/User.php` — file kompletu ona, ho constants (`ROLE_FUNCIONARIO`, `ROLE_DIRETOR`, `ROLE_PRESIDENTE`, `ROLE_CONSELHEIRO`) no helper methods (`isFuncionario()`, `isManagement()`, `isTopLevel()`, `roleLabel()`).
3. **Middleware**: `app/Http/Middleware/EnsureUserHasRole.php` — proteje rota tuir role.
4. **Rejistu middleware**:
   - Se Laravel 11+: haree `bootstrap-app-snippet-laravel11.php`, merge ba `bootstrap/app.php` ita-nia.
   - Se Laravel 10 ka menus: haree `kernel-snippet-laravel10.php`, merge ba `app/Http/Kernel.php`.
5. **Controllers**: `EmployeeController`, `DepartmentController`, `AttendanceController`, `LeaveController`, `PayrollController`, `RecruitmentController`, `ReportController` — hotu-hotu iha `app/Http/Controllers/`. Muda naran model (`Employee`, `Department`, `Attendance`, `LeaveRequest`, `Payroll`, `JobApplication`) tuir eskema SQL ita-nia rasik.
6. **Routes**: `routes/web.php` — file KOMPLETU ona (la'ós snippet ona), kopia tomak ba projeitu ita-nia (ka merge ho rota seluk ita iha ona). Estrutura:
   - `auth + verified` → hotu-hotu login (Dashboard, Funsionáriu, Departamentu, Prezensa, Pedidu Lisensa, Konfigurasaun 2FA)
   - `role:diretor,presidente,conselheiro` → aumenta funsionáriu, kria departamentu, aprova/rejeita lisensa, Saláriu, Rekrutamentu
   - `role:presidente,conselheiro` → Relatóriu
7. **Views**: placeholder views iha `resources/views/employees/`, `departments/`, `attendance/`, `leaves/`, `payroll/`, `recruitment/`, `reports/` — hotu-hotu ona funciona, bele dezenvolve tan design/detallu.
8. **Seeder ba teste login**: `database/seeders/TestUsersSeeder.php` kria user teste ida ba role hotu-hotu. Aumenta ba `DatabaseSeeder.php` ita-nia hanesan `database/seeders/DatabaseSeeder.php.snippet` hatudu, depois halo:

```bash
php artisan migrate
php artisan db:seed --class=TestUsersSeeder
```

### Kredensial teste

| Role | Email | Password |
|---|---|---|
| Funsionáriu | `funcionario@rh.tl` | `password123` |
| Diretór | `diretor@rh.tl` | `password123` |
| Prezidente | `presidente@rh.tl` | `password123` |
| Konsellu | `conselheiro@rh.tl` | `password123` |

Uza kredensial sira-ne'e atu login iha `/login` no verifika:
- **Funsionáriu**: haree deit Dashboard/Prezensa/Lisensa an-nia rasik; la haree menu Saláriu/Rekrutamentu/Relatóriu.
- **Diretór**: haree hotu-hotu inklui Saláriu no Rekrutamentu, bele aprova/rejeita lisensa; la haree Relatóriu.
- **Prezidente/Konsellu**: haree hotu-hotu, inklui Relatóriu jerál.

Se hakarak halo teste ba 2FA, ativa liu husi pájina "Konfigurasaun" hafoin login ho kualker user ida.

## 10. Feature Admin — Registu Uzuáriu, Role & Permissaun, Auditoria

1. **SQL**: halo `psql -f 06_audit_triggers.sql` husi pacote `db-seed-package.zip` (aumenta trigger audit automátiku).
2. **Middleware**: `app/Http/Middleware/SetAuditContext.php` — kopia ba projeitu, rejistu iha `bootstrap/app.php` (`$middleware->appendToGroup('web', SetAuditContext::class)`), haree `bootstrap-app-snippet-laravel11.php`.
3. **Model**: `app/Models/AuditLog.php`.
4. **Controllers**: `app/Http/Controllers/Admin/{UserManagementController,RoleController,PermissionController,AuditLogController}.php`.
5. **Views**: `resources/views/admin/{users,roles,permissions,audit-log}/*.blade.php`.
6. **Routes**: aumenta ona iha `routes/web.php` — `role:admin` ba Registu Uzuáriu + Role/Permissaun, `role:admin,presidente,conselheiro` ba Auditoria.
7. **Sidebar**: menu "Administrasaun" (Registu Uzuáriu, Role & Permissaun) hatudu deit ba `admin`; "Auditoria" hatudu ba `admin` + `presidente`/`conselheiro`.

Login nu'udar `admin` (`admin` / `password123`) atu haree menu foun sira-ne'e.

## 11. Testa

```bash
php artisan serve
```

Bá `/login` → hakerek kredensial → se 2FA seidauk ativu, direto ba dashboard. Bá "Konfigurasaun" atu ativa 2FA (QR code sei aparese). Depois konfirma, session tuir mai sei presiza kódigu 2FA molok tama.

## Nota importante

- Fortify la fó "views" default — ida ne'ebé hau kria (login, two-factor-challenge) mak kobre nesesidade minimu. Se ita-boot presiza pájina rejistu (`register`) ka reset password, hau bele kria mós — favor avisa.
- Kolor/estilu sidebar, KPI cards, tabela hotu-hotu, mantein hanesan design orijinál — la muda.
- Se ita uza tabela `employees` ho naran diferente (ezemplu `staff`), avisa hau atu hau ajusta `DashboardController` no `dashboard.blade.php`.

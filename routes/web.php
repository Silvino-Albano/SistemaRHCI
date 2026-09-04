<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\RecruitmentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DisciplinaryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Admin\FingerprintImportController;
use App\Http\Controllers\FingerprintPresenceReportController;
use App\Http\Controllers\MonthlyHoursReportController;
use App\Http\Controllers\PerformanceEvaluationController;
use App\Http\Controllers\Admin\PerformanceEvaluationConfigController;
use App\Http\Controllers\PerformanceEvaluationReportController;
use App\Http\Controllers\Admin\BlockedIpController;
use App\Http\Controllers\InstitutionalReportController;
use Illuminate\Support\Facades\Schedule;
/*
|--------------------------------------------------------------------------
| Rota Públiku
|--------------------------------------------------------------------------
| Login, logout, two-factor-challenge, etc rejistu automatikamente husi
| Laravel Fortify (composer require laravel/fortify) — la presiza rejistu
| iha fatin ida-ne'e. Fortify UZA automátiku `RateLimiter::for('login', ...)`
| ne'ebé ita define iha AppServiceProvider — entaun login JÁ protejidu
| SEIN presiza rota manuál ida-ne'e. (⚠️ FAVOR LA hatama Route::post('/login',...)
| manuál — Fortify ona rejistu rota ne'e, dobra sei kauza erru "rota dupla".)
*/

Route::get('/', fn () => redirect()->route('dashboard'));
Schedule::command('reports:send-reminders')->dailyAt('08:00');

/*
|--------------------------------------------------------------------------
| Estasaun Prezensa (Kiosk) — PÚBLIKU, la presiza login individuál.
| Seguransa liu husi "device_key" (scan_devices.api_key), la'ós auth user.
| ⚠️ THROTTLE atualiza: uza limiter NAMED 'scan-api' (config/security.php,
| ajustável .env) la'ós inline "throttle:60,1"/"throttle:20,1" fixu.
|--------------------------------------------------------------------------
*/
Route::get('/attendance/scan-station', [\App\Http\Controllers\AttendanceScanController::class, 'station'])->name('attendance.scan-station');
Route::post('/attendance/scan', [\App\Http\Controllers\AttendanceScanController::class, 'scan'])->middleware('throttle:scan-api')->name('attendance.scan.process');
Route::post('/api/fingerprint/sync', [\App\Http\Controllers\FingerprintSyncController::class, 'sync'])->middleware('throttle:scan-api')->name('fingerprint.sync');

/*
|--------------------------------------------------------------------------
| Verifikasaun ID Card + Dashboard Públiku — PÚBLIKU (intensionál)
|--------------------------------------------------------------------------
*/
Route::get('/verify/{qrCode}', [\App\Http\Controllers\VerifyIdCardController::class, 'show'])->middleware('throttle:30,1')->name('id-cards.verify');
Route::get('/dashboard-publiku', [\App\Http\Controllers\PublicDashboardController::class, 'index'])->middleware('throttle:30,1')->name('public.dashboard');

/*
|--------------------------------------------------------------------------
| Rota ba User Login Hotu-hotu (funcionario, diretor, presidente, conselheiro)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Konfigurasaun seguransa / 2FA — asesu ba hotu-hotu user
    Route::get('/security/two-factor', fn () => view('security.two-factor'))->name('security.two-factor');

    // Funsionáriu — hotu-hotu bele haree lista; funcionario komún só haree an-nia rasik (kontrola iha Controller)
    Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
    Route::get('/employees/data', [EmployeeController::class, 'data'])->name('employees.data');
    Route::get('/employees/export', [EmployeeController::class, 'export'])->name('employees.export');
    Route::get('/employees/export-pdf', [EmployeeController::class, 'exportPdf'])->name('employees.export-pdf');
    Route::get('/employees/{employee}', [EmployeeController::class, 'show'])->name('employees.show');
    Route::get('/employees/{employee}/tab/{tab}', [EmployeeController::class, 'tabContent'])->name('employees.tab-content');
    Route::put('/employees/{employee}/grade', [EmployeeController::class, 'updateGrade'])->name('employees.grade.update');
    Route::put('/employees/{employee}/position', [EmployeeController::class, 'updatePosition'])->name('employees.position.update');
    Route::post('/employees/{employee}/educations', [EmployeeController::class, 'storeEducation'])->name('employees.educations.store');
    Route::delete('/employees/{employee}/educations/{education}', [EmployeeController::class, 'destroyEducation'])->name('employees.educations.destroy');
    Route::post('/employees/{employee}/photo', [EmployeeController::class, 'updatePhoto'])->name('employees.photo.update');
    Route::post('/employees/{employee}/signature', [EmployeeController::class, 'updateSignature'])->name('employees.signature.update');

    Route::post('/employees/{employee}/documents', [\App\Http\Controllers\DocumentoController::class, 'upload'])->name('employees.documents.upload');
    Route::get('/employees/{employee}/documents/{type}', [\App\Http\Controllers\DocumentoController::class, 'view'])->name('employees.documents.view');
    Route::delete('/employees/{employee}/documents/{type}', [\App\Http\Controllers\DocumentoController::class, 'destroy'])->name('employees.documents.destroy');

    Route::get('/employees/{employee}/id-card', [\App\Http\Controllers\IdCardController::class, 'pdf'])->name('employees.id-card.pdf');
    Route::post('/employees/{employee}/id-card/regenerate', [\App\Http\Controllers\IdCardController::class, 'regenerate'])->name('employees.id-card.regenerate');

    Route::middleware('role:xefe_departamento,diretor,diretor_executivo,presidente,conselheiro,fiskal_unico,diretor_rh,admin,funcionario_experiente')->group(function () {
        Route::get('/id-cards', [\App\Http\Controllers\IdCardManagementController::class, 'index'])->name('id-cards.index');
        Route::get('/id-cards/list-data', [\App\Http\Controllers\IdCardManagementController::class, 'listData'])->name('id-cards.list-data');
        Route::get('/id-cards/{employee}/preview', [\App\Http\Controllers\IdCardManagementController::class, 'preview'])->name('id-cards.preview');
        Route::get('/id-cards/export-excel', [\App\Http\Controllers\IdCardManagementController::class, 'exportExcel'])->name('id-cards.export-excel');

        // Avaliasaun Dezempeñu — CRUD kompletu (rejistu úniku, la'ós dobra)
        Route::post('/employees/{employee}/avaliasaun', [PerformanceEvaluationController::class, 'store'])->name('employees.avaliasaun.store');
        Route::put('/employees/{employee}/avaliasaun/{evaluation}', [PerformanceEvaluationController::class, 'update'])->name('employees.avaliasaun.update');
        Route::delete('/employees/{employee}/avaliasaun/{evaluation}', [PerformanceEvaluationController::class, 'destroy'])->name('employees.avaliasaun.destroy');
        Route::get('/employees/{employee}/avaliasaun/{evaluation}/pdf', [PerformanceEvaluationController::class, 'exportPdf'])->name('employees.avaliasaun.pdf');
        Route::get('/reports/avaliasaun-dezempenho', [PerformanceEvaluationReportController::class, 'index'])->name('reports.avaliasaun-dezempenho');

        // Prezensa (Import Fingerprint) — ⚠️ FIX: antes públiku sein login,
        // agora SEGURU (management deit) — mesmu nível access hanesan
        // reports.presenca-lisensa
        Route::get('/reports/prezensa-import', [FingerprintPresenceReportController::class, 'index'])->name('reports.prezensa-import');
        Route::get('/reports/prezensa-import/{employee}', [FingerprintPresenceReportController::class, 'detail'])->name('reports.prezensa-import.detail');

        // Lista Kalkulasaun Oras Servisu (automatizasaun DRH) — ⚠️ FIX:
        // naran rota korrije ba 'oras-servisu' (kompatível ho sidebar/
        // controller/view atuál); hasai rota '.show' antigu (método
        // 'show' LA EXISTE iha MonthlyHoursReportController — rota morto).
        Route::get('/reports/monthly-hours', [MonthlyHoursReportController::class, 'index'])->name('reports.monthly-hours');
        Route::get('/reports/oras-servisu', [MonthlyHoursReportController::class, 'index'])->name('reports.oras-servisu');
        Route::get('/reports/oras-servisu/export-excel', [MonthlyHoursReportController::class, 'exportExcel'])->name('reports.oras-servisu.export-excel');
    });Route::get('/reports/oras-servisu/{employee}', [MonthlyHoursReportController::class, 'show'])->name('reports.monthly-hours.show');

    // Departamentu — haree deit ba hotu-hotu
    Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index');

    // Diresaun — haree deit ba hotu-hotu (edita/kria/hasai restrinji iha baixu)
    Route::get('/direcoes', [\App\Http\Controllers\DireccaoController::class, 'index'])->name('direcoes.index');

    // Prezensa — check-in an-nia rasik, haree tuir role (kontrola iha Controller)
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn'])->name('attendance.check-in');
    Route::post('/attendance/check-out', [AttendanceController::class, 'checkOut'])->name('attendance.check-out');

    Route::get('/attendance/monthly', [AttendanceController::class, 'monthly'])->name('attendance.monthly');
    Route::get('/attendance/export-excel', [AttendanceController::class, 'exportExcel'])->name('attendance.export-excel');
    Route::get('/attendance/export-pdf', [AttendanceController::class, 'exportPdf'])->name('attendance.export-pdf');

    // Pedidu Lisensa — hotu-hotu bele husu; aprova/rejeita restrinji iha baixu
    Route::get('/leaves', [LeaveController::class, 'index'])->name('leaves.index');
    Route::post('/leaves', [LeaveController::class, 'store'])->name('leaves.store');
    Route::get('/leaves/{leave}/pdf', [LeaveController::class, 'pdf'])->name('leaves.pdf');

    // Asinatura digital — hotu-hotu user (mesak aprovador mak uza loloos, maibé la limita)
    Route::get('/security/signature', [\App\Http\Controllers\SignatureController::class, 'edit'])->name('security.signature.edit');
    Route::post('/security/signature', [\App\Http\Controllers\SignatureController::class, 'update'])->name('security.signature.update');
    Route::delete('/security/signature', [\App\Http\Controllers\SignatureController::class, 'destroy'])->name('security.signature.destroy');

    // Atividade Servisu Diária — kada funsionáriu rejista an-rasik
    Route::get('/activities', [\App\Http\Controllers\DailyActivityController::class, 'index'])->name('activities.index');
    Route::post('/activities', [\App\Http\Controllers\DailyActivityController::class, 'store'])->name('activities.store');
    Route::put('/activities/{activity}', [\App\Http\Controllers\DailyActivityController::class, 'update'])->name('activities.update');
    Route::delete('/activities/{activity}', [\App\Http\Controllers\DailyActivityController::class, 'destroy'])->name('activities.destroy');
    Route::get('/activities/monthly', [\App\Http\Controllers\DailyActivityController::class, 'monthly'])->name('activities.monthly');
    Route::get('/activities/export-excel', [\App\Http\Controllers\DailyActivityController::class, 'exportExcel'])->name('activities.export-excel');
    Route::get('/activities/export-pdf', [\App\Http\Controllers\DailyActivityController::class, 'exportPdf'])->name('activities.export-pdf');

    // Prosesu Disciplinar
    Route::get('/disciplinary', [DisciplinaryController::class, 'index'])->name('disciplinary.index');
    Route::get('/disciplinary/{case}', [DisciplinaryController::class, 'show'])->name('disciplinary.show');
    Route::get('/disciplinary/documents/{document}', [DisciplinaryController::class, 'viewDocument'])->name('disciplinary.documents.view');

    // Loke kazu, aumenta aksaun, upload dokumentu, rekursu — mesak jestaun
    // (xefe_departamento pra leten) + DRH/topo/admin. Funcionário komún
    // EXKLUÍDU husi grupu ida-ne'e (Controller mós verifika fila-fali).
    Route::middleware('role:xefe_departamento,diretor,diretor_executivo,presidente,conselheiro,fiskal_unico,diretor_rh,admin,funcionario_experiente')->group(function () {
        Route::post('/disciplinary', [DisciplinaryController::class, 'store'])->name('disciplinary.store');
    });
    Route::post('/disciplinary/{case}/actions', [DisciplinaryController::class, 'addAction'])->name('disciplinary.action.store');
    Route::post('/disciplinary/{case}/documents', [DisciplinaryController::class, 'uploadDocument'])->name('disciplinary.documents.upload');

    // Desizaun final — mesak DRH/Diretor Ezekutivu/Prezidente/Admin (Controller
    // aplika regra adisionál: "demissao" mesak Diretor Ezekutivu/Prezidente/Admin).
    Route::middleware('role:diretor_rh,diretor_executivo,presidente,admin')->group(function () {
        Route::post('/disciplinary/{case}/decide', [DisciplinaryController::class, 'decide'])->name('disciplinary.decide');
        Route::post('/disciplinary/{case}/archive', [DisciplinaryController::class, 'archive'])->name('disciplinary.archive');
    });

    // Rekursu — funsionáriu akuzadu rasik submete (validasaun iha Controller
    // konfirma "$case->employee_id === auth user's employee"), entaun hela
    // deit iha grupu 'auth','verified' jerál (mesmu bloku ho /disciplinary
    // index/show iha leten), la presiza restrinji ba role espesífiku.
    Route::post('/disciplinary/{case}/appeal', [DisciplinaryController::class, 'appeal'])->name('disciplinary.appeal');

    /*
    |--------------------------------------------------------------------
    | Rota ba Diretór, Prezidente no Konsellu (jestaun) deit
    |--------------------------------------------------------------------
    */
    Route::middleware('role:diretor,presidente,conselheiro,admin,funcionario_experiente')->group(function () {

        Route::get('/employees-create', [EmployeeController::class, 'create'])->name('employees.create');
        Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
        Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
        Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update');

        Route::post('/departments', [DepartmentController::class, 'store'])->name('departments.store');
        Route::put('/departments/{departamento}', [DepartmentController::class, 'update'])->name('departments.update');
        Route::delete('/departments/{departamento}', [DepartmentController::class, 'destroy'])->name('departments.destroy');

        Route::get('/payroll', [PayrollController::class, 'index'])->name('payroll.index');
        Route::get('/recruitment', [RecruitmentController::class, 'index'])->name('recruitment.index');
    });

    // Diresaun — mesak admin/diretor_executivo/top-level bele kria/edita/hasai
    // (nível organizasaun liu boot, la'ós xefe/diretor departamentu normál)
    Route::middleware('role:presidente,conselheiro,fiskal_unico,diretor_rh,diretor_executivo,admin')->group(function () {
        Route::post('/direcoes', [\App\Http\Controllers\DireccaoController::class, 'store'])->name('direcoes.store');
        Route::put('/direcoes/{direcao}', [\App\Http\Controllers\DireccaoController::class, 'update'])->name('direcoes.update');
        Route::delete('/direcoes/{direcao}', [\App\Http\Controllers\DireccaoController::class, 'destroy'])->name('direcoes.destroy');
    });

    // Dizativa (soft-delete) funsionáriu — admin no funcionário experiente
    Route::middleware('role:admin,funcionario_experiente')->group(function () {
        Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy');
    });

    // Aprova/rejeita lisensa — kontrolador rasik mak verifika "só manager diretu mak bele aprova"
    Route::middleware('role:xefe_departamento,diretor,diretor_executivo,presidente,fiskal_unico,diretor_rh,admin')->group(function () {
        Route::post('/leaves/{leave}/approve', [LeaveController::class, 'approve'])->name('leaves.approve');
        Route::post('/leaves/{leave}/reject', [LeaveController::class, 'reject'])->name('leaves.reject');
    });

    /*
    |--------------------------------------------------------------------
    | Rota ba Prezidente no Konsellu deit (topo jerál)
    |--------------------------------------------------------------------
    */
    Route::middleware('role:presidente,conselheiro,fiskal_unico,diretor_rh,diretor_executivo,admin')->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export-excel', [ReportController::class, 'exportExcel'])->name('reports.export-excel');
        Route::get('/reports/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.export-pdf');
    });

    /*
    |--------------------------------------------------------------------
    | Relatóriu Prezensa & Lisensa — xefe/diretor (ekipa sira-nian) +
    | top-level (hotu-hotu)
    |--------------------------------------------------------------------
    */
    Route::middleware('role:xefe_departamento,diretor,diretor_executivo,presidente,conselheiro,fiskal_unico,diretor_rh,admin,funcionario_experiente')->group(function () {
        Route::get('/reports/presenca-lisensa', [ReportController::class, 'presencaLisensa'])->name('reports.presenca-lisensa');
        Route::get('/reports/presenca-lisensa/export-excel', [ReportController::class, 'presencaLisensaExportExcel'])->name('reports.presenca-lisensa.export-excel');
        Route::get('/reports/presenca-lisensa/export-pdf', [ReportController::class, 'presencaLisensaExportPdf'])->name('reports.presenca-lisensa.export-pdf');
    });

    /*
    |--------------------------------------------------------------------
    | ADMINISTRASAUN — Registu Uzuáriu, Role/Permissaun, Avaliasaun Config,
    | IP Bloke, Import Fingerprint (hotu-hotu Admin deit — KONSOLIDADU
    | iha 1 grupu ida deit, la'ós espalla/dobra iha vários fatin)
    |--------------------------------------------------------------------
    */
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/users',            [\App\Http\Controllers\Admin\UserManagementController::class, 'index'])->name('users.index');
        Route::get('/users/create',     [\App\Http\Controllers\Admin\UserManagementController::class, 'create'])->name('users.create');
        Route::post('/users',           [\App\Http\Controllers\Admin\UserManagementController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit',[\App\Http\Controllers\Admin\UserManagementController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}',     [\App\Http\Controllers\Admin\UserManagementController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}',  [\App\Http\Controllers\Admin\UserManagementController::class, 'destroy'])->name('users.destroy');
        Route::get('/users/search-employees', [\App\Http\Controllers\Admin\UserManagementController::class, 'searchEmployees'])->name('users.search-employees');

        Route::get('/roles',            [\App\Http\Controllers\Admin\RoleController::class, 'index'])->name('roles.index');
        Route::get('/roles/{role}/edit',[\App\Http\Controllers\Admin\RoleController::class, 'edit'])->name('roles.edit');
        Route::put('/roles/{role}',     [\App\Http\Controllers\Admin\RoleController::class, 'update'])->name('roles.update');

        Route::get('/permissions',           [\App\Http\Controllers\Admin\PermissionController::class, 'index'])->name('permissions.index');
        Route::post('/permissions',          [\App\Http\Controllers\Admin\PermissionController::class, 'store'])->name('permissions.store');
        Route::delete('/permissions/{permission}', [\App\Http\Controllers\Admin\PermissionController::class, 'destroy'])->name('permissions.destroy');

        // Avaliasaun Dezempeñu — Konfigurasaun eskala (CRUD kompletu, versionadu)
        Route::get('/avaliasaun-config', [PerformanceEvaluationConfigController::class, 'index'])->name('avaliasaun-config.index');
        Route::get('/avaliasaun-config/create', [PerformanceEvaluationConfigController::class, 'create'])->name('avaliasaun-config.create');
        Route::post('/avaliasaun-config', [PerformanceEvaluationConfigController::class, 'store'])->name('avaliasaun-config.store');
        Route::get('/avaliasaun-config/{id}/edit', [PerformanceEvaluationConfigController::class, 'edit'])->name('avaliasaun-config.edit');
        Route::put('/avaliasaun-config/{id}', [PerformanceEvaluationConfigController::class, 'update'])->name('avaliasaun-config.update');
        Route::delete('/avaliasaun-config/{id}', [PerformanceEvaluationConfigController::class, 'destroy'])->name('avaliasaun-config.destroy');
        Route::post('/avaliasaun-config/{id}/set-active', [PerformanceEvaluationConfigController::class, 'setActive'])->name('avaliasaun-config.set-active');

        // IP Bloke Automátiku
        Route::get('/blocked-ips', [BlockedIpController::class, 'index'])->name('blocked-ips.index');
        Route::post('/blocked-ips/{ip}/unblock', [BlockedIpController::class, 'unblock'])->name('blocked-ips.unblock');

        // Import Prezensa Fingerprint
        Route::get('/fingerprint-import', [FingerprintImportController::class, 'index'])->name('fingerprint-import.index');
        Route::post('/fingerprint-import', [FingerprintImportController::class, 'store'])->name('fingerprint-import.store');
    });

    /*
    |--------------------------------------------------------------------
    | KONFIGURASAUN — admin + Funcionário Experiente
    |--------------------------------------------------------------------
    */
    Route::middleware('role:admin,funcionario_experiente')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/holidays',    [\App\Http\Controllers\Admin\HolidayController::class, 'index'])->name('holidays.index');
        Route::post('/holidays',   [\App\Http\Controllers\Admin\HolidayController::class, 'store'])->name('holidays.store');
        Route::delete('/holidays/{holiday}', [\App\Http\Controllers\Admin\HolidayController::class, 'destroy'])->name('holidays.destroy');

        Route::get('/grades',          [\App\Http\Controllers\Admin\CivilServiceGradeController::class, 'index'])->name('grades.index');
        Route::put('/grades/{grade}',  [\App\Http\Controllers\Admin\CivilServiceGradeController::class, 'update'])->name('grades.update');

        Route::get('/scan-devices',            [\App\Http\Controllers\Admin\ScanDeviceController::class, 'index'])->name('scan-devices.index');
        Route::post('/scan-devices',           [\App\Http\Controllers\Admin\ScanDeviceController::class, 'store'])->name('scan-devices.store');
        Route::post('/scan-devices/{scanDevice}/toggle', [\App\Http\Controllers\Admin\ScanDeviceController::class, 'toggle'])->name('scan-devices.toggle');
        Route::post('/scan-devices/{scanDevice}/regenerate-key', [\App\Http\Controllers\Admin\ScanDeviceController::class, 'regenerateKey'])->name('scan-devices.regenerate-key');
        Route::delete('/scan-devices/{scanDevice}', [\App\Http\Controllers\Admin\ScanDeviceController::class, 'destroy'])->name('scan-devices.destroy');
    });

    /*
    |--------------------------------------------------------------------
    | AUDITORIA — admin + prezidente + konsellu + fiskal único + DRH + funcionário experiente (haree deit)
    |--------------------------------------------------------------------
    */
    Route::middleware('role:admin,presidente,conselheiro,fiskal_unico,diretor_rh,diretor_executivo,funcionario_experiente')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/audit-log',          [\App\Http\Controllers\Admin\AuditLogController::class, 'index'])->name('audit-log.index');
        Route::get('/audit-log/{auditLog}', [\App\Http\Controllers\Admin\AuditLogController::class, 'show'])->name('audit-log.show');
    });

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/recent', [NotificationController::class, 'recent'])->name('notifications.recent');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');


    Route::middleware('role:xefe_departamento,diretor,diretor_executivo,presidente,conselheiro,fiskal_unico,diretor_rh,admin,funcionario_experiente')->group(function () {
    Route::get('/relatoriu-diresaun', [InstitutionalReportController::class, 'hub'])->name('institutional-reports.hub');
    Route::get('/relatoriu-diresaun/{type}', [InstitutionalReportController::class, 'folder'])->name('institutional-reports.folder');
    Route::post('/relatoriu-diresaun/{type}', [InstitutionalReportController::class, 'store'])->name('institutional-reports.store');
    Route::get('/relatoriu-diresaun-file/{report}', [InstitutionalReportController::class, 'download'])->name('institutional-reports.download');
    Route::delete('/relatoriu-diresaun-file/{report}', [InstitutionalReportController::class, 'destroy'])->name('institutional-reports.destroy');
});

// Aprova/rejeita — mesak Diretor Ezekutivu/Admin (Controller mós verifika fila-fali)
Route::middleware('role:diretor_executivo,admin')->group(function () {
    Route::post('/relatoriu-diresaun-file/{report}/approve', [InstitutionalReportController::class, 'approve'])->name('institutional-reports.approve');
    Route::post('/relatoriu-diresaun-file/{report}/reject', [InstitutionalReportController::class, 'reject'])->name('institutional-reports.reject');
});
});
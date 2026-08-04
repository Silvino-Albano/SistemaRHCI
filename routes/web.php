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
/*
|--------------------------------------------------------------------------
| Rota Públiku
|--------------------------------------------------------------------------
| Login, logout, two-factor-challenge, etc rejistu automatikamente husi
| Laravel Fortify (composer require laravel/fortify) — la presiza rejistu
| iha fatin ida-ne'e.
*/

Route::get('/', fn () => redirect()->route('dashboard'));

/*
|--------------------------------------------------------------------------
| Estasaun Prezensa (Kiosk) — PÚBLIKU, la presiza login individuál.
| Seguransa liu husi "device_key" (scan_devices.api_key), la'ós auth user.
|--------------------------------------------------------------------------
*/
Route::get('/attendance/scan-station', [\App\Http\Controllers\AttendanceScanController::class, 'station'])->name('attendance.scan-station');
Route::post('/attendance/scan', [\App\Http\Controllers\AttendanceScanController::class, 'scan'])->middleware('throttle:60,1')->name('attendance.scan.process');
Route::post('/api/fingerprint/sync', [\App\Http\Controllers\FingerprintSyncController::class, 'sync'])->middleware('throttle:20,1')->name('fingerprint.sync');

/*
|--------------------------------------------------------------------------
| Verifikasaun ID Card — PÚBLIKU, kualker ema bele scan QR ho telemóvel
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
    });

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

    // Aprova/rejeita lisensa — DIRETÓR no PREZIDENTE deit (konsellu mesak monitora)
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
    | ADMINISTRASAUN — Registu Uzuáriu + Role/Permissaun (admin deit)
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

});

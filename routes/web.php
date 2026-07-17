<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\RecruitmentController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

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
| Rota ba User Login Hotu-hotu (funcionario, diretor, presidente, conselheiro)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Konfigurasaun seguransa / 2FA — asesu ba hotu-hotu user
    Route::get('/security/two-factor', fn () => view('security.two-factor'))->name('security.two-factor');

    // Funsionáriu — hotu-hotu bele haree lista; funcionario komún só haree an-nia rasik (kontrola iha Controller)
    Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
    Route::get('/employees/{employee}', [EmployeeController::class, 'show'])->name('employees.show');

    // Departamentu — haree deit ba hotu-hotu
    Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index');

    // Prezensa — check-in an-nia rasik, haree tuir role (kontrola iha Controller)
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn'])->name('attendance.check-in');
    Route::post('/attendance/check-out', [AttendanceController::class, 'checkOut'])->name('attendance.check-out');

    // Pedidu Lisensa — hotu-hotu bele husu; aprova/rejeita restrinji iha baixu
    Route::get('/leaves', [LeaveController::class, 'index'])->name('leaves.index');
    Route::get('/leaves/create', [LeaveController::class, 'create'])->name('leaves.create');
    Route::post('/leaves', [LeaveController::class, 'store'])->name('leaves.store');

    // Atividade Servisu Diária — kada funsionáriu rejista an-rasik
    Route::get('/activities', [\App\Http\Controllers\DailyActivityController::class, 'index'])->name('activities.index');
    Route::post('/activities', [\App\Http\Controllers\DailyActivityController::class, 'store'])->name('activities.store');
    Route::put('/activities/{activity}', [\App\Http\Controllers\DailyActivityController::class, 'update'])->name('activities.update');
    Route::delete('/activities/{activity}', [\App\Http\Controllers\DailyActivityController::class, 'destroy'])->name('activities.destroy');

    /*
    |--------------------------------------------------------------------
    | Rota ba Diretór, Prezidente no Konsellu (jestaun) deit
    |--------------------------------------------------------------------
    */
    Route::middleware('role:diretor,presidente,conselheiro')->group(function () {

        Route::get('/employees-create', [EmployeeController::class, 'create'])->name('employees.create');
        Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');

        Route::post('/departments', [DepartmentController::class, 'store'])->name('departments.store');

        Route::get('/payroll', [PayrollController::class, 'index'])->name('payroll.index');
        Route::get('/recruitment', [RecruitmentController::class, 'index'])->name('recruitment.index');
    });

    // Aprova/rejeita lisensa — DIRETÓR no PREZIDENTE deit (konsellu mesak monitora)
    Route::middleware('role:diretor,presidente')->group(function () {
        Route::post('/leaves/{leave}/approve', [LeaveController::class, 'approve'])->name('leaves.approve');
        Route::post('/leaves/{leave}/reject', [LeaveController::class, 'reject'])->name('leaves.reject');
    });

    /*
    |--------------------------------------------------------------------
    | Rota ba Prezidente no Konsellu deit (topo jerál)
    |--------------------------------------------------------------------
    */
    Route::middleware('role:presidente,conselheiro')->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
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

        Route::get('/roles',            [\App\Http\Controllers\Admin\RoleController::class, 'index'])->name('roles.index');
        Route::get('/roles/{role}/edit',[\App\Http\Controllers\Admin\RoleController::class, 'edit'])->name('roles.edit');
        Route::put('/roles/{role}',     [\App\Http\Controllers\Admin\RoleController::class, 'update'])->name('roles.update');

        Route::get('/permissions',           [\App\Http\Controllers\Admin\PermissionController::class, 'index'])->name('permissions.index');
        Route::post('/permissions',          [\App\Http\Controllers\Admin\PermissionController::class, 'store'])->name('permissions.store');
        Route::delete('/permissions/{permission}', [\App\Http\Controllers\Admin\PermissionController::class, 'destroy'])->name('permissions.destroy');
    });

    /*
    |--------------------------------------------------------------------
    | AUDITORIA — admin + prezidente + konsellu (haree deit)
    |--------------------------------------------------------------------
    */
    Route::middleware('role:admin,presidente,conselheiro')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/audit-log',          [\App\Http\Controllers\Admin\AuditLogController::class, 'index'])->name('audit-log.index');
        Route::get('/audit-log/{auditLog}', [\App\Http\Controllers\Admin\AuditLogController::class, 'show'])->name('audit-log.show');
    });
});

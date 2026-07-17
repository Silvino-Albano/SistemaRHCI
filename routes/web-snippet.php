<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Public
Route::get('/', fn () => redirect()->route('dashboard'));

// Everything below requires login AND (once the user has confirmed 2FA) a passed 2FA challenge.
// Fortify's 'auth' middleware automatically redirects unconfirmed-2FA users to the challenge screen.
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/security/two-factor', fn () => view('security.two-factor'))->name('security.two-factor');

    // Placeholder routes referenced by the sidebar — wire these to your real controllers
    Route::get('/employees', fn () => view('employees.index'))->name('employees.index');
    Route::get('/employees/{employee}', fn ($employee) => view('employees.show'))->name('employees.show');
    Route::get('/departments', fn () => view('departments.index'))->name('departments.index');
    Route::get('/attendance', fn () => view('attendance.index'))->name('attendance.index');
    Route::get('/leaves', fn () => view('leaves.index'))->name('leaves.index');
    Route::get('/payroll', fn () => view('payroll.index'))->name('payroll.index');
    Route::get('/recruitment', fn () => view('recruitment.index'))->name('recruitment.index');
    Route::get('/reports', fn () => view('reports.index'))->name('reports.index');
});

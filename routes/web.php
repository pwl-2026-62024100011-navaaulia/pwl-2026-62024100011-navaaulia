<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PoliController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserManagementController;

// 1. ROUTE GUEST
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::get('/', function () {
    return view('welcome');
});

// 2. ROUTE TERPROTEKSI (Wajib Login)
Route::middleware('auth')->group(function () {

    // Dashboard (Bisa diakses semua yang login)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Reporting (Rekap & Export CSV)
    Route::middleware('role:super_admin,admin,registration')->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [ReportController::class, 'exportCsv'])->name('reports.export');
    });

    // KELOMPOK KHUSUS SUPER ADMIN (Manajemen Akun & Reset Password)
    Route::middleware('role:super_admin')
        ->prefix('users')
        ->name('users.')
        ->group(function () {
            Route::get('/', [UserManagementController::class, 'index'])->name('index');
            Route::post('/', [UserManagementController::class, 'store'])->name('store');
            Route::patch('/{user}/role', [UserManagementController::class, 'updateRole'])->name('update-role');
            Route::patch('/{user}/reset-password', [UserManagementController::class, 'resetPassword'])->name('reset-password');
            Route::delete('/{user}', [UserManagementController::class, 'destroy'])->name('destroy');
        });

    // KELOMPOK ADMIN & SUPER ADMIN (Poli & Dokter)
    Route::middleware('role:super_admin,admin')->group(function () {
        Route::resource('poli', PoliController::class);
        Route::resource('dokter', DoctorController::class)
            ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
    });

    // KELOMPOK ADMIN & PETUGAS PENDAFTARAN (Pasien & Registrasi)
    Route::middleware('role:admin,registration')->group(function () {
        Route::resource('registrations', RegistrationController::class);
        Route::patch('/registrations/{registration}/start', [RegistrationController::class, 'startExamination'])
            ->name('registrations.start');
        Route::patch('/registrations/{registration}/complete', [RegistrationController::class, 'completeExamination'])
            ->name('registrations.complete');
        Route::get('/registrations/{registration}/attachment/download', [RegistrationController::class, 'downloadAttachment'])
            ->name('registrations.attachment.download');
        Route::delete('/registrations/{registration}/attachment', [RegistrationController::class, 'deleteAttachment'])
            ->name('registrations.attachment.delete');

        Route::resource('pasien', PatientController::class);
    });

    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});
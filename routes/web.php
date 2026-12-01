<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PoliController;
use App\Http\Controllers\RegistrationController;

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

    // KELOMPOK KHUSUS ADMIN (Poli & Dokter)
    Route::middleware('role:admin')->group(function () {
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

        Route::resource('pasien', PatientController::class);
    });

    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});
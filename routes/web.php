<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PoliController;
use App\Http\Controllers\RegistrationController;

// ==========================================
// 1. ROUTE GUEST (Hanya untuk yang belum login)
// ==========================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

// Halaman utama / welcome (bebas diakses)
Route::get('/', function () {
    return view('welcome');
});

// ==========================================
// 2. ROUTE TERPROTEKSI (Wajib Login / Auth)
// ==========================================
Route::middleware('auth')->group(function () {
    
    // Dashboard Klinik
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Route Pendaftaran Pasien
    Route::resource('registrations', RegistrationController::class);

    // Route Pasien[cite: 7, 9]
    Route::resource('pasien', PatientController::class);

    // Modul dokter (Ditambahkan 'destroy' agar tombol hapus berfungsi)[cite: 7, 9]
    Route::resource('dokter', DoctorController::class)
        ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

    // Modul poli, termasuk halaman detail[cite: 7, 9]
    Route::resource('poli', PoliController::class);

    // Proses Logout (Wajib POST dan di dalam middleware auth)[cite: 8]
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});
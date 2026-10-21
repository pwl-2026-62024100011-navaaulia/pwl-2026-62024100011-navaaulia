
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PoliController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::resource('pasien', PatientController::class);

// Modul dokter
Route::resource('dokter', DoctorController::class)
    ->only(['index', 'create', 'store', 'edit', 'update']);

// Modul poli, termasuk halaman detail
Route::resource('poli', PoliController::class);

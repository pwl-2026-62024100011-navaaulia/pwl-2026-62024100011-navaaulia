<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Poli;
use App\Models\Queue;
use App\Models\Registration;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // Angka asli dari database
        $jumlahPasien = Patient::count();
        $jumlahDokter = Doctor::count();
        $jumlahPoli   = Poli::count();

        $stats = [
            'doctors_count'       => $jumlahDokter,
            'patients_count'      => $jumlahPasien,
            'polis_count'         => $jumlahPoli,
            'registrations_today' => Registration::whereDate('registration_date', $today)->count(),
            'waiting_queues'      => Queue::where('status', 'waiting')->count(),
            'in_progress_count'   => Registration::where('status', 'in_progress')->count(),
            'completed_today'     => Registration::whereDate('registration_date', $today)
                ->where('status', 'completed')
                ->count(),
        ];

        $recentRegistrations = Registration::with(['patient', 'doctor', 'queue'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'jumlahPasien',
            'jumlahDokter',
            'jumlahPoli',
            'stats',
            'recentRegistrations'
        ));
    }
}
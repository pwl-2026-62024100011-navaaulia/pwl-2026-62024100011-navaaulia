<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function index(Request $request)
    {
        // 1. Inisialisasi query dengan Eager Loading relasi patient dan doctor
        $query = Registration::with(['patient', 'doctor']);

        // 2. Search berdasarkan nama pasien menggunakan relasi (whereHas)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('medical_record_number', 'like', "%{$search}%");
            });
        }

        // 3. Filter berdasarkan Dokter (doctor_id)
        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }

        // 4. Filter berdasarkan Status Pendaftaran
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // 5. Sorting dengan Whitelist Keamanan
        $allowedSorts = ['created_at', 'status', 'registration_date'];
        $sort = in_array($request->sort, $allowedSorts) ? $request->sort : 'created_at';
        $direction = $request->direction === 'asc' ? 'asc' : 'desc';

        // 6. Pagination (10 data per halaman) & Pertahankan Query String
        $registrations = $query->orderBy($sort, $direction)
                               ->paginate(10)
                               ->withQueryString();

        // 7. Ambil data dokter untuk dropdown filter
        $doctors = Doctor::orderBy('name')->get();

        return view('pendaftaran.index', compact('registrations', 'doctors'));
    }

    public function create()
    {
        $patients = Patient::orderBy('name')->get();
        $doctors = Doctor::orderBy('name')->get();
        return view('pendaftaran.create', compact('patients', 'doctors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'registration_date' => 'required|date',
            'status' => 'required|string',
        ]);

        Registration::create($validated);

        return redirect()->route('registrations.index')->with('success', 'Data pendaftaran berhasil ditambahkan.');
    }

    public function edit(Registration $registration)
    {
        $patients = Patient::orderBy('name')->get();
        $doctors = Doctor::orderBy('name')->get();
        return view('pendaftaran.edit', compact('registration', 'patients', 'doctors'));
    }

    public function update(Request $request, Registration $registration)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'registration_date' => 'required|date',
            'status' => 'required|string',
        ]);

        $registration->update($validated);

        return redirect()->route('registrations.index')->with('success', 'Data pendaftaran berhasil diperbarui.');
    }

    public function destroy(Registration $registration)
    {
        $registration->delete();

        return redirect()->route('registrations.index')->with('success', 'Data pendaftaran berhasil dihapus.');
    }
}
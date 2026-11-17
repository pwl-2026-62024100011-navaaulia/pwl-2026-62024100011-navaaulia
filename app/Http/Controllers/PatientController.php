<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PatientController extends Controller
{
    // Menampilkan daftar pasien dengan Search, Filter, Sorting, dan Pagination
    public function index(Request $request)
    {
        // 1. Inisialisasi query bertahap menggunakan Eloquent query builder
        $query = Patient::query();

        // 2. Fitur Search (Berdasarkan nama atau nomor rekam medis)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('medical_record_number', 'like', "%{$search}%");
            });
        }

        // 3. Fitur Filter (Berdasarkan gender/jenis kelamin)
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        // 4. Fitur Sorting dengan Whitelist Keamanan
        $allowedSorts = ['name', 'medical_record_number', 'created_at'];
        $sort = in_array($request->sort, $allowedSorts) 
            ? $request->sort 
            : 'created_at';
            
        $direction = $request->direction === 'asc' ? 'asc' : 'desc';

        // 5. Pagination & Mempertahankan Parameter URL (withQueryString)
        $patients = $query->orderBy($sort, $direction)
                          ->paginate(10)
                          ->withQueryString();

        return view('pasien.index', compact('patients'));
    }

    // Menampilkan form tambah pasien
    public function create()
    {
        return view('pasien.create');
    }

    // Menyimpan pasien baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'medical_record_number' => 'required|unique:patients,medical_record_number',
            'name' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'birth_date' => 'required|date',
            'address' => 'nullable|string',
            'phone' => 'nullable|max:20',
        ]);

        Patient::create($validated);

        return redirect()
            ->route('pasien.index')
            ->with('success', 'Data pasien berhasil ditambahkan.');
    }

    // Menampilkan detail pasien
    public function show(Patient $pasien)
    {
        return view('pasien.show', compact('pasien'));
    }

    // Menampilkan form edit pasien
    public function edit(Patient $pasien)
    {
        return view('pasien.edit', compact('pasien'));
    }

    // Memperbarui data pasien
    public function update(Request $request, Patient $pasien)
    {
        $validated = $request->validate([
            'medical_record_number' => [
                'required',
                Rule::unique('patients', 'medical_record_number')
                    ->ignore($pasien->id),
            ],
            'name' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'birth_date' => 'required|date',
            'address' => 'nullable|string',
            'phone' => 'nullable|max:20',
        ]);

        $pasien->update($validated);

        return redirect()
            ->route('pasien.index')
            ->with('success', 'Data pasien berhasil diperbarui.');
    }

    // Menghapus pasien
    public function destroy(Patient $pasien)
    {
        $pasien->delete();

        return redirect()
            ->route('pasien.index')
            ->with('success', 'Data pasien berhasil dihapus.');
    }
}
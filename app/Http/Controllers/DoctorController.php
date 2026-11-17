<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DoctorController extends Controller
{
    // Menampilkan daftar dokter dengan Search, Filter Poli, Filter Status, Sorting, dan Pagination
    public function index(Request $request)
    {
        $query = Doctor::with('poli');

        // Fitur Search (Berdasarkan nama dokter atau kode dokter)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('doctor_code', 'like', "%{$search}%");
            });
        }

        // Fitur Filter berdasarkan Poli (poli_id)
        if ($request->filled('poli_id')) {
            $query->where('poli_id', $request->poli_id);
        }

        // Fitur Filter berdasarkan Status Aktif (is_active)
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        // Fitur Sorting dengan Whitelist Keamanan
        $allowedSorts = ['name', 'doctor_code', 'created_at'];
        $sort = in_array($request->sort, $allowedSorts) ? $request->sort : 'name';
        $direction = $request->direction === 'desc' ? 'desc' : 'asc';

        // Pagination & Mempertahankan Parameter URL (withQueryString)
        $doctors = $query->orderBy($sort, $direction)
                         ->paginate(10)
                         ->withQueryString();

        $polis = Poli::where('is_active', true)->orderBy('name')->get();

        return view('dokter.index', compact('doctors', 'polis'));
    }

    public function create()
    {
        $polis = Poli::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('dokter.create', compact('polis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'doctor_code' => 'required|string|max:255|unique:doctors,doctor_code',
            'name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'is_active' => 'sometimes|boolean',
            'poli_id' => 'required|exists:polis,id',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Doctor::create($validated);

        return redirect()
            ->route('dokter.index')
            ->with('success', 'Data dokter berhasil ditambahkan.');
    }

    public function edit(Doctor $dokter)
    {
        $polis = Poli::where('is_active', true)
            ->orWhere('id', $dokter->poli_id)
            ->orderBy('name')
            ->get();

        return view('dokter.edit', compact('dokter', 'polis'));
    }

    public function update(Request $request, Doctor $dokter)
    {
        $validated = $request->validate([
            'doctor_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('doctors', 'doctor_code')->ignore($dokter->id),
            ],
            'name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'is_active' => 'sometimes|boolean',
            'poli_id' => 'required|exists:polis,id',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $dokter->update($validated);

        return redirect()
            ->route('dokter.index')
            ->with('success', 'Data dokter berhasil diperbarui.');
    }

    public function destroy(Doctor $dokter)
    {
        $dokter->delete();

        return redirect()
            ->route('dokter.index')
            ->with('success', 'Data dokter berhasil dihapus.');
    }
}
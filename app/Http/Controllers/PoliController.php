<?php

namespace App\Http\Controllers;

use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PoliController extends Controller
{
    // Menampilkan daftar poli dengan Search, Filter Status, Sorting, dan Pagination
    public function index(Request $request)
    {
        $query = Poli::query();

        // 1. Fitur Search (Berdasarkan nama poli atau kode poli)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        // 2. Fitur Filter berdasarkan Status Aktif (is_active)
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        // 3. Fitur Sorting dengan Whitelist Keamanan
        $allowedSorts = ['name', 'code', 'created_at'];
        $sort = in_array($request->sort, $allowedSorts) ? $request->sort : 'name';
        $direction = $request->direction === 'desc' ? 'desc' : 'asc';

        // 4. Pagination (10 data per halaman) & Mempertahankan Parameter URL (withQueryString)
        $polis = $query->orderBy($sort, $direction)
                       ->paginate(10)
                       ->withQueryString();

        return view('poli.index', compact('polis'));
    }

    public function create()
    {
        return view('poli.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:255|unique:polis,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Poli::create($validated);

        return redirect()->route('poli.index')->with('success', 'Data poli berhasil ditambahkan.');
    }

    public function show(Poli $poli)
    {
        return view('poli.show', compact('poli'));
    }

    public function edit(Poli $poli)
    {
        return view('poli.edit', compact('poli'));
    }

    public function update(Request $request, Poli $poli)
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('polis', 'code')->ignore($poli->id),
            ],
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $poli->update($validated);

        return redirect()->route('poli.index')->with('success', 'Data poli berhasil diperbarui.');
    }

    public function destroy(Poli $poli)
    {
        $poli->delete();

        return redirect()->route('poli.index')->with('success', 'Data poli berhasil dihapus.');
    }
}
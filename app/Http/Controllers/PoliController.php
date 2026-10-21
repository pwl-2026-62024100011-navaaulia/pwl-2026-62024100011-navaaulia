<?php

namespace App\Http\Controllers;

use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PoliController extends Controller
{
    /**
     * Menampilkan daftar semua Poli.
     */
    public function index()
    {
        $polis = Poli::all();

        return view('poli.index', compact('polis'));
    }

    /**
     * Menampilkan form tambah Poli.
     */
    public function create()
    {
        return view('poli.create');
    }

    /**
     * Menyimpan data Poli baru.
     */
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

        return redirect()
            ->route('poli.index')
            ->with('success', 'Data Poli berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail Poli beserta dokter-dokternya.
     */
    public function show(Poli $poli)
    {
        $poli->load([
            'doctors' => function ($query) {
                $query->orderBy('name');
            },
        ]);

        return view('poli.show', compact('poli'));
    }

    /**
     * Menampilkan form edit Poli.
     */
    public function edit(Poli $poli)
    {
        return view('poli.edit', compact('poli'));
    }

    /**
     * Memperbarui data Poli.
     */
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

        return redirect()
            ->route('poli.index')
            ->with('success', 'Data Poli berhasil diperbarui.');
    }

    /**
     * Menghapus data Poli.
     */
    public function destroy(Poli $poli)
    {
        $poli->delete();

        return redirect()
            ->route('poli.index')
            ->with('success', 'Data Poli berhasil dihapus.');
    }
}

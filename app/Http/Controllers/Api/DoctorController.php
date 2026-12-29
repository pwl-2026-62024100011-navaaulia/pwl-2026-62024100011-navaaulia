<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DoctorResource;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $query = Doctor::with('poli');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('doctor_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('poli_id')) {
            $query->where('poli_id', $request->poli_id);
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $allowedSorts = ['name', 'doctor_code', 'created_at'];
        $sort = in_array($request->sort, $allowedSorts, true) ? $request->sort : 'name';
        $direction = $request->direction === 'desc' ? 'desc' : 'asc';

        $doctors = $query->orderBy($sort, $direction)
            ->paginate(10)
            ->withQueryString();

        return DoctorResource::collection($doctors);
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

        $doctor = Doctor::create($validated);
        $doctor->load('poli');

        return (new DoctorResource($doctor))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Doctor $doctor)
    {
        $doctor->load('poli');

        return new DoctorResource($doctor);
    }

    public function update(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'doctor_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('doctors', 'doctor_code')->ignore($doctor->id),
            ],
            'name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'is_active' => 'sometimes|boolean',
            'poli_id' => 'required|exists:polis,id',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $doctor->update($validated);
        $doctor->load('poli');

        return new DoctorResource($doctor);
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->delete();

        return response()->json(null, 204);
    }
}
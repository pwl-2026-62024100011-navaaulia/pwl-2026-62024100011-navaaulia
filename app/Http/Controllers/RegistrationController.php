<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Registration;
use App\Services\RegistrationService;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class RegistrationController extends Controller
{
    public function __construct(protected RegistrationService $registrationService)
    {
    }

    private function publicDisk(): FilesystemAdapter
    {
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        return $disk;
    }

    public function index(Request $request)
    {
        $query = Registration::with(['patient', 'doctor', 'queue']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('medical_record_number', 'like', "%{$search}%");
            });
        }

        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $allowedSorts = ['created_at', 'status', 'registration_date'];
        $sort = in_array($request->sort, $allowedSorts) ? $request->sort : 'created_at';
        $direction = $request->direction === 'asc' ? 'asc' : 'desc';

        $registrations = $query->orderBy($sort, $direction)
            ->paginate(10)
            ->withQueryString();

        $doctors = Doctor::orderBy('name')->get();

        return view('pendaftaran.index', compact('registrations', 'doctors'));
    }

    public function create()
    {
        $patients = Patient::orderBy('name')->get();
        $doctors = Doctor::where('is_active', true)->orderBy('name')->get();

        return view('pendaftaran.create', compact('patients', 'doctors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'doctor_id'  => ['required', 'exists:doctors,id'],
            'complaint'  => ['nullable', 'string', 'max:500'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $uploadedPath = null;
        $payload = [
            'patient_id' => $validated['patient_id'],
            'doctor_id'  => $validated['doctor_id'],
            'complaint'  => $validated['complaint'] ?? null,
        ];

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $uploadedPath = $this->publicDisk()->putFile('attachments', $file);
            $payload['attachment_path'] = $uploadedPath;
            $payload['attachment_name'] = $file->getClientOriginalName();
        }

        try {
            $this->registrationService->registerPatient($payload);

            return redirect()
                ->route('registrations.index')
                ->with('success', 'Data pendaftaran dan nomor antrean berhasil ditambahkan.');
        } catch (ValidationException $e) {
            if ($uploadedPath) {
                $this->publicDisk()->delete($uploadedPath);
            }
            throw $e;
        } catch (\Throwable $e) {
            if ($uploadedPath) {
                $this->publicDisk()->delete($uploadedPath);
            }
            report($e);

            return back()
                ->with('error', 'Terjadi kesalahan saat memproses pendaftaran. Perubahan dibatalkan.')
                ->withInput();
        }
    }

    public function startExamination(Registration $registration)
    {
        $this->registrationService->startExamination($registration);

        return back()->with('success', 'Status pendaftaran diubah menjadi in_progress.');
    }

    public function completeExamination(Registration $registration)
    {
        $this->registrationService->completeExamination($registration);

        return back()->with('success', 'Status pendaftaran diubah menjadi completed.');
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
            'patient_id'        => 'required|exists:patients,id',
            'doctor_id'         => 'required|exists:doctors,id',
            'registration_date' => 'required|date',
            'status'            => 'required|string',
            'attachment'        => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        if ($request->hasFile('attachment')) {
            if ($registration->attachment_path) {
                $this->publicDisk()->delete($registration->attachment_path);
            }

            $file = $request->file('attachment');
            $validated['attachment_path'] = $this->publicDisk()->putFile('attachments', $file);
            $validated['attachment_name'] = $file->getClientOriginalName();
        }

        unset($validated['attachment']);
        $registration->update($validated);

        return redirect()->route('registrations.index')->with('success', 'Data pendaftaran berhasil diperbarui.');
    }

    public function destroy(Registration $registration)
    {
        if ($registration->attachment_path) {
            $this->publicDisk()->delete($registration->attachment_path);
        }

        $registration->delete();

        return redirect()->route('registrations.index')->with('success', 'Data pendaftaran berhasil dihapus.');
    }

    public function downloadAttachment(Registration $registration)
    {
        $disk = $this->publicDisk();

        abort_unless(
            $registration->attachment_path && $disk->exists($registration->attachment_path),
            404
        );

        return $disk->download(
            $registration->attachment_path,
            $registration->attachment_name ?: basename($registration->attachment_path)
        );
    }

    public function deleteAttachment(Registration $registration)
    {
        if ($registration->attachment_path) {
            $this->publicDisk()->delete($registration->attachment_path);
            $registration->update([
                'attachment_path' => null,
                'attachment_name' => null,
            ]);
        }

        return back()->with('success', 'Lampiran berhasil dihapus.');
    }
}
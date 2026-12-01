<?php

namespace App\Services;

use App\Models\Doctor;
use App\Models\Queue;
use App\Models\Registration;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RegistrationService
{
    /**
     * Proses pendaftaran pasien beserta pembuatan nomor antrean dalam satu transaction.
     */
    public function registerPatient(array $data): Registration
    {
        // 1. Business Rule: Pastikan dokter aktif
        $doctor = Doctor::findOrFail($data['doctor_id']);
        if (!$doctor->is_active) {
            throw ValidationException::withMessages([
                'doctor_id' => 'Dokter yang dipilih sedang tidak aktif dan tidak dapat menerima pendaftaran.',
            ]);
        }

        // 2. Database Transaction (Atomicity: Registration & Queue)
        return DB::transaction(function () use ($data) {
            $registration = Registration::create([
                'patient_id' => $data['patient_id'],
                'doctor_id' => $data['doctor_id'],
                'registration_date' => now()->toDateString(),
                'complaint' => $data['complaint'] ?? null,
                'status' => 'waiting',
            ]);

            Queue::create([
                'registration_id' => $registration->id,
                'queue_number' => $this->nextQueueNumber(),
                'status' => 'waiting',
            ]);

            return $registration;
        });
    }

    /**
     * Business Logic: Menentukan nomor antrean berikutnya pada hari yang sama.
     */
    private function nextQueueNumber(): int
    {
        $lastNumber = Queue::whereDate('created_at', today())->max('queue_number');
        return ($lastNumber ?? 0) + 1;
    }

    /**
     * Transisi Status: waiting -> in_progress
     */
    public function startExamination(Registration $registration): void
    {
        if ($registration->status !== 'waiting') {
            abort(422, 'Pendaftaran tidak dapat mulai diperiksa karena status bukan waiting.');
        }

        DB::transaction(function () use ($registration) {
            $registration->update(['status' => 'in_progress']);
            if ($registration->queue) {
                $registration->queue->update(['status' => 'in_progress']);
            }
        });
    }

    /**
     * Transisi Status: in_progress -> completed
     */
    public function completeExamination(Registration $registration): void
    {
        if ($registration->status !== 'in_progress') {
            abort(422, 'Pemeriksaan tidak dapat diselesaikan karena pasien belum dalam tahap pemeriksaan.');
        }

        DB::transaction(function () use ($registration) {
            $registration->update(['status' => 'completed']);
            if ($registration->queue) {
                $registration->queue->update(['status' => 'completed']);
            }
        });
    }
}
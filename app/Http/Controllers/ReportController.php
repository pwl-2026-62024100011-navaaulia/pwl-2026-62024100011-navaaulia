<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Registration;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    private function filteredQuery(Request $request)
    {
        $query = Registration::with(['patient', 'doctor', 'queue']);

        if ($request->filled('start_date')) {
            $query->whereDate('registration_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('registration_date', '<=', $request->end_date);
        }

        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return $query->orderByDesc('registration_date')->orderByDesc('id');
    }

    public function index(Request $request)
    {
        $registrations = $this->filteredQuery($request)
            ->paginate(15)
            ->withQueryString();

        $doctors = Doctor::orderBy('name')->get();

        return view('reports.index', compact('registrations', 'doctors'));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $fileName = 'rekap-pendaftaran-' . now()->format('Y-m-d_His') . '.csv';
        $rows = $this->filteredQuery($request)->get();

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'Tanggal',
                'No. RM',
                'Nama Pasien',
                'Dokter',
                'No. Antrean',
                'Status',
                'Lampiran',
            ]);

            foreach ($rows as $reg) {
                fputcsv($handle, [
                    optional($reg->registration_date)->format('Y-m-d'),
                    $reg->patient->medical_record_number ?? '-',
                    $reg->patient->name ?? '-',
                    $reg->doctor->name ?? '-',
                    $reg->queue->queue_number ?? '-',
                    $reg->status,
                    $reg->attachment_name ?? '-',
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
@extends('layouts.app')

@section('title', 'Laporan & Export CSV')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h2 class="h4 mb-0">Rekap Laporan Pendaftaran</h2>
            <small class="text-muted">Total data sesuai filter: {{ $registrations->total() }}</small>
        </div>
        <div class="d-flex gap-2 no-print">
            <a href="{{ route('reports.export', request()->query()) }}" class="btn btn-success">Export CSV</a>
            <button type="button" onclick="window.print()" class="btn btn-outline-secondary">Cetak</button>
        </div>
    </div>

    <div class="card mb-4 no-print">
        <div class="card-body">
            <form method="GET" action="{{ route('reports.index') }}" class="row g-3 align-items-end">
                <div class="col-md-2">
                    <label for="start_date" class="form-label small text-muted">Tanggal Mulai</label>
                    <input type="date" id="start_date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-2">
                    <label for="end_date" class="form-label small text-muted">Tanggal Akhir</label>
                    <input type="date" id="end_date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>
                <div class="col-md-3">
                    <label for="doctor_id" class="form-label small text-muted">Dokter</label>
                    <select id="doctor_id" name="doctor_id" class="form-select">
                        <option value="">Semua Dokter</option>
                        @foreach($doctors as $doctor)
                            <option value="{{ $doctor->id }}" @selected((string) request('doctor_id') === (string) $doctor->id)>
                                {{ $doctor->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="status" class="form-label small text-muted">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="waiting" @selected(request('status') === 'waiting')>waiting</option>
                        <option value="in_progress" @selected(request('status') === 'in_progress')>in_progress</option>
                        <option value="completed" @selected(request('status') === 'completed')>completed</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body table-responsive p-0">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Tanggal</th>
                        <th>No. RM</th>
                        <th>Nama Pasien</th>
                        <th>Dokter</th>
                        <th>No. Antrean</th>
                        <th>Status</th>
                        <th>Lampiran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($registrations as $index => $reg)
                        <tr>
                            <td>{{ $registrations->firstItem() + $index }}</td>
                            <td>{{ optional($reg->registration_date)->format('Y-m-d') ?? '-' }}</td>
                            <td>{{ $reg->patient->medical_record_number ?? '-' }}</td>
                            <td>{{ $reg->patient->name ?? '-' }}</td>
                            <td>{{ $reg->doctor->name ?? '-' }}</td>
                            <td>{{ $reg->queue->queue_number ?? '-' }}</td>
                            <td><span class="badge text-bg-secondary">{{ $reg->status }}</span></td>
                            <td>
                                @if($reg->attachment_path)
                                    <a href="{{ route('registrations.attachment.download', $reg) }}">
                                        {{ $reg->attachment_name ?? 'Unduh' }}
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">Tidak ada data pendaftaran untuk filter ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3 no-print">
        {{ $registrations->links() }}
    </div>

    <style>
        @media print {
            .no-print, .app-sidebar, .app-header, .app-footer { display: none !important; }
            .app-main { margin-left: 0 !important; }
        }
    </style>
@endsection
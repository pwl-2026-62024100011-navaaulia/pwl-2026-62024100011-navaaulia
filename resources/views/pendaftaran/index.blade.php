@extends('layouts.app')

@section('title', 'Data Pendaftaran')

@section('content')
<div class="container">
    <h1>Data Pendaftaran Pasien</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <!-- Form Search, Filter Dokter, Filter Status, dan Sorting Terpadu -->
    <form method="GET" action="{{ route('registrations.index') }}" class="mb-4">
        <div class="row g-2">
            <!-- Input Search Pasien -->
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" 
                       placeholder="Cari Nama / No. RM Pasien" value="{{ request('search') }}">
            </div>

            <!-- Filter Berdasarkan Dokter -->
            <div class="col-md-2">
                <select name="doctor_id" class="form-select">
                    <option value="">Semua Dokter</option>
                    @foreach ($doctors as $doctor)
                        <option value="{{ $doctor->id }}" @selected(request('doctor_id') == $doctor->id)>
                            {{ $doctor->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Berdasarkan Status -->
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="waiting" @selected(request('status') === 'waiting')>waiting</option>
                    <option value="in_progress" @selected(request('status') === 'in_progress')>in_progress</option>
                    <option value="completed" @selected(request('status') === 'completed')>completed</option>
                    <option value="cancelled" @selected(request('status') === 'cancelled')>cancelled</option>
                </select>
            </div>

            <!-- Sorting Urutan Waktu -->
            <div class="col-md-2">
                <select name="direction" class="form-select">
                    <option value="desc" @selected(request('direction') === 'desc')>Terbaru</option>
                    <option value="asc" @selected(request('direction') === 'asc')>Terlama</option>
                </select>
            </div>

            <!-- Tombol Action & Reset -->
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">Terapkan</button>
                <a href="{{ route('registrations.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </div>
    </form>

    <a href="{{ route('registrations.create') }}" class="btn btn-primary mb-3">
        Tambah Pendaftaran
    </a>

    <!-- Informasi Hasil Pencarian -->
    @if (request('search'))
        <div class="mb-2">
            <span>Hasil pencarian pasien: <strong>{{ request('search') }}</strong></span>
        </div>
    @endif
    <p class="text-muted">
        Menampilkan {{ $registrations->count() }} dari {{ $registrations->total() }} data pendaftaran.
    </p>

    <!-- Tabel Data Pendaftaran -->
    <table class="table table-bordered table-striped align-middle">
        <thead>
            <tr>
                <th>No.</th>
                <th>No. Antrean</th>
                <th>Tanggal</th>
                <th>No. RM & Nama Pasien</th>
                <th>Dokter Tujuan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($registrations as $reg)
                <tr>
                    <!-- Penomoran Kontinu antar Halaman -->
                    <td>{{ $registrations->firstItem() + $loop->index }}</td>
                    <td><strong>{{ $reg->queue->queue_number ?? '-' }}</strong></td>
                    <td>{{ $reg->created_at->format('d-m-Y H:i') }}</td>
                    <td>
                        <strong>{{ $reg->patient->medical_record_number ?? '-' }}</strong><br>
                        {{ $reg->patient->name ?? '-' }}
                    </td>
                    <td>{{ $reg->doctor->name ?? '-' }}</td>
                    <td>
                        @if ($reg->status === 'waiting')
                            <span class="badge bg-warning text-dark">{{ $reg->status }}</span>
                        @elseif ($reg->status === 'in_progress')
                            <span class="badge bg-info text-dark">{{ $reg->status }}</span>
                        @elseif ($reg->status === 'completed')
                            <span class="badge bg-success">{{ $reg->status }}</span>
                        @else
                            <span class="badge bg-secondary">{{ $reg->status }}</span>
                        @endif
                    </td>
                    <td>
                        {{-- Transisi Status Workflow: waiting -> in_progress -> completed --}}
                        @if ($reg->status === 'waiting')
                            <form action="{{ route('registrations.start', $reg) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-info btn-sm">Mulai Pemeriksaan</button>
                            </form>
                        @elseif ($reg->status === 'in_progress')
                            <form action="{{ route('registrations.complete', $reg) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success btn-sm">Selesaikan Pemeriksaan</button>
                            </form>
                        @endif

                        <a href="{{ route('registrations.edit', $reg) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('registrations.destroy', $reg) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data pendaftaran ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <!-- Empty State yang Jelas -->
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <em>Data pendaftaran tidak ditemukan atau belum tersedia.</em>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Pagination Links dengan withQueryString -->
    <div class="d-flex justify-content-center mt-4">
        {{ $registrations->links() }}
    </div>
</div>
@endsection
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
                    <option value="Menunggu" @selected(request('status') === 'Menunggu')>Menunggu</option>
                    <option value="Diperiksa" @selected(request('status') === 'Diperiksa')>Diperiksa</option>
                    <option value="Selesai" @selected(request('status') === 'Selesai')>Selesai</option>
                    <option value="Batal" @selected(request('status') === 'Batal')>Batal</option>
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
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No.</th>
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
                    <td>{{ $reg->created_at->format('d-m-Y H:i') }}</td>
                    <td>
                        <strong>{{ $reg->patient->medical_record_number ?? '-' }}</strong><br>
                        {{ $reg->patient->name ?? '-' }}
                    </td>
                    <td>{{ $reg->doctor->name ?? '-' }}</td>
                    <td>
                        <span class="badge bg-secondary">{{ $reg->status }}</span>
                    </td>
                    <td>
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
                    <td colspan="6" class="text-center py-4">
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
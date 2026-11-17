@extends('layouts.app')

@section('title', 'Data Dokter')

@section('content')
<div class="container">
    <h1>Data Dokter</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Form Search, Filter Poli, Filter Status, dan Sorting Terpadu -->
    <form method="GET" action="{{ route('dokter.index') }}" class="mb-4">
        <div class="row g-2">
            <!-- Input Search -->
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" 
                       placeholder="Cari Nama / Kode Dokter" value="{{ request('search') }}">
            </div>

            <!-- Filter berdasarkan Poli -->
            <div class="col-md-2">
                <select name="poli_id" class="form-select">
                    <option value="">Semua Poli</option>
                    @foreach ($polis as $poli)
                        <option value="{{ $poli->id }}" @selected(request('poli_id') == $poli->id)>
                            {{ $poli->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Filter berdasarkan Status Aktif -->
            <div class="col-md-2">
                <select name="is_active" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="1" @selected(request('is_active') === '1')>Aktif</option>
                    <option value="0" @selected(request('is_active') === '0')>Non-Aktif</option>
                </select>
            </div>

            <!-- Sorting Kolom -->
            <div class="col-md-2">
                <select name="sort" class="form-select">
                    <option value="name" @selected(request('sort') === 'name')>Nama</option>
                    <option value="doctor_code" @selected(request('sort') === 'doctor_code')>Kode Dokter</option>
                    <option value="created_at" @selected(request('sort') === 'created_at')>Tanggal Input</option>
                </select>
            </div>

            <!-- Arah Sorting (ASC/DESC) -->
            <div class="col-md-3">
                <div class="input-group">
                    <select name="direction" class="form-select">
                        <option value="asc" @selected(request('direction') === 'asc')>A-Z / Terlama</option>
                        <option value="desc" @selected(request('direction') === 'desc')>Z-A / Terbaru</option>
                    </select>
                    <button type="submit" class="btn btn-primary">Terapkan</button>
                    <a href="{{ route('dokter.index') }}" class="btn btn-secondary">Reset</a>
                </div>
            </div>
        </div>
    </form>

    <a href="{{ route('dokter.create') }}" class="btn btn-primary mb-3">
        Tambah Dokter
    </a>

    <!-- Informasi Hasil Pencarian & Total Data -->
    @if (request('search'))
        <div class="mb-2">
            <span>Hasil pencarian: <strong>{{ request('search') }}</strong></span>
        </div>
    @endif
    <p class="text-muted">
        Menampilkan {{ $doctors->count() }} dari {{ $doctors->total() }} data dokter.
    </p>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No.</th>
                <th>Kode Dokter</th>
                <th>Nama</th>
                <th>Poli</th>
                <th>Spesialisasi</th>
                <th>Telepon</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($doctors as $dokter)
                <tr>
                    <!-- Penomoran Data Berkelanjutan antar Halaman -->
                    <td>{{ $doctors->firstItem() + $loop->index }}</td>
                    <td>{{ $dokter->doctor_code }}</td>
                    <td>{{ $dokter->name }}</td>
                    <td>{{ $dokter->poli->name ?? '-' }}</td>
                    <td>{{ $dokter->specialization }}</td>
                    <td>{{ $dokter->phone ?? '-' }}</td>
                    <td>
                        @if ($dokter->is_active)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Non-Aktif</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('dokter.edit', $dokter) }}"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('dokter.destroy', $dokter) }}"
                              method="POST"
                              style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus dokter ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <!-- Empty State yang Jelas -->
                <tr>
                    <td colspan="8" class="text-center py-4">
                        <em>Data dokter tidak ditemukan atau belum tersedia.</em>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Pagination Links dengan withQueryString -->
    <div class="d-flex justify-content-center mt-4">
        {{ $doctors->links() }}
    </div>
</div>
@endsection
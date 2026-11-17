@extends('layouts.app')

@section('title', 'Data Poli')

@section('content')
<div class="container">
    <h1>Data Poli</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Form Search, Filter Status, dan Sorting Terpadu -->
    <form method="GET" action="{{ route('poli.index') }}" class="mb-4">
        <div class="row g-2">
            <!-- Input Search -->
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" 
                       placeholder="Cari Nama / Kode Poli" value="{{ request('search') }}">
            </div>

            <!-- Filter Status Aktif -->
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
                    <option value="name" @selected(request('sort') === 'name')>Nama Poli</option>
                    <option value="code" @selected(request('sort') === 'code')>Kode Poli</option>
                    <option value="created_at" @selected(request('sort') === 'created_at')>Tanggal Input</option>
                </select>
            </div>

            <!-- Arah Sorting -->
            <div class="col-md-2">
                <select name="direction" class="form-select">
                    <option value="asc" @selected(request('direction') === 'asc')>A-Z / Terlama</option>
                    <option value="desc" @selected(request('direction') === 'desc')>Z-A / Terbaru</option>
                </select>
            </div>

            <!-- Tombol Aksi & Reset -->
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">Terapkan</button>
                <a href="{{ route('poli.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </div>
    </form>

    <a href="{{ route('poli.create') }}" class="btn btn-primary mb-3">
        Tambah Poli
    </a>

    <!-- Informasi Hasil Pencarian -->
    @if (request('search'))
        <div class="mb-2">
            <span>Hasil pencarian: <strong>{{ request('search') }}</strong></span>
        </div>
    @endif
    <p class="text-muted">
        Menampilkan {{ $polis->count() }} dari {{ $polis->total() }} data poli.
    </p>

    <!-- Tabel Data Poli -->
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No.</th>
                <th>Kode Poli</th>
                <th>Nama Poli</th>
                <th>Deskripsi</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($polis as $poli)
                <tr>
                    <!-- Penomoran Kontinu antar Halaman -->
                    <td>{{ $polis->firstItem() + $loop->index }}</td>
                    <td>{{ $poli->code }}</td>
                    <td>{{ $poli->name }}</td>
                    <td>{{ $poli->description ?? '-' }}</td>
                    <td>
                        @if ($poli->is_active)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Non-Aktif</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('poli.show', $poli) }}" class="btn btn-info btn-sm text-white">Detail</a>
                        <a href="{{ route('poli.edit', $poli) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('poli.destroy', $poli) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus poli ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <!-- Empty State -->
                <tr>
                    <td colspan="6" class="text-center py-4">
                        <em>Data poli tidak ditemukan atau belum tersedia.</em>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Pagination Links -->
    <div class="d-flex justify-content-center mt-4">
        {{ $polis->links() }}
    </div>
</div>
@endsection
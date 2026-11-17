@extends('layouts.app')

@section('title', 'Data Pasien')

@section('content')
<div class="container">
    <h1>Data Pasien</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Form Search, Filter, dan Sorting Terpadu (Section Q) -->
    <form method="GET" action="{{ route('pasien.index') }}" class="mb-4">
        <div class="row g-2">
            <!-- Input Search -->
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" 
                       placeholder="Cari Nama / No. RM" value="{{ request('search') }}">
            </div>

            <!-- Filter Gender -->
            <div class="col-md-2">
                <select name="gender" class="form-select">
                    <option value="">Semua Gender</option>
                    <option value="L" @selected(request('gender') === 'L')>Laki-laki</option>
                    <option value="P" @selected(request('gender') === 'P')>Perempuan</option>
                </select>
            </div>

            <!-- Sorting Kolom -->
            <div class="col-md-2">
                <select name="sort" class="form-select">
                    <option value="created_at" @selected(request('sort') === 'created_at')>Tanggal Input</option>
                    <option value="name" @selected(request('sort') === 'name')>Nama</option>
                    <option value="medical_record_number" @selected(request('sort') === 'medical_record_number')>No. RM</option>
                </select>
            </div>

            <!-- Arah Sorting (ASC/DESC) -->
            <div class="col-md-2">
                <select name="direction" class="form-select">
                    <option value="desc" @selected(request('direction') === 'desc')>Terbaru / Z-A</option>
                    <option value="asc" @selected(request('direction') === 'asc')>Terlama / A-Z</option>
                </select>
            </div>

            <!-- Tombol Action & Reset -->
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">Terapkan</button>
                <a href="{{ route('pasien.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </div>
    </form>

    <a href="{{ route('pasien.create') }}" class="btn btn-primary mb-3">
        Tambah Pasien
    </a>

    <!-- Informasi Hasil Pencarian & Total Data (Section R) -->
    @if (request('search') || request('gender'))
        <div class="mb-2">
            @if (request('search'))
                <span>Hasil pencarian: <strong>{{ request('search') }}</strong></span>
            @endif
        </div>
    @endif
    <p class="text-muted">
        Menampilkan {{ $patients->count() }} dari {{ $patients->total() }} data.
    </p>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No.</th>
                <th>No. Rekam Medis</th>
                <th>Nama</th>
                <th>Jenis Kelamin</th>
                <th>Tanggal Lahir</th>
                <th>Alamat</th>
                <th>Telepon</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($patients as $patient)
                <tr>
                    <!-- Penomoran Data Berkelanjutan antar Halaman (Section S) -->
                    <td>{{ $patients->firstItem() + $loop->index }}</td>
                    <td>{{ $patient->medical_record_number }}</td>
                    <td>{{ $patient->name }}</td>
                    <td>{{ $patient->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                    <td>{{ $patient->birth_date }}</td>
                    <td>{{ $patient->address ?? '-' }}</td>
                    <td>{{ $patient->phone ?? '-' }}</td>
                    <td>
                        <a href="{{ route('pasien.edit', $patient) }}"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('pasien.destroy', $patient) }}"
                              method="POST"
                              style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus pasien ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <!-- Empty State yang Jelas (Section R) -->
                <tr>
                    <td colspan="8" class="text-center py-4">
                        <em>Data pasien tidak ditemukan atau belum tersedia.</em>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Pagination Links dengan withQueryString (Section N, O) -->
    <div class="d-flex justify-content-center mt-4">
        {{ $patients->links() }}
    </div>
</div>
@endsection
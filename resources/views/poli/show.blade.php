@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detail Poli</h1>

    <div class="card mb-4">
        <div class="card-body">
            <table class="table">
                <tr>
                    <th style="width: 180px;">Kode Poli</th>
                    <td>{{ $poli->code }}</td>
                </tr>
                <tr>
                    <th>Nama Poli</th>
                    <td>{{ $poli->name }}</td>
                </tr>
                <tr>
                    <th>Deskripsi</th>
                    <td>{{ $poli->description ?: '-' }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        {{ $poli->is_active ? 'Aktif' : 'Tidak Aktif' }}
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <h3>Daftar Dokter</h3>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Dokter</th>
                    <th>Nama Dokter</th>
                    <th>Spesialisasi</th>
                    <th>No. Telepon</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($poli->doctors as $doctor)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $doctor->doctor_code }}</td>
                        <td>{{ $doctor->name }}</td>
                        <td>{{ $doctor->specialization }}</td>
                        <td>{{ $doctor->phone ?: '-' }}</td>
                        <td>
                            {{ $doctor->is_active ? 'Aktif' : 'Tidak Aktif' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            Belum ada dokter yang terdaftar pada Poli ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <a href="{{ route('poli.index') }}" class="btn btn-secondary">
        Kembali ke Daftar Poli
    </a>
</div>
@endsection

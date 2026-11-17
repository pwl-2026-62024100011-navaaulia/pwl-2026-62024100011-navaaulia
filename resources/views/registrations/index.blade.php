@extends('layouts.app') <!-- Sesuaikan dengan layout utama aplikasi klinik Anda -->

@section('content')
<div class="container">
    <h2>Data Pendaftaran Pasien</h2>
    <a href="{{ route('registrations.create') }}" class="btn btn-primary mb-3">Tambah Pendaftaran</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No.</th>
                <th>Tanggal</th>
                <th>Nama Pasien</th>
                <th>Dokter Tujuan</th>
                <th>Keluhan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($registrations as $registration)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <!-- Menggunakan safe operator ?-> untuk menghindari error null[cite: 7, 9] -->
                <td>{{ $registration->registration_date->format('d-m-Y') }}</td>
                <td>{{ $registration->patient?->name ?? '-' }}</td>
                <td>{{ $registration->doctor?->name ?? '-' }}</td>
                <td>{{ $registration->complaint ?? '-' }}</td>
                <td>
                    <span class="badge bg-{{ $registration->status == 'waiting' ? 'warning' : 'success' }}">
                        {{ ucfirst($registration->status) }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Belum ada data pendaftaran.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
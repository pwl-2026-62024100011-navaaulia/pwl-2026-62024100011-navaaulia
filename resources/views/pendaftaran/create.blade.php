@extends('layouts.app')

@section('title', 'Tambah Pendaftaran')

@section('content')
<div class="container">
    <h2>Tambah Pendaftaran Pasien</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('registrations.store') }}" method="POST">
        @csrf

        <!-- Pilih Pasien -->
        <div class="mb-3">
            <label for="patient_id" class="form-label">Pasien</label>
            <select name="patient_id" id="patient_id" class="form-select @error('patient_id') is-invalid @enderror" required>
                <option value="">-- Pilih Pasien --</option>
                @foreach ($patients as $patient)
                    <option value="{{ $patient->id }}" @selected(old('patient_id') == $patient->id)>
                        {{ $patient->medical_record_number }} - {{ $patient->name }}
                    </option>
                @endforeach
            </select>
            @error('patient_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Pilih Dokter -->
        <div class="mb-3">
            <label for="doctor_id" class="form-label">Dokter Tujuan</label>
            <select name="doctor_id" id="doctor_id" class="form-select @error('doctor_id') is-invalid @enderror" required>
                <option value="">-- Pilih Dokter --</option>
                @foreach ($doctors as $doctor)
                    <option value="{{ $doctor->id }}" @selected(old('doctor_id') == $doctor->id)>
                        {{ $doctor->name }} ({{ $doctor->specialization ?? 'Umum' }})
                    </option>
                @endforeach
            </select>
            @error('doctor_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Tanggal Pendaftaran (Ditambahkan agar error hilang) -->
        <div class="mb-3">
            <label for="registration_date" class="form-label">Tanggal Pendaftaran</label>
            <input type="date" name="registration_date" id="registration_date" 
                   class="form-control @error('registration_date') is-invalid @enderror" 
                   value="{{ old('registration_date', date('Y-m-d')) }}" required>
            @error('registration_date')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Status Pendaftaran -->
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                <option value="Menunggu" @selected(old('status') == 'Menunggu')>Menunggu</option>
                <option value="Diperiksa" @selected(old('status') == 'Diperiksa')>Diperiksa</option>
                <option value="Selesai" @selected(old('status') == 'Selesai')>Selesai</option>
                <option value="Batal" @selected(old('status') == 'Batal')>Batal</option>
            </select>
            @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Simpan Pendaftaran</button>
        <a href="{{ route('registrations.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
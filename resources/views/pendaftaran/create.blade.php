@extends('layouts.app')

@section('title', 'Tambah Pendaftaran')

@section('content')
<div class="container">
    <h2>Tambah Pendaftaran Pasien</h2>

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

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

        <!-- Pilih Dokter Aktif -->
        <div class="mb-3">
            <label for="doctor_id" class="form-label">Dokter Tujuan (Aktif)</label>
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

        <!-- Tanggal Pendaftaran -->
        <div class="mb-3">
            <label for="registration_date" class="form-label">Tanggal Pendaftaran</label>
            <input type="date" name="registration_date" id="registration_date"
                   class="form-control @error('registration_date') is-invalid @enderror"
                   value="{{ old('registration_date', date('Y-m-d')) }}" required>
            @error('registration_date')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Keluhan -->
        <div class="mb-3">
            <label for="complaint" class="form-label">Keluhan</label>
            <textarea name="complaint" id="complaint" rows="3"
                      class="form-control @error('complaint') is-invalid @enderror"
                      placeholder="Masukkan keluhan pasien (opsional)">{{ old('complaint') }}</textarea>
            @error('complaint')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Simpan Pendaftaran</button>
        <a href="{{ route('registrations.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
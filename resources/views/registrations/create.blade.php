@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Form Pendaftaran Pasien</h2>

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

        <!-- Pilihan Pasien -->
        <div class="mb-3">
            <label for="patient_id" class="form-label">Pasien</label>
            <select name="patient_id" id="patient_id" class="form-control" required>
                <option value="">-- Pilih Pasien --</option>
                @foreach ($patients as $patient)
                    <option value="{{ $patient->id }}" @selected(old('patient_id') == $patient->id)>
                        {{ $patient->name }} ({{ $patient->patient_code ?? '' }})
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Pilihan Dokter -->
        <div class="mb-3">
            <label for="doctor_id" class="form-label">Dokter Tujuan</label>
            <select name="doctor_id" id="doctor_id" class="form-control" required>
                <option value="">-- Pilih Dokter --</option>
                @foreach ($doctors as $doctor)
                    <option value="{{ $doctor->id }}" @selected(old('doctor_id') == $doctor->id)>
                        {{ $doctor->name }} - {{ $doctor->specialization }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Tanggal Pendaftaran -->
        <div class="mb-3">
            <label for="registration_date" class="form-label">Tanggal Pendaftaran</label>
            <input type="date" name="registration_date" id="registration_date" class="form-control" value="{{ old('registration_date', date('Y-m-d')) }}" required>
        </div>

        <!-- Keluhan -->
        <div class="mb-3">
            <label for="complaint" class="form-label">Keluhan</label>
            <textarea name="complaint" id="complaint" class="form-control" rows="3">{{ old('complaint') }}</textarea>
        </div>

        <!-- Status -->
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-control" required>
                <option value="waiting" @selected(old('status') == 'waiting')>Waiting</option>
                <option value="examined" @selected(old('status') == 'examined')>Examined</option>
                <option value="finished" @selected(old('status') == 'finished')>Finished</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Simpan Pendaftaran</button>
        <a href="{{ route('registrations.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
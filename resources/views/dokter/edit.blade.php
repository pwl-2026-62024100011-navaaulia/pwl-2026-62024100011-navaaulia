```php
@extends('layouts.app')

@section('title', 'Edit Dokter')

@section('content')
<div class="container">

    <h1 class="mb-4">Edit Dokter</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang dimasukkan.</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('dokter.update', $dokter) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="doctor_code" class="form-label">Kode Dokter</label>
                    <input type="text" id="doctor_code" name="doctor_code"
                           class="form-control"
                           value="{{ old('doctor_code', $dokter->doctor_code) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Dokter</label>
                    <input type="text" id="name" name="name"
                           class="form-control"
                           value="{{ old('name', $dokter->name) }}" required>
                </div>

                <div class="mb-3">
                    <label for="specialization" class="form-label">Spesialisasi</label>
                    <input type="text" id="specialization" name="specialization"
                           class="form-control"
                           value="{{ old('specialization', $dokter->specialization) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">No. Telepon</label>
                    <input type="text" id="phone" name="phone"
                           class="form-control"
                           value="{{ old('phone', $dokter->phone) }}">
                </div>

                <div class="mb-3">
                    <label for="poli_id" class="form-label">Poli</label>
                    <select id="poli_id" name="poli_id" class="form-select" required>
                        <option value="">-- Pilih Poli --</option>
                        @foreach ($polis as $poli)
                            <option value="{{ $poli->id }}"
                                @selected((string) old('poli_id', $dokter->poli_id) === (string) $poli->id)>
                                {{ $poli->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-check mb-4">
                    <input type="checkbox" id="is_active" name="is_active"
                           value="1" class="form-check-input"
                           @checked((bool) old('is_active', $dokter->is_active))>
                    <label for="is_active" class="form-check-label">
                        Dokter Aktif
                    </label>
                </div>

                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="{{ route('dokter.index') }}"
                   class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>

</div>
@endsection
```
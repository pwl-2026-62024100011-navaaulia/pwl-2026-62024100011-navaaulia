```php
@extends('layouts.app')

@section('title', 'Tambah Dokter')

@section('content')
<div class="container">

    <h1 class="mb-4">Tambah Dokter</h1>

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
            <form action="{{ route('dokter.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="doctor_code" class="form-label">Kode Dokter</label>
                    <input type="text" id="doctor_code" name="doctor_code"
                           class="form-control"
                           value="{{ old('doctor_code') }}" required>
                </div>

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Dokter</label>
                    <input type="text" id="name" name="name"
                           class="form-control"
                           value="{{ old('name') }}" required>
                </div>

                <div class="mb-3">
                    <label for="specialization" class="form-label">Spesialisasi</label>
                    <input type="text" id="specialization" name="specialization"
                           class="form-control"
                           value="{{ old('specialization') }}" required>
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">No. Telepon</label>
                    <input type="text" id="phone" name="phone"
                           class="form-control"
                           value="{{ old('phone') }}">
                </div>

                <div class="mb-3">
                    <label for="poli_id" class="form-label">Poli</label>
                    <select id="poli_id" name="poli_id" class="form-select" required>
                        <option value="">-- Pilih Poli --</option>
                        @foreach ($polis as $poli)
                            <option value="{{ $poli->id }}"
                                @selected(old('poli_id') == $poli->id)>
                                {{ $poli->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-check mb-4">
                    <input type="checkbox" id="is_active" name="is_active"
                           value="1" class="form-check-input"
                           @checked(old('is_active', '1') == '1')>
                    <label for="is_active" class="form-check-label">
                        Dokter Aktif
                    </label>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('dokter.index') }}"
                   class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>

</div>
@endsection
```

@extends('layouts.app')

@section('title', 'Tambah Poli')

@section('content')
<div class="container">
    <h1>Tambah Poli</h1>

    <form action="{{ route('poli.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="code" class="form-label">Kode Poli</label>
            <input type="text" name="code" id="code"
                   class="form-control"
                   value="{{ old('code') }}">

            @error('code')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Nama Poli</label>
            <input type="text" name="name" id="name"
                   class="form-control"
                   value="{{ old('name') }}">

            @error('name')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi</label>
            <textarea name="description" id="description"
                      class="form-control">{{ old('description') }}</textarea>

            @error('description')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="is_active" id="is_active"
                   class="form-check-input" value="1"
                   {{ old('is_active', '1') ? 'checked' : '' }}>

            <label for="is_active" class="form-check-label">
                Poli Aktif
            </label>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>

        <a href="{{ route('poli.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>
@endsection

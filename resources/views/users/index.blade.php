@extends('layouts.app')

@section('title', 'Manajemen Akun')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <p class="text-muted mb-0">Akses khusus <strong>super_admin</strong></p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title mb-0">Tambah Akun Baru</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('users.store') }}" class="row g-2 align-items-center">
                @csrf
                <div class="col-md-2">
                    <input type="text" name="name" class="form-control" placeholder="Nama lengkap" value="{{ old('name') }}" required>
                </div>
                <div class="col-md-2">
                    <input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}" required>
                </div>
                <div class="col-md-2">
                    <select name="role" class="form-select" required>
                        <option value="registration" @selected(old('role') === 'registration')>registration</option>
                        <option value="admin" @selected(old('role') === 'admin')>admin</option>
                        <option value="super_admin" @selected(old('role') === 'super_admin')>super_admin</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="password" name="password" class="form-control" placeholder="Password (min 8)" required>
                </div>
                <div class="col-md-2">
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Konfirmasi password" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Simpan Akun</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title mb-0">Daftar Akun</h3>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role Saat Ini</th>
                        <th>Ubah Role</th>
                        <th>Reset Password</th>
                        <th>Hapus</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td><strong>{{ $user->role }}</strong></td>
                            <td>
                                <form method="POST" action="{{ route('users.update-role', $user) }}" class="d-flex gap-1 align-items-center">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role" class="form-select form-select-sm" style="width: auto;">
                                        <option value="registration" @selected($user->role === 'registration')>registration</option>
                                        <option value="admin" @selected($user->role === 'admin')>admin</option>
                                        <option value="super_admin" @selected($user->role === 'super_admin')>super_admin</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-outline-primary">Simpan</button>
                                </form>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('users.reset-password', $user) }}" class="d-flex gap-1 align-items-center flex-wrap">
                                    @csrf
                                    @method('PATCH')
                                    <input type="password" name="password" class="form-control form-control-sm" style="width: 130px;" placeholder="Password baru" required>
                                    <input type="password" name="password_confirmation" class="form-control form-control-sm" style="width: 130px;" placeholder="Ulangi password" required>
                                    <button type="submit" class="btn btn-sm btn-outline-warning">Reset</button>
                                </form>
                            </td>
                            <td>
                                @if (auth()->id() !== $user->id)
                                    <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Hapus akun {{ $user->email }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                @else
                                    <small class="text-muted">Akun aktif</small>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada data akun.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
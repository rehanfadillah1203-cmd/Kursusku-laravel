@extends('layouts.app')

@section('title', 'Kelola Akun - KursusKu Pisang Pride')

@section('content')
@if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
@if (session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
@if ($errors->any())
    <div class="alert alert-warning"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<div class="card shadow-sm form-card mb-4">
    <div class="card-header form-card-header"><h1 class="h5 mb-0">Tambah Akun</h1></div>
    <div class="card-body">
        <form method="POST" action="{{ route('users.store') }}" class="row g-2">
            @csrf
            <div class="col-md-3"><input name="name" class="form-control" placeholder="Nama" value="{{ old('name') }}"></div>
            <div class="col-md-3"><input name="email" type="email" class="form-control" placeholder="Email" value="{{ old('email') }}"></div>
            <div class="col-md-2"><input name="password" type="password" class="form-control" placeholder="Password"></div>
            <div class="col-md-2">
                <select name="role" class="form-select">
                    <option value="operator">Operator</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-success w-100">Tambah</button></div>
        </form>
    </div>
</div>

<div class="card shadow-sm form-card">
    <div class="card-header form-card-header"><h1 class="h5 mb-0">Daftar Akun</h1></div>
    <div class="card-body table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach ($users as $u)
                    <tr>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td>
                            <form method="POST" action="{{ route('users.update', $u) }}" class="d-flex gap-1">
                                @csrf @method('PUT')
                                <select name="role" class="form-select form-select-sm">
                                    <option value="admin" @selected($u->role === 'admin')>Admin</option>
                                    <option value="operator" @selected($u->role === 'operator')>Operator</option>
                                </select>
                                <button class="btn btn-sm btn-outline-warning">Simpan</button>
                            </form>
                        </td>
                        <td>
                            @if ($u->id !== auth()->id())
                                <form method="POST" action="{{ route('users.destroy', $u) }}"
                                      onsubmit="return confirm('Hapus akun ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @else
                                <span class="text-muted small">Akun Anda</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
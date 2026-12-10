@extends('layouts.app')

@section('title', 'Daftar Kursus')

@section('content')
@php($isAdmin = auth()->check() && auth()->user()->isAdmin())
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h1 class="h3 mb-1">Daftar Kursus</h1>
            <p class="text-muted mb-0">Data diambil dari MySQL melalui Eloquent.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @if (auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isOperator()))
                <a href="{{ route('courses.export.csv', request()->only('q', 'status')) }}"
                   class="btn btn-outline-success">Export CSV</a>
                <a href="{{ route('courses.export.pdf', request()->only('q', 'status')) }}"
                   class="btn btn-outline-danger">Export PDF</a>
            @endif
            @if ($isAdmin)
                <a href="{{ route('courses.create') }}" class="btn btn-primary">+ Tambah Kursus</a>
            @endif
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('courses.index') }}" class="row g-2 mb-3">
        <div class="col-md-6">
            <input type="search" id="live-search" name="q" value="{{ $search }}"
                   class="form-control" placeholder="Cari kode atau nama kursus">
        </div>
        <div class="col-md-3">
            <select name="status" id="status-filter" class="form-select">
                <option value="">Semua status</option>
                <option value="open" @selected($status === 'open')>Open</option>
                <option value="closed" @selected($status === 'closed')>Closed</option>
                <option value="draft" @selected($status === 'draft')>Draft</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-success">Cari</button>
            <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Logo</th><th>Kode</th><th>Nama</th><th>Biaya</th><th>Kuota</th>
                            <th>Mulai</th><th>Status</th><th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($courses as $course)
                            <tr>
                                <td>@include('courses._logo', ['course' => $course])</td>
                                <td>{{ $course->code }}</td>
                                <td>{{ $course->name }}</td>
                                <td>Rp {{ number_format($course->fee, 0, ',', '.') }}</td>
                                <td>{{ $course->quota }}</td>
                                <td>{{ $course->start_date?->format('d/m/Y') }}</td>
                                <td>{{ ucfirst($course->status) }}</td>
                                <td>
                                    <div class="d-flex gap-1 flex-wrap">
                                        <a href="{{ route('courses.show', $course) }}"
                                           class="btn btn-sm btn-outline-primary">Detail</a>

                                        @if ($isAdmin)
                                            <a href="{{ route('courses.edit', $course) }}"
                                               class="btn btn-sm btn-outline-warning">Edit</a>

                                            <form method="POST" action="{{ route('courses.destroy', $course) }}"
                                                  onsubmit="return confirm('Hapus kursus ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    Tidak ada kursus yang sesuai pencarian/filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <small class="text-muted">
            Menampilkan {{ $courses->firstItem() ?? 0 }}-{{ $courses->lastItem() ?? 0 }}
            dari {{ $courses->total() }} kursus
        </small>
        {{ $courses->links() }}
    </div>
</div>
@endsection
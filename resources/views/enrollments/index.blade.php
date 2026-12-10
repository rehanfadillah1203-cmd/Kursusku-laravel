@extends('layouts.app')

@section('title', 'Laporan Enrollment - KursusKu Pisang Pride')

@section('content')
<div class="card shadow-sm form-card">
    <div class="card-header form-card-header d-flex justify-content-between align-items-center">
        <h1 class="h4 mb-0">Laporan Enrollment</h1>
        <div class="d-flex gap-2">
            <a href="{{ route('enrollments.export.csv') }}" class="btn btn-sm btn-outline-dark">Export CSV</a>
            <a href="{{ route('enrollments.export.pdf') }}" class="btn btn-sm btn-outline-dark">Export PDF</a>
        </div>
    </div>
    <div class="card-body">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Participant</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        @if (auth()->user()->isAdmin())
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($enrollments as $enrollment)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $enrollment->participant->name }}</td>
                            <td>{{ $enrollment->participant->email }}</td>
                            <td>{{ $enrollment->course->code }} - {{ $enrollment->course->name }}</td>
                            <td><span class="badge text-bg-warning">{{ $enrollment->status }}</span></td>
                            <td>{{ $enrollment->created_at->format('d M Y') }}</td>
                            @if (auth()->user()->isAdmin())
                                <td>
                                    <form method="POST" action="{{ route('enrollments.destroy', $enrollment) }}"
                                          onsubmit="return confirm('Hapus enrollment ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary">Belum ada data enrollment.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
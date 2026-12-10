@extends('layouts.app')

@section('title', 'Data Participant - KursusKu Pisang Pride')

@section('content')
<div class="card shadow-sm form-card">
    <div class="card-header form-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h1 class="h4 mb-0">Data Participant</h1>
        <div class="d-flex gap-2">
            <a href="{{ route('participants.export.csv') }}" class="btn btn-sm btn-outline-success">Export CSV</a>
            <a href="{{ route('participants.export.pdf') }}" class="btn btn-sm btn-outline-danger">Export PDF</a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>Foto</th><th>Nama</th><th>Email</th><th>No. HP</th><th>Enrollment</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($participants as $p)
                        <tr>
                            <td><img src="{{ $p->photo_url }}" alt="Foto {{ $p->name }}" width="48" height="48"
                                     class="rounded-circle" style="object-fit:cover"></td>
                            <td>{{ $p->name }}</td>
                            <td>{{ $p->email }}</td>
                            <td>{{ $p->phone }}</td>
                            <td>{{ $p->enrollments_count }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('participants.edit', $p) }}"
                                       class="btn btn-sm btn-outline-success">Edit</a>

                                    @if (auth()->user()->isAdmin())
                                        <form method="POST" action="{{ route('participants.destroy', $p) }}"
                                              onsubmit="return confirm('Hapus participant ini?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada participant.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $participants->links() }}</div>
    </div>
</div>
@endsection
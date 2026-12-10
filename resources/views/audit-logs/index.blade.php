@extends('layouts.app')

@section('title', 'Audit Log - KursusKu Pisang Pride')

@section('content')
<div class="card shadow-sm form-card">
    <div class="card-header form-card-header d-flex justify-content-between align-items-center">
        <h1 class="h4 mb-0">Audit Log Aktivitas</h1>
        <a href="{{ route('audit-logs.export.csv') }}" class="btn btn-sm btn-success">Export CSV</a>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('audit-logs.index') }}" class="row g-2 mb-3">
            <div class="col-md-5">
                <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Cari deskripsi">
            </div>
            <div class="col-md-3">
                <select name="action" class="form-select">
                    <option value="">Semua aksi</option>
                    @foreach ($actions as $a)
                        <option value="{{ $a }}" @selected($action === $a)>{{ $a }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button class="btn btn-success">Filter</button>
                <a href="{{ route('audit-logs.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr><th>Waktu</th><th>Pengguna</th><th>Aksi</th><th>Objek</th><th>Deskripsi</th><th>IP</th></tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td class="text-nowrap">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                            <td>{{ $log->user?->name ?? 'Pengunjung / sistem' }}</td>
                            <td>
                                <span class="badge {{ match ($log->action) {
                                    'create' => 'text-bg-success',
                                    'update' => 'text-bg-warning',
                                    'delete', 'login_failed' => 'text-bg-danger',
                                    default => 'text-bg-secondary',
                                } }}">{{ $log->action }}</span>
                            </td>
                            <td>{{ $log->model ? $log->model . ' #' . $log->model_id : '-' }}</td>
                            <td>{{ $log->description }}</td>
                            <td>{{ $log->ip_address }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada aktivitas tercatat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $logs->links() }}</div>
    </div>
</div>
@endsection
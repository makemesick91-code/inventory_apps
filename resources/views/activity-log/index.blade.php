@extends('layouts.app')
@section('title', 'Activity Log')
@section('breadcrumb')
    <li class="breadcrumb-item active">Activity Log</li>
@endsection

@section('content')
<div class="page-header"><h4><i class="fas fa-history me-2"></i>Activity Log</h4><p class="text-muted mb-0">Riwayat semua aktivitas pengguna dalam sistem</p></div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari aktivitas..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="user_id" class="form-select form-select-sm">
                    <option value="">Semua User</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2"><input type="date" name="tanggal_dari" class="form-control form-control-sm" value="{{ request('tanggal_dari') }}"></div>
            <div class="col-md-2"><input type="date" name="tanggal_sampai" class="form-control form-control-sm" value="{{ request('tanggal_sampai') }}"></div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary flex-fill"><i class="fas fa-search me-1"></i>Filter</button>
                <a href="{{ route('activity-log.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>Waktu</th><th>User</th><th>Aktivitas</th><th>Model</th><th>IP Address</th></tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td class="small text-muted" style="white-space:nowrap">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                        <td>
                            <div class="small fw-semibold">{{ $log->user?->name ?? 'System' }}</div>
                            <div class="text-muted" style="font-size:0.72rem">{{ $log->user?->role?->name ?? '-' }}</div>
                        </td>
                        <td>
                            <span class="badge py-1 px-2 @if(str_contains($log->aksi, 'Hapus')) bg-danger @elseif(str_contains($log->aksi, 'Tambah')) badge-normal @elseif(str_contains($log->aksi, 'Update')) badge-menipis @else bg-secondary @endif" style="font-size:0.75rem">
                                {{ $log->aksi }}
                            </span>
                        </td>
                        <td class="small text-muted">
                            @if($log->model)
                                {{ $log->model }} @if($log->model_id)<span class="text-muted">#{{ $log->model_id }}</span>@endif
                            @else -
                            @endif
                        </td>
                        <td class="small text-muted">{{ $log->ip_address ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada activity log</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">{{ $logs->links() }}</div>
</div>
@endsection

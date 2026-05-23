@extends('layouts.app')
@section('title', 'Dashboard')
@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="page-header">
    <h4><i class="fas fa-tachometer-alt me-2"></i>Dashboard</h4>
    <p class="text-muted mb-0">Selamat datang, <strong>{{ auth()->user()->name }}</strong>! Berikut ringkasan inventori klinik.</p>
</div>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card stat-card green h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="icon" style="background:#e8f5ee"><i class="fas fa-boxes" style="color:#2E8B57"></i></div>
                <div>
                    <div class="fs-3 fw-bold" style="color:#2E8B57">{{ number_format($stats['total_barang']) }}</div>
                    <div class="text-muted small">Total Barang</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card yellow h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="icon" style="background:#fff8e1"><i class="fas fa-exclamation-triangle" style="color:#FFC107"></i></div>
                <div>
                    <div class="fs-3 fw-bold" style="color:#e0a800">{{ number_format($stats['stok_menipis']) }}</div>
                    <div class="text-muted small">Stok Menipis</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card blue h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="icon" style="background:#e7f3ff"><i class="fas fa-arrow-circle-down" style="color:#0d6efd"></i></div>
                <div>
                    <div class="fs-3 fw-bold text-primary">{{ number_format($stats['masuk_hari_ini']) }}</div>
                    <div class="text-muted small">Masuk Hari Ini</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card red h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="icon" style="background:#ffeef0"><i class="fas fa-arrow-circle-up" style="color:#dc3545"></i></div>
                <div>
                    <div class="fs-3 fw-bold text-danger">{{ number_format($stats['keluar_hari_ini']) }}</div>
                    <div class="text-muted small">Keluar Hari Ini</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- Chart -->
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header py-3" style="background:#fff">
                <h6 class="mb-0 fw-bold"><i class="fas fa-chart-line me-2" style="color:#2E8B57"></i>Grafik Stok 6 Bulan Terakhir</h6>
            </div>
            <div class="card-body">
                <canvas id="stockChart" height="100"></canvas>
            </div>
        </div>
    </div>

    <!-- Kategori Stats -->
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header py-3" style="background:#fff">
                <h6 class="mb-0 fw-bold"><i class="fas fa-tags me-2" style="color:#2E8B57"></i>Barang per Kategori</h6>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="kategoriChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Stok Menipis -->
    <div class="col-md-7">
        <div class="card">
            <div class="card-header py-3 d-flex justify-content-between align-items-center" style="background:#fff">
                <h6 class="mb-0 fw-bold"><i class="fas fa-exclamation-triangle me-2 text-warning"></i>Stok Menipis / Habis</h6>
                <a href="{{ route('barang.index', ['status' => 'menipis']) }}" class="btn btn-sm btn-outline-warning">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                @if($stokMenipis->isEmpty())
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-check-circle text-success fs-2"></i>
                        <p class="mt-2 mb-0">Semua stok dalam kondisi aman!</p>
                    </div>
                @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Barang</th>
                                <th>Stok</th>
                                <th>Min</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stokMenipis as $b)
                            <tr>
                                <td>
                                    <div class="fw-semibold small">{{ $b->nama }}</div>
                                    <div class="text-muted" style="font-size:0.75rem">{{ $b->kode }}</div>
                                </td>
                                <td>
                                    <span class="fw-bold {{ $b->stok <= 0 ? 'text-danger' : 'text-warning' }}">
                                        {{ number_format($b->stok, 2) }}
                                    </span>
                                    <small class="text-muted">{{ $b->satuan?->singkatan }}</small>
                                </td>
                                <td><span class="text-muted small">{{ $b->stok_minimum }}</span></td>
                                <td>
                                    @if($b->stok <= 0)
                                        <span class="badge badge-habis">Habis</span>
                                    @else
                                        <span class="badge badge-menipis">Menipis</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Aktivitas Terakhir -->
    <div class="col-md-5">
        <div class="card">
            <div class="card-header py-3 d-flex justify-content-between align-items-center" style="background:#fff">
                <h6 class="mb-0 fw-bold"><i class="fas fa-history me-2" style="color:#2E8B57"></i>Aktivitas Terakhir</h6>
                @if(auth()->user()->isSuperAdmin())
                <a href="{{ route('activity-log.index') }}" class="btn btn-sm btn-outline-secondary">Semua</a>
                @endif
            </div>
            <div class="card-body p-0">
                @forelse($aktivitasTerakhir as $log)
                <div class="d-flex align-items-start gap-2 px-3 py-2 border-bottom">
                    <div style="width:8px;height:8px;background:#2E8B57;border-radius:50%;margin-top:6px;flex-shrink:0"></div>
                    <div>
                        <div class="small fw-semibold">{{ $log->aksi }}</div>
                        <div class="text-muted" style="font-size:0.72rem">
                            {{ $log->user?->name ?? 'System' }} &bull; {{ $log->created_at->diffForHumans() }}
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-inbox fs-3"></i>
                    <p class="mt-2 mb-0 small">Belum ada aktivitas</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Stock Chart
const ctx = document.getElementById('stockChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: @json($chartData['months']),
        datasets: [{
            label: 'Stok Masuk',
            data: @json($chartData['masukData']),
            borderColor: '#2E8B57',
            backgroundColor: 'rgba(46,139,87,0.1)',
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#2E8B57',
            pointRadius: 4,
        }, {
            label: 'Stok Keluar',
            data: @json($chartData['keluarData']),
            borderColor: '#FFC107',
            backgroundColor: 'rgba(255,193,7,0.1)',
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#FFC107',
            pointRadius: 4,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'top' } },
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
    }
});

// Kategori Chart
const ctx2 = document.getElementById('kategoriChart').getContext('2d');
new Chart(ctx2, {
    type: 'doughnut',
    data: {
        labels: @json($kategoriStats->pluck('nama')),
        datasets: [{
            data: @json($kategoriStats->pluck('barang_count')),
            backgroundColor: ['#2E8B57','#FFC107','#0d6efd','#dc3545','#6f42c1','#fd7e14','#20c997','#e83e8c'],
            borderWidth: 2,
            borderColor: '#fff',
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom', labels: { font: { size: 11 }, padding: 10 } }
        }
    }
});
</script>
@endpush

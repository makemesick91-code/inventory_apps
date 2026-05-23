<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Inventori Klinik Gigi Daengtisia</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #2E8B57;
            --primary-dark: #1e6b3e;
            --primary-light: #e8f5ee;
            --secondary: #FFC107;
            --secondary-dark: #e0a800;
            --sidebar-width: 260px;
        }
        body { background: #f0f4f0; font-family: 'Segoe UI', sans-serif; }

        /* Sidebar */
        #sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: linear-gradient(180deg, var(--primary-dark) 0%, var(--primary) 100%);
            position: fixed;
            top: 0; left: 0;
            z-index: 1000;
            transition: all 0.3s;
            box-shadow: 4px 0 15px rgba(0,0,0,0.15);
        }
        #sidebar .sidebar-brand {
            padding: 1.5rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            background: rgba(0,0,0,0.15);
        }
        #sidebar .sidebar-brand h6 {
            color: var(--secondary);
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 0;
        }
        #sidebar .sidebar-brand p { color: rgba(255,255,255,0.7); font-size: 0.75rem; margin: 0; }

        #sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 0.65rem 1.25rem;
            border-radius: 8px;
            margin: 2px 8px;
            transition: all 0.2s;
            font-size: 0.875rem;
        }
        #sidebar .nav-link:hover, #sidebar .nav-link.active {
            background: rgba(255,255,255,0.15);
            color: #fff;
        }
        #sidebar .nav-link.active { background: var(--secondary); color: #1a1a1a !important; font-weight: 600; }
        #sidebar .nav-link i { width: 20px; text-align: center; margin-right: 8px; }
        #sidebar .nav-section {
            font-size: 0.7rem;
            color: rgba(255,255,255,0.4);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            padding: 1rem 1.25rem 0.3rem;
            font-weight: 600;
        }

        /* Main Content */
        #main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: all 0.3s;
        }

        /* Topbar */
        .topbar {
            background: #fff;
            padding: 0.75rem 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            position: sticky;
            top: 0;
            z-index: 999;
        }

        /* Cards */
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 15px rgba(0,0,0,0.07); }
        .card-header { border-radius: 12px 12px 0 0 !important; border-bottom: none; }

        /* Stat Cards */
        .stat-card { border-left: 4px solid; transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-3px); }
        .stat-card.green { border-color: var(--primary); }
        .stat-card.yellow { border-color: var(--secondary); }
        .stat-card.red { border-color: #dc3545; }
        .stat-card.blue { border-color: #0d6efd; }
        .stat-card .icon { width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; }

        /* Badges & Pills */
        .badge-menipis { background: #fff3cd; color: #856404; }
        .badge-habis { background: #f8d7da; color: #842029; }
        .badge-normal { background: var(--primary-light); color: var(--primary-dark); }

        /* Tables */
        .table-hover tbody tr:hover { background: var(--primary-light); }

        /* Buttons */
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); }
        .btn-warning { background: var(--secondary); border-color: var(--secondary); color: #1a1a1a; }

        /* Mobile */
        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.show { transform: translateX(0); }
            #main-content { margin-left: 0; }
        }

        /* Scrollbar */
        #sidebar { overflow-y: auto; }
        #sidebar::-webkit-scrollbar { width: 4px; }
        #sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 4px; }

        /* Overlay for mobile */
        #sidebar-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 999;
        }
        @media (max-width: 768px) { #sidebar-overlay.show { display: block; } }

        .page-header { margin-bottom: 1.5rem; }
        .page-header h4 { color: var(--primary-dark); font-weight: 700; }

        .alert { border-radius: 10px; border: none; }
        .form-control:focus, .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 0.2rem rgba(46,139,87,0.15); }

        /* Notification badge */
        .notif-dot { position: absolute; top: -4px; right: -4px; width: 8px; height: 8px; background: #dc3545; border-radius: 50%; }

        /* Btn xs */
        .btn-xs { padding: 0.2rem 0.4rem; font-size: 0.75rem; }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Sidebar Overlay (mobile) -->
    <div id="sidebar-overlay" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <nav id="sidebar">
        <div class="sidebar-brand">
            <div class="d-flex align-items-center gap-2">
                <div style="width:38px;height:38px;background:var(--secondary);border-radius:8px;display:flex;align-items:center;justify-content:center;">
                    <i class="fas fa-tooth text-dark"></i>
                </div>
                <div>
                    <h6>Klinik Gigi</h6>
                    <p>Daengtisia</p>
                </div>
            </div>
        </div>

        <div class="py-2">
            <div class="nav-section">Utama</div>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>

            <div class="nav-section">Inventori</div>
            <a href="{{ route('barang.index') }}" class="nav-link {{ request()->routeIs('barang.*') ? 'active' : '' }}">
                <i class="fas fa-boxes"></i> Data Barang
            </a>
            <a href="{{ route('stok-masuk.index') }}" class="nav-link {{ request()->routeIs('stok-masuk.*') ? 'active' : '' }}">
                <i class="fas fa-arrow-circle-down text-success"></i> Stok Masuk
            </a>
            <a href="{{ route('stok-keluar.index') }}" class="nav-link {{ request()->routeIs('stok-keluar.*') ? 'active' : '' }}">
                <i class="fas fa-arrow-circle-up text-warning"></i> Stok Keluar
            </a>
            <a href="{{ route('mutasi.index') }}" class="nav-link {{ request()->routeIs('mutasi.*') ? 'active' : '' }}">
                <i class="fas fa-exchange-alt"></i> Riwayat Mutasi
            </a>

            <div class="nav-section">Master Data</div>
            <a href="{{ route('kategori.index') }}" class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                <i class="fas fa-tags"></i> Kategori
            </a>
            <a href="{{ route('satuan.index') }}" class="nav-link {{ request()->routeIs('satuan.*') ? 'active' : '' }}">
                <i class="fas fa-ruler"></i> Satuan
            </a>
            <a href="{{ route('supplier.index') }}" class="nav-link {{ request()->routeIs('supplier.*') ? 'active' : '' }}">
                <i class="fas fa-truck"></i> Supplier
            </a>
            @if(!auth()->user()->isStaffKlinik())
            <a href="{{ route('cabang.index') }}" class="nav-link {{ request()->routeIs('cabang.*') ? 'active' : '' }}">
                <i class="fas fa-hospital"></i> Cabang
            </a>
            <a href="{{ route('ruang-dental.index') }}" class="nav-link {{ request()->routeIs('ruang-dental.*') ? 'active' : '' }}">
                <i class="fas fa-door-open"></i> Ruang Dental
            </a>
            @endif

            <div class="nav-section">Laporan</div>
            <a href="{{ route('laporan.stok') }}" class="nav-link {{ request()->routeIs('laporan.stok') ? 'active' : '' }}">
                <i class="fas fa-chart-bar"></i> Laporan Stok
            </a>
            <a href="{{ route('laporan.masuk') }}" class="nav-link {{ request()->routeIs('laporan.masuk') ? 'active' : '' }}">
                <i class="fas fa-file-alt"></i> Laporan Masuk
            </a>
            <a href="{{ route('laporan.keluar') }}" class="nav-link {{ request()->routeIs('laporan.keluar') ? 'active' : '' }}">
                <i class="fas fa-file-alt"></i> Laporan Keluar
            </a>

            @if(auth()->user()->isSuperAdmin())
            <div class="nav-section">Administrasi</div>
            <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <i class="fas fa-users-cog"></i> Manajemen User
            </a>
            <a href="{{ route('activity-log.index') }}" class="nav-link {{ request()->routeIs('activity-log.*') ? 'active' : '' }}">
                <i class="fas fa-history"></i> Activity Log
            </a>
            @endif
        </div>
    </nav>

    <!-- Main Content -->
    <div id="main-content">
        <!-- Topbar -->
        <div class="topbar d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-outline-secondary" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <nav aria-label="breadcrumb" class="d-none d-md-block">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none" style="color:var(--primary)">Home</a></li>
                        @yield('breadcrumb')
                    </ol>
                </nav>
            </div>

            <div class="d-flex align-items-center gap-2">
                <!-- Notif Stok Menipis -->
                @php $stokMenipis = \App\Models\Barang::whereColumn('stok','<=','stok_minimum')->where('stok_minimum','>',0)->count(); @endphp
                @if($stokMenipis > 0)
                <div class="position-relative me-1">
                    <a href="{{ route('barang.index', ['status' => 'menipis']) }}" class="btn btn-sm btn-outline-warning">
                        <i class="fas fa-bell"></i>
                        <span class="badge bg-danger ms-1">{{ $stokMenipis }}</span>
                    </a>
                </div>
                @endif

                <!-- User Menu -->
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                        @if(auth()->user()->foto)
                            <img src="{{ Storage::url(auth()->user()->foto) }}" class="rounded-circle" width="28" height="28" style="object-fit:cover">
                        @else
                            <div style="width:28px;height:28px;background:var(--primary);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:12px;font-weight:700;">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @endif
                        <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow">
                        <li><h6 class="dropdown-header">{{ auth()->user()->role?->name }}</h6></li>
                        <li><a class="dropdown-item" href="{{ route('profile') }}"><i class="fas fa-user me-2"></i>Profil Saya</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger"><i class="fas fa-sign-out-alt me-2"></i>Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Page Content -->
        <div class="p-3 p-md-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
            document.getElementById('sidebar-overlay').classList.toggle('show');
        }

        // Initialize DataTables
        $(document).ready(function() {
            if ($('.datatable').length) {
                $('.datatable').DataTable({
                    language: {
                        url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
                    },
                    pageLength: 15,
                    responsive: true
                });
            }
        });

        // SweetAlert for delete
        $(document).on('submit', '.form-delete', function(e) {
            e.preventDefault();
            var form = this;
            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: 'Data yang dihapus tidak dapat dikembalikan!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        });

        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
    </script>
    @stack('scripts')
</body>
</html>

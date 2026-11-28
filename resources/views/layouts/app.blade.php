<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sistem Administrasi') — APLIKASI PEMBAYARAN SPP SMK JAKARTA PUSAT 1</title>

    <!-- Google Font: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5.3 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Chart.js for High-End Financial Visualizations -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <style>
        :root {
            /* Dribbble Finance & Enterprise Design Tokens */
            --bg-body: #f8fafc;
            --bg-sidebar: #0b132b;
            --bg-sidebar-hover: #1c2541;
            --bg-sidebar-active: #2563eb;
            --card-bg: #ffffff;
            --card-border: #e2e8f0;
            --card-border-subtle: #f1f5f9;
            
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --primary-soft: #eff6ff;
            --primary-border: #bfdbfe;
            
            --success: #10b981;
            --success-soft: #ecfdf5;
            --success-border: #a7f3d0;
            
            --warning: #f59e0b;
            --warning-soft: #fffbeb;
            --warning-border: #fde68a;
            
            --danger: #ef4444;
            --danger-soft: #fef2f2;
            --danger-border: #fecaca;

            --text-heading: #0f172a;
            --text-body: #334155;
            --text-muted: #64748b;
            --text-subtle: #94a3b8;
            
            --font-sans: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            --font-mono: 'JetBrains Mono', monospace;
            --radius-md: 10px;
            --radius-lg: 14px;
            --shadow-subtle: 0 1px 3px 0 rgba(0, 0, 0, 0.05), 0 1px 2px -1px rgba(0, 0, 0, 0.05);
            --shadow-card: 0 4px 6px -1px rgba(0, 0, 0, 0.04), 0 2px 4px -2px rgba(0, 0, 0, 0.03);
            --shadow-hover: 0 10px 15px -3px rgba(0, 0, 0, 0.06), 0 4px 6px -4px rgba(0, 0, 0, 0.04);
        }

        * {
            font-family: var(--font-sans);
            box-sizing: border-box;
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-body);
            font-size: 13.5px;
            line-height: 1.5;
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }

        /* Top Clean Glass Bar */
        .app-topbar {
            background-color: #ffffff;
            border-bottom: 1px solid var(--card-border);
            height: 64px;
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1030;
            box-shadow: var(--shadow-subtle);
        }

        .brand-box {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .brand-icon {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, #1e3a8a, #2563eb);
            color: #ffffff;
            font-weight: 800;
            font-size: 14px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 3px 8px rgba(37, 99, 235, 0.3);
            letter-spacing: -0.5px;
        }

        .brand-title {
            font-size: 14px;
            font-weight: 800;
            color: var(--text-heading);
            letter-spacing: -0.2px;
            line-height: 1.2;
        }

        .brand-sub {
            font-size: 11px;
            font-weight: 600;
            color: var(--text-muted);
            letter-spacing: 0.2px;
        }

        .user-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 12px;
            background: #f1f5f9;
            border-radius: 30px;
            border: 1px solid #e2e8f0;
        }

        .user-avatar {
            width: 28px;
            height: 28px;
            background: #2563eb;
            color: #ffffff;
            font-weight: 700;
            font-size: 12px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Sidebar & Layout */
        .app-layout {
            display: flex;
            min-height: calc(100vh - 64px);
        }

        .app-sidebar {
            width: 260px;
            background-color: var(--bg-sidebar);
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            border-right: 1px solid #1e293b;
        }

        .sidebar-nav {
            padding: 16px 12px;
            flex: 1;
        }

        .nav-category {
            font-size: 10.5px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            padding: 12px 14px 6px;
        }

        .sidebar-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            color: #94a3b8;
            font-weight: 600;
            font-size: 13px;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.15s ease-in-out;
            margin-bottom: 3px;
        }

        .sidebar-item:hover {
            color: #ffffff;
            background-color: var(--bg-sidebar-hover);
        }

        .sidebar-item.active {
            color: #ffffff;
            background-color: var(--primary);
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.35);
        }

        .sidebar-item i {
            font-size: 16px;
            width: 20px;
            text-align: center;
        }

        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid #1e293b;
            background: #070d1e;
        }

        /* Main Workspace Content */
        .app-content {
            flex: 1;
            padding: 24px 32px;
            max-width: 1400px;
        }

        /* Modern Dribbble Cards */
        .dribbble-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
            transition: transform 0.2s, box-shadow 0.2s;
            overflow: hidden;
        }

        .dribbble-card:hover {
            box-shadow: var(--shadow-hover);
        }

        .card-header-clean {
            padding: 18px 24px;
            border-bottom: 1px solid var(--card-border-subtle);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #ffffff;
        }

        .card-header-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--text-heading);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-body-clean {
            padding: 24px;
        }

        /* Modern Financial Metric Card */
        .finance-card {
            background: #ffffff;
            border: 1px solid var(--card-border);
            border-radius: var(--radius-lg);
            padding: 22px 24px;
            position: relative;
            box-shadow: var(--shadow-card);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .finance-card-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 14px;
        }

        .finance-card-icon.blue { background: #eff6ff; color: #2563eb; }
        .finance-card-icon.emerald { background: #ecfdf5; color: #10b981; }
        .finance-card-icon.purple { background: #f5f3ff; color: #7c3aed; }
        .finance-card-icon.amber { background: #fffbeb; color: #d97706; }

        .finance-card-label {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 4px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .finance-card-val {
            font-size: 24px;
            font-weight: 800;
            color: var(--text-heading);
            letter-spacing: -0.5px;
            margin-bottom: 8px;
            font-family: var(--font-sans);
        }

        .finance-card-val.mono {
            font-family: var(--font-mono);
        }

        .finance-card-footer {
            font-size: 12px;
            color: var(--text-muted);
            border-top: 1px solid var(--card-border-subtle);
            padding-top: 10px;
            margin-top: 4px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* Tables */
        .table-dribbble {
            width: 100%;
            margin-bottom: 0;
            border-collapse: separate;
            border-spacing: 0;
        }

        .table-dribbble th {
            background-color: #f8fafc;
            color: var(--text-muted);
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding: 14px 20px;
            border-bottom: 1px solid var(--card-border);
            border-top: none;
        }

        .table-dribbble td {
            padding: 16px 20px;
            vertical-align: middle;
            border-bottom: 1px solid var(--card-border-subtle);
            color: var(--text-body);
            font-size: 13.5px;
        }

        .table-dribbble tr:last-child td {
            border-bottom: none;
        }

        .table-dribbble tr:hover td {
            background-color: #f8fafc;
        }

        /* Modern Badges */
        .badge-soft {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.2px;
        }

        .badge-soft-success { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
        .badge-soft-primary { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
        .badge-soft-warning { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
        .badge-soft-danger { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
        .badge-soft-secondary { background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }

        /* Modern Button Kit */
        .btn-modern {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 8px;
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.15s ease-in-out;
            text-decoration: none;
        }

        .btn-modern-primary {
            background-color: var(--primary);
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.25);
        }

        .btn-modern-primary:hover {
            background-color: var(--primary-hover);
            color: #ffffff;
            transform: translateY(-1px);
        }

        .btn-modern-secondary {
            background-color: #ffffff;
            border-color: var(--card-border);
            color: var(--text-body);
        }

        .btn-modern-secondary:hover {
            background-color: #f8fafc;
            border-color: #cbd5e1;
            color: var(--text-heading);
        }

        .btn-modern-danger {
            background-color: #fee2e2;
            border-color: #fca5a5;
            color: #b91c1c;
        }

        .btn-modern-danger:hover {
            background-color: #ef4444;
            color: #ffffff;
        }

        /* Legacy Bridge Support for Views */
        .page-header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 14px;
        }

        .page-header-title {
            font-size: 22px;
            font-weight: 800;
            color: var(--text-heading);
            letter-spacing: -0.5px;
            margin: 0;
        }

        .page-header-desc {
            font-size: 13px;
            color: var(--text-muted);
            margin: 4px 0 0;
            font-weight: 500;
        }

        .card-pro {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .card-pro-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--card-border-subtle);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #ffffff;
        }

        .card-pro-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--text-heading);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-pro-body {
            padding: 24px;
        }

        .table-pro {
            width: 100%;
            margin-bottom: 0;
            border-collapse: separate;
            border-spacing: 0;
        }

        .table-pro th {
            background-color: #f8fafc;
            color: var(--text-muted);
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding: 14px 20px;
            border-bottom: 1px solid var(--card-border);
        }

        .table-pro td {
            padding: 16px 20px;
            vertical-align: middle;
            border-bottom: 1px solid var(--card-border-subtle);
            color: var(--text-body);
            font-size: 13.5px;
        }

        .table-pro tr:last-child td {
            border-bottom: none;
        }

        .btn-pro {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 8px;
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.15s;
            text-decoration: none;
        }

        .btn-pro-primary {
            background-color: var(--primary);
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.25);
        }

        .btn-pro-primary:hover {
            background-color: var(--primary-hover);
            color: #ffffff;
        }

        .btn-pro-outline {
            background-color: #ffffff;
            border-color: var(--card-border);
            color: var(--text-body);
        }

        .btn-pro-outline:hover {
            background-color: #f8fafc;
            color: var(--text-heading);
            border-color: #cbd5e1;
        }

        .form-control-pro, .form-select-pro {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 9px 14px;
            font-size: 13.5px;
            color: var(--text-heading);
            background-color: #ffffff;
            transition: all 0.15s;
        }

        .form-control-pro:focus, .form-select-pro:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
            outline: none;
        }

        .badge-clean {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11.5px;
            font-weight: 700;
        }

        .badge-clean-primary { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
        .badge-clean-secondary { background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }

        .form-control-modern {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 9px 14px;
            font-size: 13.5px;
            color: var(--text-heading);
            background-color: #ffffff;
            transition: all 0.15s;
        }

        .form-control-modern:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
            outline: none;
        }

        /* Page Toolbar */
        .page-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 14px;
        }

        .page-title {
            font-size: 22px;
            font-weight: 800;
            color: var(--text-heading);
            letter-spacing: -0.5px;
            margin: 0;
        }

        .page-subtitle {
            font-size: 13px;
            color: var(--text-muted);
            margin: 4px 0 0;
            font-weight: 500;
        }

        @media (max-width: 991px) {
            .app-sidebar {
                display: none;
            }
            .app-content {
                padding: 16px;
            }
        }

        /* Pagination Styling */
        nav svg {
            max-width: 18px !important;
            max-height: 18px !important;
            display: inline-block !important;
            vertical-align: middle !important;
        }
        .pagination {
            margin-bottom: 0 !important;
            gap: 4px;
        }
        .pagination .page-item .page-link {
            border-radius: 6px !important;
            border: 1px solid var(--card-border);
            color: var(--text-body);
            font-size: 13px;
            padding: 6px 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .pagination .page-item.active .page-link {
            background-color: var(--primary) !important;
            border-color: var(--primary) !important;
            color: #fff !important;
            font-weight: 600;
        }
        .card-pro-footer {
            padding: 14px 20px;
            border-top: 1px solid var(--card-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .card-pro-footer nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Top Institution Glass Bar -->
    <header class="app-topbar">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('dashboard') }}" class="brand-box">
                <div class="brand-icon">JP1</div>
                <div>
                    <div class="brand-title">APLIKASI PEMBAYARAN SPP</div>
                    <div class="brand-sub">SMK JAKARTA PUSAT 1 &bull; KEUANGAN</div>
                </div>
            </a>
        </div>

        <div class="d-flex align-items-center gap-3">
            <div class="user-pill d-none d-sm-flex">
                <div class="user-avatar">
                    {{ strtoupper(substr(auth('petugas')->user()->nama_petugas ?? 'P', 0, 1)) }}
                </div>
                <div class="text-start pe-1">
                    <div style="font-weight: 700; font-size: 12.5px; color: var(--text-heading); line-height: 1.1;">
                        {{ auth('petugas')->user()->nama_petugas ?? 'Petugas' }}
                    </div>
                    <div style="font-size: 11px; color: var(--text-muted); font-weight: 600;">
                        {{ auth('petugas')->user()->level === 'admin' ? 'Administrator' : 'Kasir TU' }}
                    </div>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn-modern btn-modern-secondary py-1.5 px-3" title="Keluar dari sistem" onclick="return confirm('Keluar dari aplikasi?')">
                    <i class="bi bi-box-arrow-right"></i>
                    <span class="d-none d-md-inline">Keluar</span>
                </button>
            </form>
        </div>
    </header>

    <!-- App Body Layout -->
    <div class="app-layout">
        
        <!-- Sidebar Navigation -->
        <aside class="app-sidebar">
            <div class="sidebar-nav">
                <div class="nav-category">Main Menu</div>
                <a href="{{ route('dashboard') }}" class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>

                <div class="nav-category">Loket Pembayaran</div>
                <a href="{{ route('transaksi.index') }}" class="sidebar-item {{ request()->routeIs('transaksi.index') ? 'active' : '' }}">
                    <i class="bi bi-wallet2"></i>
                    <span>Entri Transaksi SPP</span>
                </a>
                <a href="{{ route('transaksi.history') }}" class="sidebar-item {{ request()->routeIs('transaksi.history') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i>
                    <span>Riwayat Pembayaran</span>
                </a>

                @if(auth('petugas')->user()->level === 'admin')
                    <div class="nav-category">Master Data</div>
                    <a href="{{ route('siswa.index') }}" class="sidebar-item {{ request()->routeIs('siswa.*') ? 'active' : '' }}">
                        <i class="bi bi-people-fill"></i>
                        <span>Data Siswa</span>
                    </a>
                    <a href="{{ route('kelas.index') }}" class="sidebar-item {{ request()->routeIs('kelas.*') ? 'active' : '' }}">
                        <i class="bi bi-diagram-3-fill"></i>
                        <span>Data Kelas</span>
                    </a>
                    <a href="{{ route('spp.index') }}" class="sidebar-item {{ request()->routeIs('spp.*') ? 'active' : '' }}">
                        <i class="bi bi-tag-fill"></i>
                        <span>Tarif SPP</span>
                    </a>
                    <a href="{{ route('petugas.index') }}" class="sidebar-item {{ request()->routeIs('petugas.*') ? 'active' : '' }}">
                        <i class="bi bi-person-badge-fill"></i>
                        <span>Petugas Kasir</span>
                    </a>

                    <div class="nav-category">Laporan</div>
                    <a href="{{ route('laporan.index') }}" class="sidebar-item {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-bar-graph-fill"></i>
                        <span>Rekapitulasi Laporan</span>
                    </a>
                @endif
            </div>

            <div class="sidebar-footer text-muted" style="font-size: 11px;">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="d-inline-block rounded-circle bg-success" style="width: 7px; height: 7px;"></span>
                    <span class="text-light fw-semibold">Sistem Online</span>
                </div>
                <div>SMK JAKARTA PUSAT 1 &bull; 2026</div>
            </div>
        </aside>

        <!-- Main Workspace -->
        <main class="app-content">
            
            <!-- Global Flash Alerts -->
            @if(session('success'))
                <div class="alert alert-success d-flex align-items-center gap-2 mb-4 border-0 shadow-sm" style="background-color: #ecfdf5; color: #065f46; border-radius: 10px;" role="alert">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger d-flex align-items-center gap-2 mb-4 border-0 shadow-sm" style="background-color: #fef2f2; color: #991b1b; border-radius: 10px;" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>

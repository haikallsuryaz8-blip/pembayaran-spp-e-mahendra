<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal Siswa — APLIKASI PEMBAYARAN SPP SMK JAKARTA PUSAT 1</title>

    <!-- Google Font: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5.3 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --bg-body: #f8fafc;
            --card-bg: #ffffff;
            --card-border: #e2e8f0;
            --card-border-subtle: #f1f5f9;
            
            --primary: #2563eb;
            --primary-soft: #eff6ff;
            --success: #10b981;
            --success-soft: #ecfdf5;
            --danger: #ef4444;
            --danger-soft: #fef2f2;
            
            --text-heading: #0f172a;
            --text-body: #334155;
            --text-muted: #64748b;
            
            --font-sans: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            --font-mono: 'JetBrains Mono', monospace;
            --radius-lg: 16px;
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
        }

        /* Top Bar */
        .student-topbar {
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
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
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
            background: linear-gradient(135deg, #059669, #10b981);
            color: #ffffff;
            font-weight: 800;
            font-size: 14px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 3px 8px rgba(16, 185, 129, 0.3);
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

        .student-container {
            max-width: 1160px;
            margin: 0 auto;
            padding: 28px 20px;
        }

        /* Dribbble Style Cards */
        .dribbble-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            margin-bottom: 24px;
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

        /* Metric Tile */
        .metric-student-tile {
            background: #ffffff;
            border: 1px solid var(--card-border);
            border-radius: var(--radius-lg);
            padding: 20px 22px;
            box-shadow: var(--shadow-card);
        }

        .metric-student-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            margin-bottom: 12px;
        }

        .metric-student-icon.blue { background: #eff6ff; color: #2563eb; }
        .metric-student-icon.green { background: #ecfdf5; color: #10b981; }
        .metric-student-icon.red { background: #fef2f2; color: #ef4444; }

        .metric-student-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .metric-student-value {
            font-size: 22px;
            font-weight: 800;
            color: var(--text-heading);
            font-family: var(--font-mono);
            margin-bottom: 6px;
        }

        .metric-student-desc {
            font-size: 12px;
            color: var(--text-muted);
        }

        /* Table */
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
        }

        .table-dribbble td {
            padding: 16px 20px;
            vertical-align: middle;
            border-bottom: 1px solid var(--card-border-subtle);
            color: var(--text-body);
        }

        .table-dribbble tr:last-child td {
            border-bottom: none;
        }

        /* Month Pill Matrix */
        .month-pill {
            padding: 10px 8px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            text-align: center;
            transition: all 0.15s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .month-pill.paid {
            background-color: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }

        .month-pill.unpaid {
            background-color: #f8fafc;
            color: #94a3b8;
            border: 1px solid #e2e8f0;
        }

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
            text-decoration: none;
            transition: all 0.15s;
        }

        .btn-modern-secondary {
            background-color: #ffffff;
            border-color: var(--card-border);
            color: var(--text-body);
        }

        .btn-modern-secondary:hover {
            background-color: #f8fafc;
            color: var(--text-heading);
        }

        /* Pagination Safeguard */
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
    </style>
</head>
<body>

    <!-- Student Topbar -->
    <header class="student-topbar">
        <a href="{{ route('siswa.history') }}" class="brand-box">
            <img src="{{ asset('images/logo-jp1.png') }}" alt="Logo SMK Jakarta Pusat 1" style="width: 38px; height: 38px; object-fit: contain;">
            <div>
                <div class="brand-title">PORTAL SISWA &bull; KEUANGAN SPP</div>
                <div class="brand-sub">SMK JAKARTA PUSAT 1</div>
            </div>
        </a>

        <div class="d-flex align-items-center gap-3">
            <span class="badge rounded-pill bg-light text-dark border px-3 py-2 d-none d-sm-inline">
                <i class="bi bi-person-check text-success me-1"></i> {{ auth('siswa')->user()->nama ?? 'Siswa' }}
            </span>

            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn-modern btn-modern-secondary py-1.5 px-3" onclick="return confirm('Keluar dari portal siswa?')">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </header>

    <main class="student-container">
        @yield('content')
    </main>

    <footer class="text-center text-muted pb-4 pt-2" style="font-size: 12px;">
        &copy; 2026 SMK JAKARTA PUSAT 1 &bull; Portal Layanan Keuangan Mandiri Siswa
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Siswa — APLIKASI PEMBAYARAN SPP SMK JAKARTA PUSAT 1</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary: #059669;
            --primary-dark: #047857;
            --primary-gradient: linear-gradient(135deg, #064e3b 0%, #065f46 50%, #059669 100%);
            --text-heading: #0f172a;
            --text-body: #334155;
            --text-muted: #64748b;
        }

        * {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            box-sizing: border-box;
        }

        body {
            background-color: #ffffff;
            color: var(--text-body);
            min-height: 100vh;
            margin: 0;
            display: flex;
            overflow-x: hidden;
        }

        .auth-wrapper {
            display: flex;
            width: 100vw;
            min-height: 100vh;
        }

        /* Left Hero Showcase */
        .auth-hero-pane {
            flex: 1.1;
            background: var(--primary-gradient);
            color: #ffffff;
            padding: 60px 70px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .auth-hero-pane::before {
            content: '';
            position: absolute;
            top: -20%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.25) 0%, rgba(0,0,0,0) 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .hero-brand {
            display: flex;
            align-items: center;
            gap: 14px;
            z-index: 2;
        }

        .hero-brand-logo {
            width: 44px;
            height: 44px;
            background: #ffffff;
            color: #065f46;
            font-weight: 800;
            font-size: 16px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            letter-spacing: -0.5px;
        }

        .hero-brand-name {
            font-size: 15px;
            font-weight: 800;
            letter-spacing: -0.2px;
            line-height: 1.2;
        }

        .hero-brand-sub {
            font-size: 11px;
            color: #a7f3d0;
            font-weight: 600;
        }

        .hero-card-preview {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
            z-index: 2;
            margin: 40px 0;
            max-width: 520px;
        }

        .hero-feature-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .hero-feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13.5px;
            color: #e2e8f0;
        }

        .hero-feature-item i {
            color: #6ee7b7;
            font-size: 18px;
        }

        .hero-footer {
            z-index: 2;
            font-size: 12px;
            color: #a7f3d0;
        }

        /* Right Form Pane */
        .auth-form-pane {
            flex: 0.9;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px 50px;
        }

        .auth-form-container {
            width: 100%;
            max-width: 420px;
        }

        .form-heading-title {
            font-size: 26px;
            font-weight: 800;
            color: var(--text-heading);
            letter-spacing: -0.6px;
            margin-bottom: 8px;
        }

        .form-heading-subtitle {
            font-size: 13.5px;
            color: var(--text-muted);
            margin-bottom: 32px;
            line-height: 1.5;
        }

        .role-switch-pill {
            display: flex;
            background: #f1f5f9;
            padding: 4px;
            border-radius: 10px;
            margin-bottom: 24px;
            border: 1px solid #e2e8f0;
        }

        .role-tab {
            flex: 1;
            text-align: center;
            padding: 8px 12px;
            font-size: 12.5px;
            font-weight: 700;
            border-radius: 8px;
            text-decoration: none;
            color: var(--text-muted);
            transition: all 0.2s;
        }

        .role-tab.active {
            background: #ffffff;
            color: var(--primary);
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
        }

        .form-label-clean {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 6px;
            display: block;
        }

        .form-input-clean {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 14px;
            color: var(--text-heading);
            background: #f8fafc;
            transition: all 0.2s;
        }

        .form-input-clean:focus {
            background: #ffffff;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(5, 150, 105, 0.12);
            outline: none;
        }

        .btn-auth-submit {
            width: 100%;
            background: var(--primary);
            color: #ffffff;
            border: none;
            padding: 13px;
            font-size: 14px;
            font-weight: 700;
            border-radius: 10px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-auth-submit:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(5, 150, 105, 0.35);
        }

        @media (max-width: 991px) {
            .auth-hero-pane {
                display: none;
            }
            .auth-form-pane {
                flex: 1;
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>

<div class="auth-wrapper">
    <!-- Left Hero Showcase -->
    <div class="auth-hero-pane">
        <div class="hero-brand">
            <div class="hero-brand-logo">JP1</div>
            <div>
                <div class="hero-brand-name">PORTAL MANDIRI SISWA</div>
                <div class="hero-brand-sub">SMK JAKARTA PUSAT 1 &bull; CEK SPP & KUITANSI</div>
            </div>
        </div>

        <div>
            <div class="hero-card-preview">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1.5 rounded-pill fw-bold" style="font-size: 11px;">
                        Student Self-Service Portal
                    </span>
                    <span class="text-white-50" style="font-size: 12px;">Live Realtime Sync</span>
                </div>

                <div class="hero-feature-list">
                    <div class="hero-feature-item">
                        <i class="bi bi-calendar2-check-fill"></i>
                        <span>Monitoring matriks pelunasan SPP 12 bulan penuh</span>
                    </div>
                    <div class="hero-feature-item">
                        <i class="bi bi-receipt-cutoff"></i>
                        <span>Akses histori setoran kuitansi pembayaran resmi</span>
                    </div>
                    <div class="hero-feature-item">
                        <i class="bi bi-printer-fill"></i>
                        <span>Cetak kartu SPP digital berformat resmi sekolah</span>
                    </div>
                </div>
            </div>

            <h2 style="font-size: 28px; font-weight: 800; letter-spacing: -0.5px; line-height: 1.3;">
                Pantau Status SPP dan Unduh Kuitansi Kapan Saja, Transparan dan Mandiri.
            </h2>
        </div>

        <div class="hero-footer">
            &copy; 2026 SMK JAKARTA PUSAT 1 &bull; Portal Layanan Keuangan Mandiri Siswa
        </div>
    </div>

    <!-- Right Form Pane -->
    <div class="auth-form-pane">
        <div class="auth-form-container">
            
            <div class="role-switch-pill">
                <a href="{{ route('login') }}" class="role-tab">
                    <i class="bi bi-person-badge me-1"></i> Petugas / Admin
                </a>
                <a href="{{ route('login.siswa') }}" class="role-tab active">
                    <i class="bi bi-mortarboard me-1"></i> Portal Siswa
                </a>
            </div>

            <h1 class="form-heading-title">Hai Siswa JP 1 👋</h1>
            <p class="form-heading-subtitle">
                Masukkan NISN dan NIS Anda untuk memeriksa status pembayaran SPP secara langsung.
            </p>

            @if(session('error'))
                <div class="alert alert-danger py-2.5 px-3 rounded-3 mb-4 border-0 d-flex align-items-center gap-2" style="background-color: #fef2f2; color: #991b1b; font-size: 13px;" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            <form action="{{ route('login.siswa.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label-clean">Nomor NISN (10 Digit)</label>
                    <input type="text" name="nisn" class="form-input-clean font-monospace" placeholder="Contoh: 0108879256" required autofocus value="{{ old('nisn') }}">
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label-clean mb-0">Nomor NIS (Kata Sandi)</label>
                        <span class="text-muted" style="font-size: 11px;">Contoh: 12460</span>
                    </div>
                    <div class="position-relative">
                        <input type="password" name="password" id="inputNis" class="form-input-clean pe-5 font-monospace" placeholder="Nomor NIS Anda" required>
                        <button class="btn btn-link text-muted position-absolute end-0 top-50 translate-middle-y text-decoration-none pe-3" type="button" onclick="togglePassword('inputNis', 'eyeIconNis')">
                            <i class="bi bi-eye" id="eyeIconNis"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-auth-submit">
                    <span>Lihat Tagihan Saya</span>
                    <i class="bi bi-arrow-right"></i>
                </button>
            </form>

            <div class="text-center mt-4 pt-3 border-top">
                <span class="text-muted" style="font-size: 12.5px;">Petugas kasir tata usaha? </span>
                <a href="{{ route('login') }}" class="text-success text-decoration-none fw-bold" style="font-size: 12.5px;">
                    Login Petugas TU &rarr;
                </a>
            </div>

        </div>
    </div>
</div>

<script>
function togglePassword(inputId, iconId) {
    var input = document.getElementById(inputId);
    var icon = document.getElementById(iconId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
}
</script>
</body>
</html>

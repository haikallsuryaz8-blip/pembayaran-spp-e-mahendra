<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Pembayaran SPP') - SMK JAKARTA PUSAT 1</title>
    <!-- SVG Favicon Dinamis & Elegan -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%232563eb'><path d='M12 2L1 7l11 5 9-4.09V17h2V7L12 2z'/><path d='M3.5 10.5v5.8c0 2.5 3.8 4.7 8.5 4.7s8.5-2.2 8.5-4.7v-5.8l-8.5 3.87-8.5-3.87z' fill='%233b82f6'/></svg>">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Canvas Confetti CDN -->
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; -webkit-tap-highlight-color: transparent; }
        .font-num { font-family: 'Space Grotesk', sans-serif; }
        .custom-scrollbar::-webkit-scrollbar { width: 5px; height: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #0f172a; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #334155; border-radius: 9999px; }

        /* Modern Micro-Interactions & Animations */
        @keyframes subtleFloat {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-4px); }
        }
        @keyframes pulseGlow {
            0%, 100% { opacity: 1; transform: scale(1); filter: drop-shadow(0 0 2px rgba(16, 185, 129, 0.4)); }
            50% { opacity: 0.75; transform: scale(1.15); filter: drop-shadow(0 0 8px rgba(16, 185, 129, 0.8)); }
        }
        .anim-float { animation: subtleFloat 3.5s ease-in-out infinite; }
        .anim-glow { animation: pulseGlow 2s ease-in-out infinite; }
        .card-interactive {
            transition: all 0.28s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-interactive:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 28px -6px rgba(15, 23, 42, 0.08), 0 8px 12px -4px rgba(15, 23, 42, 0.04);
        }
    </style>
</head>
<body class="bg-slate-100 min-h-screen flex antialiased text-slate-800">

    <!-- 1. FULL-HEIGHT MODERN SLEEK SIDEBAR -->
    <aside class="w-64 bg-slate-900 flex-shrink-0 flex-col justify-between hidden md:flex border-r border-slate-800 shadow-xl min-h-screen sticky top-0">
        <div class="flex flex-col h-full">
            <!-- Brand Logo Header -->
            <div class="p-5 border-b border-slate-800/80 flex items-center space-x-3.5">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-blue-600 to-indigo-500 text-white flex items-center justify-center font-extrabold text-lg shadow-md shadow-blue-500/20">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <div>
                    <h1 class="text-sm font-bold text-white tracking-tight flex items-center space-x-1.5">
                        <span>Pembayaran SPP</span>
                    </h1>
                    <p class="text-[10px] text-blue-400 font-semibold tracking-wider uppercase">SMK JAKARTA PUSAT 1</p>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 px-3 py-4 space-y-1.5 overflow-y-auto custom-scrollbar">
                @if(auth('petugas')->check())
                    <div class="px-3 pt-1 pb-1 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                        Menu Utama
                    </div>
                    <a href="{{ route('dashboard') }}" 
                       class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white font-semibold shadow-md shadow-blue-600/30' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid fa-chart-pie w-4 text-center {{ request()->routeIs('dashboard') ? 'text-white' : 'text-blue-400' }}"></i>
                        <span>Dashboard Eksekutif</span>
                    </a>

                    <div class="px-3 pt-4 pb-1 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                        Pelayanan Kasir
                    </div>
                    <a href="{{ route('transaksi.index') }}" 
                       class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all {{ request()->routeIs('transaksi.index') ? 'bg-blue-600 text-white font-semibold shadow-md shadow-blue-600/30' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid fa-cash-register w-4 text-center {{ request()->routeIs('transaksi.index') ? 'text-white' : 'text-emerald-400' }}"></i>
                        <span>Entri Pembayaran SPP</span>
                    </a>
                    <a href="{{ route('transaksi.history') }}" 
                       class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all {{ request()->routeIs('transaksi.history') ? 'bg-blue-600 text-white font-semibold shadow-md shadow-blue-600/30' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid fa-receipt w-4 text-center {{ request()->routeIs('transaksi.history') ? 'text-white' : 'text-amber-400' }}"></i>
                        <span>Riwayat Kuitansi Kas</span>
                    </a>

                    <div class="px-3 pt-4 pb-1 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                        Laporan & Rekap
                    </div>
                    <a href="{{ route('laporan.index') }}" 
                       class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all {{ request()->routeIs('laporan.*') ? 'bg-blue-600 text-white font-semibold shadow-md shadow-blue-600/30' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid fa-file-invoice-dollar w-4 text-center {{ request()->routeIs('laporan.*') ? 'text-white' : 'text-emerald-400' }}"></i>
                        <span>Rekapitulasi Laporan</span>
                    </a>

                    @if(auth('petugas')->user()->level === 'admin')
                        <div class="px-3 pt-4 pb-1 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                            Master Data (Admin)
                        </div>
                        <a href="{{ route('siswa.index') }}" 
                           class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all {{ request()->routeIs('siswa.*') ? 'bg-blue-600 text-white font-semibold shadow-md shadow-blue-600/30' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <i class="fa-solid fa-user-graduate w-4 text-center {{ request()->routeIs('siswa.*') ? 'text-white' : 'text-sky-400' }}"></i>
                            <span>Data Siswa</span>
                        </a>
                        <a href="{{ route('kelas.index') }}" 
                           class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all {{ request()->routeIs('kelas.*') ? 'bg-blue-600 text-white font-semibold shadow-md shadow-blue-600/30' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <i class="fa-solid fa-school w-4 text-center {{ request()->routeIs('kelas.*') ? 'text-white' : 'text-purple-400' }}"></i>
                            <span>Data Kelas & Rombel</span>
                        </a>
                        <a href="{{ route('spp.index') }}" 
                           class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all {{ request()->routeIs('spp.*') ? 'bg-blue-600 text-white font-semibold shadow-md shadow-blue-600/30' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <i class="fa-solid fa-tags w-4 text-center {{ request()->routeIs('spp.*') ? 'text-white' : 'text-pink-400' }}"></i>
                            <span>Tarif SPP 4 Jurusan</span>
                        </a>
                        <a href="{{ route('petugas.index') }}" 
                           class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all {{ request()->routeIs('petugas.*') ? 'bg-blue-600 text-white font-semibold shadow-md shadow-blue-600/30' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <i class="fa-solid fa-users-gear w-4 text-center {{ request()->routeIs('petugas.*') ? 'text-white' : 'text-indigo-400' }}"></i>
                            <span>Manajemen Petugas</span>
                        </a>
                    @endif
                @else
                    <!-- Khusus Siswa -->
                    <div class="px-3 pt-2 pb-1 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                        Portal Siswa
                    </div>
                    <a href="{{ route('siswa.history') }}" 
                       class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl font-semibold text-xs bg-blue-600 text-white shadow-md shadow-blue-600/30">
                        <i class="fa-solid fa-wallet w-4 text-center text-white"></i>
                        <span>Tagihan & Kartu SPP</span>
                    </a>
                @endif
            </nav>

            <!-- User Mini Profile at Sidebar Bottom -->
            <div class="p-4 border-t border-slate-800 bg-slate-950/60">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3 min-w-0">
                        <div class="w-8 h-8 rounded-lg bg-blue-600 text-white font-bold flex items-center justify-center text-xs flex-shrink-0">
                            {{ auth('petugas')->check() ? strtoupper(substr(auth('petugas')->user()->nama_petugas, 0, 2)) : strtoupper(substr(auth('siswa')->user()->nama, 0, 2)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-white truncate">
                                {{ auth('petugas')->check() ? auth('petugas')->user()->nama_petugas : auth('siswa')->user()->nama }}
                            </p>
                            <p class="text-[10px] text-slate-400 font-mono">
                                {{ auth('petugas')->check() ? '@' . auth('petugas')->user()->username : 'NIS: ' . auth('siswa')->user()->nis }}
                            </p>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" title="Keluar" class="p-1.5 text-slate-400 hover:text-rose-400 hover:bg-rose-500/10 rounded-lg transition">
                            <i class="fa-solid fa-power-off text-xs"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </aside>

    <!-- 2. MAIN VIEWPORT AREA -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- Top Header Navigation Bar -->
        <header class="bg-white border-b border-slate-200/80 sticky top-0 z-40 px-4 sm:px-8 py-3.5 flex items-center justify-between shadow-xs">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-lg bg-blue-600 text-white flex md:hidden items-center justify-center font-bold text-sm shadow-xs">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <div>
                    <div class="flex items-center space-x-2">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Aplikasi Keuangan Sekolah</span>
                        <span class="text-slate-300">•</span>
                        <span class="inline-flex items-center text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5 animate-pulse"></span>
                            Database Cloud Terkoneksi
                        </span>
                    </div>
                    <h2 class="text-sm font-bold text-slate-900 mt-0.5">SMK JAKARTA PUSAT 1 &bull; T.A. 2026/2027</h2>
                </div>
            </div>

            <!-- Top Right Info & Logout Action -->
            <div class="flex items-center space-x-3">
                <div class="hidden lg:flex flex-col text-right pr-2">
                    <span class="text-xs font-semibold text-slate-700" id="liveClockDate">{{ date('d M Y') }}</span>
                    <span class="text-[11px] text-slate-400 font-mono">Zona Waktu: WIB</span>
                </div>
                
                <!-- Quick Logout for Mobile Header -->
                <form action="{{ route('logout') }}" method="POST" class="md:hidden">
                    @csrf
                    <button type="submit" title="Keluar" class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg text-xs font-bold flex items-center space-x-1 border border-rose-200">
                        <i class="fa-solid fa-power-off"></i>
                        <span>Keluar</span>
                    </button>
                </form>

                @if(auth('petugas')->check())
                    <a href="{{ route('transaksi.index') }}" class="hidden sm:inline-flex items-center space-x-2 bg-blue-600 hover:bg-blue-700 text-white px-3.5 py-2 rounded-xl text-xs font-semibold shadow-sm transition active:scale-95">
                        <i class="fa-solid fa-plus-circle text-xs"></i>
                        <span>Entri Bayar</span>
                    </a>
                @endif
            </div>
        </header>

        <!-- Content Body Wrapper -->
        <main class="flex-1 p-4 sm:p-7 max-w-7xl w-full pb-24 md:pb-8">
            <!-- Flash Message Alerts -->
            @if(session('success'))
                <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl flex items-center space-x-3 shadow-xs">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-base"></i>
                    <span class="text-xs sm:text-sm font-semibold">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl flex items-center space-x-3 shadow-xs">
                    <i class="fa-solid fa-circle-exclamation text-rose-600 text-base"></i>
                    <span class="text-xs sm:text-sm font-semibold">{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Modern Footer -->
        <footer class="bg-white border-t border-slate-200 px-6 py-4 text-center text-xs text-slate-400 mb-16 md:mb-0">
            Pembayaran SPP &bull; SMK JAKARTA PUSAT 1 &bull; Jl. Abdul Muis No. 44, Gambir, Jakarta Pusat &bull; &copy; {{ date('Y') }}
        </footer>
    </div>

    <!-- 3. MOBILE MODERN BOTTOM NAVIGATION BAR (APP NATIVE STYLE) -->
    <nav class="md:hidden fixed bottom-0 left-0 right-0 bg-white/95 backdrop-blur-md border-t border-slate-200 z-50 px-2 py-1.5 shadow-lg">
        <div class="flex items-center justify-around">
            @if(auth('petugas')->check())
                <!-- Menu Dashboard -->
                <a href="{{ route('dashboard') }}" class="flex flex-col items-center py-1 px-2.5 rounded-xl transition {{ request()->routeIs('dashboard') ? 'text-blue-600 font-bold' : 'text-slate-500' }}">
                    <i class="fa-solid fa-chart-pie text-base mb-0.5"></i>
                    <span class="text-[10px]">Dashboard</span>
                </a>

                <!-- Menu Entri Bayar -->
                <a href="{{ route('transaksi.index') }}" class="flex flex-col items-center py-1 px-2.5 rounded-xl transition {{ request()->routeIs('transaksi.index') ? 'text-blue-600 font-bold' : 'text-slate-500' }}">
                    <i class="fa-solid fa-cash-register text-base mb-0.5"></i>
                    <span class="text-[10px]">Entri SPP</span>
                </a>

                <!-- Menu History -->
                <a href="{{ route('transaksi.history') }}" class="flex flex-col items-center py-1 px-2.5 rounded-xl transition {{ request()->routeIs('transaksi.history') ? 'text-blue-600 font-bold' : 'text-slate-500' }}">
                    <i class="fa-solid fa-receipt text-base mb-0.5"></i>
                    <span class="text-[10px]">Kuitansi</span>
                </a>

                <!-- Menu Rekap Laporan -->
                <a href="{{ route('laporan.index') }}" class="flex flex-col items-center py-1 px-2.5 rounded-xl transition {{ request()->routeIs('laporan.*') ? 'text-blue-600 font-bold' : 'text-slate-500' }}">
                    <i class="fa-solid fa-file-invoice-dollar text-base mb-0.5"></i>
                    <span class="text-[10px]">Rekap</span>
                </a>

                @if(auth('petugas')->user()->level === 'admin')
                    <!-- Menu Master Siswa untuk Admin -->
                    <a href="{{ route('siswa.index') }}" class="flex flex-col items-center py-1 px-2.5 rounded-xl transition {{ request()->routeIs('siswa.*') ? 'text-blue-600 font-bold' : 'text-slate-500' }}">
                        <i class="fa-solid fa-user-graduate text-base mb-0.5"></i>
                        <span class="text-[10px]">Siswa</span>
                    </a>
                @endif
            @else
                <!-- Menu Khusus Mobile Siswa (Murni Read-Only Monitoring) -->
                <a href="{{ route('siswa.history') }}" class="flex flex-col items-center py-1 px-4 rounded-xl text-blue-600 font-bold">
                    <i class="fa-solid fa-wallet text-base mb-0.5"></i>
                    <span class="text-[10px]">Tagihan SPP</span>
                </a>

                <a href="#matriksBulan" class="flex flex-col items-center py-1 px-4 rounded-xl text-slate-500 hover:text-blue-600">
                    <i class="fa-solid fa-calendar-check text-base mb-0.5"></i>
                    <span class="text-[10px]">12 Bulan</span>
                </a>

                <a href="#tabelRiwayat" class="flex flex-col items-center py-1 px-4 rounded-xl text-slate-500 hover:text-blue-600">
                    <i class="fa-solid fa-clock-rotate-left text-base mb-0.5"></i>
                    <span class="text-[10px]">Riwayat Setor</span>
                </a>
            @endif
        </div>
    </nav>

</body>
</html>

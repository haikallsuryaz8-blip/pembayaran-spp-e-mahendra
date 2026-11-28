<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Pembayaran SPP') - SMK JAKARTA PUSAT 1</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; -webkit-tap-highlight-color: transparent; }
        .font-num { font-family: 'Space Grotesk', sans-serif; }
        .custom-scrollbar::-webkit-scrollbar { width: 5px; height: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #0f172a; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #334155; border-radius: 9999px; }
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

                        <div class="px-3 pt-4 pb-1 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                            Pelaporan
                        </div>
                        <a href="{{ route('laporan.index') }}" 
                           class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all {{ request()->routeIs('laporan.*') ? 'bg-blue-600 text-white font-semibold shadow-md shadow-blue-600/30' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <i class="fa-solid fa-file-invoice-dollar w-4 text-center {{ request()->routeIs('laporan.*') ? 'text-white' : 'text-emerald-400' }}"></i>
                            <span>Rekapitulasi Laporan</span>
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
                <!-- Mobile Menu Button -->
                <button onclick="document.getElementById('mobileSidebar').classList.toggle('hidden')" class="md:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                    <i class="fa-solid fa-bars text-base"></i>
                </button>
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

            <!-- Top Right Info & Quick Action -->
            <div class="flex items-center space-x-3">
                <div class="hidden lg:flex flex-col text-right pr-2">
                    <span class="text-xs font-semibold text-slate-700" id="liveClockDate">{{ date('d M Y') }}</span>
                    <span class="text-[11px] text-slate-400 font-mono">Zona Waktu: WIB</span>
                </div>
                @if(auth('petugas')->check())
                    <a href="{{ route('transaksi.index') }}" class="inline-flex items-center space-x-2 bg-blue-600 hover:bg-blue-700 text-white px-3.5 py-2 rounded-xl text-xs font-semibold shadow-sm transition active:scale-95">
                        <i class="fa-solid fa-plus-circle text-xs"></i>
                        <span>Entri Bayar</span>
                    </a>
                @endif
            </div>
        </header>

        <!-- Mobile Drawer Navigation -->
        <div id="mobileSidebar" class="hidden md:hidden bg-slate-900 text-white p-4 border-b border-slate-800 space-y-1">
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg text-xs font-medium {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'text-slate-300' }}">Dashboard Utama</a>
            <a href="{{ route('transaksi.index') }}" class="block px-3 py-2 rounded-lg text-xs font-medium {{ request()->routeIs('transaksi.index') ? 'bg-blue-600 text-white' : 'text-slate-300' }}">Entri Pembayaran SPP</a>
            <a href="{{ route('transaksi.history') }}" class="block px-3 py-2 rounded-lg text-xs font-medium {{ request()->routeIs('transaksi.history') ? 'bg-blue-600 text-white' : 'text-slate-300' }}">Riwayat Transaksi</a>
            @if(auth('petugas')->check() && auth('petugas')->user()->level === 'admin')
                <div class="pt-2 text-[10px] text-slate-400 uppercase font-bold px-3">Admin Data</div>
                <a href="{{ route('siswa.index') }}" class="block px-3 py-1.5 rounded-lg text-xs text-slate-300">Data Siswa</a>
                <a href="{{ route('kelas.index') }}" class="block px-3 py-1.5 rounded-lg text-xs text-slate-300">Data Kelas</a>
                <a href="{{ route('spp.index') }}" class="block px-3 py-1.5 rounded-lg text-xs text-slate-300">Tarif SPP</a>
                <a href="{{ route('laporan.index') }}" class="block px-3 py-1.5 rounded-lg text-xs text-slate-300">Rekap Laporan</a>
            @endif
        </div>

        <!-- Content Body Wrapper -->
        <main class="flex-1 p-4 sm:p-7 max-w-7xl w-full">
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
        <footer class="bg-white border-t border-slate-200 px-6 py-4 text-center text-xs text-slate-400">
            SIM Pembayaran SPP &bull; SMK JAKARTA PUSAT 1 &bull; Jl. Abdul Muis No. 44, Gambir, Jakarta Pusat &bull; &copy; {{ date('Y') }}
        </footer>
    </div>

</body>
</html>

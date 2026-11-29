@extends('layouts.app')

@section('title', 'Dashboard Eksekutif Keuangan')

@section('content')
<div class="space-y-6">

    <!-- Top Compact Executive Banner -->
    <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-indigo-950 rounded-2xl p-5 sm:p-6 text-white shadow-md relative overflow-hidden border border-slate-700/50">
        <div class="absolute -right-10 -bottom-10 w-60 h-60 bg-blue-500/10 rounded-full blur-2xl pointer-events-none"></div>
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 relative z-10">
            <div>
                <div class="flex items-center space-x-2 text-xs font-semibold text-blue-300 mb-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 anim-glow"></span>
                    <span class="text-emerald-300 font-bold">Loket Kasir & Keuangan Aktif</span>
                    <span class="text-slate-500">&bull;</span>
                    <span class="text-slate-300">Tahun Ajaran 2026/2027</span>
                </div>
                <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-white">
                    Selamat Datang, {{ auth('petugas')->user()->nama_petugas }}!
                </h1>
                <p class="text-xs text-slate-300 mt-1 max-w-2xl leading-relaxed">
                    Panel monitoring kas SPP SMK Jakarta Pusat 1. Arus pembayaran terintegrasi langsung dengan database PostgreSQL Cloud.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('transaksi.index') }}" class="bg-blue-600 hover:bg-blue-500 text-white font-bold px-4 py-2.5 rounded-xl text-xs sm:text-sm shadow-sm transition active:scale-95 flex items-center space-x-2">
                    <i class="fa-solid fa-cash-register"></i>
                    <span>Buka Loket Transaksi</span>
                </a>
                <a href="{{ route('laporan.index') }}" class="bg-slate-800/80 hover:bg-slate-700 text-white font-semibold px-3.5 py-2.5 rounded-xl text-xs sm:text-sm border border-slate-600 transition flex items-center space-x-1.5">
                    <i class="fa-solid fa-file-invoice-dollar text-emerald-400"></i>
                    <span>Rekap Laporan</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 4 High-End Metric Cards (Financial Grid) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        
        <!-- Total Kas Terkumpul -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/90 card-interactive">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Kas Diterima</span>
                <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-sm shadow-xs">
                    <i class="fa-solid fa-vault"></i>
                </div>
            </div>
            <div class="mt-3">
                <div class="text-2xl font-bold text-slate-900 font-num counter-val" data-target="{{ $totalKasAllTime }}">
                    Rp {{ number_format($totalKasAllTime, 0, ',', '.') }}
                </div>
            </div>
            <div class="mt-3.5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-slate-400">Bulan Ini:</span>
                <span class="font-bold text-blue-600 font-num">Rp {{ number_format($totalTransaksiBulanIni, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Partisipasi Siswa -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/90 card-interactive">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Kepatuhan Siswa</span>
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm shadow-xs">
                    <i class="fa-solid fa-user-check"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline space-x-2">
                <span class="text-2xl font-bold text-slate-900 font-num counter-num" data-target="{{ $siswaSudahBayarCount }}">{{ $siswaSudahBayarCount }}</span>
                <span class="text-xs text-slate-400">dari {{ $totalSiswa }} Siswa</span>
            </div>
            <div class="mt-3.5 pt-3 border-t border-slate-100">
                <div class="flex justify-between text-[11px] mb-1 font-semibold">
                    <span class="text-slate-400">Persentase Lunas:</span>
                    <span class="text-emerald-700 font-num">{{ $persentasePartisipasi }}%</span>
                </div>
                <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                    <div class="bg-emerald-500 h-full rounded-full transition-all duration-1000 ease-out" style="width: {{ max($persentasePartisipasi, 4) }}%"></div>
                </div>
            </div>
        </div>

        <!-- Rombel Kelas 4 Jurusan -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/90 card-interactive">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Rombongan Belajar</span>
                <div class="w-9 h-9 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-sm shadow-xs">
                    <i class="fa-solid fa-school"></i>
                </div>
            </div>
            <div class="mt-3">
                <div class="text-2xl font-bold text-slate-900 font-num counter-num" data-target="{{ $totalKelas }}">{{ $totalKelas }} Kelas</div>
            </div>
            <div class="mt-3.5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                <span>Kejuruan:</span>
                <span class="font-bold text-purple-700">RPL, AK, MP, BR</span>
            </div>
        </div>

        <!-- Operator Kasir / TU -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/90 card-interactive">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Petugas Keuangan</span>
                <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm shadow-xs">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
            </div>
            <div class="mt-3">
                <div class="text-2xl font-bold text-slate-900 font-num counter-num" data-target="{{ $totalPetugas }}">{{ $totalPetugas }} Operator</div>
            </div>
            <div class="mt-3.5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                <span class="text-emerald-700 font-semibold flex items-center space-x-1">
                    <i class="fa-solid fa-circle-check text-[10px]"></i>
                    <span>Sesi Terenkripsi</span>
                </span>
                <span class="text-slate-400">Postgres Neon</span>
            </div>
        </div>

    </div>

    <!-- Charts & Analytics Section (2 Columns Balanced Grid) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left: Grafik Tren Arus Kas Masuk 12 Bulan (Area Chart) -->
        <div class="lg:col-span-2 bg-white rounded-2xl p-6 border border-slate-200/90 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
                <div>
                    <h3 class="font-bold text-slate-900 text-base">Arus Kas Masuk Bulanan</h3>
                    <p class="text-xs text-slate-400">Tren volume setoran uang SPP yang masuk ke bendahara sekolah</p>
                </div>
                <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200 self-start">
                    T.A. 2026/2027
                </span>
            </div>
            <div class="h-64 sm:h-72">
                <canvas id="chartTrenBulanan"></canvas>
            </div>
        </div>

        <!-- Right: Breakdown Keuangan 4 Jurusan Kejuruan -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/90 shadow-xs flex flex-col justify-between">
            <div>
                <div class="mb-4">
                    <h3 class="font-bold text-slate-900 text-base">Setoran per Jurusan</h3>
                    <p class="text-xs text-slate-400">Volume kas masuk berdasarkan kompetensi keahlian</p>
                </div>
                <div class="h-44 flex items-center justify-center my-1">
                    <canvas id="chartKontribusiJurusan"></canvas>
                </div>
            </div>

            <div class="space-y-2.5 pt-4 border-t border-slate-100">
                <div class="flex justify-between items-center text-xs">
                    <span class="flex items-center space-x-2 text-slate-700 font-medium">
                        <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                        <span>RPL (Rp 600.000 / bln)</span>
                    </span>
                    <span class="font-bold text-slate-900 font-num">Rp {{ number_format($jurusanStats['RPL'], 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center text-xs">
                    <span class="flex items-center space-x-2 text-slate-700 font-medium">
                        <span class="w-2.5 h-2.5 rounded-full bg-purple-600"></span>
                        <span>AK (Rp 500.000 / bln)</span>
                    </span>
                    <span class="font-bold text-slate-900 font-num">Rp {{ number_format($jurusanStats['AK'], 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center text-xs">
                    <span class="flex items-center space-x-2 text-slate-700 font-medium">
                        <span class="w-2.5 h-2.5 rounded-full bg-sky-500"></span>
                        <span>MP (Rp 450.000 / bln)</span>
                    </span>
                    <span class="font-bold text-slate-900 font-num">Rp {{ number_format($jurusanStats['MP'], 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center text-xs">
                    <span class="flex items-center space-x-2 text-slate-700 font-medium">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                        <span>BR (Rp 420.000 / bln)</span>
                    </span>
                    <span class="font-bold text-slate-900 font-num">Rp {{ number_format($jurusanStats['BR'], 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

    </div>

    <!-- Bottom: Aktivitas Transaksi Kuitansi Terbaru -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-5 sm:p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="font-bold text-slate-900 text-base">Aktivitas Kuitansi Masuk</h3>
                <p class="text-xs text-slate-400">Catatan pembayaran siswa yang langsung terverifikasi di kasir</p>
            </div>
            <a href="{{ route('transaksi.history') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-800 flex items-center space-x-1.5 bg-blue-50 px-3 py-1.5 rounded-lg transition">
                <span>Lihat Seluruh Arsip</span>
                <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs sm:text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-xs text-slate-400 uppercase tracking-wider bg-slate-50/60">
                        <th class="py-3 px-3 font-semibold">Identitas Siswa</th>
                        <th class="py-3 px-3 font-semibold">Bulan Dibayar</th>
                        <th class="py-3 px-3 font-semibold">Nominal</th>
                        <th class="py-3 px-3 font-semibold">Kasir Penerima</th>
                        <th class="py-3 px-3 text-right font-semibold">Kuitansi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($transaksiTerbaru as $trx)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3 px-3">
                                <div class="font-semibold text-slate-900">{{ $trx->siswa->nama ?? 'Siswa Terhapus' }}</div>
                                <div class="text-[11px] text-slate-400 font-mono">{{ $trx->siswa->kelas->nama_kelas ?? '-' }} &bull; NISN: {{ $trx->nisn }}</div>
                            </td>
                            <td class="py-3 px-3">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100">
                                    {{ $trx->bulan_dibayar }} {{ $trx->tahun_dibayar }}
                                </span>
                            </td>
                            <td class="py-3 px-3 font-bold text-emerald-700 font-num">
                                Rp {{ number_format($trx->jumlah_bayar, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-3 text-slate-600 text-xs">
                                {{ $trx->petugas->nama_petugas ?? 'Staff TU' }}
                            </td>
                            <td class="py-3 px-3 text-right">
                                <a href="{{ route('transaksi.kuitansi', $trx->id_pembayaran) }}" target="_blank" class="inline-flex items-center space-x-1 text-xs bg-slate-100 hover:bg-slate-200 text-slate-700 px-2.5 py-1 rounded-lg font-semibold transition">
                                    <i class="fa-solid fa-print text-xs"></i>
                                    <span>Cetak</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400 text-xs">Belum ada transaksi pembayaran yang tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Scripts for Dynamic Charts -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // 1. Chart Arus Kas Bulanan (Gradient Area Chart)
        const ctxTren = document.getElementById('chartTrenBulanan').getContext('2d');
        const gradientBlue = ctxTren.createLinearGradient(0, 0, 0, 300);
        gradientBlue.addColorStop(0, 'rgba(37, 99, 235, 0.28)');
        gradientBlue.addColorStop(1, 'rgba(37, 99, 235, 0.00)');

        new Chart(ctxTren, {
            type: 'line',
            data: {
                labels: {!! json_encode($namaBulan ?? ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des']) !!},
                datasets: [{
                    label: 'Kas SPP Masuk (Rp)',
                    data: {!! json_encode($trenBulananData ?? [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0]) !!},
                    borderColor: '#2563eb',
                    borderWidth: 2.5,
                    backgroundColor: gradientBlue,
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#2563eb',
                    pointBorderWidth: 2.5,
                    pointRadius: 4.5,
                    pointHoverRadius: 6.5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return ' Kas: Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 11, family: 'Plus Jakarta Sans' }, color: '#64748b' }
                    },
                    y: {
                        grid: { color: '#f1f5f9' },
                        ticks: {
                            font: { size: 10, family: 'Space Grotesk' },
                            color: '#64748b',
                            callback: function(val) {
                                if (val >= 1000000) return 'Rp ' + (val/1000000) + 'jt';
                                if (val >= 1000) return 'Rp ' + (val/1000) + 'rb';
                                return 'Rp ' + val;
                            }
                        }
                    }
                }
            }
        });

        // 2. Chart Kontribusi Jurusan (Doughnut)
        const ctxJurusan = document.getElementById('chartKontribusiJurusan').getContext('2d');
        new Chart(ctxJurusan, {
            type: 'doughnut',
            data: {
                labels: ['RPL', 'AK', 'MP', 'BR'],
                datasets: [{
                    data: [
                        {{ $jurusanStats['RPL'] }},
                        {{ $jurusanStats['AK'] }},
                        {{ $jurusanStats['MP'] }},
                        {{ $jurusanStats['BR'] }}
                    ],
                    backgroundColor: ['#2563eb', '#9333ea', '#0ea5e9', '#f59e0b'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return ' ' + context.label + ': Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                            }
                        }
                    }
                }
            }
        });
        // Smooth Counter Animation for Metrics
        const counters = document.querySelectorAll('.counter-num');
        counters.forEach(c => {
            const target = +c.getAttribute('data-target');
            if (target > 0) {
                let count = 0;
                const inc = Math.max(1, Math.ceil(target / 30));
                const update = () => {
                    count += inc;
                    if (count < target) {
                        c.innerText = count;
                        requestAnimationFrame(update);
                    } else {
                        c.innerText = target;
                    }
                };
                update();
            }
        });
    });
</script>
@endsection

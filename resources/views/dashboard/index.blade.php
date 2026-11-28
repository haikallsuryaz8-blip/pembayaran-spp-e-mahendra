@extends('layouts.app')

@section('title', 'Dashboard Keuangan')

@section('content')

<!-- Page Toolbar with Live Date & Status -->
<div class="page-toolbar">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <span class="badge-soft badge-soft-primary">
                <i class="bi bi-shield-check me-1"></i> Mode {{ auth('petugas')->user()->level === 'admin' ? 'Administrator Utama' : 'Kasir Loket TU' }}
            </span>
            <span class="text-muted" style="font-size: 11.5px;">&bull; Tahun Ajaran 2026/2027</span>
        </div>
        <h1 class="page-title">
            Dashboard Keuangan & Eksekutif
        </h1>
        <p class="page-subtitle">
            Ringkasan data transaksi kasir, penetapan SPP 4 jurusan kejuruan, dan kepatuhan pembayaran siswa.
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('transaksi.index') }}" class="btn-modern btn-modern-primary py-2 px-3.5 shadow-sm">
            <i class="bi bi-wallet2 fs-6"></i>
            <span>Buka Loket Transaksi SPP</span>
        </a>
    </div>
</div>

@if(auth('petugas')->user()->level === 'admin')
    <!-- 4 High-End Finance Metric Cards (Dribbble Finance SaaS Style) -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="finance-card">
                <div>
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="finance-card-icon blue">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                        <span class="badge-soft badge-soft-primary">
                            <i class="bi bi-arrow-up-right me-1"></i> All-Time
                        </span>
                    </div>
                    <div class="finance-card-label">Total Penerimaan Kas</div>
                    <div class="finance-card-val mono text-primary">Rp {{ number_format($totalKasAllTime, 0, ',', '.') }}</div>
                </div>
                <div class="finance-card-footer">
                    <span>Kas Masuk Bulan Ini</span>
                    <strong class="text-dark font-monospace">Rp {{ number_format($totalTransaksiBulanIni, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="finance-card">
                <div>
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="finance-card-icon emerald">
                            <i class="bi bi-person-check-fill"></i>
                        </div>
                        <span class="badge-soft badge-soft-success">{{ $persentasePartisipasi }}% Tertib</span>
                    </div>
                    <div class="finance-card-label">Siswa Terdata Bayar</div>
                    <div class="finance-card-val">{{ $siswaSudahBayarCount }} <span style="font-size: 13.5px; font-weight: 500; color: var(--text-muted);">/ {{ $totalSiswa }} siswa</span></div>
                </div>
                <div class="finance-card-footer">
                    <span>Partisipasi Pelunasan:</span>
                    <div class="progress flex-grow-1 ms-2" style="height: 6px; border-radius: 4px; background: #e2e8f0;">
                        <div class="progress-bar bg-success" style="width: {{ $persentasePartisipasi }}%;"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="finance-card">
                <div>
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="finance-card-icon purple">
                            <i class="bi bi-buildings-fill"></i>
                        </div>
                        <span class="badge-soft badge-soft-secondary">4 Jurusan</span>
                    </div>
                    <div class="finance-card-label">Rombongan Belajar</div>
                    <div class="finance-card-val">{{ $totalKelas }} <span style="font-size: 13.5px; font-weight: 500; color: var(--text-muted);">Rombel Aktif</span></div>
                </div>
                <div class="finance-card-footer">
                    <span>Fokus:</span>
                    <span class="fw-semibold text-dark">RPL, AK, MP, dan BR</span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="finance-card">
                <div>
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="finance-card-icon amber">
                            <i class="bi bi-person-badge-fill"></i>
                        </div>
                        <span class="badge-soft badge-soft-success"><i class="bi bi-circle-fill text-success" style="font-size: 6px;"></i> Live</span>
                    </div>
                    <div class="finance-card-label">Petugas & Kasir TU</div>
                    <div class="finance-card-val">{{ $totalPetugas }} <span style="font-size: 13.5px; font-weight: 500; color: var(--text-muted);">Akun Bertugas</span></div>
                </div>
                <div class="finance-card-footer">
                    <span>Loket Pelayanan:</span>
                    <span class="text-success fw-bold">Siap Menerima Setoran</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts & Analytics Section (Dribbble SaaS Finance Platform) -->
    <div class="row g-4 mb-4">
        <!-- Monthly Revenue Trend Chart -->
        <div class="col-12 col-lg-8">
            <div class="dribbble-card h-100">
                <div class="card-header-clean">
                    <div>
                        <h2 class="card-header-title">
                            <i class="bi bi-graph-up-arrow text-primary"></i>
                            <span>Tren Penerimaan Kas Bulanan (Tahun Buku 2026)</span>
                        </h2>
                        <div class="text-muted" style="font-size: 11.5px; margin-top: 2px;">
                            Visualisasi volume pembayaran yang disetorkan ke loket kasir SMK Jakarta Pusat 1
                        </div>
                    </div>
                    <span class="badge-soft badge-soft-primary font-monospace">Jan - Des</span>
                </div>
                <div class="card-body-clean">
                    <div style="height: 250px; position: relative;">
                        <canvas id="monthlyTrendChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pemasukan per Jurusan Table & Bar Breakdown -->
        <div class="col-12 col-lg-4">
            <div class="dribbble-card h-100">
                <div class="card-header-clean">
                    <h2 class="card-header-title">
                        <i class="bi bi-pie-chart text-primary"></i>
                        <span>Penerimaan per Jurusan</span>
                    </h2>
                </div>
                <div class="p-0">
                    <table class="table-dribbble">
                        <thead>
                            <tr>
                                <th>Jurusan</th>
                                <th class="text-end">Total Diterima</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-primary text-white px-2 py-1 rounded" style="font-size: 10px;">RPL</span>
                                        <div>
                                            <div class="fw-bold text-dark" style="font-size: 12.5px;">Rekayasa Perangkat Lunak</div>
                                            <div class="text-muted" style="font-size: 10.5px;">Tarif: Rp 600.000 / bln</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-end fw-bold font-monospace text-primary" style="font-size: 13px;">
                                    Rp {{ number_format($jurusanStats['RPL'], 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-success text-white px-2 py-1 rounded" style="font-size: 10px;">AK</span>
                                        <div>
                                            <div class="fw-bold text-dark" style="font-size: 12.5px;">Akuntansi</div>
                                            <div class="text-muted" style="font-size: 10.5px;">Tarif: Rp 500.000 / bln</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-end fw-bold font-monospace text-primary" style="font-size: 13px;">
                                    Rp {{ number_format($jurusanStats['AK'], 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-info text-white px-2 py-1 rounded" style="font-size: 10px;">MP</span>
                                        <div>
                                            <div class="fw-bold text-dark" style="font-size: 12.5px;">Manajemen Perkantoran</div>
                                            <div class="text-muted" style="font-size: 10.5px;">Tarif: Rp 450.000 / bln</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-end fw-bold font-monospace text-primary" style="font-size: 13px;">
                                    Rp {{ number_format($jurusanStats['MP'], 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-warning text-dark px-2 py-1 rounded" style="font-size: 10px;">BR</span>
                                        <div>
                                            <div class="fw-bold text-dark" style="font-size: 12.5px;">Bisnis Retail</div>
                                            <div class="text-muted" style="font-size: 10.5px;">Tarif: Rp 420.000 / bln</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-end fw-bold font-monospace text-primary" style="font-size: 13px;">
                                    Rp {{ number_format($jurusanStats['BR'], 0, ',', '.') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Breakdown Metode Bayar Modern Mini Bar -->
                <div class="p-3 border-top bg-light">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small fw-bold text-dark"><i class="bi bi-wallet2 text-primary me-1"></i> Metode Pembayaran</span>
                        <span class="text-muted font-monospace" style="font-size: 11px;">Total: {{ array_sum($metodeStats) }} Trx</span>
                    </div>
                    <div class="row g-2 text-center" style="font-size: 11px;">
                        <div class="col-3">
                            <div class="bg-white p-1.5 rounded border">
                                <div class="text-muted" style="font-size: 9.5px;">💵 Tunai</div>
                                <strong class="text-dark">{{ $metodeStats['Tunai'] }}</strong>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="bg-white p-1.5 rounded border">
                                <div class="text-primary" style="font-size: 9.5px;">📱 QRIS</div>
                                <strong class="text-primary">{{ $metodeStats['QRIS'] }}</strong>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="bg-white p-1.5 rounded border">
                                <div class="text-info" style="font-size: 9.5px;">🏦 BCA</div>
                                <strong class="text-info">{{ $metodeStats['BCA'] }}</strong>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="bg-white p-1.5 rounded border">
                                <div class="text-warning text-dark" style="font-size: 9.5px;">🏦 Mandiri</div>
                                <strong class="text-warning text-dark">{{ $metodeStats['Mandiri'] }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaksi Kasir Terbaru Table (Clean Invoice Table Style) -->
    <div class="dribbble-card">
        <div class="card-header-clean">
            <div>
                <h2 class="card-header-title">
                    <i class="bi bi-clock-history text-primary"></i>
                    <span>Transaksi Kasir & Kuitansi Terbaru</span>
                </h2>
                <div class="text-muted" style="font-size: 11.5px; margin-top: 2px;">
                    Daftar setoran pembayaran SPP yang baru saja disahkan oleh loket
                </div>
            </div>
            <a href="{{ route('transaksi.history') }}" class="btn-modern btn-modern-secondary py-1 px-3" style="font-size: 12px;">
                <span>Buka Seluruh Riwayat</span>
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="table-responsive">
            <table class="table-dribbble">
                <thead>
                    <tr>
                        <th style="width: 105px;">Tgl Bayar</th>
                        <th>Identitas Siswa</th>
                        <th>Rombel</th>
                        <th>Bulan Dibayar</th>
                        <th>Metode</th>
                        <th>Kasir TU</th>
                        <th class="text-end">Nominal Setoran</th>
                        <th class="text-center" style="width: 70px;">Cetak</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksiTerbaru as $trx)
                        <tr>
                            <td class="font-monospace text-muted" style="font-size: 12px;">
                                <i class="bi bi-calendar3 me-1"></i> {{ \Carbon\Carbon::parse($trx->tgl_bayar)->format('d/m/Y') }}
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $trx->siswa->nama ?? '-' }}</div>
                                <div class="text-muted font-monospace" style="font-size: 11px;">NISN: {{ $trx->nisn }}</div>
                            </td>
                            <td>
                                <span class="badge-soft badge-soft-secondary">{{ $trx->siswa->kelas->nama_kelas ?? '-' }}</span>
                            </td>
                            <td>
                                <span class="badge-soft badge-soft-primary">
                                    <i class="bi bi-check2-circle text-primary me-1"></i> {{ $trx->bulan_dibayar }} {{ $trx->tahun_dibayar }}
                                </span>
                            </td>
                            <td>
                                @php $m = $trx->metode_pembayaran ?: 'Tunai'; @endphp
                                @if($m === 'QRIS')
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-1.5 py-0.5" style="font-size: 10px;">QRIS</span>
                                @elseif(str_contains($m, 'BCA'))
                                    <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-1.5 py-0.5" style="font-size: 10px;">BCA</span>
                                @elseif(str_contains($m, 'Mandiri'))
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-1.5 py-0.5" style="font-size: 10px;">Mandiri</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-1.5 py-0.5" style="font-size: 10px;">Tunai</span>
                                @endif
                            </td>
                            <td class="text-muted" style="font-size: 12px;">
                                <i class="bi bi-person me-1"></i> {{ $trx->petugas->nama_petugas ?? 'Kasir TU' }}
                            </td>
                            <td class="text-end fw-bold font-monospace text-dark" style="font-size: 13px;">
                                Rp {{ number_format($trx->jumlah_bayar, 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                <a href="{{ route('transaksi.cetak', $trx->id_pembayaran) }}" target="_blank" class="btn-modern btn-modern-secondary py-1 px-2" title="Cetak Kuitansi Thermal">
                                    <i class="bi bi-printer"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                Belum ada transaksi pembayaran yang tercatat di loket kasir.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@else
    <!-- Tampilan Khusus Petugas Kasir TU -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-md-4">
            <div class="finance-card">
                <div>
                    <div class="finance-card-icon blue">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <div class="finance-card-label">Setoran Kasir Hari Ini</div>
                    <div class="finance-card-val mono text-primary">Rp {{ number_format($totalTransaksiBulanIni, 0, ',', '.') }}</div>
                </div>
                <div class="finance-card-footer">
                    <span>Kasir Bertugas:</span>
                    <strong>{{ auth('petugas')->user()->nama_petugas }}</strong>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="finance-card">
                <div>
                    <div class="finance-card-icon emerald">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <div class="finance-card-label">Kuitansi Diterbitkan</div>
                    <div class="finance-card-val">{{ count($transaksiTerbaru) }} <span style="font-size: 14px; font-weight: 500; color: var(--text-muted);">Transaksi</span></div>
                </div>
                <div class="finance-card-footer">
                    <span>Status Thermal Printer:</span>
                    <span class="badge-soft badge-soft-success">Siap Cetak Kuitansi</span>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="finance-card">
                <div>
                    <div class="finance-card-icon amber">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div class="finance-card-label">Loket Pelayanan</div>
                    <div class="finance-card-val">Aktif Melayani</div>
                </div>
                <div class="finance-card-footer">
                    <a href="{{ route('transaksi.index') }}" class="btn-modern btn-modern-primary py-1 px-3 w-100 justify-content-center">
                        <i class="bi bi-plus-circle"></i> Buka Loket Bayar
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Transaksi Kasir -->
    <div class="dribbble-card">
        <div class="card-header-clean">
            <h2 class="card-header-title">
                <i class="bi bi-clock-history text-primary"></i>
                <span>Histori Transaksi Kasir Terbaru</span>
            </h2>
            <a href="{{ route('transaksi.history') }}" class="btn-modern btn-modern-secondary py-1 px-2.5" style="font-size: 12px;">
                Semua Transaksi &rarr;
            </a>
        </div>
        <div class="table-responsive">
            <table class="table-dribbble">
                <thead>
                    <tr>
                        <th>Tgl Bayar</th>
                        <th>Nama Siswa / NISN</th>
                        <th>Kelas</th>
                        <th>Bulan Bayar</th>
                        <th class="text-end">Jumlah</th>
                        <th class="text-center" style="width: 50px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksiTerbaru as $trx)
                        <tr>
                            <td class="text-muted font-monospace" style="font-size: 12.5px;">
                                {{ \Carbon\Carbon::parse($trx->tgl_bayar)->format('d/m/Y') }}
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $trx->siswa->nama ?? '-' }}</div>
                                <div class="text-muted font-monospace" style="font-size: 11.5px;">{{ $trx->nisn }}</div>
                            </td>
                            <td>
                                <span class="badge-soft badge-soft-secondary">{{ $trx->siswa->kelas->nama_kelas ?? '-' }}</span>
                            </td>
                            <td>
                                <span class="badge-soft badge-soft-primary">{{ $trx->bulan_dibayar }} {{ $trx->tahun_dibayar }}</span>
                            </td>
                            <td class="text-end fw-bold font-monospace text-dark">
                                Rp {{ number_format($trx->jumlah_bayar, 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                <a href="{{ route('transaksi.cetak', $trx->id_pembayaran) }}" target="_blank" class="btn-modern btn-modern-secondary py-1 px-2" title="Cetak Kuitansi Thermal">
                                    <i class="bi bi-printer"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada transaksi pembayaran tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endif

@endsection

@push('scripts')
@if(auth('petugas')->user()->level === 'admin')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const ctx = document.getElementById('monthlyTrendChart');
    if (!ctx) return;

    @php
        $defaultTrend = [0,0,0,0,0,0,0,0,0,0,0,0];
        $trendData = isset($trenBulananData) ? $trenBulananData : $defaultTrend;
    @endphp
    const dataValues = {!! json_encode($trendData) !!};

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [{
                label: 'Penerimaan Kas (Rp)',
                data: dataValues,
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37, 99, 235, 0.08)',
                fill: true,
                tension: 0.35,
                borderWidth: 2.5,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#2563eb',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0f172a',
                    padding: 10,
                    titleFont: { size: 12, weight: 'bold' },
                    bodyFont: { size: 12, family: 'JetBrains Mono' },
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
                    ticks: { color: '#64748b', font: { size: 11, weight: '600' } }
                },
                y: {
                    grid: { color: '#f1f5f9' },
                    ticks: {
                        color: '#64748b',
                        font: { size: 11, family: 'JetBrains Mono' },
                        callback: function(val) {
                            if (val >= 1000000) return (val / 1000000) + 'jt';
                            if (val >= 1000) return (val / 1000) + 'rb';
                            return val;
                        }
                    }
                }
            }
        }
    });
});
</script>
@endif
@endpush

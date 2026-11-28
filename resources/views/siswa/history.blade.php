@extends('layouts.siswa')

@section('title', 'Tagihan & Histori SPP')

@section('content')

<!-- Welcome Banner Siswa (Ronas IT Student Portal Style) -->
<div class="dribbble-card mb-4" style="background: linear-gradient(135deg, #064e3b 0%, #065f46 60%, #059669 100%); color: #ffffff; border: none;">
    <div class="card-body-clean p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <div style="width: 54px; height: 54px; background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(10px); border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 24px; border: 1px solid rgba(255, 255, 255, 0.2);">
                🎓
            </div>
            <div>
                <span class="badge bg-white text-success px-2.5 py-1 rounded-pill fw-bold mb-1" style="font-size: 11px;">
                    Portal Siswa Aktif
                </span>
                <h1 style="font-size: 22px; font-weight: 800; letter-spacing: -0.4px; margin: 0; color: #ffffff;">
                    {{ $siswa->nama }}
                </h1>
                <div style="font-size: 12.5px; color: #d1fae5; margin-top: 2px;">
                    NISN: <span class="font-monospace fw-bold">{{ $siswa->nisn }}</span> &bull; 
                    NIS: <span class="font-monospace fw-bold">{{ $siswa->nis }}</span> &bull; 
                    Kelas: <span class="fw-bold">{{ $siswa->kelas->nama_kelas ?? '-' }}</span> ({{ $siswa->kelas->kompetensi_keahlian }})
                </div>
            </div>
        </div>

        <div>
            <a href="{{ route('siswa.kartu_spp', $siswa->nisn) }}" target="_blank" class="btn btn-light fw-bold text-success shadow-sm d-inline-flex align-items-center gap-2 py-2 px-3.5" style="border-radius: 10px; font-size: 13px;">
                <i class="bi bi-printer-fill"></i>
                <span>Cetak Kartu SPP 12 Bulan</span>
            </a>
        </div>
    </div>
</div>

<!-- 3 Health/Care.io Inspired Tuition Metric Cards -->
<div class="row g-4 mb-4">
    <div class="col-12 col-md-4">
        <div class="metric-student-tile">
            <div class="d-flex justify-content-between align-items-start">
                <div class="metric-student-icon blue">
                    <i class="bi bi-tag-fill"></i>
                </div>
                <span class="badge-soft badge-soft-primary">T.A {{ $siswa->spp->tahun }}</span>
            </div>
            <div class="metric-student-label">Ketetapan Tarif SPP</div>
            <div class="metric-student-value text-primary">Rp {{ number_format($siswa->spp->nominal ?? 0, 0, ',', '.') }}</div>
            <div class="metric-student-desc">Tarif resmi bulanan konsentrasi {{ $siswa->kelas->kompetensi_keahlian }}</div>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="metric-student-tile">
            <div class="d-flex justify-content-between align-items-start">
                <div class="metric-student-icon green">
                    <i class="bi bi-check2-circle"></i>
                </div>
                <span class="badge-soft badge-soft-success">{{ $totalBulanLunas }} / 12 Lunas</span>
            </div>
            <div class="metric-student-label">Total Sudah Dibayarkan</div>
            <div class="metric-student-value text-success">Rp {{ number_format($totalTerbayar, 0, ',', '.') }}</div>
            <div class="metric-student-desc"><strong class="text-success">{{ $totalBulanLunas }} Bulan</strong> setoran telah disahkan kasir TU</div>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="metric-student-tile">
            <div class="d-flex justify-content-between align-items-start">
                <div class="metric-student-icon red">
                    <i class="bi bi-exclamation-circle-fill"></i>
                </div>
                <span class="badge-soft badge-soft-danger">{{ $sisaBulanTunggakan }} Bulan Tertunggak</span>
            </div>
            <div class="metric-student-label">Sisa Tunggakan (1 Tahun)</div>
            <div class="metric-student-value text-danger">Rp {{ number_format($totalSisaTunggakan, 0, ',', '.') }}</div>
            <div class="metric-student-desc">
                @if($totalSisaTunggakan == 0)
                    <span class="text-success fw-bold"><i class="bi bi-stars"></i> Selamat! SPP 1 Tahun Telah Lunas Penuh</span>
                @else
                    Wajib dilunasi sebelum pelaksanaan asesmen sekolah
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Kolom Kiri: Matriks 12 Bulan Pelunasan (Care.io / Ronas IT Clean Pills) -->
    <div class="col-12 col-lg-5">
        <div class="dribbble-card mb-4">
            <div class="card-header-clean">
                <div>
                    <h2 class="card-header-title">
                        <i class="bi bi-calendar-check text-success"></i>
                        <span>Matriks 12 Bulan SPP</span>
                    </h2>
                    <div class="text-muted" style="font-size: 11.5px; margin-top: 2px;">
                        Tahun Ajaran Aktif {{ $siswa->spp->tahun }}
                    </div>
                </div>
                <span class="badge-soft {{ $totalBulanLunas == 12 ? 'badge-soft-success' : 'badge-soft-warning' }}">
                    {{ $totalBulanLunas }}/12 Lunas
                </span>
            </div>
            <div class="card-body-clean">
                <div class="row g-2.5">
                    @foreach($bulanList as $bln)
                        @php $isPaid = in_array($bln, $bulanTerbayar); @endphp
                        <div class="col-4">
                            <div class="month-pill {{ $isPaid ? 'paid' : 'unpaid' }}">
                                <i class="bi {{ $isPaid ? 'bi-check-circle-fill' : 'bi-dash-circle' }}"></i>
                                <span>{{ $bln }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center" style="font-size: 11.5px;">
                    <div class="d-flex align-items-center gap-1.5 text-success fw-bold">
                        <i class="bi bi-check-circle-fill"></i> Lunas Divalidasi
                    </div>
                    <div class="d-flex align-items-center gap-1.5 text-muted">
                        <i class="bi bi-dash-circle"></i> Menunggu Setoran
                    </div>
                </div>
            </div>
        </div>

        <!-- Kartu Catatan Prosedur Loket -->
        <div class="dribbble-card">
            <div class="card-header-clean">
                <h2 class="card-header-title">
                    <i class="bi bi-info-circle text-primary"></i>
                    <span>Informasi Loket Pembayaran</span>
                </h2>
            </div>
            <div class="card-body-clean text-muted" style="font-size: 12.5px; line-height: 1.6;">
                <p class="mb-2">
                    <strong class="text-dark">Lokasi Loket:</strong> Ruang Tata Usaha (TU) SMK Jakarta Pusat 1.
                </p>
                <p class="mb-2">
                    <strong class="text-dark">Jam Layanan:</strong> Senin - Jumat, pukul 07.30 s/d 15.00 WIB.
                </p>
                <p class="mb-0">
                    Setelah melakukan setoran tunai, mintalah kuitansi thermal fisik bertanda tangan kasir dan pastikan status bulan di portal ini telah berubah menjadi lunas.
                </p>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Histori Tagihan / Kuitansi Kasir Pembayaran -->
    <div class="col-12 col-lg-7">
        <div class="dribbble-card">
            <div class="card-header-clean">
                <div>
                    <h2 class="card-header-title">
                        <i class="bi bi-receipt-cutoff text-primary"></i>
                        <span>Riwayat Setoran & Kuitansi Resmi</span>
                    </h2>
                    <div class="text-muted" style="font-size: 11.5px; margin-top: 2px;">
                        Arsip digital seluruh kuitansi pembayaran SPP yang disahkan
                    </div>
                </div>
                <span class="badge-soft badge-soft-secondary font-monospace">{{ count($historyPembayaran) }} Bukti Bayar</span>
            </div>
            <div class="table-responsive">
                <table class="table-dribbble">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Tanggal Bayar</th>
                            <th>Bulan Dibayar</th>
                            <th>Metode</th>
                            <th>Kasir TU</th>
                            <th class="text-end">Jumlah</th>
                            <th class="text-center" style="width: 70px;">Kuitansi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($historyPembayaran as $idx => $hp)
                            <tr>
                                <td class="text-muted font-monospace" style="font-size: 12px;">{{ $idx + 1 }}</td>
                                <td class="font-monospace text-dark" style="font-size: 12.5px;">
                                    <i class="bi bi-calendar-event text-muted me-1"></i> {{ \Carbon\Carbon::parse($hp->tgl_bayar)->format('d/m/Y') }}
                                </td>
                                <td>
                                    <span class="badge-soft badge-soft-success">
                                        <i class="bi bi-check2 me-1"></i> {{ $hp->bulan_dibayar }} {{ $hp->tahun_dibayar }}
                                    </span>
                                </td>
                                <td>
                                    @php $m = $hp->metode_pembayaran ?: 'Tunai'; @endphp
                                    @if($m === 'QRIS')
                                        <span class="badge bg-primary text-white px-2 py-0.5" style="font-size: 10.5px;"><i class="bi bi-qr-code me-1"></i>QRIS</span>
                                    @elseif(str_contains($m, 'BCA'))
                                        <span class="badge bg-info text-dark px-2 py-0.5" style="font-size: 10.5px;"><i class="bi bi-bank me-1"></i>BCA</span>
                                    @elseif(str_contains($m, 'Mandiri'))
                                        <span class="badge bg-warning text-dark px-2 py-0.5" style="font-size: 10.5px;"><i class="bi bi-bank2 me-1"></i>Mandiri</span>
                                    @else
                                        <span class="badge bg-secondary text-white px-2 py-0.5" style="font-size: 10.5px;"><i class="bi bi-cash me-1"></i>Tunai</span>
                                    @endif
                                </td>
                                <td class="text-muted" style="font-size: 12px;">
                                    <i class="bi bi-person me-1"></i> {{ $hp->petugas->nama_petugas ?? 'Kasir TU' }}
                                </td>
                                <td class="text-end fw-bold font-monospace text-dark" style="font-size: 13px;">
                                    Rp {{ number_format($hp->jumlah_bayar, 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('transaksi.cetak', $hp->id_pembayaran) }}" target="_blank" class="btn-modern btn-modern-secondary py-1 px-2" title="Cetak Kuitansi Thermal">
                                        <i class="bi bi-printer text-muted"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <div class="mb-2"><i class="bi bi-receipt text-muted fs-1"></i></div>
                                    <div class="fw-bold">Belum Ada Riwayat Pembayaran</div>
                                    <div class="small mt-1">Silakan lakukan setoran SPP di loket tata usaha sekolah.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection

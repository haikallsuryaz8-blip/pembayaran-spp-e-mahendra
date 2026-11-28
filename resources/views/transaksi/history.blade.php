@extends('layouts.app')

@section('title', 'Riwayat Kasir')

@section('content')

<div class="page-toolbar">
    <div>
        <h1 class="page-title">Riwayat Transaksi Kasir</h1>
        <p class="page-subtitle">Daftar seluruh transaksi penerimaan kas SPP dari siswa &bull; SMK JAKARTA PUSAT 1</p>
    </div>
    <div>
        <a href="{{ route('transaksi.index') }}" class="btn-modern btn-modern-primary">
            <i class="bi bi-plus-lg"></i>
            <span>Entri Transaksi Baru</span>
        </a>
    </div>
</div>

<!-- Filter Pencarian Riwayat -->
<div class="dribbble-card mb-4">
    <div class="card-body-clean py-3">
        <form action="{{ route('transaksi.history') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md-10">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control-modern w-100" placeholder="Cari berdasarkan nama siswa atau nomor NISN...">
            </div>
            <div class="col-12 col-md-2">
                <button type="submit" class="btn-modern btn-modern-secondary w-100 justify-content-center">
                    <i class="bi bi-search"></i>
                    <span>Filter Data</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Riwayat Transaksi -->
<div class="dribbble-card">
    <div class="card-header-clean">
        <h2 class="card-header-title">
            <i class="bi bi-clock-history text-primary"></i>
            <span>Catatan Transaksi Pembayaran</span>
        </h2>
        <span class="text-muted small">Total: {{ $pembayaran->total() }} Data</span>
    </div>
    <div class="table-responsive">
        <table class="table-dribbble">
            <thead>
                <tr>
                    <th style="width: 45px;">No</th>
                    <th>Tanggal Bayar</th>
                    <th>Nama Siswa / NISN</th>
                    <th>Kelas</th>
                    <th>Bulan SPP</th>
                    <th>Metode & Referensi</th>
                    <th>Petugas Penerima</th>
                    <th class="text-end">Jumlah Bayar</th>
                    <th class="text-center" style="width: 70px;">Kuitansi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pembayaran as $idx => $p)
                    <tr>
                        <td class="text-muted" style="font-size:12px;">{{ $pembayaran->firstItem() + $idx }}</td>
                        <td class="font-monospace text-muted" style="font-size: 12.5px;">
                            {{ \Carbon\Carbon::parse($p->tgl_bayar)->format('d/m/Y') }}
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $p->siswa->nama ?? '-' }}</div>
                            <div class="text-muted font-monospace" style="font-size: 11.5px;">NISN: {{ $p->nisn }}</div>
                        </td>
                        <td>
                            <span class="badge-soft badge-soft-secondary">{{ $p->siswa->kelas->nama_kelas ?? '-' }}</span>
                        </td>
                        <td>
                            <span class="badge-soft badge-soft-primary">{{ $p->bulan_dibayar }} {{ $p->tahun_dibayar }}</span>
                        </td>
                        <td>
                            @php $m = $p->metode_pembayaran ?: 'Tunai'; @endphp
                            @if($m === 'QRIS')
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-0.5" style="font-size: 11px;"><i class="bi bi-qr-code me-1"></i>QRIS</span>
                            @elseif(str_contains($m, 'BCA'))
                                <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-2 py-0.5" style="font-size: 11px;"><i class="bi bi-bank me-1"></i>BCA</span>
                            @elseif(str_contains($m, 'Mandiri'))
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-0.5" style="font-size: 11px;"><i class="bi bi-bank2 me-1"></i>Mandiri</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-0.5" style="font-size: 11px;"><i class="bi bi-cash me-1"></i>Tunai</span>
                            @endif
                            @if($p->nomor_referensi)
                                <div class="text-muted font-monospace mt-1" style="font-size: 10px;">{{ $p->nomor_referensi }}</div>
                            @endif
                        </td>
                        <td class="text-muted">{{ $p->petugas->nama_petugas ?? 'Kasir TU' }}</td>
                        <td class="text-end fw-bold font-monospace text-dark">
                            Rp {{ number_format($p->jumlah_bayar, 0, ',', '.') }}
                        </td>
                        <td class="text-center">
                            <a href="{{ route('transaksi.cetak', $p->id_pembayaran) }}" target="_blank" class="btn-modern btn-modern-secondary py-1 px-2" title="Cetak Kuitansi Thermal">
                                <i class="bi bi-printer"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            Tidak ada transaksi pembayaran yang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($pembayaran->hasPages())
        <div class="card-header-clean bg-white border-top">
            {{ $pembayaran->links() }}
        </div>
    @endif
</div>

@endsection

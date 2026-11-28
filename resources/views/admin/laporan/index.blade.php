@extends('layouts.app')

@section('title', 'Laporan Pembayaran SPP')

@section('content')

<div class="page-header-container">
    <div>
        <h1 class="page-header-title">Rekapitulasi Laporan SPP</h1>
        <p class="page-header-desc">Penyusunan rekapitulasi penerimaan kas berdasarkan periode waktu, kelas, dan jurusan</p>
    </div>
</div>

<!-- Filter Laporan Form -->
<div class="card-pro mb-4">
    <div class="card-pro-header">
        <h2 class="card-pro-title">
            <i class="bi bi-funnel text-muted"></i>
            <span>Filter Kriteria Laporan</span>
        </h2>
    </div>
    <div class="card-pro-body">
        <form action="{{ route('laporan.index') }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label-pro">Tanggal Mulai</label>
                <input type="date" name="tgl_mulai" class="form-control form-control-pro" value="{{ request('tgl_mulai') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label-pro">Tanggal Selesai</label>
                <input type="date" name="tgl_selesai" class="form-control form-control-pro" value="{{ request('tgl_selesai') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label-pro">Pilih Rombel Kelas</label>
                <select name="id_kelas" class="form-select form-select-pro">
                    <option value="">-- Semua Kelas --</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id_kelas }}" {{ request('id_kelas') == $k->id_kelas ? 'selected' : '' }}>
                            {{ $k->nama_kelas }} ({{ $k->kompetensi_keahlian }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label-pro">Pilih Kompetensi Keahlian</label>
                <select name="jurusan" class="form-select form-select-pro">
                    <option value="">-- Semua Jurusan --</option>
                    @foreach($jurusanList as $jur)
                        <option value="{{ $jur }}" {{ request('jurusan') == $jur ? 'selected' : '' }}>
                            {{ $jur }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 text-end pt-2 border-top">
                <a href="{{ route('laporan.index') }}" class="btn btn-pro btn-pro-outline me-2">Reset Filter</a>
                <button type="submit" class="btn btn-pro btn-pro-primary">
                    <i class="bi bi-filter"></i>
                    <span>Terapkan Filter</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Rekapitulasi Laporan -->
<div class="card-pro">
    <div class="card-pro-header">
        <div>
            <span class="text-muted small">Total Penerimaan Kas:</span>
            <strong class="text-dark fs-6 ms-1">Rp {{ number_format($totalBayar, 0, ',', '.') }}</strong>
            <span class="text-muted small ms-2">({{ $pembayaran->count() }} Transaksi Terpilih)</span>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('laporan.cetak', request()->all()) }}" target="_blank" class="btn btn-pro btn-pro-outline btn-sm">
                <i class="bi bi-printer"></i>
                <span>Cetak Dokumen PDF</span>
            </a>
            <a href="{{ route('laporan.excel', request()->all()) }}" class="btn btn-pro btn-pro-outline btn-sm">
                <i class="bi bi-file-earmark-excel"></i>
                <span>Export Format Excel</span>
            </a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table-pro">
            <thead>
                <tr>
                    <th style="width: 40px;">No</th>
                    <th>Tanggal Bayar</th>
                    <th>Nama Siswa / NISN</th>
                    <th>Kelas</th>
                    <th>Bulan Bayar</th>
                    <th>Petugas Penerima</th>
                    <th class="text-end">Jumlah Bayar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pembayaran as $idx => $p)
                    <tr>
                        <td class="text-muted" style="font-size:12px;">{{ $idx + 1 }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->tgl_bayar)->format('d/m/Y') }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $p->siswa->nama ?? '-' }}</div>
                            <div class="text-muted" style="font-size: 11px;">NISN: {{ $p->nisn }}</div>
                        </td>
                        <td>
                            <span class="badge-clean badge-clean-secondary">{{ $p->siswa->kelas->nama_kelas ?? '-' }}</span>
                        </td>
                        <td>
                            <span class="badge-clean badge-clean-primary">{{ $p->bulan_dibayar }} {{ $p->tahun_dibayar }}</span>
                        </td>
                        <td class="text-muted" style="font-size: 12px;">{{ $p->petugas->nama_petugas ?? 'Kasir TU' }}</td>
                        <td class="text-end fw-semibold text-dark">Rp {{ number_format($p->jumlah_bayar, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            Tidak ada transaksi pembayaran pada rentang kriteria ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekapitulasi Pembayaran SPP — SMK Jakarta Pusat 1</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11.5px;
            color: #111;
            background: #fff;
            padding: 24px 32px;
        }
        /* Header Kop Surat */
        .kop {
            display: flex;
            align-items: center;
            gap: 16px;
            border-bottom: 3px solid #1a3c8f;
            padding-bottom: 12px;
            margin-bottom: 6px;
        }
        .kop-logo {
            width: 60px;
            height: 60px;
            background: #1a3c8f;
            color: #fff;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: 900;
            flex-shrink: 0;
        }
        .kop-text h1 {
            font-size: 16px;
            font-weight: 900;
            text-transform: uppercase;
            color: #1a3c8f;
            letter-spacing: 0.5px;
        }
        .kop-text p {
            font-size: 10.5px;
            color: #374151;
            margin-top: 2px;
        }
        .doc-title-row {
            text-align: center;
            margin: 14px 0 8px;
        }
        .doc-title-row h2 {
            font-size: 14px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #111;
        }
        .doc-title-row p {
            font-size: 11px;
            color: #4b5563;
            margin-top: 3px;
        }
        /* Info Filter */
        .info-box {
            display: flex;
            justify-content: space-between;
            background: #f0f4ff;
            border: 1px solid #c7d7f9;
            border-radius: 6px;
            padding: 10px 16px;
            margin-bottom: 14px;
            font-size: 11px;
        }
        .info-box span { color: #374151; }
        .info-box strong { color: #1a3c8f; }
        /* Tabel */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        thead tr {
            background: #1a3c8f;
            color: #fff;
        }
        thead th {
            padding: 8px 10px;
            font-size: 10.5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 700;
            border: 1px solid #1a3c8f;
        }
        tbody tr { border-bottom: 1px solid #e5e7eb; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        tbody td {
            padding: 7px 10px;
            border: 1px solid #e5e7eb;
            vertical-align: middle;
        }
        tfoot tr {
            background: #1a3c8f;
            color: #fff;
        }
        tfoot td {
            padding: 9px 10px;
            font-weight: 700;
            border: 1px solid #1a3c8f;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        /* TTD */
        .ttd-section {
            display: flex;
            justify-content: flex-end;
            margin-top: 30px;
        }
        .ttd-box {
            text-align: center;
            width: 220px;
        }
        .ttd-box p { font-size: 11px; color: #374151; }
        .ttd-box .nama {
            margin-top: 55px;
            font-weight: 700;
            border-top: 1px solid #374151;
            padding-top: 4px;
        }
        /* Print */
        .no-print { display: flex; justify-content: flex-end; margin-bottom: 16px; gap: 8px; }
        .btn-print {
            background: #1a3c8f; color: #fff; border: none; border-radius: 6px;
            padding: 8px 20px; font-size: 13px; font-weight: 700; cursor: pointer;
        }
        @media print {
            body { padding: 0; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <button class="btn-print" onclick="window.print()">🖨️ Cetak Laporan PDF</button>
        <button onclick="window.close()" style="background:#6b7280;color:#fff;border:none;border-radius:6px;padding:8px 16px;font-size:13px;cursor:pointer;">✕ Tutup</button>
    </div>

    <!-- Kop Surat -->
    <div class="kop">
        <div class="kop-logo">JP1</div>
        <div class="kop-text">
            <h1>SMK Jakarta Pusat 1</h1>
            <p>Jl. Abdul Muis No. 44, Petojo Selatan, Gambir, Jakarta Pusat 10160 &bull; Telp. (021) 3843975</p>
            <p>NPSN: 20100548 &bull; Terakreditasi A</p>
        </div>
    </div>

    <!-- Judul Dokumen -->
    <div class="doc-title-row">
        <h2>Laporan Rekapitulasi Pembayaran SPP</h2>
        <p>Tahun Ajaran 2026 &bull; Tanggal Cetak: {{ date('d F Y, H:i') }} WIB</p>
    </div>

    <!-- Info Filter -->
    <div class="info-box">
        <span>Periode: <strong>
            {{ request('tgl_mulai') ? date('d/m/Y', strtotime(request('tgl_mulai'))) : 'Semua Waktu' }}
            –
            {{ request('tgl_selesai') ? date('d/m/Y', strtotime(request('tgl_selesai'))) : 'Sekarang' }}
        </strong></span>
        <span>Kelas: <strong>{{ request('id_kelas') ? 'Kelas Terpilih' : 'Semua Kelas' }}</strong></span>
        <span>Total Transaksi: <strong>{{ count($pembayaran) }} transaksi</strong></span>
        <span>Total Penerimaan: <strong>Rp {{ number_format($totalBayar, 0, ',', '.') }}</strong></span>
    </div>

    <!-- Tabel Data -->
    <table>
        <thead>
            <tr>
                <th style="width:30px" class="text-center">No</th>
                <th style="width:80px">Tgl Bayar</th>
                <th style="width:95px">NISN</th>
                <th>Nama Siswa</th>
                <th style="width:80px">Kelas</th>
                <th style="width:85px">Bulan Bayar</th>
                <th style="width:110px">Petugas TU</th>
                <th style="width:95px" class="text-right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pembayaran as $index => $p)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ date('d/m/Y', strtotime($p->tgl_bayar)) }}</td>
                    <td>{{ $p->nisn }}</td>
                    <td><strong>{{ $p->siswa->nama ?? 'Siswa Terhapus' }}</strong></td>
                    <td>{{ $p->siswa->kelas->nama_kelas ?? '-' }}</td>
                    <td>{{ $p->bulan_dibayar }} {{ $p->tahun_dibayar }}</td>
                    <td>{{ $p->petugas->nama_petugas ?? 'Kasir TU' }}</td>
                    <td class="text-right">Rp {{ number_format($p->jumlah_bayar, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center;padding:20px;color:#6b7280;">
                        Tidak ada data transaksi pada rentang filter ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
        @if(count($pembayaran) > 0)
            <tfoot>
                <tr>
                    <td colspan="7" class="text-right">TOTAL PENERIMAAN KAS SPP:</td>
                    <td class="text-right">Rp {{ number_format($totalBayar, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        @endif
    </table>

    <!-- TTD -->
    <div class="ttd-section">
        <div class="ttd-box">
            <p>Jakarta, {{ date('d F Y') }}</p>
            <p>Kepala Bagian Keuangan / TU,</p>
            <div class="nama">( ............................................. )</div>
        </div>
    </div>

</body>
</html>

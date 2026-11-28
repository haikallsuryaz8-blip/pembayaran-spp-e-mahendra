<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuitansi SPP - {{ $pembayaran->siswa->nama ?? 'Siswa' }} - SMK JAKARTA PUSAT 1</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #e8ecf0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }
        .page-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
            width: 100%;
        }
        /* Tombol aksi (hanya tampil di layar, hilang saat print) */
        .action-bar {
            display: flex;
            gap: 10px;
        }
        .btn-print {
            background: #1a56db;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 10px 24px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .btn-close-win {
            background: #6b7280;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }
        /* Kartu Kuitansi Utama */
        .kuitansi-card {
            background: #fff;
            width: 540px;
            max-width: 100%;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.12);
        }
        /* Header Kuitansi — stripe biru atas */
        .kuitansi-header {
            background: #1a3c8f;
            color: #fff;
            padding: 18px 24px;
            text-align: center;
            border-bottom: 4px solid #f59e0b;
        }
        .kuitansi-header .sekolah-nama {
            font-size: 16px;
            font-weight: 800;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .kuitansi-header .sekolah-alamat {
            font-size: 10.5px;
            color: #bfdbfe;
            margin-top: 2px;
        }
        .kuitansi-header .doc-title {
            margin-top: 10px;
            background: #f59e0b;
            color: #1a3c8f;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 4px 16px;
            border-radius: 20px;
            display: inline-block;
        }
        /* Nomor & tanggal */
        .kuitansi-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 24px;
            background: #f0f4ff;
            border-bottom: 1px solid #e5e7eb;
            font-size: 11.5px;
        }
        .kuitansi-meta .no-kuitansi {
            font-weight: 700;
            color: #1a3c8f;
            letter-spacing: 0.5px;
        }
        .kuitansi-meta .tgl-cetak {
            color: #4b5563;
        }
        /* Body Data */
        .kuitansi-body {
            padding: 20px 24px;
        }
        .data-group {
            margin-bottom: 14px;
        }
        .data-group-title {
            font-size: 10px;
            font-weight: 700;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 8px;
            padding-bottom: 4px;
            border-bottom: 1px dashed #e5e7eb;
        }
        .data-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 5px;
            font-size: 12.5px;
        }
        .data-label {
            color: #6b7280;
            min-width: 130px;
            flex-shrink: 0;
        }
        .data-value {
            font-weight: 600;
            color: #111827;
            text-align: right;
            flex: 1;
        }
        /* Box Total */
        .total-box {
            background: #f0f4ff;
            border: 2px solid #1a3c8f;
            border-radius: 8px;
            padding: 14px 20px;
            margin: 16px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .total-box .total-label {
            font-size: 12px;
            font-weight: 700;
            color: #374151;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .total-box .total-nominal {
            font-size: 22px;
            font-weight: 800;
            color: #1a3c8f;
        }
        .status-lunas {
            display: inline-block;
            background: #dcfce7;
            color: #15803d;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 20px;
            border: 1px solid #86efac;
            letter-spacing: 0.5px;
        }
        /* Tanda tangan */
        .ttd-section {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px dashed #d1d5db;
        }
        .ttd-box {
            text-align: center;
            width: 44%;
            font-size: 11.5px;
            color: #374151;
        }
        .ttd-box .ttd-label {
            font-weight: 700;
            margin-bottom: 50px;
        }
        .ttd-box .ttd-nama {
            font-weight: 700;
            border-top: 1px solid #374151;
            padding-top: 4px;
            margin-top: 4px;
        }
        /* Footer */
        .kuitansi-footer {
            background: #f9fafb;
            border-top: 1px solid #e5e7eb;
            padding: 10px 24px;
            text-align: center;
            font-size: 10.5px;
            color: #9ca3af;
        }
        /* Print */
        @media print {
            body {
                background: #fff;
                padding: 0;
                display: block;
            }
            .action-bar { display: none !important; }
            .kuitansi-card {
                box-shadow: none;
                border-radius: 0;
                width: 100%;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
<div class="page-wrapper">
    <!-- Tombol Aksi -->
    <div class="action-bar no-print">
        <button class="btn-print" onclick="window.print()">
            🖨️ Cetak Kuitansi
        </button>
        <button class="btn-close-win" onclick="window.close()">✕ Tutup</button>
    </div>

    <!-- Kartu Kuitansi -->
    <div class="kuitansi-card">

        <!-- Header -->
        <div class="kuitansi-header">
            <div class="sekolah-nama">SMK JAKARTA PUSAT 1</div>
            <div class="sekolah-alamat">Jl. Abdul Muis No. 44, Petojo Selatan, Gambir, Jakarta Pusat 10160 | Telp. (021) 3843975</div>
            <div class="doc-title">📄 Bukti Pembayaran SPP Resmi</div>
        </div>

        <!-- Meta: No Kuitansi & Tanggal -->
        <div class="kuitansi-meta">
            <span class="no-kuitansi">No. : SPP/{{ date('Y', strtotime($pembayaran->tgl_bayar)) }}/{{ str_pad($pembayaran->id_pembayaran, 5, '0', STR_PAD_LEFT) }}</span>
            <span class="tgl-cetak">Tanggal Bayar: <strong>{{ \Carbon\Carbon::parse($pembayaran->tgl_bayar)->locale('id')->isoFormat('D MMMM Y') }}</strong></span>
        </div>

        <!-- Body -->
        <div class="kuitansi-body">

            <!-- Data Siswa -->
            <div class="data-group">
                <div class="data-group-title">📋 Data Siswa</div>
                <div class="data-row">
                    <span class="data-label">Nama Lengkap</span>
                    <span class="data-value">{{ $pembayaran->siswa->nama ?? '-' }}</span>
                </div>
                <div class="data-row">
                    <span class="data-label">NISN / NIS</span>
                    <span class="data-value">{{ $pembayaran->nisn }} / {{ $pembayaran->siswa->nis ?? '-' }}</span>
                </div>
                <div class="data-row">
                    <span class="data-label">Kelas / Jurusan</span>
                    <span class="data-value">{{ $pembayaran->siswa->kelas->nama_kelas ?? '-' }} – {{ $pembayaran->siswa->kelas->kompetensi_keahlian ?? '-' }}</span>
                </div>
                <div class="data-row">
                    <span class="data-label">Tahun Ajaran</span>
                    <span class="data-value">{{ $pembayaran->spp->tahun ?? '2026' }}</span>
                </div>
            </div>

            <!-- Detail Pembayaran -->
            <div class="data-group">
                <div class="data-group-title">💰 Rincian Pembayaran</div>
                <div class="data-row">
                    <span class="data-label">Jenis Pembayaran</span>
                    <span class="data-value">SPP (Sumbangan Pembinaan Pendidikan)</span>
                </div>
                <div class="data-row">
                    <span class="data-label">Periode Bayar</span>
                    <span class="data-value"><strong>{{ $pembayaran->bulan_dibayar }} {{ $pembayaran->tahun_dibayar }}</strong></span>
                </div>
                <div class="data-row">
                    <span class="data-label">Metode Bayar</span>
                    <span class="data-value"><strong>{{ $pembayaran->metode_pembayaran ?: 'Tunai' }}</strong></span>
                </div>
                @if($pembayaran->nomor_referensi)
                <div class="data-row">
                    <span class="data-label">No. Referensi / Trx ID</span>
                    <span class="data-value" style="font-family: monospace;">{{ $pembayaran->nomor_referensi }}</span>
                </div>
                @endif
                <div class="data-row">
                    <span class="data-label">Diterima Oleh</span>
                    <span class="data-value">{{ $pembayaran->petugas->nama_petugas ?? 'Kasir TU' }}</span>
                </div>
                <div class="data-row">
                    <span class="data-label">Waktu Transaksi</span>
                    <span class="data-value">{{ \Carbon\Carbon::parse($pembayaran->created_at)->timezone('Asia/Jakarta')->locale('id')->isoFormat('D MMM Y, HH:mm') }} WIB</span>
                </div>
            </div>

            <!-- Total Bayar -->
            <div class="total-box">
                <div>
                    <div class="total-label">Total Dibayarkan</div>
                    <span class="status-lunas">✓ LUNAS</span>
                </div>
                <div class="total-nominal">Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</div>
            </div>

            <!-- Tanda Tangan -->
            <div class="ttd-section">
                <div class="ttd-box">
                    <div class="ttd-label">Penerima / Siswa,</div>
                    <div class="ttd-nama">( {{ $pembayaran->siswa->nama ?? '...................' }} )</div>
                </div>
                <div class="ttd-box">
                    <div class="ttd-label">Petugas TU / Kasir,</div>
                    <div class="ttd-nama">( {{ $pembayaran->petugas->nama_petugas ?? '...................' }} )</div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="kuitansi-footer">
            Simpan kuitansi ini sebagai bukti pembayaran yang sah &bull; Dicetak dari SIM SPP Online SMK Jakarta Pusat 1 &bull; &copy; 2026
        </div>
    </div>
</div>
</body>
</html>

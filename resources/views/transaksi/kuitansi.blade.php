<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuitansi SPP - {{ $pembayaran->siswa->nama ?? 'Siswa' }} - SMK JAKARTA PUSAT 1</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            min-height: 100vh;
            padding: 28px 16px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .action-bar {
            display: flex;
            gap: 12px;
            margin-bottom: 22px;
        }
        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 22px;
            font-size: 13.5px;
            font-weight: 700;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            transition: all 0.15s ease;
            text-decoration: none;
        }
        .btn-print {
            background: #0f172a;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.18);
        }
        .btn-print:hover {
            background: #1e293b;
            transform: translateY(-1px);
        }
        .btn-close {
            background: #ffffff;
            color: #475569;
            border: 1px solid #cbd5e1;
        }
        .btn-close:hover {
            background: #f8fafc;
            color: #0f172a;
        }

        /* Lembar Dokumen Kuitansi Resmi */
        .invoice-sheet {
            background: #ffffff;
            width: 680px;
            max-width: 100%;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.08), 0 8px 10px -6px rgba(15, 23, 42, 0.04);
            padding: 36px 42px;
            position: relative;
            overflow: hidden;
        }

        /* Aksen garis watermark atas */
        .invoice-sheet::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #2563eb, #38bdf8, #059669);
        }

        /* Kop Surat Sekolah */
        .kop-surat {
            display: flex;
            align-items: center;
            gap: 20px;
            padding-bottom: 20px;
            border-bottom: 2px solid #0f172a;
            margin-bottom: 24px;
        }
        .kop-logo {
            width: 64px;
            height: 64px;
            background: #0f172a;
            color: #ffffff;
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-family: 'Space Grotesk', sans-serif;
            flex-shrink: 0;
            line-height: 1.1;
        }
        .kop-logo span:first-child {
            font-size: 20px;
            letter-spacing: 0.5px;
        }
        .kop-logo span:last-child {
            font-size: 8.5px;
            font-weight: 600;
            opacity: 0.75;
            letter-spacing: 1px;
        }
        .kop-detail {
            flex-grow: 1;
        }
        .kop-instansi {
            font-size: 11px;
            font-weight: 700;
            color: #64748b;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 2px;
        }
        .kop-nama {
            font-size: 21px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.3px;
        }
        .kop-alamat {
            font-size: 11px;
            color: #475569;
            margin-top: 4px;
            line-height: 1.45;
        }

        /* Bar Judul Kuitansi & Status Lunas */
        .receipt-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 24px;
        }
        .receipt-title-box h2 {
            font-size: 17px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.2px;
        }
        .receipt-title-box p {
            font-size: 11.5px;
            color: #64748b;
            margin-top: 3px;
        }
        .badge-verified {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
            padding: 6px 14px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .badge-verified::before {
            content: '';
            width: 7px;
            height: 7px;
            background: #10b981;
            border-radius: 50%;
        }

        /* Metadata Ringkas */
        .meta-strip {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 18px;
            margin-bottom: 24px;
            gap: 12px;
        }
        .meta-col {
            display: flex;
            flex-direction: column;
        }
        .meta-label {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #64748b;
            margin-bottom: 3px;
        }
        .meta-val {
            font-size: 12.5px;
            font-weight: 700;
            color: #0f172a;
            font-family: 'Space Grotesk', sans-serif;
        }

        /* Tabel Rincian Pembayaran Elegan */
        .billing-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }
        .billing-table th {
            text-align: left;
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #475569;
            padding: 10px 14px;
            border-bottom: 2px solid #e2e8f0;
            background: #fafafa;
        }
        .billing-table td {
            padding: 13px 14px;
            font-size: 12.5px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: top;
        }
        .billing-table tr:last-child td {
            border-bottom: 2px solid #0f172a;
        }
        .billing-item-name {
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 3px;
        }
        .billing-item-sub {
            font-size: 11px;
            color: #64748b;
            line-height: 1.4;
        }

        /* Kotak Total Pelunasan */
        .amount-summary {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 32px;
        }
        .amount-box {
            width: 320px;
        }
        .amount-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12.5px;
            padding: 6px 0;
            color: #475569;
        }
        .amount-row.total-highlight {
            border-top: 2px solid #0f172a;
            margin-top: 6px;
            padding-top: 10px;
            font-size: 15px;
            font-weight: 800;
            color: #0f172a;
        }
        .total-nominal {
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
            font-family: 'Space Grotesk', sans-serif;
        }

        /* Kolom Tanda Tangan */
        .signatures-wrapper {
            display: flex;
            justify-content: space-between;
            padding-top: 12px;
            margin-top: 12px;
        }
        .sig-col {
            width: 220px;
            text-align: center;
        }
        .sig-role {
            font-size: 11px;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 60px;
            line-height: 1.4;
        }
        .sig-name {
            font-size: 12.5px;
            font-weight: 700;
            color: #0f172a;
            border-bottom: 1.5px solid #0f172a;
            padding-bottom: 4px;
            margin-bottom: 4px;
        }
        .sig-sub {
            font-size: 10px;
            color: #64748b;
        }

        /* Footer Nota */
        .receipt-footer {
            margin-top: 36px;
            padding-top: 14px;
            border-top: 1px dashed #cbd5e1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 10.5px;
            color: #94a3b8;
        }

        /* Mode Print */
        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .action-bar { display: none !important; }
            .invoice-sheet {
                border: none;
                box-shadow: none;
                padding: 0;
                width: 100%;
                max-width: 100%;
                border-radius: 0;
            }
            .invoice-sheet::before { display: none; }
        }
    </style>
</head>
<body>

    <!-- Tombol Aksi (Hanya di Layar) -->
    <div class="action-bar no-print">
        <button class="btn-action btn-print" onclick="window.print()">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                <path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z"/>
                <path d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2H5zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4V3zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2H5zm7 2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1z"/>
            </svg>
            Cetak Kuitansi Resmi / PDF
        </button>
        <button class="btn-action btn-close" onclick="window.close()">Tutup Jendela</button>
    </div>

    <!-- Lembar Dokumen Kuitansi Resmi -->
    <div class="invoice-sheet">

        <!-- Kop Surat Resmi Sekolah -->
        <div class="kop-surat">
            <div class="kop-logo">
                <span>JP1</span>
                <span>JAKPUS</span>
            </div>
            <div class="kop-detail">
                <div class="kop-instansi">Pemerintah Provinsi DKI Jakarta &bull; Dinas Pendidikan</div>
                <div class="kop-nama">SMK JAKARTA PUSAT 1</div>
                <div class="kop-alamat">
                    Jl. Abdul Muis No. 44, Petojo Selatan, Gambir, Jakarta Pusat 10160 &bull; Telp. (021) 3843975<br>
                    Website: www.smkjakartapusat1.sch.id &bull; NPSN: 20100108
                </div>
            </div>
        </div>

        <!-- Judul & Status Dokumen -->
        <div class="receipt-header">
            <div class="receipt-title-box">
                <h2>BUKTI PEMBAYARAN IURAN SPP</h2>
                <p>Dokumen tanda bukti penerimaan kas resmi yang disahkan oleh Loket Tata Usaha.</p>
            </div>
            <div>
                <span class="badge-verified">LUNAS &bull; TERVERIFIKASI</span>
            </div>
        </div>

        <!-- Metadata Transaksi -->
        <div class="meta-strip">
            <div class="meta-col">
                <span class="meta-label">Nomor Kuitansi</span>
                <span class="meta-val">SPP/{{ date('Y', strtotime($pembayaran->tgl_bayar)) }}/{{ str_pad($pembayaran->id_pembayaran, 5, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="meta-col">
                <span class="meta-label">Tanggal Bayar</span>
                <span class="meta-val">{{ \Carbon\Carbon::parse($pembayaran->tgl_bayar)->locale('id')->isoFormat('D MMMM Y') }}</span>
            </div>
            <div class="meta-col">
                <span class="meta-label">Waktu Transaksi (WIB)</span>
                <span class="meta-val">{{ \Carbon\Carbon::parse($pembayaran->created_at)->timezone('Asia/Jakarta')->locale('id')->isoFormat('D MMM Y, HH:mm') }} WIB</span>
            </div>
        </div>

        <!-- Rincian Siswa & Pembayaran -->
        <table class="billing-table">
            <thead>
                <tr>
                    <th style="width: 50%;">Keterangan & Rincian Tagihan</th>
                    <th style="width: 25%;">Identitas Siswa</th>
                    <th style="width: 25%; text-align: right;">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div class="billing-item-name">Sumbangan Pembinaan Pendidikan (SPP)</div>
                        <div class="billing-item-sub">
                            Periode Bulan: <strong>{{ $pembayaran->bulan_dibayar }} {{ $pembayaran->tahun_dibayar }}</strong><br>
                            Metode Bayar: <strong>{{ $pembayaran->metode_pembayaran ?: 'Tunai' }}</strong>
                            @if($pembayaran->nomor_referensi)
                                &bull; Ref: <code>{{ $pembayaran->nomor_referensi }}</code>
                            @endif
                            <br>Kasir Penerima: {{ $pembayaran->petugas->nama_petugas ?? 'Kasir TU' }}
                        </div>
                    </td>
                    <td>
                        <div class="billing-item-name">{{ $pembayaran->siswa->nama ?? '-' }}</div>
                        <div class="billing-item-sub">
                            NISN: {{ $pembayaran->nisn }}<br>
                            NIS: {{ $pembayaran->siswa->nis ?? '-' }}<br>
                            Kelas: {{ $pembayaran->siswa->kelas->nama_kelas ?? '-' }}<br>
                            Jurusan: {{ $pembayaran->siswa->kelas->kompetensi_keahlian ?? '-' }}
                        </div>
                    </td>
                    <td style="text-align: right; font-weight: 700; color: #0f172a; font-family: 'Space Grotesk', sans-serif;">
                        Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Ringkasan Angka Pelunasan -->
        <div class="amount-summary">
            <div class="amount-box">
                <div class="amount-row">
                    <span>Subtotal Tagihan:</span>
                    <span style="font-weight: 600;">Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</span>
                </div>
                <div class="amount-row">
                    <span>Biaya Administrasi:</span>
                    <span style="font-weight: 600; color: #16a34a;">Rp 0 (Gratis)</span>
                </div>
                <div class="amount-row total-highlight">
                    <span>TOTAL DIBAYAR:</span>
                    <span class="total-nominal">Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Tanda Tangan Dual Approval -->
        <div class="signatures-wrapper">
            <div class="sig-col">
                <div class="sig-role">
                    Penerima / Siswa,<br>
                    Tanda tangan bukti setor
                </div>
                <div class="sig-name">{{ $pembayaran->siswa->nama ?? 'Siswa Bersangkutan' }}</div>
                <div class="sig-sub">NISN: {{ $pembayaran->nisn }}</div>
            </div>
            <div class="sig-col">
                <div class="sig-role">
                    Petugas Loket TU / Kasir,<br>
                    SMK JAKARTA PUSAT 1
                </div>
                <div class="sig-name">{{ $pembayaran->petugas->nama_petugas ?? 'Bagian Keuangan TU' }}</div>
                <div class="sig-sub">Valid & Sah oleh Sistem Keuangan</div>
            </div>
        </div>

        <!-- Footer Dokumen -->
        <div class="receipt-footer">
            <div>
                Simpan kuitansi ini sebagai bukti pembayaran yang sah &bull; Dicetak secara otomatis melalui SIM SPP Online
            </div>
            <div>
                &copy; {{ date('Y') }} SMK JAKARTA PUSAT 1
            </div>
        </div>

    </div>

</body>
</html>

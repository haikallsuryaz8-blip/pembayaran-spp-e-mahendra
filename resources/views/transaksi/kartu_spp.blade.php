<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Pembayaran SPP - {{ $siswa->nama }} ({{ $siswa->nisn }})</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            color: #1e293b;
            margin: 0;
            padding: 20px;
            background-color: #f8fafc;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .header {
            display: flex;
            align-items: center;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .header-logo {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            background: #2563eb;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            font-weight: bold;
            margin-right: 15px;
            flex-shrink: 0;
        }

        .header-text {
            flex-grow: 1;
            text-align: center;
        }

        .header-text h2 {
            margin: 0;
            font-size: 18px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: 0.5px;
        }

        .header-text h3 {
            margin: 3px 0;
            font-size: 13px;
            font-weight: 700;
            color: #2563eb;
        }

        .header-text p {
            margin: 0;
            font-size: 10px;
            color: #64748b;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 20px;
            background: #f1f5f9;
            padding: 12px 16px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
        }

        .info-item {
            display: flex;
            font-size: 11px;
            line-height: 1.6;
        }

        .info-label {
            width: 130px;
            color: #64748b;
            font-weight: 600;
        }

        .info-val {
            font-weight: 700;
            color: #0f172a;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table th, table td {
            border: 1px solid #cbd5e1;
            padding: 7px 10px;
            font-size: 11px;
        }

        table th {
            background-color: #0f172a;
            color: #ffffff;
            text-align: center;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 10px;
            letter-spacing: 0.5px;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }

        .badge-lunas {
            display: inline-block;
            background-color: #dcfce7;
            color: #166534;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 10px;
            border: 1px solid #bbf7d0;
        }

        .badge-belum {
            display: inline-block;
            background-color: #fee2e2;
            color: #991b1b;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 10px;
            border: 1px solid #fecaca;
        }

        .summary-box {
            display: flex;
            justify-content: space-between;
            background: #fafafa;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 12px 18px;
            margin-bottom: 25px;
        }

        .summary-item {
            text-align: center;
        }

        .summary-label {
            font-size: 10px;
            color: #64748b;
            text-transform: uppercase;
            font-weight: 700;
        }

        .summary-value {
            font-size: 14px;
            font-weight: 800;
            margin-top: 2px;
        }

        .val-lunas { color: #16a34a; }
        .val-tunggakan { color: #dc2626; }
        .val-total { color: #2563eb; }

        .signatures {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            padding: 0 20px;
        }

        .sig-col {
            text-align: center;
            width: 200px;
        }

        .sig-title {
            font-size: 11px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 60px;
        }

        .sig-name {
            font-weight: 700;
            text-decoration: underline;
            color: #0f172a;
        }

        .sig-sub {
            font-size: 10px;
            color: #64748b;
            margin-top: 2px;
        }

        .no-print {
            text-align: center;
            margin-bottom: 20px;
        }

        .btn-print {
            background-color: #2563eb;
            color: white;
            border: none;
            padding: 9px 20px;
            font-weight: bold;
            font-size: 12px;
            border-radius: 6px;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(37, 99, 235, 0.2);
        }

        .btn-print:hover {
            background-color: #1d4ed8;
        }

        .btn-close {
            background-color: #64748b;
            color: white;
            border: none;
            padding: 9px 16px;
            font-weight: bold;
            font-size: 12px;
            border-radius: 6px;
            cursor: pointer;
            margin-left: 8px;
        }

        @media print {
            .no-print { display: none; }
            body { background: #ffffff; padding: 0; }
            .container { border: none; box-shadow: none; padding: 0; width: 100%; max-width: 100%; }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <button class="btn-print" onclick="window.print()">🖨️ Cetak Kartu SPP / Simpan PDF</button>
        <button class="btn-close" onclick="window.close()">Tutup Jendela</button>
    </div>

    <div class="container">
        <!-- Header Kop Sekolah -->
        <div class="header">
            <div class="header-logo">
                JP1
            </div>
            <div class="header-text">
                <h2>SMK JAKARTA PUSAT 1</h2>
                <h3>KARTU PEMBAYARAN IURAN SPP TAHUN AJARAN 2026</h3>
                <p>Jl. Abdul Muis No. 44, Petojo Selatan, Gambir, Jakarta Pusat 10160 • Telp: (021) 3843975</p>
            </div>
        </div>

        <!-- Biodata Siswa -->
        <div class="info-grid">
            <div>
                <div class="info-item">
                    <span class="info-label">Nama Lengkap</span>
                    <span class="info-val">: {{ strtoupper($siswa->nama) }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">NISN / NIS</span>
                    <span class="info-val">: {{ $siswa->nisn }} / {{ $siswa->nis }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Kelas / Jurusan</span>
                    <span class="info-val">: {{ $siswa->kelas->nama_kelas }} ({{ $siswa->kelas->kompetensi_keahlian }})</span>
                </div>
            </div>
            <div>
                <div class="info-item">
                    <span class="info-label">Tahun Ajaran / SPP</span>
                    <span class="info-val">: Tahun {{ $siswa->spp->tahun }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Tarif SPP Bulanan</span>
                    <span class="info-val">: Rp {{ number_format($siswa->spp->nominal, 0, ',', '.') }},-</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Status Angsuran</span>
                    <span class="info-val">: {{ $totalBulanLunas }} Bulan Lunas / {{ $sisaBulanTunggakan }} Bulan Belum</span>
                </div>
            </div>
        </div>

        <!-- Tabel 12 Bulan Pembayaran -->
        <table>
            <thead>
                <tr>
                    <th style="width: 30px;">No</th>
                    <th>Bulan</th>
                    <th>Tgl Bayar</th>
                    <th>No. Kuitansi</th>
                    <th>Nominal Bayar</th>
                    <th>Status</th>
                    <th>Petugas Penerima</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bulanList as $index => $bulan)
                    @php
                        $trx = $pembayaranPerBulan->get($bulan);
                        $isLunas = !is_null($trx);
                    @endphp
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td><strong>{{ $bulan }}</strong></td>
                        <td class="text-center">{{ $isLunas ? date('d/m/Y', strtotime($trx->tgl_bayar)) : '-' }}</td>
                        <td class="text-center">{{ $isLunas ? '#SPP-' . str_pad($trx->id_pembayaran, 6, '0', STR_PAD_LEFT) : '-' }}</td>
                        <td class="text-right">{{ $isLunas ? 'Rp ' . number_format($trx->jumlah_bayar, 0, ',', '.') : '-' }}</td>
                        <td class="text-center">
                            @if($isLunas)
                                <span class="badge-lunas">LUNAS</span>
                            @else
                                <span class="badge-belum">BELUM BAYAR</span>
                            @endif
                        </td>
                        <td class="text-center">
                            {{ $isLunas ? ($trx->petugas->nama_petugas ?? 'Petugas TU') : '-' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Ringkasan Finansial -->
        <div class="summary-box">
            <div class="summary-item">
                <div class="summary-label">Total Terbayar</div>
                <div class="summary-value val-lunas">Rp {{ number_format($totalTerbayar, 0, ',', '.') }}</div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Sisa Tunggakan</div>
                <div class="summary-value val-tunggakan">Rp {{ number_format($totalSisaTunggakan, 0, ',', '.') }}</div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Total Biaya SPP 1 Tahun</div>
                <div class="summary-value val-total">Rp {{ number_format($siswa->spp->nominal * 12, 0, ',', '.') }}</div>
            </div>
        </div>

        <!-- Kolom Tanda Tangan Resmi -->
        <div class="signatures">
            <div class="sig-col">
                <div class="sig-title">Mengetahui,<br>Orang Tua / Wali Siswa</div>
                <div class="sig-name">( ............................................ )</div>
                <div class="sig-sub">Tanda tangan & Nama Jelas</div>
            </div>
            <div class="sig-col">
                <div class="sig-title">Jakarta, {{ date('d F Y') }}<br>Petugas Tata Usaha / Keuangan</div>
                <div class="sig-name">( {{ Auth::guard('petugas')->user()->nama_petugas ?? 'Bagian Administrasi TU' }} )</div>
                <div class="sig-sub">SMK JAKARTA PUSAT 1</div>
            </div>
        </div>
    </div>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwitansi Pembayaran SPP - {{ $pembayaran->siswa->nama ?? 'Siswa' }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Times New Roman", Times, serif;
        }
        body {
            background-color: #f3f4f6;
            color: #000;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .no-print {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
        }
        .btn {
            font-family: Arial, sans-serif;
            font-size: 13px;
            font-weight: bold;
            padding: 8px 18px;
            border-radius: 4px;
            cursor: pointer;
            border: 1px solid #999;
        }
        .btn-print {
            background-color: #1e3a8a;
            color: #fff;
            border: none;
        }
        .btn-close {
            background-color: #fff;
            color: #333;
        }

        /* Lembar Kwitansi Fisik Asli */
        .kwitansi-paper {
            background-color: #fff;
            width: 780px;
            max-width: 100%;
            padding: 30px 40px;
            border: 2px solid #000;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        /* Kop Surat Resmi */
        .kop-table {
            width: 100%;
            border-bottom: 3px double #000;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        .kop-logo-cell {
            width: 75px;
            text-align: center;
            vertical-align: middle;
        }
        .emblem-logo {
            width: 65px;
            height: 65px;
            border: 2px solid #000;
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 16px;
            line-height: 1.1;
            margin: 0 auto;
        }
        .emblem-sub {
            font-size: 8px;
            letter-spacing: 0.5px;
        }
        .kop-text-cell {
            text-align: center;
            vertical-align: middle;
        }
        .kop-header-1 {
            font-size: 14px;
            font-weight: normal;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .kop-header-2 {
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin: 2px 0;
        }
        .kop-header-alamat {
            font-size: 11px;
            line-height: 1.35;
        }

        /* Judul Kwitansi */
        .title-section {
            text-align: center;
            margin-bottom: 20px;
        }
        .title-text {
            font-size: 17px;
            font-weight: bold;
            text-decoration: underline;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        .nomor-surat {
            font-size: 12px;
            margin-top: 4px;
        }

        /* Form Isian Format Titik Dua Blanko Kwitansi Asli */
        .isi-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
            line-height: 1.8;
            margin-bottom: 20px;
        }
        .isi-table td {
            vertical-align: top;
            padding: 3px 0;
        }
        .col-label {
            width: 210px;
        }
        .col-colon {
            width: 20px;
            text-align: center;
        }
        .col-val {
            font-weight: normal;
        }
        .bold-val {
            font-weight: bold;
        }
        .terbilang-box {
            font-style: italic;
            background: #fafafa;
            border: 1px dashed #777;
            padding: 4px 8px;
            display: inline-block;
            font-weight: bold;
        }

        /* Bagian Bawah: Terbilang & Tanda Tangan */
        .bottom-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 15px;
        }
        .nominal-badge {
            border: 2px solid #000;
            padding: 10px 18px;
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 1px;
            background: #fff;
            display: inline-block;
        }
        .stempel-lunas {
            border: 2px solid #b91c1c;
            color: #b91c1c;
            padding: 4px 14px;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
            display: inline-block;
            margin-top: 6px;
            transform: rotate(-3deg);
        }

        /* Tanda Tangan */
        .ttd-wrapper {
            display: flex;
            gap: 40px;
            text-align: center;
        }
        .ttd-box {
            width: 190px;
            font-size: 12.5px;
        }
        .ttd-space {
            height: 60px;
        }
        .ttd-name {
            font-weight: bold;
            text-decoration: underline;
        }
        .ttd-nip {
            font-size: 11px;
            margin-top: 2px;
        }

        .footer-note {
            margin-top: 25px;
            padding-top: 8px;
            border-top: 1px solid #ccc;
            font-size: 10px;
            font-style: italic;
            color: #444;
            display: flex;
            justify-content: space-between;
        }

        @media print {
            body {
                background: #fff;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
            .kwitansi-paper {
                box-shadow: none;
                border: 2px solid #000;
                width: 100%;
                max-width: 100%;
                padding: 20px 25px;
            }
        }
    </style>
</head>
<body>

    <!-- Tombol Navigasi Cetak -->
    <div class="no-print">
        <button class="btn btn-print" onclick="window.print()">Cetak Kwitansi (Print / PDF)</button>
        <button class="btn btn-close" onclick="window.close()">Tutup</button>
    </div>

    <!-- Lembar Dokumen Kwitansi Resmi Sekolah -->
    <div class="kwitansi-paper">

        <!-- Kop Surat Lembaga Sekolah -->
        <table class="kop-table">
            <tr>
                <td class="kop-logo-cell">
                    <div class="emblem-logo">
                        <span>JP 1</span>
                        <span class="emblem-sub">SMK</span>
                    </div>
                </td>
                <td class="kop-text-cell">
                    <div class="kop-header-1">PEMERINTAH PROVINSI DAERAH KHUSUS IBUKOTA JAKARTA</div>
                    <div class="kop-header-1">DINAS PENDIDIKAN MENENGAH DAN KEJURUAN</div>
                    <div class="kop-header-2">SMK JAKARTA PUSAT 1</div>
                    <div class="kop-header-alamat">
                        Jl. Abdul Muis No. 44, RT.3/RW.8, Petojo Selatan, Kec. Gambir, Kota Jakarta Pusat 10160<br>
                        Telp. (021) 3843975 | NPSN: 20100108 | Website: www.smkjakartapusat1.sch.id
                    </div>
                </td>
            </tr>
        </table>

        <!-- Judul Dokumen & Nomor Agenda -->
        <div class="title-section">
            <div class="title-text">KWITANSI BUKTI PEMBAYARAN SPP</div>
            <div class="nomor-surat">
                Nomor: SPP/{{ date('Y', strtotime($pembayaran->tgl_bayar)) }}/{{ str_pad($pembayaran->id_pembayaran, 5, '0', STR_PAD_LEFT) }}
            </div>
        </div>

        <!-- Tabel Isian Standar Kwitansi Sekolah -->
        <table class="isi-table">
            <tr>
                <td class="col-label">Telah Terima Dari</td>
                <td class="col-colon">:</td>
                <td class="col-val bold-val">{{ strtoupper($pembayaran->siswa->nama ?? '-') }}</td>
            </tr>
            <tr>
                <td class="col-label">Nomor Induk Siswa (NISN / NIS)</td>
                <td class="col-colon">:</td>
                <td class="col-val">{{ $pembayaran->nisn }} / {{ $pembayaran->siswa->nis ?? '-' }}</td>
            </tr>
            <tr>
                <td class="col-label">Kelas / Jurusan</td>
                <td class="col-colon">:</td>
                <td class="col-val">{{ $pembayaran->siswa->kelas->nama_kelas ?? '-' }} &mdash; {{ $pembayaran->siswa->kelas->kompetensi_keahlian ?? '-' }}</td>
            </tr>
            <tr>
                <td class="col-label">Uang Sejumlah</td>
                <td class="col-colon">:</td>
                <td class="col-val">
                    <div class="terbilang-box">
                        # {{ ucwords(terbilang_rupiah($pembayaran->jumlah_bayar)) }} Rupiah #
                    </div>
                </td>
            </tr>
            <tr>
                <td class="col-label">Untuk Pembayaran</td>
                <td class="col-colon">:</td>
                <td class="col-val">
                    Iuran Sumbangan Pembinaan Pendidikan (SPP) Bulan <strong>{{ $pembayaran->bulan_dibayar }} {{ $pembayaran->tahun_dibayar }}</strong>
                </td>
            </tr>
            <tr>
                <td class="col-label">Metode Pembayaran</td>
                <td class="col-colon">:</td>
                <td class="col-val">
                    {{ $pembayaran->metode_pembayaran ?: 'Tunai' }}
                    @if($pembayaran->nomor_referensi)
                        (Ref: {{ $pembayaran->nomor_referensi }})
                    @endif
                </td>
            </tr>
            <tr>
                <td class="col-label">Waktu Transaksi Masuk</td>
                <td class="col-colon">:</td>
                <td class="col-val">
                    {{ \Carbon\Carbon::parse($pembayaran->created_at)->timezone('Asia/Jakarta')->locale('id')->isoFormat('dddd, D MMMM Y - HH:mm') }} WIB
                </td>
            </tr>
        </table>

        <!-- Total Nominal & Tanda Tangan -->
        <div class="bottom-section">
            <div>
                <div class="nominal-badge">
                    Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }},-
                </div>
                <div>
                    <span class="stempel-lunas">✓ LUNAS</span>
                </div>
            </div>

            <div class="ttd-wrapper">
                <div class="ttd-box">
                    <div>Penyetor / Siswa,</div>
                    <div class="ttd-space"></div>
                    <div class="ttd-name">( {{ $pembayaran->siswa->nama ?? '.....................' }} )</div>
                    <div class="ttd-nip">NISN: {{ $pembayaran->nisn }}</div>
                </div>

                <div class="ttd-box">
                    <div>Jakarta, {{ \Carbon\Carbon::parse($pembayaran->tgl_bayar)->locale('id')->isoFormat('D MMMM Y') }}</div>
                    <div>Petugas Tata Usaha / Keuangan,</div>
                    <div class="ttd-space"></div>
                    <div class="ttd-name">( {{ $pembayaran->petugas->nama_petugas ?? 'Petugas TU' }} )</div>
                    <div class="ttd-nip">SMK JAKARTA PUSAT 1</div>
                </div>
            </div>
        </div>

        <!-- Catatan Footer -->
        <div class="footer-note">
            <span>Perhatian: Kuitansi ini adalah bukti pembayaran yang sah dari Loket Keuangan SMK Jakarta Pusat 1.</span>
            <span>SIM SPP Online &bull; T.A 2026/2027</span>
        </div>

    </div>

</body>
</html>
<?php
function terbilang_rupiah($angka) {
    $angka = abs((float)$angka);
    $baca = array('', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas');
    $terbilang = '';
    if ($angka < 12) {
        $terbilang = ' ' . $baca[$angka];
    } else if ($angka < 20) {
        $terbilang = terbilang_rupiah($angka - 10) . ' belas';
    } else if ($angka < 100) {
        $terbilang = terbilang_rupiah(floor($angka / 10)) . ' puluh' . terbilang_rupiah($angka % 10);
    } else if ($angka < 200) {
        $terbilang = ' seratus' . terbilang_rupiah($angka - 100);
    } else if ($angka < 1000) {
        $terbilang = terbilang_rupiah(floor($angka / 100)) . ' ratus' . terbilang_rupiah($angka % 100);
    } else if ($angka < 2000) {
        $terbilang = ' seribu' . terbilang_rupiah($angka - 1000);
    } else if ($angka < 1000000) {
        $terbilang = terbilang_rupiah(floor($angka / 1000)) . ' ribu' . terbilang_rupiah($angka % 1000);
    } else if ($angka < 1000000000) {
        $terbilang = terbilang_rupiah(floor($angka / 1000000)) . ' juta' . terbilang_rupiah($angka % 1000000);
    }
    return trim($terbilang);
}
?>

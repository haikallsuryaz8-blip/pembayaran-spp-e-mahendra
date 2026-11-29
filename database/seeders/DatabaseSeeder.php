<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Kelas;
use App\Models\Spp;
use App\Models\Petugas;
use App\Models\Siswa;
use App\Models\Pembayaran;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Bersihkan Data Lama
        $driver = \Illuminate\Support\Facades\DB::getDriverName();
        if ($driver === 'mysql') {
            \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            Pembayaran::truncate();
            Siswa::truncate();
            Spp::truncate();
            \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        } elseif ($driver === 'pgsql') {
            \Illuminate\Support\Facades\DB::statement('TRUNCATE TABLE pembayaran, siswa, spp CASCADE;');
        } else {
            Pembayaran::query()->delete();
            Siswa::query()->delete();
            Spp::query()->delete();
        }

        // 2. Buat Tarif SPP (Minimal 2 Tahun Ajaran sesuai Rubrik Basdat 2026: 2025 dan 2026)
        // Tahun Ajaran Sebelumnya (2025)
        $sppRpl2025 = Spp::create(['tahun' => 2025, 'nominal' => 550000]);
        $sppAk2025  = Spp::create(['tahun' => 2025, 'nominal' => 480000]);
        
        // Tahun Ajaran Berjalan (2026 - Kasta Sultan RPL Rp 600.000!)
        $sppRpl = Spp::create(['tahun' => 2026, 'nominal' => 600000]); // RPL: Rp 600.000
        $sppAk  = Spp::create(['tahun' => 2026, 'nominal' => 500000]); // AK:  Rp 500.000
        $sppMp  = Spp::create(['tahun' => 2026, 'nominal' => 450000]); // MP:  Rp 450.000
        $sppBr  = Spp::create(['tahun' => 2026, 'nominal' => 420000]); // BR:  Rp 420.000

        // 3. Seed Master Kelas (4 Jurusan dari Kelas X s/d XII)
        $daftarKelas = [
            // RPL
            'X RPL' => Kelas::updateOrCreate(['nama_kelas' => 'X RPL'], ['kompetensi_keahlian' => 'Rekayasa Perangkat Lunak']),
            'XI RPL' => Kelas::updateOrCreate(['nama_kelas' => 'XI RPL'], ['kompetensi_keahlian' => 'Rekayasa Perangkat Lunak']),
            'XII RPL' => Kelas::updateOrCreate(['nama_kelas' => 'XII RPL'], ['kompetensi_keahlian' => 'Rekayasa Perangkat Lunak']),
            // Bisnis Retail (BR)
            'X BR' => Kelas::updateOrCreate(['nama_kelas' => 'X BR'], ['kompetensi_keahlian' => 'Bisnis Retail']),
            'XI BR' => Kelas::updateOrCreate(['nama_kelas' => 'XI BR'], ['kompetensi_keahlian' => 'Bisnis Retail']),
            'XII BR' => Kelas::updateOrCreate(['nama_kelas' => 'XII BR'], ['kompetensi_keahlian' => 'Bisnis Retail']),
            // Manajemen Perkantoran (MP)
            'X MP' => Kelas::updateOrCreate(['nama_kelas' => 'X MP'], ['kompetensi_keahlian' => 'Manajemen Perkantoran']),
            'XI MP' => Kelas::updateOrCreate(['nama_kelas' => 'XI MP'], ['kompetensi_keahlian' => 'Manajemen Perkantoran']),
            'XII MP' => Kelas::updateOrCreate(['nama_kelas' => 'XII MP'], ['kompetensi_keahlian' => 'Manajemen Perkantoran']),
            // Akuntansi (AK)
            'X AK' => Kelas::updateOrCreate(['nama_kelas' => 'X AK'], ['kompetensi_keahlian' => 'Akuntansi']),
            'XI AK' => Kelas::updateOrCreate(['nama_kelas' => 'XI AK'], ['kompetensi_keahlian' => 'Akuntansi']),
            'XII AK' => Kelas::updateOrCreate(['nama_kelas' => 'XII AK'], ['kompetensi_keahlian' => 'Akuntansi']),
        ];

        // 4. Seed Petugas (Admin & Kasir TU)
        $admin = Petugas::updateOrCreate(['username' => 'admin'], [
            'password' => Hash::make('admin123'),
            'nama_petugas' => 'Haikal Administrator',
            'level' => 'admin',
        ]);

        $petugas = Petugas::updateOrCreate(['username' => 'petugas'], [
            'password' => Hash::make('petugas123'),
            'nama_petugas' => 'Staff TU Kasir',
            'level' => 'petugas',
        ]);

        // 5. Data Siswa 34 Anak Resmi Kelas XII RPL (T.A. 2026/2027)
        $siswaRplXII = [
            ['nis' => '12446', 'nisn' => '0093291211', 'nama' => 'ADHAM SANJAYA'],
            ['nis' => '12447', 'nisn' => '0097072887', 'nama' => 'AIRA MOUDI IBRAHIM'],
            ['nis' => '12448', 'nisn' => '0102669894', 'nama' => 'AJI IRAWAN'],
            ['nis' => '12450', 'nisn' => '0096571263', 'nama' => 'ALHIKAM FATHUL MUBIN'],
            ['nis' => '12451', 'nisn' => '0094908093', 'nama' => 'ANANTA ANBIYA DWIPRAMA WIJAYA'],
            ['nis' => '12452', 'nisn' => '0109968109', 'nama' => 'AZZALEA DWINA SYATIFA'],
            ['nis' => '12453', 'nisn' => '0091337419', 'nama' => "BA'ADILLAH FIRDAUS"],
            ['nis' => '12454', 'nisn' => '0104649021', 'nama' => 'BREYKA RODOI MIKHAEL PARDEDE'],
            ['nis' => '12455', 'nisn' => '0097701450', 'nama' => 'ELBA FABIAN HAFIZ'],
            ['nis' => '12456', 'nisn' => '0095498939', 'nama' => 'FADIL ADITYA DERMAWAN'],
            ['nis' => '12458', 'nisn' => '0103115558', 'nama' => 'FAREL AHMAD RIZKI'],
            ['nis' => '12459', 'nisn' => '0097443599', 'nama' => 'HABIB SUFYAN'],
            ['nis' => '12460', 'nisn' => '0108879256', 'nama' => 'HAIKAL SURYADARMANSYAH'], // Akun Utama
            ['nis' => '12461', 'nisn' => '0098824043', 'nama' => 'JASIR FAHLERY'],
            ['nis' => '12462', 'nisn' => '0102428833', 'nama' => 'JULIANTO DHARMAWAN'],
            ['nis' => '12463', 'nisn' => '0108366016', 'nama' => 'KIREINA AVICENNA AZMI RAHMADANI'],
            ['nis' => '12464', 'nisn' => '0092754402', 'nama' => 'KURNIA VIRGIAWAN'],
            ['nis' => '12465', 'nisn' => '0107234784', 'nama' => 'MEISYIAH PUTRI AULIYAH'],
            ['nis' => '12466', 'nisn' => '0094888090', 'nama' => 'MOHAMAD ANDI LOLO'],
            ['nis' => '12467', 'nisn' => '3104643603', 'nama' => 'MUHAMAD ALVINO EKA PUTRA ISKANDAR'],
            ['nis' => '12468', 'nisn' => '0092341475', 'nama' => 'MUHAMAD FASNI MUBAROK'],
            ['nis' => '12469', 'nisn' => '0095279268', 'nama' => 'MUHAMMAD ALDIAR RAMADHAN'],
            ['nis' => '12470', 'nisn' => '0097193178', 'nama' => 'MUHAMMAD DENNIS RADITYA FIROZ'],
            ['nis' => '12471', 'nisn' => '0091454810', 'nama' => 'MUHAMMAD FAIZ MUSYAFFA'],
            ['nis' => '12472', 'nisn' => '3096461687', 'nama' => 'MUHAMMAD ZULFIKAR ARYA PRATAMA'],
            ['nis' => '12473', 'nisn' => '0108440392', 'nama' => 'NAURA FATIMAH AZZAHRA'],
            ['nis' => '12474', 'nisn' => '0093960233', 'nama' => "RABEE'AH KAMAL FASAH"],
            ['nis' => '12475', 'nisn' => '0092536479', 'nama' => 'RAFFA AL QORNI'],
            ['nis' => '12476', 'nisn' => '3108646214', 'nama' => 'RAIHAN FARIS SAPUTRA'],
            ['nis' => '12477', 'nisn' => '0104618469', 'nama' => 'RANIA SASKIA'],
            ['nis' => '12478', 'nisn' => '0094166254', 'nama' => 'REVALDO NAFA OKTAVIAN ROSA'],
            ['nis' => '12704', 'nisn' => '0098276927', 'nama' => 'RIZQI AULIA RAHMAN'],
            ['nis' => '12480', 'nisn' => '0106641139', 'nama' => 'ZAHRATUL CHAIRUNNISA'],
            ['nis' => '12481', 'nisn' => '0102788917', 'nama' => 'ZAMIR QOBUS TABARAK PRABOWO'],
        ];

        // Hubungkan Siswa dengan SPP Jurusannya Masing-Masing
        foreach ($siswaRplXII as $s) {
            Siswa::create([
                'nisn' => $s['nisn'],
                'nis' => $s['nis'],
                'nama' => $s['nama'],
                'id_kelas' => $daftarKelas['XII RPL']->id_kelas,
                'alamat' => 'Jakarta Pusat',
                'no_telp' => '0812' . rand(10000000, 99999999),
                'id_spp' => $sppRpl->id_spp,
                'password' => Hash::make($s['nis']),
            ]);
        }

        // 6. Buatkan Contoh Transaksi Riil Pembayaran Siswa
        // RPL: Haikal (Rp 600.000)
        Pembayaran::create([
            'id_petugas' => $admin->id_petugas,
            'nisn' => '0108879256',
            'tgl_bayar' => '2026-01-10',
            'bulan_dibayar' => 'Januari',
            'tahun_dibayar' => '2026',
            'id_spp' => $sppRpl->id_spp,
            'jumlah_bayar' => $sppRpl->nominal,
        ]);

        Pembayaran::create([
            'id_petugas' => $petugas->id_petugas,
            'nisn' => '0108879256',
            'tgl_bayar' => '2026-02-09',
            'bulan_dibayar' => 'Februari',
            'tahun_dibayar' => '2026',
            'id_spp' => $sppRpl->id_spp,
            'jumlah_bayar' => $sppRpl->nominal,
        ]);
    }
}

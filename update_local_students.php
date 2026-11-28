<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

$students = [
    ["nis" => "12446", "nisn" => "0093291211", "nama" => "ADHAM SANJAYA", "gender" => "L"],
    ["nis" => "12447", "nisn" => "0097072887", "nama" => "AIRA MOUDI IBRAHIM", "gender" => "P"],
    ["nis" => "12448", "nisn" => "0102669894", "nama" => "AJI IRAWAN", "gender" => "L"],
    ["nis" => "12450", "nisn" => "0096571263", "nama" => "ALHIKAM FATHUL MUBIN", "gender" => "L"],
    ["nis" => "12451", "nisn" => "0094908093", "nama" => "ANANTA ANBIYA DWIPRAMA WIJAYA", "gender" => "L"],
    ["nis" => "12452", "nisn" => "0109968109", "nama" => "AZZALEA DWINA SYATIFA", "gender" => "P"],
    ["nis" => "12453", "nisn" => "0091337419", "nama" => "BA'ADILLAH FIRDAUS", "gender" => "L"],
    ["nis" => "12454", "nisn" => "0104649021", "nama" => "BREYKA RODOI MIKHAEL PARDEDE", "gender" => "L"],
    ["nis" => "12455", "nisn" => "0097701450", "nama" => "ELBA FABIAN HAFIZ", "gender" => "L"],
    ["nis" => "12456", "nisn" => "0095498939", "nama" => "FADIL ADITYA DERMAWAN", "gender" => "L"],
    ["nis" => "12458", "nisn" => "0103115558", "nama" => "FAREL AHMAD RIZKI", "gender" => "L"],
    ["nis" => "12459", "nisn" => "0097443599", "nama" => "HABIB SUFYAN", "gender" => "L"],
    ["nis" => "12460", "nisn" => "0108879256", "nama" => "HAIKAL SURYADARMANSYAH", "gender" => "L"],
    ["nis" => "12461", "nisn" => "0098824043", "nama" => "JASIR FAHLERY", "gender" => "L"],
    ["nis" => "12462", "nisn" => "0102428833", "nama" => "JULIANTO DHARMAWAN", "gender" => "L"],
    ["nis" => "12463", "nisn" => "0108366016", "nama" => "KIREINA AVICENNA AZMI RAHMADANI", "gender" => "P"],
    ["nis" => "12464", "nisn" => "0092754402", "nama" => "KURNIA VIRGIAWAN", "gender" => "L"],
    ["nis" => "12465", "nisn" => "0107234784", "nama" => "MEISYIAH PUTRI AULIYAH", "gender" => "P"],
    ["nis" => "12466", "nisn" => "0094888090", "nama" => "MOHAMAD ANDI LOLO", "gender" => "L"],
    ["nis" => "12467", "nisn" => "3104643603", "nama" => "MUHAMAD ALVINO EKA PUTRA ISKANDAR", "gender" => "L"],
    ["nis" => "12468", "nisn" => "0092341475", "nama" => "MUHAMAD FASNI MUBAROK", "gender" => "L"],
    ["nis" => "12469", "nisn" => "0095279268", "nama" => "MUHAMMAD ALDIAR RAMADHAN", "gender" => "L"],
    ["nis" => "12470", "nisn" => "0097193178", "nama" => "MUHAMMAD DENNIS RADITYA FIROZ", "gender" => "L"],
    ["nis" => "12471", "nisn" => "0091454810", "nama" => "MUHAMMAD FAIZ MUSYAFFA", "gender" => "L"],
    ["nis" => "12472", "nisn" => "3096461687", "nama" => "MUHAMMAD ZULFIKAR ARYA PRATAMA", "gender" => "L"],
    ["nis" => "12473", "nisn" => "0108440392", "nama" => "NAURA FATIMAH AZZAHRA", "gender" => "P"],
    ["nis" => "12474", "nisn" => "0093960233", "nama" => "RABEE'AH KAMAL FASAH", "gender" => "P"],
    ["nis" => "12475", "nisn" => "0092536479", "nama" => "RAFFA AL QORNI", "gender" => "L"],
    ["nis" => "12476", "nisn" => "3108646214", "nama" => "RAIHAN FARIS SAPUTRA", "gender" => "L"],
    ["nis" => "12477", "nisn" => "0104618469", "nama" => "RANIA SASKIA", "gender" => "P"],
    ["nis" => "12478", "nisn" => "0094166254", "nama" => "REVALDO NAFA OKTAVIAN ROSA", "gender" => "L"],
    ["nis" => "12704", "nisn" => "0098276927", "nama" => "RIZQI AULIA RAHMAN", "gender" => "L"],
    ["nis" => "12480", "nisn" => "0106641139", "nama" => "ZAHRATUL CHAIRUNNISA", "gender" => "P"],
    ["nis" => "12481", "nisn" => "0102788917", "nama" => "ZAMIR QOBUS TABARAK PRABOWO", "gender" => "L"],
];

echo "Updating local database...\n";
$kelas = DB::table('kelas')->where('nama_kelas', 'XII RPL')->first();
$id_kelas = $kelas ? $kelas->id_kelas : 6;
$spp = DB::table('spp')->where('nominal', 600000)->first();
$id_spp = $spp ? $spp->id_spp : 1;

foreach ($students as $s) {
    $exists = DB::table('siswa')->where('nisn', $s['nisn'])->first();
    $data = [
        'nis' => $s['nis'],
        'nama' => $s['nama'],
        'id_kelas' => $id_kelas,
        'alamat' => 'Jakarta Pusat',
        'no_telp' => '08' . rand(111111111, 999999999),
        'id_spp' => $id_spp,
        'password' => Hash::make($s['nis']),
        'updated_at' => now()
    ];
    if ($exists) {
        DB::table('siswa')->where('nisn', $s['nisn'])->update($data);
    } else {
        $data['nisn'] = $s['nisn'];
        $data['created_at'] = now();
        DB::table('siswa')->insert($data);
    }
}
echo "Local database updated for all 34 students of XII RPL.\n";

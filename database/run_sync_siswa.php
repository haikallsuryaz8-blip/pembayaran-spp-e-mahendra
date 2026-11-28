<?php
header('Content-Type: text/plain');

try {
    $pdo = new PDO("mysql:host=localhost;dbname=if0_43446163_db_spp;charset=utf8mb4", "if0_43446163", "OMiudjn4XB0TguN", [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (Exception $e) {
    die("DB connect error: " . $e->getMessage() . "\n");
}

echo "CONNECTED TO DB\n";

// Load SQL dump
$sql = file_get_contents(__DIR__ . '/dump_siswa.sql');
if (!$sql) {
    die("dump_siswa.sql not found\n");
}

// Ensure XII RPL has id_kelas = 6 or update references
$stmt = $pdo->query("SELECT id_kelas FROM kelas WHERE nama_kelas = 'XII RPL' LIMIT 1");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$row) {
    $pdo->exec("INSERT INTO kelas (id_kelas, nama_kelas, kompetensi_keahlian, created_at, updated_at) VALUES (6, 'XII RPL', 'Rekayasa Perangkat Lunak', NOW(), NOW()) ON DUPLICATE KEY UPDATE nama_kelas = 'XII RPL'");
}

$pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
$pdo->exec("DELETE FROM siswa WHERE id_kelas = 6;");
// Execute replacement
$pdo->exec("REPLACE INTO siswa " . substr($sql, strpos($sql, "VALUES")));
$pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");

$count = $pdo->query("SELECT COUNT(*) FROM siswa WHERE id_kelas = 6")->fetchColumn();
echo "SUCCESS! Total siswa XII RPL in production: $count\n";

// Self cleanup
@unlink(__FILE__);
@unlink(__DIR__ . '/dump_siswa.sql');
echo "Cleanup finished.\n";

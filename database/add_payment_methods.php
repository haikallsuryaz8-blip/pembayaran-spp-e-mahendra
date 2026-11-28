<?php
$host = 'ep-lucky-haze-be813a1n-pooler.c-9.us-east-2.aws.neon.tech';
$user = 'neondb_owner';
$pass = 'npg_UP8ATERG5qcF';

foreach (['neondb', 'db_spp'] as $db) {
    try {
        $dsn = "pgsql:host={$host};port=5432;dbname={$db};sslmode=require;options='endpoint=ep-lucky-haze-be813a1n'";
        $pdo = new PDO($dsn, $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->exec("ALTER TABLE pembayaran ADD COLUMN IF NOT EXISTS metode_pembayaran VARCHAR(50) DEFAULT 'Tunai';");
        $pdo->exec("ALTER TABLE pembayaran ADD COLUMN IF NOT EXISTS nomor_referensi VARCHAR(100) DEFAULT NULL;");
        echo "Successfully altered table in {$db}\n";
    } catch (Exception $e) {
        echo "Error in {$db}: " . $e->getMessage() . "\n";
    }
}

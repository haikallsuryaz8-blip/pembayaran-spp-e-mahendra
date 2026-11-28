<?php
// C:\laragon\www\pembayaran-spp\api\index.php
// Vercel Serverless Entry Point for Laravel

$isVercel = isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL']);

if ($isVercel) {
    // Siapkan seluruh hierarki storage di /tmp untuk Vercel Serverless
    $dirs = [
        '/tmp/storage',
        '/tmp/storage/app',
        '/tmp/storage/app/public',
        '/tmp/storage/framework',
        '/tmp/storage/framework/cache',
        '/tmp/storage/framework/cache/data',
        '/tmp/storage/framework/sessions',
        '/tmp/storage/framework/views',
        '/tmp/storage/logs'
    ];
    foreach ($dirs as $dir) {
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
    }
}

require __DIR__ . '/../public/index.php';

<?php
$host = 'localhost';
$db = 'db_lomba_pikom';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    http_response_code(500);
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Koneksi Database Gagal</title>';
    echo '<style>body{margin:0;min-height:100vh;display:grid;place-items:center;background:#f4f7fc;font-family:system-ui,-apple-system,Segoe UI,sans-serif;color:#0f172a;padding:20px}.box{max-width:480px;background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:32px;box-shadow:0 10px 30px rgba(15,23,42,.06);text-align:center}.icon{width:52px;height:52px;border-radius:14px;background:#fef2f2;color:#dc2626;display:inline-grid;place-items:center;margin-bottom:16px;font-weight:700;font-size:22px}h1{font-size:20px;margin:0 0 10px}p{margin:0;color:#64748b;line-height:1.6;font-size:14px}code{background:#f1f5f9;padding:2px 6px;border-radius:6px;color:#0f172a}</style></head><body>';
    echo '<div class="box"><div class="icon">!</div><h1>Koneksi Database Gagal</h1><p>Pastikan layanan <strong>MySQL</strong> pada XAMPP sudah aktif, database <code>db_lomba_pikom</code> telah diimpor, dan pengaturan pada <code>config/database.php</code> sudah sesuai.</p></div></body></html>';
    exit;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

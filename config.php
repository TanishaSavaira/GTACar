<?php

date_default_timezone_set('Asia/Jakarta');

define('MAKS_HARI', 30);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$DB_HOST = getenv('DB_HOST') ?: 'aws-1-ap-southeast-1.pooler.supabase.com';
$DB_PORT = getenv('DB_PORT') ?: '5432';
$DB_NAME = getenv('DB_NAME') ?: 'postgres';
$DB_USER = getenv('DB_USER') ?: 'postgres.iswgujruttzzjqadhpqc';
$DB_PASS = getenv('DB_PASS') ?: '';
$DB_SSL  = getenv('DB_SSLMODE') ?: 'require';

try {
    $pdo = new PDO(
        "pgsql:host={$DB_HOST};port={$DB_PORT};dbname={$DB_NAME};sslmode={$DB_SSL}",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
    $pdo->exec("SET TIME ZONE 'Asia/Jakarta'");

} catch (PDOException $e) {
    error_log($e->getMessage());
    exit('Koneksi database gagal. Periksa data Supabase di config.php dan pastikan extension pdo_pgsql aktif.');
}

define('MIDTRANS_SERVER_KEY', getenv('MIDTRANS_SERVER_KEY') ?: '');
define('MIDTRANS_PRODUCTION', false);

define('GOOGLE_CLIENT_ID', getenv('GOOGLE_CLIENT_ID') ?: '875879119455-235hi7v147sjd1lr5gcif8mhio7k0k54.apps.googleusercontent.com');
define('GOOGLE_CLIENT_SECRET', getenv('GOOGLE_CLIENT_SECRET') ?: '');
// Alamat dasar website. Kosongkan di localhost (terdeteksi otomatis), isi kalau sudah hosting,
// contoh: https://domainmu.com
define('APP_URL', getenv('APP_URL') ?: '');

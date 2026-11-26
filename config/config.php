<?php

define('DB_HOST', 'localhost');
define('DB_NAME', 'beautysphere');
define('DB_USER', 'root');
define('DB_PASS', '');

define('SITE_NAME', 'Beautysphere');
define('SITE_URL', 'http://localhost/beautysphere');

define('ESEWA_MERCHANT_ID', 'EPAYTEST');
define('ESEWA_SECRET_KEY', '8gBm/:&EnhH.1/q');
define('ESEWA_FORM_URL', 'https://rc-epay.esewa.com.np/api/epay/main/v2/form');
define('ESEWA_STATUS_URL', 'https://rc-epay.esewa.com.np/api/epay/transaction/status/');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('Database connection failed. Import database/beautysphere.sql via phpMyAdmin.');
}

function url(string $path = ''): string
{
    return rtrim(SITE_URL, '/') . '/' . ltrim($path, '/');
}

function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function format_price(float $amount): string
{
    return 'Rs. ' . number_format($amount, 2);
}

function generate_order_number(): string
{
    return 'BS' . date('ymd') . strtoupper(substr(uniqid(), -6));
}

function generate_transaction_uuid(): string
{
    return sprintf(
        '%s-%s',
        date('ymdHis'),
        bin2hex(random_bytes(8))
    );
}

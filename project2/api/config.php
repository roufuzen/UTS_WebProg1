<?php
// Konfigurasi koneksi database (MySQL via XAMPP/Laragon)
const DB_HOST = '127.0.0.1';
const DB_NAME = 'rideventure';
const DB_USER = 'root';
const DB_PASS = '';

function getConnection(): PDO {
    // Env DB_DSN hanya dipakai untuk pengujian (mis. sqlite); default MySQL
    $dsn = getenv('DB_DSN') ?: 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $pdo = new PDO($dsn, getenv('DB_DSN') ? null : DB_USER, getenv('DB_DSN') ? null : DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    return $pdo;
}

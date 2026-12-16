<?php
// File awal yang dipanggil setiap halaman: memuat class, fungsi bantu, dan membuat objek
require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/Model.php';
require_once __DIR__ . '/classes/Pengguna.php';
require_once __DIR__ . '/classes/Produk.php';
require_once __DIR__ . '/fungsi.php';

// Membuat objek. Jika koneksi gagal, detail dicatat di log dan pengguna melihat pesan yang ramah
try {
    $database = new Database();
    $pengguna = new Pengguna($database);
    $produk = new Produk($database);
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit("Koneksi ke database gagal. Pastikan MySQL aktif dan database db_simaset tersedia.");
}

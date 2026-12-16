<?php
// Halaman utama: menampilkan data Pengguna dan Produk sekaligus
require_once 'koneksi.php';
include 'header.php';
?>

<div class="text-center mb-4">
    <h1 class="fw-bold text-primary">Selamat Datang di SIMASET</h1>
    <p class="lead text-secondary">Sistem Manajemen Multi-Tabel Sederhana</p>
</div>

<?php
include 'tabel_pengguna.php';
include 'tabel_produk.php';
include 'footer.php';

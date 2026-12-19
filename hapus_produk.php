<?php
// Proses hapus produk (Delete), dipanggil setelah konfirmasi SweetAlert2
require_once 'koneksi.php';

// Tolak akses langsung tanpa ID yang benar
$id = ambilId();
if ($id === null) {
    alihkan('produk.php', 'notfound');
}

// Hapus data, lalu tampilkan pesan sesuai hasilnya
try {
    $berhasil = $produk->hapus($id);
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    alihkan('produk.php', 'gagal');
}
alihkan('produk.php', $berhasil ? 'hapus' : 'notfound');

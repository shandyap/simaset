<?php
// Proses hapus pengguna (Delete), dipanggil setelah konfirmasi SweetAlert2
require_once 'koneksi.php';

// Tolak akses langsung tanpa ID yang benar
$id = ambilId();
if ($id === null) {
    alihkan('pengguna.php', 'notfound');
}

// Hapus data, lalu tampilkan pesan sesuai hasilnya
try {
    $berhasil = $pengguna->hapus($id);
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    alihkan('pengguna.php', 'gagal');
}
alihkan('pengguna.php', $berhasil ? 'hapus' : 'notfound');

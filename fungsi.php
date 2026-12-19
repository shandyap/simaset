<?php
// Kumpulan fungsi bantu yang dipakai di banyak halaman

// Mengambil input POST dan membersihkan spasi di awal dan akhir
function ambilInput(string $nama): string
{
    $nilai = $_POST[$nama] ?? "";

    return is_string($nilai) ? trim($nilai) : "";
}

// Mengambil ID dari URL, null jika tidak ada atau bukan angka positif
function ambilId(): ?int
{
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    return $id ?: null;
}

// Mengamankan teks sebelum ditampilkan di HTML (mencegah XSS)
function amankan(string|int $teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// Kembali ke halaman tabel dengan kode pesan untuk notifikasi SweetAlert2
function alihkan(string $halaman, string $pesan): never
{
    header("Location: " . $halaman . "?pesan=" . urlencode($pesan));
    exit();
}

// Mengubah kesalahan database menjadi pesan yang mudah dipahami
function pesanKesalahan(mysqli_sql_exception $e): string
{
    // Kode 1062 = data duplikat pada kolom UNIQUE (email)
    if ($e->getCode() === 1062) {
        return "Email sudah terdaftar! Silakan gunakan email lain.";
    }
    error_log($e->getMessage());

    return "Terjadi kesalahan saat menyimpan data.";
}

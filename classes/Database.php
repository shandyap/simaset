<?php
/**
 * Class Database
 * Membuka koneksi ke MySQL/MariaDB. Data koneksi bersifat private (enkapsulasi),
 * sehingga class lain hanya bisa memakai koneksi lewat getKoneksi().
 */
class Database
{
    private string $host = "localhost";
    private string $user = "root";
    private string $pass = "";
    private string $namaDb = "db_simaset";
    private mysqli $koneksi;

    // Constructor: dijalankan otomatis saat objek Database dibuat
    public function __construct()
    {
        // Setiap kesalahan query dilempar sebagai exception agar bisa ditangani dengan try-catch
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        $this->koneksi = new mysqli($this->host, $this->user, $this->pass, $this->namaDb);
        $this->koneksi->set_charset("utf8mb4");
    }

    // Mengembalikan objek koneksi untuk dipakai class model
    public function getKoneksi(): mysqli
    {
        return $this->koneksi;
    }
}

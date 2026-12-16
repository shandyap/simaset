<?php
/**
 * Abstract class Model
 * Class induk yang berisi kode bersama untuk Pengguna dan Produk.
 * Method abstract wajib dibuat oleh setiap class turunan (polymorphism).
 */
abstract class Model
{
    protected mysqli $koneksi;

    public function __construct(Database $database)
    {
        $this->koneksi = $database->getKoneksi();
    }

    // Mengambil semua data (Read)
    abstract public function ambilSemua(): array;

    // Mengambil satu data berdasarkan ID, null jika tidak ditemukan
    abstract public function ambilSatu(int $id): ?array;

    // Menyimpan data baru (Create)
    abstract public function tambah(array $data): void;

    // Memperbarui data berdasarkan ID (Update)
    abstract public function ubah(int $id, array $data): void;

    // Menghapus data berdasarkan ID (Delete), false jika ID tidak ada
    abstract public function hapus(int $id): bool;

    // Memeriksa input, mengembalikan pesan error atau null jika valid
    abstract public function validasi(array $data): ?string;

    /**
     * Menjalankan query dengan Prepared Statement.
     * Nilai dikirim terpisah dari perintah SQL sehingga aman dari SQL Injection.
     * $tipe: "s" = string, "i" = integer
     */
    protected function jalankan(string $sql, string $tipe = "", array $nilai = []): mysqli_stmt
    {
        $stmt = $this->koneksi->prepare($sql);
        if ($tipe !== "") {
            $stmt->bind_param($tipe, ...$nilai);
        }
        $stmt->execute();

        return $stmt;
    }
}

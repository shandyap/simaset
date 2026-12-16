<?php
/**
 * Class Pengguna
 * Turunan (inheritance) dari Model untuk mengelola tabel pengguna.
 */
class Pengguna extends Model
{
    private const PANJANG_MAKSIMAL = 100; // sesuai VARCHAR(100) di database

    // Mengambil semua pengguna, data terbaru di atas
    public function ambilSemua(): array
    {
        $stmt = $this->jalankan("SELECT id_pengguna, nama, email FROM pengguna ORDER BY id_pengguna DESC");

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Mengambil satu pengguna berdasarkan ID
    public function ambilSatu(int $id): ?array
    {
        $stmt = $this->jalankan("SELECT id_pengguna, nama, email FROM pengguna WHERE id_pengguna = ?", "i", [$id]);

        return $stmt->get_result()->fetch_assoc();
    }

    // Menyimpan pengguna baru
    public function tambah(array $data): void
    {
        $this->jalankan(
            "INSERT INTO pengguna (nama, email) VALUES (?, ?)",
            "ss",
            [$data['nama'], $data['email']]
        );
    }

    // Memperbarui nama dan email pengguna
    public function ubah(int $id, array $data): void
    {
        $this->jalankan(
            "UPDATE pengguna SET nama = ?, email = ? WHERE id_pengguna = ?",
            "ssi",
            [$data['nama'], $data['email'], $id]
        );
    }

    // Menghapus pengguna, affected_rows bernilai 0 jika ID tidak ada
    public function hapus(int $id): bool
    {
        $stmt = $this->jalankan("DELETE FROM pengguna WHERE id_pengguna = ?", "i", [$id]);

        return $stmt->affected_rows > 0;
    }

    // Memeriksa kolom wajib, panjang teks, dan format email
    public function validasi(array $data): ?string
    {
        if ($data['nama'] === "" || $data['email'] === "") {
            return "Semua kolom wajib diisi!";
        }
        if (mb_strlen($data['nama']) > self::PANJANG_MAKSIMAL || mb_strlen($data['email']) > self::PANJANG_MAKSIMAL) {
            return "Nama dan Email maksimal " . self::PANJANG_MAKSIMAL . " karakter!";
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return "Format email tidak valid!";
        }

        return null;
    }
}

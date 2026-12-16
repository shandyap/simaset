<?php
/**
 * Class Produk
 * Turunan (inheritance) dari Model untuk mengelola tabel produk.
 */
class Produk extends Model
{
    private const PANJANG_MAKSIMAL = 100;      // sesuai VARCHAR(100) di database
    private const ANGKA_MAKSIMAL = 2147483647; // nilai terbesar tipe INT di MySQL

    // Mengambil semua produk, data terbaru di atas
    public function ambilSemua(): array
    {
        $stmt = $this->jalankan("SELECT id_produk, nama_produk, harga, stok FROM produk ORDER BY id_produk DESC");

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Mengambil satu produk berdasarkan ID
    public function ambilSatu(int $id): ?array
    {
        $stmt = $this->jalankan("SELECT id_produk, nama_produk, harga, stok FROM produk WHERE id_produk = ?", "i", [$id]);

        return $stmt->get_result()->fetch_assoc();
    }

    // Menyimpan produk baru
    public function tambah(array $data): void
    {
        $this->jalankan(
            "INSERT INTO produk (nama_produk, harga, stok) VALUES (?, ?, ?)",
            "sii",
            [$data['nama_produk'], $data['harga'], $data['stok']]
        );
    }

    // Memperbarui nama, harga, dan stok produk
    public function ubah(int $id, array $data): void
    {
        $this->jalankan(
            "UPDATE produk SET nama_produk = ?, harga = ?, stok = ? WHERE id_produk = ?",
            "siii",
            [$data['nama_produk'], $data['harga'], $data['stok'], $id]
        );
    }

    // Menghapus produk, affected_rows bernilai 0 jika ID tidak ada
    public function hapus(int $id): bool
    {
        $stmt = $this->jalankan("DELETE FROM produk WHERE id_produk = ?", "i", [$id]);

        return $stmt->affected_rows > 0;
    }

    // Memeriksa kolom wajib, panjang nama, lalu harga dan stok
    public function validasi(array $data): ?string
    {
        if ($data['nama_produk'] === "" || $data['harga'] === "" || $data['stok'] === "") {
            return "Semua kolom wajib diisi!";
        }
        if (mb_strlen($data['nama_produk']) > self::PANJANG_MAKSIMAL) {
            return "Nama produk maksimal " . self::PANJANG_MAKSIMAL . " karakter!";
        }

        return $this->validasiAngka("Harga", $data['harga']) ?? $this->validasiAngka("Stok", $data['stok']);
    }

    // Memeriksa bahwa nilai berupa bilangan bulat dari 0 sampai batas INT
    private function validasiAngka(string $label, string $nilai): ?string
    {
        if (!preg_match('/^-?\d+$/', $nilai)) {
            return "$label harus berupa angka bulat!";
        }
        if ((int) $nilai < 0) {
            return "$label tidak boleh kurang dari 0!";
        }
        if ((int) $nilai > self::ANGKA_MAKSIMAL) {
            return "$label terlalu besar! Maksimal " . number_format(self::ANGKA_MAKSIMAL, 0, ',', '.') . ".";
        }

        return null;
    }
}

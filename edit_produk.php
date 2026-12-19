<?php
// Halaman edit produk (Update)
require_once 'koneksi.php';

$error = null;

// Ambil data lama berdasarkan ID di URL, kembali ke tabel jika tidak ditemukan
$id = ambilId();
$data = $id === null ? null : $produk->ambilSatu($id);
if ($data === null) {
    alihkan('produk.php', 'notfound');
}

// Diproses hanya saat formulir dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nama_produk' => ambilInput('nama_produk'),
        'harga' => ambilInput('harga'),
        'stok' => ambilInput('stok'),
    ];

    // Validasi input, lalu simpan jika tidak ada kesalahan
    $error = $produk->validasi($data);
    if ($error === null) {
        try {
            $produk->ubah($id, $data);
            alihkan('produk.php', 'update');
        } catch (mysqli_sql_exception $e) {
            $error = pesanKesalahan($e);
        }
    }
}

include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-warning text-white">
                <h5 class="m-0 fw-bold"><i class="fas fa-edit me-2"></i>Edit Produk</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST">
                    <div class="mb-3">
                        <label for="nama_produk" class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" id="nama_produk" name="nama_produk" value="<?php echo amankan($data['nama_produk']); ?>" maxlength="100" required>
                    </div>
                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga (Rp)</label>
                        <input type="number" class="form-control" id="harga" name="harga" value="<?php echo amankan($data['harga']); ?>" max="2147483647" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label for="stok" class="form-label">Stok</label>
                        <input type="number" class="form-control" id="stok" name="stok" value="<?php echo amankan($data['stok']); ?>" max="2147483647" min="0" required>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="produk.php" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-warning text-white">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

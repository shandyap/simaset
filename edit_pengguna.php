<?php
// Halaman edit pengguna (Update)
require_once 'koneksi.php';

$error = null;

// Ambil data lama berdasarkan ID di URL, kembali ke tabel jika tidak ditemukan
$id = ambilId();
$data = $id === null ? null : $pengguna->ambilSatu($id);
if ($data === null) {
    alihkan('pengguna.php', 'notfound');
}

// Diproses hanya saat formulir dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nama' => ambilInput('nama'),
        'email' => ambilInput('email'),
    ];

    // Validasi input, lalu simpan jika tidak ada kesalahan
    $error = $pengguna->validasi($data);
    if ($error === null) {
        try {
            $pengguna->ubah($id, $data);
            alihkan('pengguna.php', 'update');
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
                <h5 class="m-0 fw-bold"><i class="fas fa-user-edit me-2"></i>Edit Pengguna</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama" name="nama" value="<?php echo amankan($data['nama']); ?>" maxlength="100" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo amankan($data['email']); ?>" maxlength="100" required>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="pengguna.php" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-warning text-white">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

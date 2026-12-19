<?php
// Halaman tambah pengguna (Create)
require_once 'koneksi.php';

$error = null;
$data = ['nama' => "", 'email' => ""];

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
            $pengguna->tambah($data);
            alihkan('pengguna.php', 'sukses');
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
            <div class="card-header bg-primary text-white">
                <h5 class="m-0 fw-bold"><i class="fas fa-user-plus me-2"></i>Tambah Pengguna</h5>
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
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

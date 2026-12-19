<?php include 'header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-12 text-center mb-5">
        <h1 class="display-4 fw-bold text-primary">Selamat Datang di SIMASET</h1>
        <p class="lead text-secondary">Sistem Manajemen Multi-Tabel Sederhana</p>
    </div>
</div>

<div class="row justify-content-center g-4">
    <div class="col-md-5">
        <div class="card h-100 p-4 text-center">
            <div class="card-body">
                <i class="fas fa-users fa-4x text-info mb-3"></i>
                <h3 class="card-title">Manajemen Pengguna</h3>
                <p class="card-text text-muted">Kelola data pengguna, tambah, ubah, dan hapus pengguna sistem.</p>
                <a href="pengguna.php" class="btn btn-outline-info stretched-link">Kelola Pengguna</a>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card h-100 p-4 text-center">
            <div class="card-body">
                <i class="fas fa-box-open fa-4x text-success mb-3"></i>
                <h3 class="card-title">Manajemen Produk</h3>
                <p class="card-text text-muted">Kelola data produk, harga, dan stok barang.</p>
                <a href="produk.php" class="btn btn-outline-success stretched-link">Kelola Produk</a>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<?php // Bagian tabel produk, dipakai di index.php dan produk.php ?>
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center bg-success text-white">
        <h6 class="m-0 fw-bold"><i class="fas fa-boxes me-2"></i>Data Produk</h6>
        <a href="tambah_produk.php" class="btn btn-light btn-sm fw-bold text-success"><i class="fas fa-plus me-1"></i>Tambah Produk</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th class="text-center" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $daftar = $produk->ambilSemua(); ?>
                    <?php if (empty($daftar)) { ?>
                        <tr><td colspan="5" class="text-center">Tidak ada data produk.</td></tr>
                    <?php } ?>
                    <?php foreach ($daftar as $baris) { ?>
                        <tr>
                            <td><?php echo amankan($baris['id_produk']); ?></td>
                            <td><?php echo amankan($baris['nama_produk']); ?></td>
                            <td>Rp <?php echo number_format($baris['harga'], 0, ',', '.'); ?></td>
                            <td><?php echo amankan($baris['stok']); ?></td>
                            <td class="text-center text-nowrap">
                                <a href="edit_produk.php?id=<?php echo $baris['id_produk']; ?>" class="btn btn-warning btn-sm text-white" title="Edit"><i class="fas fa-edit"></i></a>
                                <button type="button" onclick="konfirmasiHapus('hapus_produk.php?id=<?php echo $baris['id_produk']; ?>')" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php // Bagian tabel pengguna, dipakai di index.php dan pengguna.php ?>
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center bg-primary text-white">
        <h6 class="m-0 fw-bold"><i class="fas fa-users me-2"></i>Data Pengguna</h6>
        <a href="tambah_pengguna.php" class="btn btn-light btn-sm fw-bold text-primary"><i class="fas fa-plus me-1"></i>Tambah Pengguna</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th class="text-center" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $daftar = $pengguna->ambilSemua(); ?>
                    <?php if (empty($daftar)) { ?>
                        <tr><td colspan="4" class="text-center">Tidak ada data pengguna.</td></tr>
                    <?php } ?>
                    <?php foreach ($daftar as $baris) { ?>
                        <tr>
                            <td><?php echo amankan($baris['id_pengguna']); ?></td>
                            <td><?php echo amankan($baris['nama']); ?></td>
                            <td><?php echo amankan($baris['email']); ?></td>
                            <td class="text-center text-nowrap">
                                <a href="edit_pengguna.php?id=<?php echo $baris['id_pengguna']; ?>" class="btn btn-warning btn-sm text-white" title="Edit"><i class="fas fa-edit"></i></a>
                                <button type="button" onclick="konfirmasiHapus('hapus_pengguna.php?id=<?php echo $baris['id_pengguna']; ?>')" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

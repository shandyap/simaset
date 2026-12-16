        </div> <!-- End Page Content Container -->
    </div> <!-- End Page Content Wrapper -->
</div> <!-- End Wrapper -->

<script>
    // Membuka dan menutup sidebar saat tombol menu diklik
    window.addEventListener('DOMContentLoaded', event => {
        const sidebarToggle = document.body.querySelector('#sidebarToggle');
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', event => {
                event.preventDefault();
                document.body.classList.toggle('sb-sidenav-toggled');
                document.getElementById('wrapper').classList.toggle('toggled');
            });
        }
    });
</script>


<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Menampilkan dialog konfirmasi, data dihapus hanya jika admin memilih "Ya, hapus!"
    function konfirmasiHapus(url) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        })
    }
</script>

<?php
// Daftar notifikasi: kode pesan => [judul, isi, ikon]
$daftarPesan = [
    'sukses'   => ['Berhasil!', 'Data berhasil disimpan.', 'success'],
    'update'   => ['Berhasil!', 'Data berhasil diperbarui.', 'success'],
    'hapus'    => ['Berhasil!', 'Data berhasil dihapus.', 'success'],
    'gagal'    => ['Gagal!', 'Terjadi kesalahan saat memproses data.', 'error'],
    'notfound' => ['Error!', 'Data tidak ditemukan!', 'error'],
];

// Error validasi formulir didahulukan, jika tidak ada pakai kode pesan dari URL
$kode = $_GET['pesan'] ?? '';
$notifikasi = is_string($kode) ? ($daftarPesan[$kode] ?? null) : null;
if (!empty($error)) {
    $notifikasi = ['Gagal!', $error, 'error'];
}
?>
<?php if ($notifikasi !== null) { ?>
    <script>
        // Menampilkan notifikasi sukses atau gagal dengan SweetAlert2
        Swal.fire(...<?php echo json_encode($notifikasi, JSON_HEX_TAG); ?>);
    </script>
<?php } ?>

</body>
</html>

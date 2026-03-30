<?php
// Memasukkan header layout admin
include "../layout/header.php";

// Mengambil semua data kategori dari database, diurutkan berdasarkan nama (A-Z)
$categories = $db->getData("SELECT * FROM categories ORDER BY name ASC");
$no = 1; // Variabel bantuan untuk nomor urut tabel

// Logika untuk menghapus data kategori jika ada parameter 'hapus' di URL (GET)
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    // Melakukan query hapus ke database
    $db->runQuery("DELETE FROM categories WHERE id = $id");
    
    // Menampilkan pesan sukses menggunakan SweetAlert2 sebelum memuat ulang halaman
    echo "<script src='https://code.jquery.com/jquery-3.7.1.min.js'></script>";
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
    echo "<script src='../../assets/js/alert.js'></script>";
    echo "<script>
        $(document).ready(function() {
            showSuccess('Dihapus!', 'Kategori telah berhasil dihapus').then(() => {
                window.location.href = 'index.php'; // Kembali ke halaman daftar kategori
            });
        });
    </script>";
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0 text-dark">
        <i class="bi bi-tags me-2"></i>Daftar Kategori
    </h5>
    <a href="add.php" class="btn btn-primary btn-sm fw-bold">
        <i class="bi bi-plus-circle me-1"></i>Tambah Kategori
    </a>
</div>

<div class="card p-4 border-0 shadow-sm">
    <!-- Alerts handled by SweetAlert -->

    <div class="table-responsive">
        <table id="categoryTable" class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th width="50">NO</th>
                    <th>Nama Kategori</th>
                    <th class="text-center" width="200">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($categories)): foreach($categories as $c): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td class="text-capitalize fw-bold"><?= $c['name'] ?></td>
                    <td class="text-center">
                        <div class="btn-group">
                            <a href="edit.php?id=<?= $c['id'] ?>" class="btn btn-xs btn-outline-primary py-1 px-3 small">Edit</a>
                            <a href="javascript:void(0)" onclick="confirmDelete(<?= $c['id'] ?>)" class="btn btn-xs btn-outline-danger py-1 px-3 small">Hapus</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="3" class="text-center py-4 text-muted small">Belum ada kategori.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "../layout/footer.php"; ?>

<script>
$(document).ready(function() {
    // Inisialisasi DataTables untuk fitur pencarian dan pagination otomatis di tabel kategori
    $('#categoryTable').DataTable();
});

// Fungsi JavaScript untuk menampilkan kotak konfirmasi sebelum benar-benar menghapus data kategori
function confirmDelete(id) {
    showConfirm('Apakah Anda yakin?', 'Kategori yang dihapus tidak dapat dikembalikan!').then((result) => {
        // Jika user menekan tombol 'Ya'
        if (result.isConfirmed) {
            // Arahkan ke URL index.php dengan parameter hapus
            window.location.href = 'index.php?hapus=' + id;
        }
    });
}
</script>

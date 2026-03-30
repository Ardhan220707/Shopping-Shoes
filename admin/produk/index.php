<?php
// Memasukkan header layout admin
include "../layout/header.php";

$no = 1; // Variabel bantuan untuk nomor urut di tabel
// Mengambil semua data produk, digabung (JOIN) dengan tabel brand dan kategori agar tampil namanya, bukan cuma ID
$items = $db->getData("SELECT products.*, brands.name as brand_name, categories.name as category_name 
                        FROM products 
                        LEFT JOIN brands ON products.brand_id = brands.id 
                        LEFT JOIN categories ON products.category_id = categories.id 
                        ORDER BY products.created_at DESC");

// Logika untuk menghapus produk jika ada parameter 'hapus' di URL (GET)
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    // Melakukan query hapus ke database
    $db->runQuery("DELETE FROM products WHERE id = $id");
    
    // Menampilkan pesan sukses menggunakan SweetAlert2
    echo "<script src='https://code.jquery.com/jquery-3.7.1.min.js'></script>";
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
    echo "<script src='../../assets/js/alert.js'></script>";
    echo "<script>
        $(document).ready(function() {
            showSuccess('Dihapus!', 'Produk telah berhasil dihapus').then(() => {
                window.location.href = 'index.php'; // Kembali ke halaman daftar produk
            });
        });
    </script>";
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0 text-dark">
        <i class="bi bi-box-seam me-2"></i>Stok & Inventaris Produk
    </h5>
    <a href="add.php" class="btn btn-primary btn-sm fw-bold">
        <i class="bi bi-plus-circle me-1"></i>Tambah Produk
    </a>
</div>

<div class="card p-4 border-0 shadow-sm">
    <!-- Alerts handled by SweetAlert -->

    <div class="table-responsive">
        <table id="productTable" class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th class="small">NO</th>
                    <th class="small">Gambar</th>
                    <th class="small">Nama</th>
                    <th class="small">Brand</th>
                    <th class="small">Kategori</th>
                    <th class="small">Harga</th>
                    <th class="small text-center">Stok</th>
                    <th class="small text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($items)): foreach($items as $item): ?>
                <tr>
                    <td class="small"><?= $no++ ?></td>
                    <td><img src="../../uploads/<?= $item['image'] ?>" width="50" class="rounded shadow-sm"></td>
                    <td class="small fw-bold text-dark"><?= $item['name'] ?></td>
                    <td><span class="badge bg-light text-dark border small"><?= $item['brand_name'] ?></span></td>
                    <td><span class="badge bg-light text-dark border small"><?= $item['category_name'] ?></span></td>
                    <td class="small fw-bold text-success">Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                    <td class="text-center">
                        <span class="badge bg-<?= $item['stock'] > 0 ? 'info' : 'danger' ?>" style="font-size: 0.65rem;"><?= $item['stock'] ?></span>
                    </td>
                    <td class="text-center">
                        <div class="btn-group">
                            <a href="edit.php?id=<?= $item['id'] ?>" class="btn btn-xs btn-outline-primary py-1 px-3 small">Edit</a>
                            <a href="javascript:void(0)" onclick="confirmDelete(<?= $item['id'] ?>)" class="btn btn-xs btn-outline-danger py-1 px-3 small">Hapus</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="8" class="text-center py-5 text-muted small">Belum ada data produk.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "../layout/footer.php"; ?>

<script>
$(document).ready(function() {
    $('#productTable').DataTable();
});

function confirmDelete(id) {
    showConfirm('Apakah Anda yakin?', 'Produk yang dihapus tidak dapat dikembalikan!').then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'index.php?hapus=' + id;
        }
    });
}
</script>

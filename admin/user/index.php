<?php
// Memasukkan header layout admin
include "../layout/header.php";

// Mengambil data semua pengguna, kecuali akun dengan role 'admin'
// Diurutkan berdasarkan role (A-Z) kemudian nama (A-Z)
$users = $db->getData("SELECT * FROM users WHERE role != 'admin' ORDER BY role ASC, name ASC");
$no = 1; // Variabel bantuan untuk nomor urut di tabel

// Logika untuk menghapus akun user jika ada parameter 'hapus' di URL (GET)
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    // Melakukan query hapus data user dari database
    $db->runQuery("DELETE FROM users WHERE id = $id");
    
    // Menyiapkan library script untuk notifikasi (SweetAlert2)
    echo "<script src='https://code.jquery.com/jquery-3.7.1.min.js'></script>";
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
    echo "<script src='../../assets/js/alert.js'></script>";
    echo "<script>
        $(document).ready(function() {
            showSuccess('Dihapus!', 'Akun user telah dihapus').then(() => {
                window.location.href = 'index.php'; // Kembali ke halaman manajemen user
            });
        });
    </script>";
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0 text-dark">
        <i class="bi bi-people me-2"></i>Manajemen User & Kurir
    </h5>
    <a href="add.php" class="btn btn-primary btn-sm fw-bold">
        <i class="bi bi-person-plus me-1"></i>Tambah Baru
    </a>
</div>

<div class="card p-4 border-0 shadow-sm">
    <!-- Alerts handled by SweetAlert -->

    <div class="table-responsive">
        <table id="userTable" class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th class="small">NO</th>
                    <th class="small">Nama</th>
                    <th class="small">Email</th>
                    <th class="small">Role</th>
                    <th class="small">Status</th>
                    <th class="small text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($users)): foreach($users as $u): ?>
                <tr>
                    <td class="small"><?= $no++ ?></td>
                    <td class="small fw-bold text-capitalize"><?= $u['name'] ?></td>
                    <td class="small text-muted"><?= $u['email'] ?></td>
                    <td><span class="badge bg-light text-dark border small text-capitalize"><?= $u['role'] ?></span></td>
                    <td>
                        <span class="badge rounded-pill bg-<?= $u['status'] == 'active' ? 'success' : 'danger' ?> small" style="font-size: 0.6rem;">
                            <?= strtoupper($u['status']) ?>
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="btn-group">
                            <a href="edit.php?id=<?= $u['id'] ?>" class="btn btn-xs btn-outline-primary py-1 px-3 small">Edit</a>
                            <a href="javascript:void(0)" onclick="confirmDelete(<?= $u['id'] ?>)" class="btn btn-xs btn-outline-danger py-1 px-3 small">Hapus</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="6" class="text-center py-4 text-muted small">Tidak ada user/kurir.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "../layout/footer.php"; ?>

<script>
$(document).ready(function() {
    $('#userTable').DataTable();
});

function confirmDelete(id) {
    showConfirm('Apakah Anda yakin?', 'Akun user yang dihapus tidak dapat dipulihkan!').then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'index.php?hapus=' + id;
        }
    });
}
</script>

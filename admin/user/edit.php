<?php
// Memasukkan header layout admin
include "../layout/header.php";

// Mengambil ID user dari parameter URL (GET)
$id = $_GET['id'] ?? 0;
// Mengambil data user berdasarkan ID, pastikan bukan role 'admin' yang sedang diedit melalui sini
$user = $db->getValue("SELECT * FROM users WHERE id = '$id' AND role != 'admin'");

// Jika user tidak ditemukan, kembali ke daftar manajemen user
if (!$user) {
    header("Location: index.php");
    exit();
}

// Logika ketika tombol 'update_user' (simpan perubahan) ditekan
if (isset($_POST['update_user'])) {
    // Mengambil role dan status baru dari form
    $role = $_POST['role'];
    $status = $_POST['status'];
    // Melakukan query update status dan role user di database
    $db->runQuery("UPDATE users SET role = '$role', status = '$status' WHERE id = '$id'");
    
    // Menampilkan pesan sukses menggunakan SweetAlert2
    echo "<script src='https://code.jquery.com/jquery-3.7.1.min.js'></script>";
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
    echo "<script src='../../assets/js/alert.js'></script>";
    echo "<script>
        $(document).ready(function() {
            showSuccess('Berhasil!', 'Profil user telah diperbarui').then(() => {
                window.location.href = 'index.php'; // Kembali ke daftar manajemen user
            });
        });
    </script>";
}
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card p-4 border-0 shadow-sm">
            <h5 class="fw-bold mb-4 text-primary"><i class="bi bi-pencil-square me-2"></i>Edit Status & Role</h5>
            
            <form action="" method="post">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nama Lengkap</label>
                    <input type="text" class="form-control bg-light" value="<?= $user['name'] ?>" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Email</label>
                    <input type="text" class="form-control bg-light" value="<?= $user['email'] ?>" disabled>
                </div>
                <div class="mb-3 text-start">
                    <label class="form-label small fw-bold">Role Access</label>
                    <select name="role" class="form-select">
                        <option value="user" <?= $user['role'] == 'user' ? 'selected' : '' ?>>User (Customer)</option>
                        <option value="courier" <?= $user['role'] == 'courier' ? 'selected' : '' ?>>Courier (Staff)</option>
                    </select>
                </div>
                <div class="mb-4 text-start">
                    <label class="form-label small fw-bold">Status Akun</label>
                    <select name="status" class="form-select">
                        <option value="active" <?= $user['status'] == 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= $user['status'] == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <a href="index.php" class="btn btn-light px-4 fw-bold">BATAL</a>
                    <button type="submit" name="update_user" class="btn btn-primary flex-grow-1 fw-bold">UPDATE DATA</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "../layout/footer.php"; ?>

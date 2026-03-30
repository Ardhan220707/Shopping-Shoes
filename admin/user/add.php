<?php
// Memasukkan header layout admin
include "../layout/header.php";

// Logika ketika tombol 'add_user' (simpan data) ditekan
if (isset($_POST['add_user'])) {
    // Mengambil dan membersihkan input dari form (Nama, Email, Password, Role, Telp, Alamat)
    $name = $db->escape($_POST['name']);
    $email = $db->escape($_POST['email']);
    // Mengenkripsi password menggunakan algoritma BCRYPT yang aman
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $db->escape($_POST['role']);
    $phone = $db->escape($_POST['phone']);
    $address = $db->escape($_POST['address']);

    // Mengecek apakah email sudah terdaftar sebelumnya di database (Email harus unik)
    $check = $db->getValue("SELECT * FROM users WHERE email = '$email'");
    if ($check) {
        $error = "Email sudah digunakan!"; // Pesan error jika email duplikat
    } else {
        // Jika email unik, lakukan proses insert (pendaftaran) ke tabel 'users'
        // Status diatur otomatis 'active'
        $sql = "INSERT INTO users (name, email, password, role, status, phone, address) 
                VALUES ('$name', '$email', '$password', '$role', 'active', '$phone', '$address')";
        if ($db->runQuery($sql)) {
            // Jika berhasil, tampilkan notifikasi sukses via SweetAlert2
            echo "<script src='https://code.jquery.com/jquery-3.7.1.min.js'></script>";
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
            echo "<script src='../../assets/js/alert.js'></script>";
            echo "<script>
                $(document).ready(function() {
                    showSuccess('Berhasil!', 'Staff/User baru telah didaftarkan').then(() => {
                        window.location.href = 'index.php'; // Kembali ke daftar manajemen user
                    });
                });
            </script>";
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4 border-0 shadow-sm">
            <h5 class="fw-bold mb-4 text-primary"><i class="bi bi-person-plus me-2"></i>Tambah Staff / User</h5>
            
            <?php if(isset($error)): ?>
                <div class="alert alert-danger small py-2 mb-3"><?= $error ?></div>
            <?php endif; ?>

            <form action="" method="post">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3 text-start">
                    <label class="form-label small fw-bold">Role Access</label>
                    <select name="role" class="form-select" required>
                        <option value="user">User (Customer)</option>
                        <option value="courier">Courier (Staff)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Telepon</label>
                    <input type="text" name="phone" class="form-control">
                </div>
                <div class="mb-4 text-start">
                    <label class="form-label small fw-bold">Alamat</label>
                    <textarea name="address" class="form-control" rows="3"></textarea>
                </div>
                <div class="d-flex gap-2">
                    <a href="index.php" class="btn btn-light px-4 fw-bold">BATAL</a>
                    <button type="submit" name="add_user" class="btn btn-primary flex-grow-1 fw-bold">SIMPAN DATA</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "../layout/footer.php"; ?>

<?php
// Memasukkan header layout admin
include "../layout/header.php";

// Mengambil ID kategori dari parameter URL (GET)
$id = $_GET['id'] ?? 0;
// Mengambil data kategori berdasarkan ID tersebut
$cat = $db->getValue("SELECT * FROM categories WHERE id = '$id'");

// Jika kategori tidak ditemukan, alihkan kembali ke halaman daftar kategori
if (!$cat) {
    header("Location: index.php");
    exit();
}

// Logika ketika tombol 'update' ditekan (form dikirim via POST)
if (isset($_POST['update'])) {
    // Mengambil dan membersihkan input nama kategori yang baru
    $name = $db->escape($_POST['name']);
    
    // Mengecek apakah ada kategori lain (ID berbeda) yang sudah menggunakan nama tersebut
    $check = $db->getValue("SELECT * FROM categories WHERE name = '$name' AND id != '$id'");
    
    // Menyiapkan library script untuk pesan notifikasi (SweetAlert2)
    echo "<script src='https://code.jquery.com/jquery-3.7.1.min.js'></script>";
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
    echo "<script src='../../assets/js/alert.js'></script>";
    
    // Jika nama sudah digunakan oleh kategori lain
    if ($check) {
        echo "<script>
            $(document).ready(function() {
                showError('Gagal!', 'Kategori dengan nama \"$name\" sudah ada!');
            });
        </script>";
    } else {
        // Jika aman, lakukan pembaruan data di database
        $db->runQuery("UPDATE categories SET name = '$name' WHERE id = '$id'");
        echo "<script>
            $(document).ready(function() {
                showSuccess('Berhasil!', 'Kategori telah diperbarui').then(() => {
                    window.location.href = 'index.php'; // Kembali ke daftar kategori
                });
            });
        </script>";
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card p-4 border-0 shadow-sm">
            <h5 class="fw-bold mb-4 text-primary"><i class="bi bi-pencil-square me-2"></i>Edit Kategori</h5>
            
            <form action="" method="post">
                <div class="mb-4 text-start">
                    <label class="form-label small fw-bold">Nama Kategori</label>
                    <input type="text" name="name" class="form-control" value="<?= $cat['name'] ?>" required>
                </div>
                <div class="d-flex gap-2">
                    <a href="index.php" class="btn btn-light px-4 fw-bold">BATAL</a>
                    <button type="submit" name="update" class="btn btn-primary flex-grow-1 fw-bold">UPDATE DATA</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "../layout/footer.php"; ?>

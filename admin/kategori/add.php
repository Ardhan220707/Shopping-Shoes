<?php
// Memasukkan header layout admin
include "../layout/header.php";

// Logika ketika tombol 'simpan' ditekan (form dikirim via POST)
if (isset($_POST['simpan'])) {
    // Mengambil dan membersihkan input nama kategori
    $name = $db->escape($_POST['name']);
    
    // Mengecek apakah kategori dengan nama yang sama sudah ada di database
    $check = $db->getValue("SELECT * FROM categories WHERE name = '$name'");
    
    // Menyiapkan library script untuk pesan notifikasi (SweetAlert2)
    echo "<script src='https://code.jquery.com/jquery-3.7.1.min.js'></script>";
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
    echo "<script src='../../assets/js/alert.js'></script>";
    
    // Jika nama kategori sudah terdaftar
    if ($check) {
        echo "<script>
            $(document).ready(function() {
                showError('Gagal!', 'Kategori dengan nama \"$name\" sudah ada!');
            });
        </script>";
    } else {
        // Jika belum ada, lakukan proses simpan ke database
        $db->runQuery("INSERT INTO categories (name) VALUES ('$name')");
        echo "<script>
            $(document).ready(function() {
                showSuccess('Berhasil!', 'Kategori baru telah ditambahkan').then(() => {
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
            <h5 class="fw-bold mb-4 text-primary"><i class="bi bi-tag me-2"></i>Tambah Kategori Baru</h5>
            
            <form action="" method="post">
                <div class="mb-4 text-start">
                    <label class="form-label small fw-bold">Nama Kategori</label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Sneakers, Casual, dll" required>
                </div>
                <div class="d-flex gap-2">
                    <a href="index.php" class="btn btn-light px-4 fw-bold">BATAL</a>
                    <button type="submit" name="simpan" class="btn btn-primary flex-grow-1 fw-bold">SIMPAN DATA</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "../layout/footer.php"; ?>

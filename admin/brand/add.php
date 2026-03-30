<?php
// Memasukkan header layout admin
include "../layout/header.php";

// Logika ketika tombol 'simpan' ditekan (form dikirim via POST)
if (isset($_POST['simpan'])) {
    // Mengambil dan membersihkan input nama brand
    $name = $db->escape($_POST['name']);
    
    // Mengecek apakah merk dengan nama yang sama sudah ada di database (mencegah duplikasi)
    $check = $db->getValue("SELECT * FROM brands WHERE name = '$name'");
    
    // Menyiapkan library script untuk pesan notifikasi (SweetAlert2)
    echo "<script src='https://code.jquery.com/jquery-3.7.1.min.js'></script>";
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
    echo "<script src='../../assets/js/alert.js'></script>";
    
    // Jika nama brand sudah terdaftar
    if ($check) {
        echo "<script>
            $(document).ready(function() {
                showError('Gagal!', 'Brand dengan nama \"$name\" sudah ada!');
            });
        </script>";
    } else {
        // Jika belum ada, lakukan proses simpan ke database
        $db->runQuery("INSERT INTO brands (name) VALUES ('$name')");
        echo "<script>
            $(document).ready(function() {
                showSuccess('Berhasil!', 'Brand baru telah ditambahkan').then(() => {
                    window.location.href = 'index.php'; // Kembali ke halaman utama daftar brand
                });
            });
        </script>";
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card p-4 border-0 shadow-sm">
            <h5 class="fw-bold mb-4 text-primary"><i class="bi bi-award me-2"></i>Tambah Brand Baru</h5>
            
            <form action="" method="post">
                <div class="mb-4 text-start">
                    <label class="form-label small fw-bold">Nama Brand / Merk</label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Nike, Adidas, Converse, dll" required>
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

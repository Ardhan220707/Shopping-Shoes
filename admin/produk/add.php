<?php
// Memasukkan header layout admin
include "../layout/header.php";

// Mengambil data kategori, brand, dan jenis produk untuk ditampilkan di pilihan dropdown (select)
$categories = $db->getData("SELECT * FROM categories ORDER BY name ASC");
$brands = $db->getData("SELECT * FROM brands ORDER BY name ASC");
$types = $db->getData("SELECT * FROM types ORDER BY id ASC");

// Logika ketika tombol 'simpan' ditekan (form dikirim melalui POST)
if (isset($_POST['simpan'])) {
    // Mengambil dan membersihkan input dari form agar aman dari SQL Injection
    $name = $db->escape($_POST['name']);
    $type_id = $db->escape($_POST['type_id']);
    $brand_id = $db->escape($_POST['brand_id']);
    $category_id = $db->escape($_POST['category_id']);
    $deskripsi = $db->escape($_POST['deskripsi']);
    $harga = $db->escape($_POST['harga']);
    $stok = $db->escape($_POST['stok']);
    // Mengambil nama file gambar dan lokasi sementaranya
    $img = $_FILES['path']['name'];
    $tmp = $_FILES['path']['tmp_name'];

    // Mengecek apakah produk dengan nama yang sama sudah ada (mencegah duplikasi nama produk)
    $check = $db->getValue("SELECT * FROM products WHERE name = '$name'");

    // Menyiapkan library script untuk notifikasi (SweetAlert2)
    echo "<script src='https://code.jquery.com/jquery-3.7.1.min.js'></script>";
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
    echo "<script src='../../assets/js/alert.js'></script>";

    // Jika nama produk sudah digunakan
    if ($check) {
        echo "<script>
            $(document).ready(function() {
                showError('Gagal!', 'Produk dengan nama \"$name\" sudah ada!');
            });
        </script>";
    } else {
        // Jika belum ada, siapkan query insert ke tabel products
        $sql = "INSERT INTO products (name, type_id, brand_id, category_id, description, price, stock, image) 
                VALUES ('$name', '$type_id', '$brand_id', '$category_id', '$deskripsi', '$harga', '$stok', '$img')";
        
        // Memindahkan file gambar dari folder temporary ke folder uploads permanen
        move_uploaded_file($tmp, "../../uploads/" . $img);

        // Menjalankan query insert
        if ($db->runQuery($sql)) {
            echo "<script>
                $(document).ready(function() {
                    showSuccess('Berhasil!', 'Produk baru telah disimpan').then(() => {
                        window.location.href = 'index.php'; // Kembali ke halaman daftar produk
                    });
                });
            </script>";
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card p-4 border-0 shadow-sm">
            <h5 class="fw-bold mb-4 text-primary align-items-center d-flex">
                <i class="bi bi-plus-circle me-2"></i>Tambah Produk Baru
            </h5>
            
            <form action="" method="post" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label small fw-bold">Nama Produk</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Nike Air Max 90" required>
                    </div>
                    <div class="col-md-3 mb-3 text-start">
                        <label class="form-label small fw-bold">Jenis Produk</label>
                        <select name="type_id" class="form-select" required>
                            <option value="">-- Pilih Jenis --</option>
                            <?php foreach($types as $t): ?>
                                <option value="<?= $t['id'] ?>"><?= $t['name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3 text-start">
                        <label class="form-label small fw-bold">Brand</label>
                        <select name="brand_id" class="form-select" required>
                            <option value="">-- Pilih Brand --</option>
                            <?php foreach($brands as $b): ?>
                                <option value="<?= $b['id'] ?>"><?= $b['name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3 text-start">
                        <label class="form-label small fw-bold">Kategori</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach($categories as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= $c['name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="mb-3 text-start">
                    <label class="form-label small fw-bold">Deskripsi Singkat</label>
                    <textarea name="deskripsi" class="form-control" rows="4" placeholder="Jelaskan detail produk di sini..." required></textarea>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label small fw-bold">Harga Satuan (Rp)</label>
                        <input type="number" name="harga" class="form-control" placeholder="0" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label small fw-bold">Stok Awal</label>
                        <input type="number" name="stok" class="form-control" value="0" required>
                    </div>
                    <div class="col-md-4 mb-4">
                        <label class="form-label small fw-bold">Upload Gambar</label>
                        <input type="file" name="path" class="form-control" required>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <a href="index.php" class="btn btn-light px-5 fw-bold">BATAL</a>
                    <button type="submit" name="simpan" class="btn btn-primary flex-grow-1 fw-bold">SIMPAN PRODUK</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "../layout/footer.php"; ?>

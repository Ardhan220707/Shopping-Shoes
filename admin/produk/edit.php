<?php
// Memasukkan header layout admin
include "../layout/header.php";

// Mengambil ID produk dari parameter URL (GET)
$id = $_GET['id'] ?? 0;
// Mengambil data produk berdasarkan ID tersebut
$product = $db->getValue("SELECT * FROM products WHERE id = '$id'");

// Jika produk tidak ditemukan, kembali ke halaman daftar produk
if (!$product) {
    header("Location: index.php");
    exit();
}

// Mengambil data kategori, brand, dan jenis dari database
$categories = $db->getData("SELECT * FROM categories ORDER BY name ASC");
$brands = $db->getData("SELECT * FROM brands ORDER BY name ASC");
$types = $db->getData("SELECT * FROM types ORDER BY id ASC");

// Logika ketika tombol 'update' ditekan (form dikirim melalui POST)
if (isset($_POST['update'])) {
    // Mengambil dan membersihkan input dari form
    $name = $db->escape($_POST['name']);
    $type_id = $db->escape($_POST['type_id']);
    $brand_id = $db->escape($_POST['brand_id']);
    $category_id = $db->escape($_POST['category_id']);
    $deskripsi = $db->escape($_POST['deskripsi']);
    $harga = $db->escape($_POST['harga']);
    $stok = $db->escape($_POST['stok']);
    
    // Mengecek apakah ada produk lain (ID berbeda) yang sudah menggunakan nama yang sama
    $check = $db->getValue("SELECT * FROM products WHERE name = '$name' AND id != '$id'");

    // Menyiapkan library script untuk notifikasi (SweetAlert2)
    echo "<script src='https://code.jquery.com/jquery-3.7.1.min.js'></script>";
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
    echo "<script src='../../assets/js/alert.js'></script>";

    // Jika nama produk sudah digunakan oleh produk lain
    if ($check) {
        echo "<script>
            $(document).ready(function() {
                showError('Gagal!', 'Produk dengan nama \"$name\" sudah ada!');
            });
        </script>";
    } else {
        // Logika Update Gambar (Opsional)
        $img_update = "";
        // Jika ada file gambar baru yang diunggah
        if ($_FILES['path']['name'] != "") {
            $img = $_FILES['path']['name'];
            $tmp = $_FILES['path']['tmp_name'];
            // Pindahkan file ke folder uploads
            move_uploaded_file($tmp, "../../uploads/" . $img);
            // Siapkan potongan query untuk mengupdate kolom image
            $img_update = ", image = '$img'";
        }

        // Menyiapkan query update data produk
        $sql = "UPDATE products SET 
                    name = '$name', 
                    type_id = '$type_id',
                    brand_id = '$brand_id', 
                    category_id = '$category_id', 
                    description = '$deskripsi', 
                    price = '$harga', 
                    stock = '$stok' 
                    $img_update 
                WHERE id = '$id'";
        
        // Menjalankan query update
        if ($db->runQuery($sql)) {
            echo "<script>
                $(document).ready(function() {
                    showSuccess('Berhasil!', 'Detail produk telah diperbarui').then(() => {
                        window.location.href = 'index.php'; // Kembali ke daftar produk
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
                <i class="bi bi-pencil-square me-2"></i>Edit Detail Produk
            </h5>
            
            <form action="" method="post" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label small fw-bold">Nama Produk</label>
                        <input type="text" name="name" class="form-control" value="<?= $product['name'] ?>" required>
                    </div>
                    <div class="col-md-3 mb-3 text-start">
                        <label class="form-label small fw-bold">Jenis Produk</label>
                        <select name="type_id" class="form-select" required>
                            <?php foreach($types as $t): ?>
                                <option value="<?= $t['id'] ?>" <?= isset($product['type_id']) && $product['type_id'] == $t['id'] ? 'selected' : '' ?>><?= $t['name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3 text-start">
                        <label class="form-label small fw-bold">Brand</label>
                        <select name="brand_id" class="form-select" required>
                            <?php foreach($brands as $b): ?>
                                <option value="<?= $b['id'] ?>" <?= $product['brand_id'] == $b['id'] ? 'selected' : '' ?>><?= $b['name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3 text-start">
                        <label class="form-label small fw-bold">Kategori</label>
                        <select name="category_id" class="form-select" required>
                            <?php foreach($categories as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= $product['category_id'] == $c['id'] ? 'selected' : '' ?>><?= $c['name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="mb-3 text-start">
                    <label class="form-label small fw-bold">Deskripsi Produk</label>
                    <textarea name="deskripsi" class="form-control" rows="4" required><?= $product['description'] ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label small fw-bold">Harga Satuan (Rp)</label>
                        <input type="number" name="harga" class="form-control" value="<?= (int)$product['price'] ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label small fw-bold">Stok</label>
                        <input type="number" name="stok" class="form-control" value="<?= $product['stock'] ?>" required>
                    </div>
                    <div class="col-md-4 mb-4">
                        <label class="form-label small fw-bold">Update Gambar (Opsional)</label>
                        <input type="file" name="path" class="form-control">
                        <small class="text-muted" style="font-size: 0.6rem;">Biarkan kosong jika tidak ingin mengubah gambar.</small>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <a href="index.php" class="btn btn-light px-5 fw-bold">BATAL</a>
                    <button type="submit" name="update" class="btn btn-primary flex-grow-1 fw-bold">UPDATE PRODUK</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "../layout/footer.php"; ?>

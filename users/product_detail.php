<?php
// Memuat modul sistem utama (database, session, dsb)
require_once "../system/module.php";
$db = new DB();

// Mengambil ID produk dari URL (GET), default 0 jika tidak ada
$id = $_GET['id'] ?? 0;
// Mengambil detail lengkap produk termasuk nama brand dan kategori menggunakan LEFT JOIN
$p = $db->getValue("SELECT products.*, brands.name as brand_name, categories.name as category_name 
                    FROM products 
                    LEFT JOIN brands ON products.brand_id = brands.id 
                    LEFT JOIN categories ON products.category_id = categories.id 
                    WHERE products.id = '$id'");

// Jika produk dengan ID tersebut tidak ditemukan, alihkan kembali ke halaman utama
if (!$p) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?= $p['name'] ?> - ShoppingShoes</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/shop/style.css">
</head>
<body class="product-detail-body">

<?php include "../includes/navbar.php"; ?>

<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-5 animate-up">
        <ol class="breadcrumb bg-light p-3 px-4 rounded-pill border-0 small fw-medium">
            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-muted">Shop</a></li>
            <li class="breadcrumb-item text-capitalize"><a href="index.php?cat=<?= $p['category_id'] ?>" class="text-decoration-none text-muted"><?= $p['category_name'] ?></a></li>
            <li class="breadcrumb-item active text-dark fw-bold" aria-current="page"><?= $p['name'] ?></li>
        </ol>
    </nav>

    <div class="row g-lg-5">
        <div class="col-lg-7 mb-4 mb-lg-0 animate-up">
            <div class="product-img-detail p-3 p-md-5 bg-light rounded-5 text-center position-relative overflow-hidden" style="min-height: 350px; md-min-height: 500px; display: flex; align-items: center; justify-content: center;">
                <img src="../uploads/<?= $p['image'] ?>" class="img-fluid" style="max-height: 300px; md-max-height: 450px; transform: rotate(-5deg); filter: drop-shadow(0 30px 40px rgba(0,0,0,0.15));" alt="<?= $p['name'] ?>">
                <div class="position-absolute top-0 end-0 p-3 p-md-4">
                    <span class="badge bg-white shadow-sm text-dark px-3 py-2 rounded-pill fw-bold border">NEW</span>
                </div>
            </div>
        </div>
        <div class="col-lg-5 animate-up" style="animation-delay: 0.1s;">
            <div class="ps-lg-4">
                <span class="category-label d-block mb-1"><?= $p['brand_name'] ?> &bull; <?= $p['category_name'] ?></span>
                <h1 class="fw-black mb-3 display-6 display-md-5"><?= $p['name'] ?></h1>
                
                <div class="d-flex align-items-center mb-4 mb-md-5">
                    <div class="price-tag fs-2 fs-md-1 me-4">Rp <?= number_format($p['price'], 0, ',', '.') ?></div>
                    <span class="badge <?= $p['stock'] > 0 ? 'bg-success' : 'bg-danger' ?> bg-opacity-10 <?= $p['stock'] > 0 ? 'text-success' : 'text-danger' ?> px-3 py-2 rounded-pill fw-bold small">
                        <?= $p['stock'] > 0 ? 'In Stock' : 'Out of Stock' ?>
                    </span>
                </div>
                
                <div class="mb-4 mb-md-5">
                    <h6 class="fw-bold mb-3">About this product</h6>
                    <p class="text-muted" style="line-height: 1.8; font-size: 0.95rem; md-font-size: 1rem;"><?= nl2br($p['description']) ?></p>
                </div>

                <div class="glass-panel p-4 mb-5 border-0 shadow-sm">
                    <!-- Cek ketersediaan stok produk -->
                    <?php if($p['stock'] > 0): ?>
                    <form action="cart_process.php" method="post">
                        <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                        <div class="row g-3 align-items-end">
                            <div class="col-4">
                                <label class="small fw-bold text-muted mb-2 d-block">Quantity</label>
                                <!-- Input jumlah beli dengan batasan minimal 1 dan maksimal sesuai stok -->
                                <input type="number" name="qty" class="form-control form-control-lg rounded-3 shadow-none border-2" value="1" min="1" max="<?= $p['stock'] ?>">
                            </div>
                            <div class="col-8">
                                <!-- Tombol tambah ke keranjang -->
                                <button type="submit" name="add_to_cart" class="btn btn-primary btn-lg w-100 py-3 fw-bold rounded-pill shadow-lg border-0">
                                    <i class="bi bi-cart-plus me-2 fs-5"></i>Add to Cart
                                </button>
                            </div>
                        </div>
                    </form>
                    <?php else: ?>
                    <!-- Tampilan jika stok habis -->
                    <button class="btn btn-secondary btn-lg w-100 fw-bold py-3 rounded-pill" disabled>
                        Sold Out
                    </button>
                    <?php endif; ?>
                </div>
                
                <div class="row g-4 pt-4 border-top">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-primary">
                                <i class="bi bi-shield-check fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Original</h6>
                                <p class="small text-muted mb-0">100% Guaranteed</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-primary">
                                <i class="bi bi-truck fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Free Shipping</h6>
                                <p class="small text-muted mb-0">On orders over 2jt</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="../assets/js/alert.js"></script>
</body>
</html>

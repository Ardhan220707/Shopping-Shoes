<?php
// Inisialisasi modul sistem (koneksi database, session)
require_once "../system/module.php";
$db = new DB();

// Inisialisasi variabel untuk menampung item keranjang dan total harga
$cart_items = [];
$total_price = 0;
// Cek apakah ada session keranjang dan tidak kosong
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    // Mengambil ID produk dari session keranjang untuk query ke database
    $ids = implode(',', array_keys($_SESSION['cart']));
    
    // Ambil detail produk (nama, harga, brand, foto) berdasarkan ID yang ada di keranjang
    $cart_items = $db->getData("SELECT products.*, brands.name as brand_name 
                                FROM products 
                                LEFT JOIN brands ON products.brand_id = brands.id 
                                WHERE products.id IN ($ids)");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Your Cart - ShoppingShoes</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/shop/style.css">
</head>
<body>

<?php include "../includes/navbar.php"; ?>

<div class="container py-5">
    <div class="d-flex align-items-center mb-5 animate-up">
        <h2 class="fw-black mb-0 me-3">Your Cart</h2>
        <span class="badge bg-primary rounded-pill px-3 py-2 fw-bold"><?= count($cart_items ?? []) ?> Items</span>
    </div>

    <div class="row g-5">
        <div class="col-lg-8 animate-up">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <?php if(!empty($cart_items)): ?>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="bg-light">
                                <tr class="text-muted small fw-bold">
                                    <th class="ps-4 py-3">PRODUCT</th>
                                    <th>PRICE</th>
                                    <th class="text-center">QTY</th>
                                    <th class="text-end">SUBTOTAL</th>
                                    <th class="pe-4"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($cart_items as $item): 
                                    // Mengambil jumlah (quantity) produk dari session
                                    $qty = $_SESSION['cart'][$item['id']];
                                    // Hitung subtotal per baris produk
                                    $subtotal = $item['price'] * $qty;
                                    // Tambahkan ke total harga keseluruhan
                                    $total_price += $subtotal;
                                ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center py-3">
                                            <div class="bg-light p-2 rounded-3 me-3">
                                                <img src="../uploads/<?= $item['image'] ?>" class="cart-img" style="width: 80px; height: 80px; object-fit: contain;">
                                            </div>
                                            <div>
                                                <h6 class="mb-1 fw-bold"><?= $item['name'] ?></h6>
                                                <span class="text-primary small fw-bold text-uppercase"><?= $item['brand_name'] ?></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="fw-bold text-dark">Rp <?= number_format($item['price'], 0, ',', '.') ?></span></td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center">
                                            <div class="d-flex align-items-center p-1 px-2 border rounded-pill bg-white shadow-sm">
                                                <a href="cart_process.php?action=minus&id=<?= $item['id'] ?>" class="btn btn-sm p-0 px-2 fw-bold text-dark border-0">
                                                    <i class="bi bi-dash"></i>
                                                </a>
                                                <span class="mx-3 fw-bold"><?= $qty ?></span>
                                                <a href="cart_process.php?action=plus&id=<?= $item['id'] ?>" class="btn btn-sm p-0 px-2 fw-bold text-primary border-0">
                                                    <i class="bi bi-plus"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                    <!-- Menampilkan subtotal produk (Harga x Jumlah) -->
                                    <td class="text-end fw-black text-dark">Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                                    <td class="text-end pe-4">
                                        <a href="cart_process.php?action=remove&id=<?= $item['id'] ?>" class="btn btn-light-danger btn-sm rounded-3 p-2 border-0">
                                            <i class="bi bi-trash3 text-danger fs-5"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <div class="py-5">
                            <i class="bi bi-bag-x display-1 text-muted opacity-25"></i>
                            <h4 class="fw-bold text-dark mt-4">Your cart is empty</h4>
                            <p class="text-muted mb-4">Looks like you haven't added anything to your cart yet.</p>
                            <a href="index.php" class="btn btn-primary btn-lg px-5 py-3 fw-bold rounded-pill shadow-lg">Discover Shoes</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if(!empty($cart_items)): ?>
        <div class="col-lg-4 animate-up" style="animation-delay: 0.1s;">
            <div class="card border-0 glass-panel p-4 shadow-lg rounded-4">
                <h5 class="fw-black mb-4">Order Summary</h5>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Subtotal</span>
                    <span class="fw-bold text-dark">Rp <?= number_format($total_price, 0, ',', '.') ?></span>
                </div>
                <div class="d-flex justify-content-between mb-4 pb-4 border-bottom">
                    <span class="text-muted">Shipping</span>
                    <span class="text-success fw-bold">FREE</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-5">
                    <span class="h6 fw-bold mb-0">EST. TOTAL</span>
                    <span class="h3 fw-black text-primary mb-0">Rp <?= number_format($total_price, 0, ',', '.') ?></span>
                </div>
                <a href="checkout.php" class="btn btn-dark w-100 py-3 fw-bold rounded-pill shadow-lg mb-3">
                    CHECKOUT NOW
                </a>
                <a href="index.php" class="btn btn-link w-100 text-muted text-decoration-none fw-bold">
                    Continue Shopping
                </a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="../assets/js/alert.js"></script>
</body>
</html>

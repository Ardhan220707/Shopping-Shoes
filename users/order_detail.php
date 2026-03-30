<?php
// Inisialisasi modul sistem dan database
require_once "../system/module.php";
$db = new DB();

// Cek apakah user sudah login
if (!$db->isLoggedIn()) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Pastikan ada parameter ID pesanan di URL
if (!isset($_GET['id'])) {
    header("Location: orders.php");
    exit();
}

$order_id = $db->escape($_GET['id']);

// Mengambil data utama pesanan (orders) dan nama kurir (jika sudah ditugaskan)
// Query ini juga memastikan pesanan tersebut memang milik user yang sedang login
$order = $db->getValue("SELECT orders.*, users.name as courier_name 
                        FROM orders 
                        LEFT JOIN users ON orders.courier_id = users.id 
                        WHERE orders.id = '$order_id' AND orders.user_id = '$user_id'");

// Jika pesanan tidak ditemukan atau bukan milik user, kembalikan ke daftar pesanan
if (!$order) {
    header("Location: orders.php");
    exit();
}

// Mengambil semua item produk yang dibeli dalam pesanan ini
$items = $db->getData("SELECT order_items.*, products.name, products.image 
                       FROM order_items 
                       JOIN products ON order_items.product_id = products.id 
                       WHERE order_id = '$order_id'");

// Logika penentuan label dan warna status pesanan
$status_class = '';
$status_text = '';
switch($order['status']) {
    case 'waiting': $status_class = 'bg-waiting'; $status_text = 'Menunggu Konfirmasi'; break;
    case 'processed': $status_class = 'bg-processed'; $status_text = 'Sedang Diproses'; break;
    case 'shipping': $status_class = 'bg-shipping'; $status_text = 'Dalam Perjalanan'; break;
    case 'arrived': $status_class = 'bg-arrived'; $status_text = 'Tiba di Tujuan'; break;
    case 'received': $status_class = 'bg-received'; $status_text = 'Selesai'; break;
    case 'cancelled': $status_class = 'bg-cancelled'; $status_text = 'Dibatalkan'; break;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Detail Pesanan #<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?> - ShoppingShoes</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Leaflet Maps -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="../assets/css/shop/style.css">
</head>
<body>

<?php include "../includes/navbar.php"; ?>

<div class="container py-5">
    <div class="d-flex align-items-center mb-5 animate-fade-up">
        <a href="orders.php" class="btn btn-light rounded-circle p-2 me-3 shadow-sm border">
            <i class="bi bi-arrow-left fs-5"></i>
        </a>
        <div>
            <h2 class="fw-black mb-0">Detail Pesanan</h2>
            <p class="text-muted small mb-0">#ORD-<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?> • <?= date('d M Y, H:i', strtotime($order['created_at'])) ?></p>
        </div>
    </div>

    <div class="row g-4">
        <!-- Order Items -->
        <div class="col-lg-8 animate-fade-up">
            <div class="card border-0 shadow-sm p-4 rounded-4 mb-4">
                <h5 class="fw-bold mb-4 d-flex align-items-center">
                    <i class="bi bi-bag-check me-2 text-primary"></i>Produk yang Dibeli
                </h5>
                <div class="table-responsive">
                    <table class="table table-borderless align-middle">
                        <thead class="text-muted small">
                            <tr>
                                <th>Produk</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-end">Harga</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($items as $item): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light p-2 rounded-3 me-3" style="width: 60px; height: 60px;">
                                            <img src="../uploads/<?= $item['image'] ?>" class="img-fluid" style="object-fit: contain; width: 100%; height: 100%;">
                                        </div>
                                        <div class="fw-bold text-dark"><?= $item['name'] ?></div>
                                    </div>
                                </td>
                                <td class="text-center">x<?= $item['quantity'] ?></td>
                                <td class="text-end">Rp <?= number_format($item['price_at_buy'], 0, ',', '.') ?></td>
                                <td class="text-end fw-bold">Rp <?= number_format($item['price_at_buy'] * $item['quantity'], 0, ',', '.') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <hr class="my-4 opacity-50">
                
                <div class="row justify-content-end">
                    <div class="col-md-5">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal</span>
                            <span class="fw-bold">Rp <?= number_format($order['total_price'], 0, ',', '.') ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Ongkos Kirim</span>
                            <span class="text-success fw-bold">FREE</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center p-3 bg-primary bg-opacity-10 rounded-4">
                            <span class="h6 fw-bold mb-0">Total Bayar</span>
                            <span class="h4 fw-black text-primary mb-0">Rp <?= number_format($order['total_price'], 0, ',', '.') ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Shipping Info -->
            <div class="card border-0 shadow-sm p-4 rounded-4">
                <h5 class="fw-bold mb-4 d-flex align-items-center">
                    <i class="bi bi-truck me-2 text-primary"></i>Informasi Pengiriman
                </h5>
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Alamat Tujuan</label>
                        <div class="p-3 bg-light rounded-3 mb-3">
                            <p class="mb-1 fw-bold"><?= $_SESSION['user_name'] ?></p>
                            <p class="mb-1 small text-muted"><?= $order['phone'] ?></p>
                            <p class="mb-0 small line-height-sm"><?= $order['shipping_address'] ?></p>
                        </div>
                        <?php if($order['latitude'] && $order['longitude']): ?>
                        <a href="https://www.google.com/maps/search/?api=1&query=<?= $order['latitude'] ?>,<?= $order['longitude'] ?>" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill w-100 fw-bold">
                            <i class="bi bi-geo-alt-fill me-1"></i>BUKA DI GOOGLE MAPS
                        </a>
                        <?php endif; ?>
                    </div>
                    <?php if($order['latitude'] && $order['longitude']): ?>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Titik Lokasi</label>
                        <div id="map-detail" class="rounded-3 shadow-sm border" style="height: 180px;"></div>
                    </div>
                    <?php elseif($order['notes']): ?>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Catatan Pesanan</label>
                        <div class="p-3 bg-light rounded-3 border-start border-warning border-4 h-100">
                            <p class="mb-0 small italic">"<?= $order['notes'] ?>"</p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                
                <?php if($order['latitude'] && $order['longitude'] && $order['notes']): ?>
                <div class="mt-4">
                    <label class="form-label small fw-bold text-muted">Catatan Pesanan</label>
                    <div class="p-3 bg-light rounded-3 border-start border-warning border-4">
                        <p class="mb-0 small italic">"<?= $order['notes'] ?>"</p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Order Status -->
        <div class="col-lg-4 animate-fade-up">
            <div class="card border-0 shadow-sm p-4 rounded-4 mb-4">
                <h5 class="fw-bold mb-4">Status Transaksi</h5>
                <div class="d-flex align-items-center mb-4">
                    <div class="status-badge <?= $status_class ?> px-4 py-2 text-uppercase fw-black" style="font-size: 0.8rem; letter-spacing: 1px;">
                        <?= $status_text ?>
                    </div>
                </div>

                <?php if($order['status'] == 'waiting'): ?>
                    <form action="cancel_order.php" method="post" id="cancelForm">
                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                        <button type="button" class="btn btn-outline-danger w-100 rounded-pill fw-bold py-2 mb-4 btn-cancel">
                            BATALKAN PESANAN
                        </button>
                    </form>
                <?php endif; ?>
                
                <div class="timeline position-relative ps-4 mt-2">
                    <div class="timeline-item pb-4 position-relative">
                        <div class="timeline-dot position-absolute start-0 translate-middle-x rounded-circle bg-primary" style="width: 12px; height: 12px; left: -20px; top: 6px;"></div>
                        <div class="small fw-bold mb-1">Pesanan Dibuat</div>
                        <div class="text-muted" style="font-size: 0.75rem;"><?= date('d F Y, H:i', strtotime($order['created_at'])) ?></div>
                    </div>
                    
                    <?php if($order['courier_id']): ?>
                    <div class="timeline-item pb-4 position-relative border-start border-primary-light" style="margin-left: -20px; padding-left: 20px;">
                        <div class="timeline-dot position-absolute start-0 translate-middle-x rounded-circle bg-primary" style="width: 12px; height: 12px; left: 0; top: 6px;"></div>
                        <div class="small fw-bold mb-1">Kurir Ditugaskan</div>
                        <div class="text-muted small d-flex align-items-center">
                            <i class="bi bi-person-badge me-2"></i>
                            <?= $order['courier_name'] ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if($order['status'] == 'received'): ?>
                    <div class="timeline-item position-relative border-start border-primary-light" style="margin-left: -20px; padding-left: 20px;">
                        <div class="timeline-dot position-absolute start-0 translate-middle-x rounded-circle bg-success" style="width: 12px; height: 12px; left: 0; top: 6px;"></div>
                        <div class="small fw-bold mb-1">Pesanan Selesai</div>
                        <div class="text-muted" style="font-size: 0.75rem;">Barang telah diterima oleh pembeli.</div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card border-0 shadow-sm p-4 rounded-4 bg-dark text-white">
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-info-circle me-2 text-warning fs-5"></i>
                    <h6 class="fw-bold mb-0">Butuh Bantuan?</h6>
                </div>
                <p class="small text-white text-opacity-75 mb-4">Jika ada kendala dengan pesananmu, silakan hubungi Customer Service kami boss!</p>
                <a href="https://wa.me/628123456789" class="btn btn-warning w-100 rounded-pill fw-bold py-2 shadow-sm">
                    HUBUNGI KAMI
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="../assets/js/alert.js"></script>
<script>
    $(document).ready(function() {
        $('.btn-cancel').on('click', function() {
            Swal.fire({
                title: 'Batalkan Pesanan?',
                text: "Apakah bosku yakin ingin membatalkan pesanan ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Batalkan!',
                cancelButtonText: 'Gak Jadi'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#cancelForm').submit();
                }
            });
        });
    });
</script>
<?php if($order['latitude'] && $order['longitude']): ?>
<script>
    // Inisialisasi peta statis untuk menunjukkan lokasi pengiriman
    var map = L.map('map-detail', {
        zoomControl: false,
        attributionControl: false,
        dragging: false,
        touchZoom: false,
        doubleClickZoom: false,
        scrollWheelZoom: false
    }).setView([<?= $order['latitude'] ?>, <?= $order['longitude'] ?>], 16);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
    // Tambahkan penanda (marker) di titik koordinat pengiriman
    L.marker([<?= $order['latitude'] ?>, <?= $order['longitude'] ?>]).addTo(map);
</script>
<?php endif; ?>
</body>
</html>

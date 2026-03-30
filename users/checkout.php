<?php
// Memanggil modul sistem utama (koneksi database, session, dll)
require_once "../system/module.php";
$db = new DB();

// Cek apakah user sudah login, jika belum arahkan ke halaman login
if (!$db->isLoggedIn()) {
    header("Location: ../auth/login.php");
    exit();
}

// Jika keranjang kosong, kembalikan user ke halaman utama (index.php)
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}

// Mengambil data produk yang ada di dalam keranjang berdasarkan ID
$ids = implode(',', array_keys($_SESSION['cart']));
$cart_items = $db->getData("SELECT products.* FROM products WHERE id IN ($ids)");
$total_price = 0;

// Menghitung total harga seluruh item di keranjang
foreach($cart_items as $item) {
    $total_price += $item['price'] * $_SESSION['cart'][$item['id']];
}

// Mengambil data lengkap user yang sedang login
$user_id = $_SESSION['user_id'];
$user = $db->getValue("SELECT * FROM users WHERE id = '$user_id'");

// Logika ketika tombol 'checkout' ditekan
if (isset($_POST['checkout'])) {
    // Membersihkan input dari potensi SQL Injection
    $address = $db->escape($_POST['address']);
    $phone = $db->escape($_POST['phone']);
    $notes = $db->escape($_POST['notes']);
    $lat = $db->escape($_POST['latitude']);
    $lng = $db->escape($_POST['longitude']);
    $payment_method = $db->escape($_POST['payment_method']); // 'qris' atau 'cod'
    
    // Tentukan payment status awal
    // Default: 'unpaid'
    // Tapi jika qris, kita simulasikan langsung berhasil bayar jadi 'paid'
    $payment_status = ($payment_method == 'qris') ? 'paid' : 'unpaid';

    // Membuat data pesanan (order) baru di tabel 'orders'
    $sql_order = "INSERT INTO orders (user_id, total_price, shipping_address, phone, notes, status, latitude, longitude, payment_method, payment_status) 
                  VALUES ('$user_id', '$total_price', '$address', '$phone', '$notes', 'waiting', '$lat', '$lng', '$payment_method', '$payment_status')";
    if ($db->runQuery($sql_order)) {
        $order_id = $db->lastInsertId(); // Ambil ID pesanan yang baru saja dibuat
        
        // Update koordinat lokasi terakhir user di tabel 'users'
        $db->runQuery("UPDATE users SET latitude = '$lat', longitude = '$lng' WHERE id = '$user_id'");
        
        // Memasukkan setiap item dari keranjang ke dalam tabel 'order_items' dan mengurangi stok produk
        foreach ($cart_items as $item) {
            $qty = $_SESSION['cart'][$item['id']];
            $price = $item['price'];
            $p_id = $item['id'];
            
            // Simpan detail produk pada saat pembelian (harga bisa berubah di kemudian hari)
            $db->runQuery("INSERT INTO order_items (order_id, product_id, quantity, price_at_buy) 
                           VALUES ('$order_id', '$p_id', '$qty', '$price')");
            
            // Pengurangan stok produk
            $db->runQuery("UPDATE products SET stock = stock - $qty WHERE id = '$p_id'");
        }

        // Kosongkan keranjang setelah pesanan berhasil dibuat
        unset($_SESSION['cart']);

        // Tampilkan pesan sukses menggunakan SweetAlert2
        echo "<script src='https://code.jquery.com/jquery-3.7.1.min.js'></script>";
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script src='../assets/js/alert.js'></script>";
        echo "<script>
            $(document).ready(function() {
                showSuccess('Order Placed!', 'Thank you, your order is being processed.').then(() => {
                    window.location.href = 'orders.php';
                });
            });
        </script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Checkout - ShoppingShoes</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Plugin Peta Leaflet untuk pemilihan lokasi -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="../assets/css/shop/style.css">
    <style>
        #map { height: 350px; border-radius: 1rem; cursor: crosshair; }
        .map-search-indicator { position: absolute; top: 10px; left: 50px; z-index: 1000; display: none; }
    </style>
</head>
<body>

<?php include "../includes/navbar.php"; ?>

<div class="container py-5">
    <div class="d-flex align-items-center mb-5 animate-up">
        <a href="cart.php" class="btn btn-light rounded-circle p-2 me-3 shadow-sm border">
            <i class="bi bi-arrow-left fs-5"></i>
        </a>
        <h2 class="fw-black mb-0">Checkout</h2>
    </div>

    <form action="" method="post">
        <div class="row g-5">
            <div class="col-lg-7 animate-up">
                <div class="card border-0 shadow-md p-4 rounded-4">
                    <h5 class="fw-bold mb-4 d-flex align-items-center">
                        <i class="bi bi-geo-alt me-2 text-primary"></i>Shipping Information
                    </h5>
                    <div class="row g-4">
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">Recipient Name</label>
                            <div class="p-3 bg-light rounded-3 fw-bold">
                                <?= $user['name'] ?>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">Phone Number</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-phone"></i></span>
                                <input type="text" name="phone" class="form-control border-start-0 ps-0 shadow-none" value="<?= $user['phone'] ?>" required placeholder="0812xxxxxx">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label small fw-bold text-muted mb-0">Shipping Address</label>
                                <button type="button" id="btn-detect" class="btn btn-link btn-sm p-0 text-decoration-none fw-bold small">
                                    <i class="bi bi-crosshair me-1"></i>Detect Location
                                </button>
                            </div>
                            <textarea name="address" id="address" class="form-control shadow-none mb-3" rows="4" required placeholder="Street name, house number, district..."><?= $user['address'] ?></textarea>
                            
                            <div class="position-relative">
                                <div id="map" class="shadow-sm border"></div>
                                <div class="map-search-indicator badge bg-primary shadow">
                                    <span class="spinner-border spinner-border-sm me-2"></span>Finding address...
                                </div>
                                <input type="hidden" name="latitude" id="lat" value="<?= $user['latitude'] ?? '-6.200000' ?>">
                                <input type="hidden" name="longitude" id="lng" value="<?= $user['longitude'] ?? '106.816666' ?>">
                            </div>
                            <p class="text-muted small mt-2 mb-0"><i class="bi bi-info-circle me-1"></i>Geser pin di peta untuk menentukan lokasi yang lebih presisi boss!</p>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">Additional Notes (Optional)</label>
                            <textarea name="notes" class="form-control shadow-none" rows="2" placeholder="e.g. Leave at the front gate"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 animate-up" style="animation-delay: 0.1s;">
                <div class="card border-0 glass-panel p-4 shadow-lg rounded-4 sticky-top" style="top: 100px;">
                    <h5 class="fw-bold mb-4">Order Details</h5>
                    <div class="mb-4" style="max-height: 350px; overflow-y: auto;">
                        <?php foreach($cart_items as $item): $qty = $_SESSION['cart'][$item['id']]; ?>
                        <div class="d-flex justify-content-between align-items-center mb-3 p-3 bg-white bg-opacity-50 rounded-4 border border-light shadow-sm">
                            <div class="d-flex align-items-center">
                                <div class="bg-light p-2 rounded-3 me-3">
                                    <img src="../uploads/<?= $item['image'] ?>" width="40" height="40" style="object-fit: contain;">
                                </div>
                                <div>
                                    <div class="small fw-bold text-dark text-truncate" style="max-width: 140px;"><?= $item['name'] ?></div>
                                    <span class="text-muted" style="font-size: 0.7rem;">x<?= $qty ?></span>
                                </div>
                            </div>
                            <span class="small fw-black text-dark">Rp <?= number_format($item['price'] * $qty, 0, ',', '.') ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small">Subtotal</span>
                        <span class="fw-bold small text-dark">Rp <?= number_format($total_price, 0, ',', '.') ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="text-muted small">Shipping</span>
                        <span class="text-success fw-bold small">FREE</span>
                    </div>
                    
                    <div class="bg-primary bg-opacity-10 p-4 rounded-4 mb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="h6 fw-bold mb-0 text-dark">Total Amount</span>
                            <span class="h4 fw-black text-primary mb-0">Rp <?= number_format($total_price, 0, ',', '.') ?></span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold mb-3">Payment Method</label>
                        
                        <!-- Opsi QRIS -->
                        <div class="form-check custom-radio-box mb-3">
                            <input class="form-check-input" type="radio" name="payment_method" id="pay_qris" value="qris" checked>
                            <label class="form-check-label w-100 d-flex justify-content-between align-items-center" for="pay_qris">
                                <div>
                                    <div class="fw-bold text-dark">QRIS (E-Wallet & M-Banking)</div>
                                    <div class="small text-muted">Bayar instan pakai Gopay, OVO, Dana, dll.</div>
                                </div>
                                <i class="bi bi-qr-code-scan fs-3 text-primary"></i>
                            </label>
                            
                            <!-- Dummy QR Code -->
                            <div class="qris-display text-center mt-3 pt-3 border-top" style="display:none;">
                                <p class="small fw-bold text-dark mb-2">Scan kode di bawah untuk membayar</p>
                                <img src="https://upload.wikimedia.org/wikipedia/commons/d/d0/QR_code_for_mobile_English_Wikipedia.svg" width="150" class="border rounded p-2 mb-2 bg-white">
                                <p class="text-muted small mb-0"><i class="bi bi-check-circle-fill text-success me-1"></i> (Simulasi) Bayar otomatis terverifikasi setelah checkout</p>
                            </div>
                        </div>

                        <!-- Opsi COD -->
                        <div class="form-check custom-radio-box">
                            <input class="form-check-input" type="radio" name="payment_method" id="pay_cod" value="cod">
                            <label class="form-check-label w-100 d-flex justify-content-between align-items-center" for="pay_cod">
                                <div>
                                    <div class="fw-bold text-dark">Cash On Delivery (COD)</div>
                                    <div class="small text-muted">Bayar tunai ke kurir saat barang sampai.</div>
                                </div>
                                <i class="bi bi-cash-stack fs-3 text-success"></i>
                            </label>
                        </div>
                    </div>

                    <button type="submit" name="checkout" class="btn btn-dark w-100 py-3 fw-bold rounded-pill shadow-lg">
                        PLACE ORDER NOW
                    </button>
                    
                    <style>
                        .custom-radio-box {
                            border: 1px solid var(--gray-200);
                            border-radius: 12px;
                            padding: 1rem;
                            background: white;
                            cursor: pointer;
                            transition: all 0.2s;
                        }
                        .custom-radio-box:has(input:checked) {
                            border-color: var(--primary);
                            background: rgba(99, 102, 241, 0.05);
                            box-shadow: 0 0 0 1px var(--primary);
                        }
                        .form-check-input:checked {
                            background-color: var(--primary);
                            border-color: var(--primary);
                        }
                    </style>
                    <script>
                        // Logic untuk nampilin detail QRIS 
                        document.addEventListener('DOMContentLoaded', function() {
                            const qrisRadio = document.getElementById('pay_qris');
                            const codRadio = document.getElementById('pay_cod');
                            const qrisDisplay = document.querySelector('.qris-display');

                            function togglePayment() {
                                if (qrisRadio.checked) {
                                    qrisDisplay.style.display = 'block';
                                } else {
                                    qrisDisplay.style.display = 'none';
                                }
                            }
                            
                            qrisRadio.addEventListener('change', togglePayment);
                            codRadio.addEventListener('change', togglePayment);
                            
                            // Initialize
                            togglePayment();
                        });
                    </script>
                </div>
            </div>
        </div>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    $(document).ready(function() {
        var initialLat = $('#lat').val();
        var initialLng = $('#lng').val();
        
        var map = L.map('map').setView([initialLat, initialLng], 15);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // Auto-geocode if address exists but lat/lng are missing or default
        var currentAddress = $('#address').val().trim();
        var isDefaultCoords = (initialLat == '-6.200000' && initialLng == '106.816666');

        if (currentAddress && isDefaultCoords) {
            $('.map-search-indicator').fadeIn().find('span').text('Finding your address...');
            fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(currentAddress)}`)
                .then(response => response.json())
                .then(data => {
                    if (data && data.length > 0) {
                        var lat = data[0].lat;
                        var lon = data[0].lon;
                        map.setView([lat, lon], 16);
                        marker.setLatLng([lat, lon]);
                        $('#lat').val(lat);
                        $('#lng').val(lon);
                    }
                })
                .finally(() => {
                    $('.map-search-indicator').fadeOut();
                });
        }

        var marker = L.marker([initialLat, initialLng], {
            draggable: true
        }).addTo(map);

        // Fungsi untuk mendapatkan alamat teks dari koordinat lat/lng menggunakan Nominatim API
        function updateAddress(lat, lng) {
            $('.map-search-indicator').fadeIn();
            $('#lat').val(lat);
            $('#lng').val(lng);
            
            // Reverse Geocoding: Koordinat -> Alamat
            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
                .then(response => response.json())
                .then(data => {
                    if (data.display_name) {
                        $('#address').val(data.display_name); // Masukkan alamat ke textarea
                    }
                })
                .finally(() => {
                    $('.map-search-indicator').fadeOut();
                });
        }

        marker.on('dragend', function(event) {
            var position = marker.getLatLng();
            updateAddress(position.lat, position.lng);
        });

        map.on('click', function(e) {
            marker.setLatLng(e.latlng);
            updateAddress(e.latlng.lat, e.latlng.lng);
        });

        $('#btn-detect').click(function() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    var lat = position.coords.latitude;
                    var lng = position.coords.longitude;
                    map.setView([lat, lng], 17);
                    marker.setLatLng([lat, lng]);
                    updateAddress(lat, lng);
                }, function() {
                    alert("Gagal mendapatkan lokasi boss. Cek izin browser ya!");
                });
            } else {
                alert("Browser kamu gak mendukung lokasi boss.");
            }
        });
    });
</script>
</body>
</html>

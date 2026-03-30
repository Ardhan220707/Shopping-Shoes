<?php
// Memuat koneksi database dan session melalui module.php
require_once "../system/module.php";
$db = new DB();

// Cek autentikasi user
if (!$db->isLoggedIn()) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
// Mengambil semua data pesanan milik user yang sedang login, diurutkan dari yang terbaru
$orders = $db->getData("SELECT orders.*, users.name as courier_name 
                        FROM orders 
                        LEFT JOIN users ON orders.courier_id = users.id 
                        WHERE user_id = '$user_id' 
                        ORDER BY created_at DESC");

// Logika untuk mengubah status pesanan menjadi 'Selesai' (received) ketika user mengonfirmasi
if (isset($_POST['receive_order'])) {
    $o_id = $_POST['order_id'];
    // Update status di database untuk ID pesanan tertentu milik user tersebut
    $db->runQuery("UPDATE orders SET status = 'received' WHERE id = '$o_id' AND user_id = '$user_id'");
    header("Location: orders.php?msg=updated");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Pesanan Saya - ShoppingShoes</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom Style -->
    <link rel="stylesheet" href="../assets/css/shop/style.css">
</head>
<body>

<?php include "../includes/navbar.php"; ?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5 animate-fade-up">
        <div>
            <h3 class="fw-bold mb-1">Riwayat Pesanan</h3>
            <p class="text-muted small mb-0">Pantau status pengiriman sepatu impianmu di sini boss!</p>
        </div>
        <a href="index.php" class="btn btn-outline-primary btn-sm rounded-pill px-4 fw-bold d-none d-sm-block">Belanja Lagi</a>
    </div>

    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'success'): ?>
        <div class="alert bg-success bg-opacity-10 border-0 text-success alert-dismissible fade show mb-5 rounded-4 shadow-sm animate-fade-up" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill fs-4 me-3"></i>
                <div>
                    <strong class="d-block">Pesanan Berhasil!</strong>
                    <span class="small opacity-75">Pesanan Anda telah kami terima dan akan segera diproses. Cek berkala halaman ini ya boss!</span>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-12 animate-fade-up">
            <?php if(!empty($orders)): ?>
                <?php foreach($orders as $o): 
                    $status_class = '';
                    $status_text = '';
                    switch($o['status']) {
                        case 'waiting': $status_class = 'bg-waiting'; $status_text = 'Menunggu Konfirmasi'; break;
                        case 'processed': $status_class = 'bg-processed'; $status_text = 'Sedang Diproses'; break;
                        case 'shipping': $status_class = 'bg-shipping'; $status_text = 'Dalam Perjalanan'; break;
                        case 'arrived': $status_class = 'bg-arrived'; $status_text = 'Tiba di Tujuan'; break;
                        case 'received': $status_class = 'bg-received'; $status_text = 'Selesai'; break;
                        case 'cancelled': $status_class = 'bg-cancelled'; $status_text = 'Dibatalkan'; break;
                    }
                ?>
                <div class="card border-0 shadow-sm mb-4 overflow-hidden">
                    <div class="card-header bg-white py-3 px-4 border-light">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div class="d-flex align-items-center mb-2 mb-sm-0">
                                <span class="badge bg-light text-dark border me-3 fw-bold shadow-xs">#ORD-<?= str_pad($o['id'], 5, '0', STR_PAD_LEFT) ?></span>
                                <span class="small text-muted"><i class="bi bi-calendar3 me-1"></i><?= date('d M Y, H:i', strtotime($o['created_at'])) ?></span>
                            </div>
                            <span class="status-badge <?= $status_class ?> text-uppercase" style="font-size: 0.65rem;"><?= $status_text ?></span>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-7">
                                <?php 
                                $o_id = $o['id'];
                                // Mengambil item produk pertama dalam pesanan ini untuk ditampilkan sebagai preview
                                $items = $db->getData("SELECT order_items.*, products.name, products.image FROM order_items JOIN products ON order_items.product_id = products.id WHERE order_id = '$o_id'");
                                ?>
                                <div class="d-flex align-items-center mb-3 mb-md-0">
                                    <div class="position-relative">
                                        <!-- Gambar preview produk -->
                                        <img src="../uploads/<?= $items[0]['image'] ?>" width="70" height="70" class="rounded-3 shadow-sm me-3" style="object-fit: contain; background: #fdfdfd; padding: 5px;">
                                        <?php if(count($items) > 1): ?>
                                            <!-- Label jika ada lebih dari 1 produk dalam satu pesanan -->
                                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-dark border border-white" style="font-size: 0.6rem;">+<?= count($items)-1 ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="ms-1">
                                        <h6 class="fw-bold mb-1 text-dark"><?= $items[0]['name'] ?></h6>
                                        <p class="text-muted small mb-0 d-flex align-items-center">
                                            <i class="bi bi-geo-alt me-1 text-primary-light"></i>
                                            <!-- Menampilkan alamat pengiriman dengan batasan karakter (truncate) -->
                                            <span class="text-truncate" style="max-width: 300px;"><?= $o['shipping_address'] ?></span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 text-md-end mb-3 mb-md-0">
                                <div class="small text-muted mb-1">Total Belanja</div>
                                <!-- Menampilkan total harga pesanan -->
                                <div class="h5 fw-bold text-primary mb-0">Rp <?= number_format($o['total_price'], 0, ',', '.') ?></div>
                            </div>
                            <div class="col-md-2 text-md-end">
                                <?php if($o['status'] == 'arrived'): ?>
                                    <form action="" method="post" class="d-inline">
                                        <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                                        <button type="submit" name="receive_order" class="btn btn-success btn-sm w-100 rounded-pill fw-bold py-2 shadow-sm border-0">
                                            TERIMA BARANG
                                        </button>
                                    </form>
                                <?php elseif($o['status'] == 'waiting'): ?>
                                    <div class="d-grid gap-2">
                                        <a href="order_detail.php?id=<?= $o['id'] ?>" class="btn btn-light btn-sm w-100 rounded-pill fw-bold py-2 border mb-1">
                                            DETAIL
                                        </a>
                                        <form action="cancel_order.php" method="post" class="cancel-form">
                                            <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                                            <button type="button" class="btn btn-outline-danger btn-sm w-100 rounded-pill fw-bold py-2 btn-cancel">
                                                BATALKAN
                                            </button>
                                        </form>
                                    </div>
                                <?php else: ?>
                                    <a href="order_detail.php?id=<?= $o['id'] ?>" class="btn btn-light btn-sm w-100 rounded-pill fw-bold py-2 border">
                                        DETAIL
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php if($o['notes']): ?>
                    <div class="card-footer bg-light bg-opacity-50 border-0 px-4 py-2">
                        <small class="text-muted"><i class="bi bi-sticky me-1"></i><strong>Catatan:</strong> <?= $o['notes'] ?></small>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-5">
                    <div class="card p-5 border-0 shadow-sm glass-panel mx-auto" style="max-width: 500px;">
                        <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-cart-4816550-4004141.png" width="200" class="mx-auto mb-4">
                        <h5 class="fw-bold text-muted">Belum ada pesanan nih...</h5>
                        <p class="text-muted small mb-4">Kamu belum pernah belanja di sini. Yuk pilih sepatu pertamamu!</p>
                        <a href="index.php" class="btn btn-primary rounded-pill px-5 py-3 fw-bold shadow">Mulai Belanja Sekarang</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="../assets/js/alert.js"></script>
<script>
    $(document).ready(function() {
        $('.btn-cancel').on('click', function() {
            const form = $(this).closest('form');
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
                    form.submit();
                }
            });
        });

        <?php if(isset($_GET['msg'])): ?>
            <?php if($_GET['msg'] == 'cancelled'): ?>
                showSuccess('Dibatalkan!', 'Pesanan bosku berhasil dibatalkan.');
            <?php elseif($_GET['msg'] == 'error'): ?>
                showError('Oops!', 'Gagal membatalkan pesanan. Coba lagi nanti ya boss.');
            <?php elseif($_GET['msg'] == 'updated'): ?>
                showSuccess('Berhasil!', 'Status pesanan telah diperbarui. Terima kasih boss!');
            <?php endif; ?>
        <?php endif; ?>
    });
</script>
</body>
</html>

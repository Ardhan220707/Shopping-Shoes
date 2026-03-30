<?php
// Memasukkan header layout khusus kurir
include "layout/header.php";

// Mendapatkan ID kurir dari session login
$courier_id = $_SESSION['user_id'];

// LOGIKA: Update Status Pengiriman (Transit)
// Digunakan saat kurir menekan tombol "Mulai Pengiriman" atau "Paket Sampai"
if (isset($_POST['update_transit'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];
    $payment_method = $_POST['payment_method'] ?? 'qris';
    
    // Melakukan update status pesanan
    $update_query = "UPDATE orders SET status = '$new_status' WHERE id = '$order_id' AND courier_id = '$courier_id'";
    $db->runQuery($update_query);
    
    // Khusus untuk pesanan COD: Jika kurir mengkonfirmasi barang sampai (arrived),
    // artinya kurir juga sudah menerima uang tunai dari pelanggan.
    // Maka status pembayaran diubah menjadi 'paid'
    if ($new_status == 'arrived' && $payment_method == 'cod') {
        $db->runQuery("UPDATE orders SET payment_status = 'paid' WHERE id = '$order_id'");
    }
    
    // Menampilkan notifikasi sukses menggunakan SweetAlert2
    echo "<script src='https://code.jquery.com/jquery-3.7.1.min.js'></script>";
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
    echo "<script src='../assets/js/alert.js'></script>";
    echo "<script>
        $(document).ready(function() {
            showSuccess('Berhasil!', 'Status pengiriman telah diperbarui').then(() => {
                window.location.href = 'index.php'; // Refresh halaman dashboard kurir
            });
        });
    </script>";
}

// LOGIKA: Penolakan Pesanan (Reject)
// Digunakan jika kurir tidak bisa mengirim paket tersebut dan ingin mengembalikannya ke antrean admin
if (isset($_POST['reject_order'])) {
    $order_id = $_POST['order_id'];
    // Mengembalikan status pesanan ke 'waiting' dan mengosongkan courier_id (NULL) agar bisa ditugaskan ke kurir lain
    $db->runQuery("UPDATE orders SET status = 'waiting', courier_id = NULL WHERE id = '$order_id' AND courier_id = '$courier_id'");
    
    echo "<script src='https://code.jquery.com/jquery-3.7.1.min.js'></script>";
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
    echo "<script src='../assets/js/alert.js'></script>";
    echo "<script>
        $(document).ready(function() {
            showSuccess('Berhasil!', 'Pesanan telah ditolak dan dikembalikan ke antrean').then(() => {
                window.location.href = 'index.php';
            });
        });
    </script>";
}

// Mengambil data pesanan aktif yang ditugaskan kepada kurir ini
// Status yang ditampilkan: 'processed' (siap kirim), 'shipping' (sedang jalan), 'arrived' (sampai di lokasi)
$orders = $db->getData("SELECT orders.*, users.name as customer_name 
                        FROM orders 
                        JOIN users ON orders.user_id = users.id 
                        WHERE courier_id = '$courier_id' AND orders.status IN ('processed', 'shipping', 'arrived')
                        ORDER BY orders.status DESC, orders.created_at ASC");
$no = 1;
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0"><i class="bi bi-box-seam me-2 text-primary"></i>Tugas Aktif</h5>
    <span class="badge bg-primary rounded-pill"><?= count($orders ?? []) ?> Paket</span>
</div>

<?php if(!empty($orders)): ?>
    <div class="row g-3">
        <?php foreach($orders as $o): ?>
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-primary">#ORD-<?= str_pad($o['id'], 5, '0', STR_PAD_LEFT) ?></span>
                    <span class="badge badge-status bg-<?= $o['status'] == 'processed' ? 'warning' : ($o['status'] == 'shipping' ? 'primary' : 'success text-white') ?>">
                        <?= strtoupper($o['status']) ?>
                    </span>
                </div>
                <div class="card-body">
                    <div class="row align-items-center mb-3 border-bottom pb-3">
                        <div class="col-8">
                            <label class="text-muted small d-block">Pelanggan</label>
                            <span class="fw-bold align-middle"><?= $o['customer_name'] ?></span>
                        </div>
                        <div class="col-4 text-end">
                            <a href="tel:<?= $o['phone'] ?>" class="btn btn-outline-success btn-sm rounded-circle px-2" title="Hubungi Pelanggan">
                                <i class="bi bi-telephone text-success"></i>
                            </a>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="text-muted small d-block">Metode Bayar</label>
                            <?php if($o['payment_method'] == 'cod'): ?>
                                <span class="badge bg-warning text-dark"><i class="bi bi-cash me-1"></i>COD</span>
                            <?php else: ?>
                                <span class="badge bg-info"><i class="bi bi-qr-code me-1"></i>QRIS</span>
                            <?php endif; ?>
                        </div>
                        <div class="col-6 text-end">
                            <label class="text-muted small d-block">Total Tagihan</label>
                            <span class="fw-bold text-dark">Rp <?= number_format($o['total_price'], 0, ',', '.') ?></span>
                        </div>
                    </div>

                    <div class="mb-3 p-3 bg-light rounded shadow-sm border-start border-primary border-4">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="text-muted small fw-bold"><i class="bi bi-geo-alt-fill me-1"></i> Alamat Pengiriman:</label>
                            <?php 
                            // PENGATURAN MAPS:
                            // Jika ada Latitude & Longitude, gunakan titik koordinat agar lebih akurat
                            // Jika tidak ada, gunakan alamat teks sebagai pencarian di Google Maps
                            $map_query = ($o['latitude'] && $o['longitude']) 
                                ? $o['latitude'].','.$o['longitude'] 
                                : urlencode($o['shipping_address']);
                            ?>
                            <a href="https://www.google.com/maps/search/?api=1&query=<?= $map_query ?>" target="_blank" class="small text-primary fw-bold text-decoration-none">
                                <i class="bi bi-map"></i> Buka Maps
                            </a>
                        </div>
                        <p class="mb-0 small text-dark"><?= nl2br($o['shipping_address']) ?></p>
                    </div>

                    <?php if($o['notes']): ?>
                    <div class="mb-4 p-2 bg-warning bg-opacity-10 border border-warning border-opacity-25 rounded small">
                        <span class="text-warning-emphasis"><i class="bi bi-info-circle me-1"></i> <strong>Note:</strong> <?= $o['notes'] ?></span>
                    </div>
                    <?php endif; ?>
                    
                    <form action="" method="post">
                        <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                        <input type="hidden" name="payment_method" value="<?= $o['payment_method'] ?>">
                        <?php if($o['status'] == 'processed'): ?>
                            <input type="hidden" name="status" value="shipping">
                            <div class="d-flex gap-2">
                                <button type="submit" name="update_transit" class="btn btn-primary flex-grow-1 btn-mobile-action">
                                    <i class="bi bi-truck me-2"></i> Mulai Pengiriman
                                </button>
                                <button type="button" class="btn btn-outline-danger btn-mobile-action px-3" onclick="confirmReject(<?= $o['id'] ?>)" title="Tolak Pesanan">
                                    <i class="bi bi-x-circle"></i>
                                </button>
                            </div>
                        <?php elseif($o['status'] == 'shipping'): ?>
                            <input type="hidden" name="status" value="arrived">
                            <?php if($o['payment_method'] == 'cod'): ?>
                                <button type="submit" name="update_transit" class="btn btn-warning w-100 fw-bold border-dark">
                                    <i class="bi bi-cash-stack me-2"></i> Paket Sampai & Terima Uang COD
                                </button>
                                <div class="text-center mt-2 small text-muted">
                                    Pastikan terima uang pas: <strong class="text-dark">Rp <?= number_format($o['total_price'], 0, ',', '.') ?></strong>
                                </div>
                            <?php else: ?>
                                <button type="submit" name="update_transit" class="btn btn-success w-100 btn-mobile-action">
                                    <i class="bi bi-check2-circle me-2"></i> Paket Sampai Tujuan
                                </button>
                            <?php endif; ?>
                        <?php else: ?>
                            <button class="btn btn-light w-100 btn-mobile-action" disabled>
                                <i class="bi bi-hourglass-split me-2"></i> Menunggu Konfirmasi User
                            </button>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="card p-5 text-center">
        <div class="py-4">
            <i class="bi bi-emoji-smile fs-1 text-muted"></i>
            <h6 class="text-muted mt-3">Tidak ada tugas pengiriman aktif saat ini.</h6>
        </div>
    </div>
<?php endif; ?>

<form id="form-reject" action="" method="post" style="display: none;">
    <input type="hidden" name="order_id" id="reject-order-id">
    <input type="hidden" name="reject_order" value="1">
</form>

<script>
function confirmReject(orderId) {
    showConfirm('Tolak Pesanan?', 'Apakah Anda yakin ingin menolak pesanan ini?', 'Ya, Tolak').then((result) => {
        if (result.isConfirmed) {
            document.getElementById('reject-order-id').value = orderId;
            document.getElementById('form-reject').submit();
        }
    });
}
</script>

<?php include "layout/footer.php"; ?>

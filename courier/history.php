<?php
// Memasukkan header layout khusus kurir
include "layout/header.php";

// Mendapatkan ID kurir dari session login
$courier_id = $_SESSION['user_id'];

// Mengambil data riwayat pesanan yang sudah selesai (status 'received') yang ditangani oleh kurir ini
$history = $db->getData("SELECT orders.*, users.name as customer_name 
                         FROM orders 
                         JOIN users ON orders.user_id = users.id 
                         WHERE courier_id = '$courier_id' AND orders.status = 'received'
                         ORDER BY orders.created_at DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Pengiriman</h5>
    <span class="badge bg-secondary rounded-pill"><?= count($history ?? []) ?> Selesai</span>
</div>

<?php if(!empty($history)): ?>
    <div class="row g-3">
        <?php foreach($history as $h): ?>
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-muted small">#ORD-<?= str_pad($h['id'], 5, '0', STR_PAD_LEFT) ?></span>
                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill" style="font-size: 0.65rem;">
                        <i class="bi bi-check-all me-1"></i> SELESAI
                    </span>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="text-muted small d-block">Pelanggan</label>
                        <span class="fw-bold"><?= $h['customer_name'] ?></span>
                    </div>

                    <div class="mb-3 p-3 bg-light rounded small shadow-sm border-start border-secondary border-4">
                        <label class="text-muted small fw-bold">Alamat:</label>
                        <p class="mb-0 mt-1"><?= nl2br($h['shipping_address'] ?? 'Alamat tidak tersedia') ?></p>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                        <div class="text-muted small">
                            <i class="bi bi-calendar3 me-1"></i> <?= date('d M Y', strtotime($h['created_at'])) ?>
                        </div>
                        <div class="text-primary fw-bold">
                            Rp <?= number_format($h['total_price'], 0, ',', '.') ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="card p-5 text-center">
        <div class="py-4">
            <i class="bi bi-clipboard-x fs-1 text-muted"></i>
            <h6 class="text-muted mt-3">Belum ada riwayat pengiriman.</h6>
        </div>
    </div>
<?php endif; ?>

<?php include "layout/footer.php"; ?>

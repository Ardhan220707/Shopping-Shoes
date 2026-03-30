<?php
// Memasukkan file header layout (di dalamnya sudah ada koneksi database $db)
include "layout/header.php";

// Mengambil data statistik untuk ditampilkan di dashboard
// Menghitung total produk yang ada di database
$total_products = $db->getValue("SELECT COUNT(*) as total FROM products")['total'] ?? 0;
// Menghitung jumlah pengguna dengan role 'user' (pelanggan)
$total_users    = $db->getValue("SELECT COUNT(*) as total FROM users WHERE role = 'user'")['total'] ?? 0;
// Menghitung total semua pesanan yang pernah dibuat
$total_orders   = $db->getValue("SELECT COUNT(*) as total FROM orders")['total'] ?? 0;
// Menghitung total pendapatan dari pesanan yang sudah sampai atau diterima
$revenue        = $db->getValue("SELECT SUM(total_price) as total FROM orders WHERE status = 'received' OR status = 'arrived'")['total'] ?? 0;

// Menghitung jumlah pesanan yang masih dalam status menunggu konfirmasi atau sedang diproses
$pending_orders = $db->getValue("SELECT COUNT(*) as total FROM orders WHERE status = 'waiting' OR status = 'processed'")['total'] ?? 0;
// Menghitung jumlah pengguna dengan role 'courier' (kurir)
$couriers       = $db->getValue("SELECT COUNT(*) as total FROM users WHERE role = 'courier'")['total'] ?? 0;

// Mengambil 5 transaksi terbaru untuk ditampilkan di tabel dashboard
$recent_orders = $db->getData("SELECT orders.*, users.name as customer_name FROM orders JOIN users ON orders.user_id = users.id ORDER BY created_at DESC LIMIT 5");
?>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card p-3 border-0 bg-primary text-white shadow-sm h-100">
            <div class="d-flex justify-content-between">
                <div>
                    <h6 class="small text-uppercase fw-bold opacity-75">Total Produk</h6>
                    <h3 class="fw-bold mb-0"><?= $total_products ?></h3>
                </div>
                <i class="bi bi-box-seam fs-2 opacity-25"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 border-0 bg-success text-white shadow-sm h-100">
            <div class="d-flex justify-content-between">
                <div>
                    <h6 class="small text-uppercase fw-bold opacity-75">Customer</h6>
                    <h3 class="fw-bold mb-0"><?= $total_users ?></h3>
                </div>
                <i class="bi bi-people fs-2 opacity-25"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 border-0 bg-info text-white shadow-sm h-100">
            <div class="d-flex justify-content-between">
                <div>
                    <h6 class="small text-uppercase fw-bold opacity-75">Pendapatan</h6>
                    <h4 class="fw-bold mb-0">Rp <?= number_format($revenue, 0, ',', '.') ?></h4>
                </div>
                <i class="bi bi-wallet2 fs-2 opacity-25"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 border-0 bg-warning text-dark shadow-sm h-100">
            <div class="d-flex justify-content-between">
                <div>
                    <h6 class="small text-uppercase fw-bold opacity-75">Pesanan Aktif</h6>
                    <h3 class="fw-bold mb-0"><?= $pending_orders ?></h3>
                </div>
                <i class="bi bi-bell-fill fs-2 opacity-25"></i>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card p-4 h-100">
            <h6 class="fw-bold mb-4 d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history me-2"></i>Transaksi Terbaru</span>
                <a href="pesanan/index.php" class="btn btn-xs btn-link p-0 text-decoration-none small">Lihat Semua</a>
            </h6>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr class="small text-muted">
                            <th>ID ORDER</th>
                            <th>PELANGGAN</th>
                            <th>TOTAL</th>
                            <th>STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($recent_orders)): foreach($recent_orders as $ro): ?>
                        <tr>
                            <td class="small fw-bold">#ORD-<?= str_pad($ro['id'], 5, '0', STR_PAD_LEFT) ?></td>
                            <td class="small"><?= $ro['customer_name'] ?></td>
                            <td class="small fw-bold">Rp <?= number_format($ro['total_price'], 0, ',', '.') ?></td>
                            <td><span class="badge bg-<?= $ro['status'] ?> small" style="font-size: 0.6rem;"><?= strtoupper($ro['status']) ?></span></td>
                        </tr>
                        <?php endforeach; else: ?>
                        <tr><td colspan="4" class="text-center py-4 text-muted small">Belum ada transaksi.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4 mb-4">
        <div class="card p-4 h-100">
            <h6 class="fw-bold mb-4"><i class="bi bi-info-circle me-2"></i>Rangkuman Sistem</h6>
            <ul class="list-group list-group-flush small">
                <li class="list-group-item d-flex justify-content-between p-3">
                    <span>Total Pesanan</span>
                    <span class="badge bg-light text-dark border"><?= $total_orders ?></span>
                </li>
                <li class="list-group-item d-flex justify-content-between p-3">
                    <span>Kurir Terdaftar</span>
                    <span class="badge bg-light text-dark border"><?= $couriers ?></span>
                </li>
            </ul>
        </div>
    </div>
</div>

<?php include "layout/footer.php"; ?>

<?php
// Memasukkan header layout admin
include "../layout/header.php";

// Mengambil data pesanan yang statusnya sudah 'received' (selesai)
// Data ini digabung (JOIN) dengan tabel users untuk mendapatkan nama pelanggan
$reports = $db->getData("SELECT orders.*, users.name as customer_name 
                         FROM orders 
                         JOIN users ON orders.user_id = users.id 
                         WHERE orders.status = 'received'
                         ORDER BY orders.created_at DESC");
$no = 1; // Variabel bantuan nomor urut

// Logika untuk menghitung total pendapatan dari semua pesanan yang selesai
$total_revenue = 0;
if (!empty($reports)) {
    foreach ($reports as $r) {
        $total_revenue += $r['total_price'];
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0 text-dark">
        <i class="bi bi-file-earmark-bar-graph me-2"></i>Laporan Pesanan Selesai
    </h5>
    <div class="btn-group shadow-sm">
        <a href="print.php" target="_blank" class="btn btn-outline-secondary btn-sm fw-bold">
            <i class="bi bi-printer me-1"></i> CETAK
        </a>
        <a href="export_excel.php" class="btn btn-success btn-sm fw-bold">
            <i class="bi bi-file-earmark-excel me-1"></i> EXCEL
        </a>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card p-3 border-0 shadow-sm bg-primary text-white">
            <div class="small opacity-75 fw-bold mb-1">TOTAL PENDAPATAN (SELESAI)</div>
            <h4 class="fw-bold mb-0">Rp <?= number_format($total_revenue, 0, ',', '.') ?></h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 border-0 shadow-sm bg-success text-white">
            <div class="small opacity-75 fw-bold mb-1">TOTAL PESANAN SELESAI</div>
            <h4 class="fw-bold mb-0"><?= count($reports) ?> Transaksi</h4>
        </div>
    </div>
</div>

<div class="card p-4 border-0 shadow-sm">
    <div class="table-responsive">
        <table id="reportTable" class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th class="small">NO</th>
                    <th class="small">ID PESANAN</th>
                    <th class="small">TANGGAL</th>
                    <th class="small">PELANGGAN</th>
                    <th class="small">METODE</th>
                    <th class="small text-end">TOTAL HARGA</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($reports)): foreach($reports as $r): ?>
                <tr>
                    <td class="small"><?= $no++ ?></td>
                    <td class="small fw-bold">#ORD-<?= str_pad($r['id'], 5, '0', STR_PAD_LEFT) ?></td>
                    <td class="small text-muted"><?= date('d/m/Y H:i', strtotime($r['created_at'])) ?></td>
                    <td>
                        <div class="small fw-bold"><?= $r['customer_name'] ?></div>
                        <div class="text-muted small" style="font-size: 0.7rem;"><?= $r['phone'] ?></div>
                    </td>
                    <td class="small text-uppercase">TRANSFER BANK</td>
                    <td class="small fw-bold text-end">Rp <?= number_format($r['total_price'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="6" class="text-center py-5 text-muted small">Belum ada laporan data pesanan selesai.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "../layout/footer.php"; ?>

<script>
$(document).ready(function() {
    $('#reportTable').DataTable({
        "order": [[ 0, "asc" ]]
    });
});
</script>

<style>
@media print {
    #sidebar, .top-nav, .btn-group, .dataTables_filter, .dataTables_length, .dataTables_pagination, .dataTables_info {
        display: none !important;
    }
    #content {
        margin-left: 0 !important;
        padding: 0 !important;
        width: 100% !important;
    }
    .card {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
    }
    body {
        background: white !important;
    }
}
</style>

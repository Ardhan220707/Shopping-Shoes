<?php
// Memasukkan modul sistem utama
require_once "../../system/module.php";
$db = new DB();

// Pengecekan keamanan: Hanya admin yang boleh mencetak laporan
if (!$db->hasRole('admin')) {
    exit('Akses Ditolak');
}

// Mengambil data pesanan yang sudah selesai (received) untuk dicetak
$reports = $db->getData("SELECT orders.*, users.name as customer_name 
                         FROM orders 
                         JOIN users ON orders.user_id = users.id 
                         WHERE orders.status = 'received'
                         ORDER BY orders.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Cetak Laporan Penjualan - ShoppingShoes</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; padding: 20px; background: white; }
        .report-header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .table thead { background-color: #f8f9fa !important; }
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="report-header">
        <h2 class="fw-bold mb-0">LAPORAN PENJUALAN SHOPPINGSHOES</h2>
        <p class="text-muted small mb-0">Dicetak pada: <?= date('d/m/Y H:i') ?></p>
    </div>

    <table class="table table-bordered align-middle">
        <thead class="table-light">
            <tr class="text-center small fw-bold">
                <th width="50">NO</th>
                <th>ID PESANAN</th>
                <th>TANGGAL SELESAI</th>
                <th>PELANGGAN</th>
                <th>METODE PEMBAYARAN</th>
                <th class="text-end">TOTAL HARGA</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            $total = 0;
            if(!empty($reports)): foreach($reports as $r): 
                $total += $r['total_price'];
            ?>
            <tr class="small">
                <td class="text-center"><?= $no++ ?></td>
                <td class="fw-bold">#ORD-<?= str_pad($r['id'], 5, '0', STR_PAD_LEFT) ?></td>
                <td><?= date('d/m/Y H:i', strtotime($r['created_at'])) ?></td>
                <td><?= $r['customer_name'] ?> (<?= $r['phone'] ?>)</td>
                <td class="text-uppercase">TRANSFER BANK</td>
                <td class="text-end fw-bold">Rp <?= number_format($r['total_price'], 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
            <tr class="table-light">
                <th colspan="5" class="text-end">TOTAL PENDAPATAN</th>
                <th class="text-end text-primary">Rp <?= number_format($total, 0, ',', '.') ?></th>
            </tr>
            <?php else: ?>
            <tr><td colspan="6" class="text-center py-4 text-muted">Tidak ada data pesanan selesai.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="mt-5 d-flex justify-content-end">
        <div class="text-center" style="width: 200px;">
            <p class="small mb-5">Dicetak Oleh,</p>
            <p class="fw-bold mb-0"><?= $_SESSION['user_name'] ?></p>
            <hr class="mt-1">
            <p class="small text-muted">Administrator</p>
        </div>
    </div>

    <div class="no-print mt-4 text-center">
        <hr>
        <button onclick="window.close()" class="btn btn-secondary btn-sm">Tutup Halaman</button>
    </div>
</body>
</html>

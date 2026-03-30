<?php
// Memasukkan modul sistem utama
require_once "../../system/module.php";
$db = new DB();

// Pengecekan keamanan: Pastikan hanya user dengan role 'admin' yang bisa mengakses
if (!$db->hasRole('admin')) {
    exit('Akses Ditolak');
}

// Mengambil data pesanan yang sudah selesai (received) untuk diekspor
$reports = $db->getData("SELECT orders.*, users.name as customer_name 
                         FROM orders 
                         JOIN users ON orders.user_id = users.id 
                         WHERE orders.status = 'received'
                         ORDER BY orders.created_at DESC");

// Menentukan nama file excel yang akan diunduh (disertai tanggal hari ini)
$filename = "Laporan_Penjualan_ShoppingShoes_" . date('Y-m-d') . ".xls";

// Mengatur Header HTTP agar browser mengenali output sebagai file Excel (.xls)
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=$filename");
?>

<table border="1">
    <thead>
        <tr>
            <th colspan="6" style="font-size: 1.5rem; font-weight: bold; text-align: center;">LAPORAN PENJUALAN SHOPPINGSHOES</th>
        </tr>
        <tr>
            <th colspan="6" style="text-align: center;">Tanggal Cetak: <?= date('d/m/Y H:i') ?></th>
        </tr>
        <tr>
            <th>NO</th>
            <th>ID PESANAN</th>
            <th>TANGGAL SELESAI</th>
            <th>PELANGGAN</th>
            <th>METODE PEMBAYARAN</th>
            <th>TOTAL HARGA (RP)</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $no = 1;
        $total = 0;
        if(!empty($reports)): foreach($reports as $r): 
            $total += $r['total_price'];
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td>#ORD-<?= str_pad($r['id'], 5, '0', STR_PAD_LEFT) ?></td>
            <td><?= date('d/m/Y H:i', strtotime($r['created_at'])) ?></td>
            <td><?= $r['customer_name'] ?> (<?= $r['phone'] ?>)</td>
            <td style="text-transform: uppercase;">TRANSFER BANK</td>
            <td style="text-align: right;"><?= $r['total_price'] ?></td>
        </tr>
        <?php endforeach; ?>
        <tr>
            <th colspan="5" style="text-align: right;">TOTAL PENDAPATAN</th>
            <th style="text-align: right;"><?= $total ?></th>
        </tr>
        <?php else: ?>
        <tr><td colspan="6" style="text-align: center;">Tidak ada data.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php
// Memasukkan modul sistem utama
require_once "../../system/module.php";
$db = new DB();

// Pengecekan Keamanan: Hanya admin yang punya hak akses cetak struk dari panel admin
if (!$db->hasRole('admin')) {
    header("Location: ../../auth/login.php");
    exit();
}

// Mengambil ID pesanan dari parameter URL (GET)
$id = $_GET['id'] ?? 0;
// Mengambil detail pesanan dan data pelanggan sekaligus (JOIN)
$order = $db->getValue("SELECT orders.*, users.name as customer_name, users.email as customer_email
                        FROM orders 
                        JOIN users ON orders.user_id = users.id 
                        WHERE orders.id = '$id'");

// Jika pesanan tidak ditemukan dalam database
if (!$order) {
    die("Pesanan tidak ditemukan.");
}

// Mengambil daftar produk yang dibeli dalam pesanan ini
$items = $db->getData("SELECT order_items.*, products.name 
                       FROM order_items 
                       JOIN products ON order_items.product_id = products.id 
                       WHERE order_id = '$id'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Struk Pesanan #<?= str_pad($id, 5, '0', STR_PAD_LEFT) ?></title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; font-size: 12px; color: #333; margin: 0; padding: 20px; }
        .receipt-container { width: 300px; margin: 0 auto; border: 1px solid #eee; padding: 15px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 1px dashed #ccc; padding-bottom: 10px; }
        .header h2 { margin: 0; font-size: 18px; }
        .info { margin-bottom: 15px; font-size: 11px; }
        .info div { margin-bottom: 3px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th { text-align: left; border-bottom: 1px solid #eee; padding: 5px 0; }
        td { padding: 5px 0; vertical-align: top; }
        .total-section { border-top: 1px dashed #ccc; padding-top: 10px; }
        .total-row { display: flex; justify-content: space-between; font-weight: bold; font-size: 14px; }
        .footer { text-align: center; margin-top: 30px; font-size: 10px; color: #888; border-top: 1px solid #eee; padding-top: 10px; }
        @media print {
            body { padding: 0; }
            .receipt-container { border: none; width: 100%; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

<div class="receipt-container">
    <div class="header">
        <h2>👟 ShoppingShoes</h2>
        <div style="font-size: 10px; margin-top: 5px;">Modern Footwear & Premium Care</div>
    </div>

    <div class="info">
        <div><strong>No. Pesanan:</strong> #ORD-<?= str_pad($id, 5, '0', STR_PAD_LEFT) ?></div>
        <div><strong>Tanggal:</strong> <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></div>
        <hr style="border: none; border-top: 1px solid #eee; margin: 10px 0;">
        <div><strong>Pelanggan:</strong> <?= $order['customer_name'] ?></div>
        <div><strong>Telp:</strong> <?= $order['phone'] ?></div>
        <div><strong>Alamat:</strong> <?= $order['shipping_address'] ?></div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th style="text-align: center;">Qty</th>
                <th style="text-align: right;">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($items as $item): ?>
            <tr>
                <td><?= $item['name'] ?></td>
                <td style="text-align: center;"><?= $item['quantity'] ?></td>
                <td style="text-align: right;"><?= number_format($item['price_at_buy'] * $item['quantity'], 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="total-section">
        <div class="total-row">
            <span>TOTAL</span>
            <span>Rp <?= number_format($order['total_price'], 0, ',', '.') ?></span>
        </div>
    </div>

    <div class="footer">
        <div>Terima kasih telah berbelanja di ShoppingShoes boss!</div>
        <div style="margin-top: 5px;">Barang yang sudah dibeli tidak dapat ditukar kecuali ada cacat produksi.</div>
    </div>
</div>

<div class="no-print" style="text-align: center; margin-top: 20px;">
    <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer; background: #000; color: #fff; border: none; border-radius: 5px; font-weight: bold;">CEKAT STRUK SEKARANG</button>
</div>

<script>
    window.onload = function() {
        // Uncomment if you want automatic print dialog
        // window.print();
    }
</script>

</body>
</html>

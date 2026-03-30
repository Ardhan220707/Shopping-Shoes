<?php
// Memasukkan header layout admin
include "../layout/header.php";

// Mengambil ID pesanan dari parameter URL (GET)
$id = $_GET['id'] ?? 0;
// Mengambil data utama pesanan beserta nama pelanggan
$order = $db->getValue("SELECT orders.*, users.name as customer_name 
                        FROM orders 
                        JOIN users ON orders.user_id = users.id 
                        WHERE orders.id = '$id'");

// Jika pesanan tidak ditemukan, kembali ke daftar pesanan
if (!$order) {
    header("Location: index.php");
    exit();
}

// Mengambil daftar item produk yang ada dalam pesanan tersebut
$items = $db->getData("SELECT order_items.*, products.name, products.image 
                       FROM order_items 
                       JOIN products ON order_items.product_id = products.id 
                       WHERE order_id = '$id'");

// Mengambil daftar akun dengan role 'courier' yang statusnya masih aktif untuk pilihan penugasan
$couriers = $db->getData("SELECT * FROM users WHERE role = 'courier' AND status = 'active'");

// Logika ketika tombol 'update_status' (simpan perubahan) ditekan
if (isset($_POST['update_status'])) {
    $courier_id = $_POST['courier_id'] != "" ? $_POST['courier_id'] : "NULL";
    $status = $_POST['status'] ?? $order['status']; // Ambil status dari form jika ada

    // LOGIKA OTOMATIS: 
    // Jika kurir baru ditugaskan (pilih kurir) dan status masih 'waiting', ubah status ke 'processed'
    if ($courier_id != "NULL" && $status == 'waiting') {
        $status = 'processed';
    } 
    // Jika kurir dibatalkan/dikosongkan dan status masih 'processed', kembalikan status ke 'waiting'
    else if ($courier_id == "NULL" && $status == 'processed') {
        $status = 'waiting';
    }
    
    // Cek apakah status berubah menjadi 'cancelled'
    $restore_stock = ($status == 'cancelled' && $order['status'] != 'cancelled');

    $payment_status = $_POST['payment_status'] ?? $order['payment_status'];

    // Menjalankan query update status dan penugasan kurir
    $sql = "UPDATE orders SET status = '$status', courier_id = $courier_id, payment_status = '$payment_status' WHERE id = '$id'";
    if ($db->runQuery($sql)) {
        // JIKA STATUS BERUBAH JADI BATAL: Kembalikan stok
        if ($restore_stock) {
            $db->runQuery("UPDATE products p
                         JOIN order_items oi ON p.id = oi.product_id
                         SET p.stock = p.stock + oi.quantity
                         WHERE oi.order_id = '$id'");
        }

        echo "<script src='https://code.jquery.com/jquery-3.7.1.min.js'></script>";
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script src='../../assets/js/alert.js'></script>";
        echo "<script>
            $(document).ready(function() {
                showSuccess('Berhasil!', 'Status pesanan & kurir telah diperbarui').then(() => {
                    window.location.href = 'index.php';
                });
            });
        </script>";
    }
}
?>

<div class="row">
    <div class="col-lg-8">
        <div class="card p-4 border-0 shadow-sm mb-4">
            <h6 class="fw-bold mb-4 text-dark"><i class="bi bi-box-seam me-2"></i>Detail Pesanan #<?= $id ?></h6>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr class="small text-muted">
                            <th>Produk</th>
                            <th>Harga</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($items as $item): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="../../uploads/<?= $item['image'] ?>" width="50" class="rounded me-3 shadow-sm">
                                    <span class="small fw-bold text-dark"><?= $item['name'] ?></span>
                                </div>
                            </td>
                            <td class="small">Rp <?= number_format($item['price_at_buy'], 0, ',', '.') ?></td>
                            <td class="text-center small"><?= $item['quantity'] ?></td>
                            <td class="text-end small fw-bold">Rp <?= number_format($item['price_at_buy'] * $item['quantity'], 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="3" class="text-end">Total Pembayaran</th>
                            <th class="text-end text-primary h6 fw-bold mb-0">Rp <?= number_format($order['total_price'], 0, ',', '.') ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="mt-4 p-3 bg-light rounded-3 border-start border-primary border-4 shadow-sm">
                <h6 class="fw-bold mb-2 small text-primary">Alamat Pengiriman</h6>
                <div class="small fw-bold text-dark mb-1"><?= $order['customer_name'] ?> (<?= $order['phone'] ?>)</div>
                <div class="small text-muted"><?= nl2br($order['shipping_address']) ?></div>
                <?php if($order['notes']): ?>
                    <hr class="my-2">
                    <div class="small"><span class="fw-bold">Catatan:</span> <?= $order['notes'] ?></div>
                <?php endif; ?>
            </div>

            <div class="mt-3 p-3 bg-light rounded-3 border-start <?= $order['payment_method'] == 'cod' ? 'border-warning' : 'border-info' ?> border-4 shadow-sm">
                <div class="row align-items-center">
                    <div class="col-6">
                        <h6 class="fw-bold mb-1 small text-dark">Metode Pembayaran</h6>
                        <?php if($order['payment_method'] == 'cod'): ?>
                            <span class="badge bg-warning text-dark"><i class="bi bi-cash me-1"></i>Cash On Delivery (COD)</span>
                        <?php else: ?>
                            <span class="badge bg-info"><i class="bi bi-qr-code me-1"></i>QRIS Bank Transfer</span>
                        <?php endif; ?>
                    </div>
                    <div class="col-6 text-end">
                        <h6 class="fw-bold mb-1 small text-dark">Status Bayar</h6>
                        <?php if($order['payment_status'] == 'paid'): ?>
                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Sudah Dibayar</span>
                        <?php else: ?>
                            <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Belum Dibayar</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card p-4 border-0 shadow-sm">
            <h6 class="fw-bold mb-4 text-primary"><i class="bi bi-gear-fill me-2"></i>Update Status & Kurir</h6>
            <form action="" method="post">
                <div class="mb-3 text-start">
                    <label class="form-label small fw-bold">Update Status</label>
                    <select name="status" class="form-select mb-2">
                        <option value="waiting" <?= $order['status'] == 'waiting' ? 'selected' : '' ?>>Menunggu Konfirmasi</option>
                        <option value="processed" <?= $order['status'] == 'processed' ? 'selected' : '' ?>>Sedang Diproses</option>
                        <option value="shipping" <?= $order['status'] == 'shipping' ? 'selected' : '' ?>>Sedang Dikirim</option>
                        <option value="arrived" <?= $order['status'] == 'arrived' ? 'selected' : '' ?>>Telah Tiba</option>
                        <option value="received" <?= $order['status'] == 'received' ? 'selected' : '' ?>>Selesai</option>
                        <option value="cancelled" <?= $order['status'] == 'cancelled' ? 'selected' : '' ?>>Dibatalkan / Tolak</option>
                    </select>
                </div>
                <div class="mb-3 text-start">
                    <label class="form-label small fw-bold">Status Pembayaran</label>
                    <select name="payment_status" class="form-select mb-2">
                        <option value="unpaid" <?= $order['payment_status'] == 'unpaid' ? 'selected' : '' ?>>Belum Dibayar</option>
                        <option value="paid" <?= $order['payment_status'] == 'paid' ? 'selected' : '' ?>>Sudah Dibayar / Lunas</option>
                    </select>
                </div>
                <div class="mb-4 text-start">
                    <label class="form-label small fw-bold">Tugaskan Kurir</label>
                    <select name="courier_id" class="form-select">
                        <option value="">-- Tanpa Kurir --</option>
                        <?php foreach($couriers as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $order['courier_id'] == $c['id'] ? 'selected' : '' ?>><?= $c['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" name="update_status" class="btn btn-primary fw-bold">SIMPAN PERUBAHAN</button>
                    <a href="print_receipt.php?id=<?= $id ?>" target="_blank" class="btn btn-warning fw-bold text-dark">
                        <i class="bi bi-printer me-1"></i> CETAK STRUK
                    </a>
                    <a href="index.php" class="btn btn-light btn-sm mt-1">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "../layout/footer.php"; ?>

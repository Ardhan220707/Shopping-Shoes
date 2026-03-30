<?php
// Memasukkan header layout admin
include "../layout/header.php";

// Mengambil semua data pesanan dari database, digabung (JOIN) dengan tabel users untuk mendapatkan nama pembeli
// Diurutkan berdasarkan tanggal buat terbaru (Paling atas adalah pesanan terbaru)
$orders = $db->getData("SELECT orders.*, users.name as customer_name 
                        FROM orders 
                        JOIN users ON orders.user_id = users.id 
                        ORDER BY orders.created_at DESC");
$no = 1; // Variabel bantuan untuk nomor urut di tabel
?>

<div class="card p-4 border-0 shadow-sm">
    <h5 class="fw-bold mb-4"><i class="bi bi-cart-check me-2"></i>Daftar Pesanan Masuk</h5>
    
    <!-- Alerts handled by SweetAlert -->

    <div class="table-responsive">
        <table id="orderTable" class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th class="small">NO</th>
                    <th class="small">Pesanan</th>
                    <th class="small">Pelanggan</th>
                    <th class="small">Total</th>
                    <th class="small">Status</th>
                    <th class="small">Kurir</th>
                    <th class="small text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($orders)): foreach($orders as $o): ?>
                <tr>
                    <td class="small"><?= $no++ ?></td>
                    <td>
                        <div class="fw-bold small text-dark">#ORD-<?= str_pad($o['id'], 5, '0', STR_PAD_LEFT) ?></div>
                        <small class="text-muted" style="font-size: 0.7rem;"><?= date('d/m/y H:i', strtotime($o['created_at'])) ?></small>
                    </td>
                    <td>
                        <div class="small fw-bold text-dark"><?= $o['customer_name'] ?></div>
                        <div class="text-muted small" style="font-size: 0.65rem;"><?= $o['phone'] ?></div>
                    </td>
                    <td class="small fw-bold text-primary">Rp <?= number_format($o['total_price'], 0, ',', '.') ?></td>
                    <td>
                        <span class="fw-bold small text-dark bg-<?= $o['status'] ?>" style="font-size: 0.6rem;">
                            <?= strtoupper($o['status']) ?>
                        </span>
                    </td>
                    <td class="small text-muted">
                        <?php 
                        // Jika pesanan sudah ditugaskan ke kurir
                        if ($o['courier_id']) {
                            // Ambil nama kurir berdasarkan courier_id dari tabel users
                            $curr_courier = $db->getValue("SELECT name FROM users WHERE id = '".$o['courier_id']."'");
                            echo $curr_courier['name'];
                        } else {
                            // Jika belum ada kurir yang menangani
                            echo "<span class='italic opacity-50 small'>Belum tugaskan</span>";
                        }
                        ?>
                    </td>
                    <td class="text-center">
                        <a href="manage.php?id=<?= $o['id'] ?>" class="btn btn-sm btn-primary px-3 fw-bold small">Kelola</a>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="7" class="text-center py-5 text-muted small">Belum ada pesanan masuk.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "../layout/footer.php"; ?>

<script>
$(document).ready(function() {
    $('#orderTable').DataTable({
        "order": [[ 0, "desc" ]] // Sort by newest order
    });
});
</script>

<?php
// Memasukkan header layout khusus kurir
include "layout/header.php";

// Mendapatkan ID kurir dari session login
$courier_id = $_SESSION['user_id'];

// 1. Hitung total uang COD yang sudah 'paid' dari database orders, namun belum disetor ke admin
// Yaitu orders dengan cod payment_method, status='received' atau 'arrived', payment_status='paid' 
// yang belum tercatat (diverigikasi/pending) di penyetoran sebelumnya.
// Agar mudah, kita asumsikan semua orders dg payment_method='cod' dan payment_status='paid' 
// menjumlah total uang yang HARUS disetor.
// Lalu kita hitung total yang SUDAH disetor (dari cod_deposits).

// Total COD yang berhasil ditagih (paid)
$total_collected = $db->getValue("SELECT SUM(total_price) as total 
                                  FROM orders 
                                  WHERE courier_id = '$courier_id' 
                                  AND payment_method = 'cod' 
                                  AND payment_status = 'paid'");

// Total yang sudah disetor ke admin (baik status pending/verified)
$total_deposited = $db->getValue("SELECT SUM(amount) as total 
                                  FROM cod_deposits 
                                  WHERE courier_id = '$courier_id'");

// Sisa uang di tangan kurir yang perlu disetor
$total_collected_amount = $total_collected['total'] ?? 0;
$total_deposited_amount = $total_deposited['total'] ?? 0;
$current_balance = $total_collected_amount - $total_deposited_amount;

// Jika kurir menekan tombol setor
if (isset($_POST['setor_uang'])) {
    if ($current_balance > 0) {
        // Masukkan recod setor ke cod_deposits
        $db->runQuery("INSERT INTO cod_deposits (courier_id, amount, status) VALUES ('$courier_id', '$current_balance', 'pending')");
        
        echo "<script src='https://code.jquery.com/jquery-3.7.1.min.js'></script>";
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script src='../assets/js/alert.js'></script>";
        echo "<script>
            $(document).ready(function() {
                showSuccess('Berhasil!', 'Permintaan setor uang COD berhasil dikirim ke Admin. Menunggu verifikasi.').then(() => {
                    window.location.href = 'cod_deposit.php';
                });
            });
        </script>";
        exit();
    }
}

// Mengambil riwayat setor uang ke admin
$deposits = $db->getData("SELECT * FROM cod_deposits WHERE courier_id = '$courier_id' ORDER BY created_at DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0"><i class="bi bi-wallet2 me-2 text-primary"></i>Setor Tunai COD</h5>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm glass-panel bg-primary text-white p-4 rounded-4" style="background: linear-gradient(135deg, var(--primary) 0%, #4f46e5 100%);">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small fw-medium opacity-75">Uang COD di Tangan Anda</span>
                <i class="bi bi-cash-stack fs-4 opacity-75"></i>
            </div>
            <h2 class="fw-black mb-4">Rp <?= number_format($current_balance, 0, ',', '.') ?></h2>
            
            <form action="" method="post">
                <button type="submit" name="setor_uang" class="btn btn-light text-primary fw-bold w-100 rounded-pill py-2 shadow-sm" <?= $current_balance <= 0 ? 'disabled' : '' ?>>
                    <i class="bi bi-arrow-up-circle me-1"></i> SETOR KE ADMIN SEKARANG
                </button>
            </form>
            <p class="text-center small opacity-75 mt-2 mb-0">Setorkan uang ke Admin sebelum jam kerja berakhir.</p>
        </div>
    </div>
</div>

<h6 class="fw-bold text-dark mb-3">Riwayat Penyetoran</h6>

<?php if(!empty($deposits)): ?>
    <div class="row g-3">
        <?php foreach($deposits as $d): ?>
        <div class="col-12">
            <div class="card border-0 py-3 px-4 d-flex flex-row justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold text-dark mb-1">Rp <?= number_format($d['amount'], 0, ',', '.') ?></h6>
                    <div class="text-muted small"><i class="bi bi-calendar3 me-1"></i><?= date('d M Y, H:i', strtotime($d['created_at'])) ?></div>
                </div>
                <div>
                    <?php if($d['status'] == 'verified'): ?>
                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-2">
                            <i class="bi bi-check-circle-fill me-1"></i> TERVERIFIKASI
                        </span>
                    <?php else: ?>
                        <span class="badge bg-warning bg-opacity-10 text-warning-emphasis border border-warning border-opacity-25 rounded-pill px-3 py-2">
                            <i class="bi bi-hourglass-split me-1"></i> MENUNGGU
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="card p-5 text-center border-0 border-light rounded-4">
        <div class="py-4">
            <i class="bi bi-receipt fs-1 text-muted opacity-50"></i>
            <h6 class="text-muted mt-3">Belum ada riwayat penyetoran.</h6>
        </div>
    </div>
<?php endif; ?>

<?php include "layout/footer.php"; ?>

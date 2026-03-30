<?php
// Memasukkan header layout admin
include "../layout/header.php";

// Logika ketika admin menekan tombol "Verifikasi Penerimaan" (Approve)
if (isset($_POST['verify_deposit'])) {
    $deposit_id = $_POST['deposit_id'];
    
    // Update status setoran menjadi 'verified'
    $db->runQuery("UPDATE cod_deposits SET status = 'verified' WHERE id = '$deposit_id'");

    echo "<script src='https://code.jquery.com/jquery-3.7.1.min.js'></script>";
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
    echo "<script src='../../assets/js/alert.js'></script>";
    echo "<script>
        $(document).ready(function() {
            showSuccess('Berhasil!', 'Setoran uang COD telah berhasil diverifikasi.').then(() => {
                window.location.href = 'setoran_cod.php'; 
            });
        });
    </script>";
}

// Mengambil data setoran dari database (Menggabungkan nama kurir dari tabel users)
// Urutkan dari yang pending di atas, lalu berdasarkan waktu pembuatan
$deposits = $db->getData("SELECT cd.*, u.name as courier_name 
                          FROM cod_deposits cd
                          JOIN users u ON cd.courier_id = u.id
                          ORDER BY FIELD(cd.status, 'pending', 'verified'), cd.created_at DESC");
$no = 1;
?>

<div class="card p-4 border-0 shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0"><i class="bi bi-wallet2 me-2"></i>Verifikasi Setoran COD Kurir</h5>
    </div>
    
    <div class="alert bg-primary bg-opacity-10 border-0 text-primary small d-flex align-items-center rounded-3">
        <i class="bi bi-info-circle-fill me-2 fs-5"></i>
        <span>Halaman ini berisi daftar penyetoran uang tunai (COD) yang dilakukan oleh kurir. Verifikasi hanya jika Anda sudah menerima uang fisiknya.</span>
    </div>

    <div class="table-responsive mt-3">
        <table id="depositTable" class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th class="small">NO</th>
                    <th class="small">Waktu Setor</th>
                    <th class="small">Nama Kurir</th>
                    <th class="small text-end">Jumlah Uang</th>
                    <th class="small text-center">Status</th>
                    <th class="small text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($deposits)): foreach($deposits as $d): ?>
                <tr>
                    <td class="small text-center"><?= $no++ ?></td>
                    <td>
                        <div class="small fw-bold text-dark"><?= date('d M Y', strtotime($d['created_at'])) ?></div>
                        <div class="small text-muted" style="font-size: 0.7rem;"><i class="bi bi-clock me-1"></i><?= date('H:i', strtotime($d['created_at'])) ?> WIB</div>
                    </td>
                    <td>
                        <div class="small fw-bold text-dark"><i class="bi bi-person bg-light rounded-circle p-1 me-1"></i><?= $d['courier_name'] ?></div>
                    </td>
                    <td class="text-end">
                        <span class="fw-bold text-primary">Rp <?= number_format($d['amount'], 0, ',', '.') ?></span>
                    </td>
                    <td class="text-center">
                        <?php if($d['status'] == 'verified'): ?>
                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-2">
                                <i class="bi bi-check-circle me-1"></i>Verified
                            </span>
                        <?php else: ?>
                            <span class="badge bg-warning bg-opacity-10 text-warning-emphasis border border-warning border-opacity-25 rounded-pill px-2">
                                <i class="bi bi-hourglass-split me-1"></i>Pending
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <?php if($d['status'] == 'pending'): ?>
                            <form action="" method="post" class="d-inline">
                                <input type="hidden" name="deposit_id" value="<?= $d['id'] ?>">
                                <button type="button" class="btn btn-sm btn-success px-3 fw-bold border-0 shadow-sm verify-btn" style="font-size: 0.75rem;">
                                    TERIMA UANG
                                </button>
                            </form>
                        <?php else: ?>
                            <span class="btn btn-sm btn-light text-muted px-3 fw-bold disabled border-0" style="font-size: 0.75rem;">
                                SELESAI
                            </span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="6" class="text-center py-5 text-muted small">Belum ada data setoran dari kurir.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "../layout/footer.php"; ?>

<script>
$(document).ready(function() {
    $('#depositTable').DataTable({
        "order": [], // Disable auto sort supaya urutan dari query tetap terjaga (pending di atas)
        "columnDefs": [
            { "orderable": false, "targets": 5 } // Kolom aksi tidak bisa disortir
        ]
    });

    // Konfirmasi sebelum verifikasi
    $('.verify-btn').click(function() {
        const form = $(this).closest('form');
        Swal.fire({
            title: 'Terima Uang COD?',
            text: "Pastikan Anda sudah menerima jumlah uang tunai yang sesuai dari kurir.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#198754',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Uang Diterima!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Tambahkan field penanda submit karena tombol type="button" tidak mengirim "name" nya
                $('<input>').attr({
                    type: 'hidden',
                    name: 'verify_deposit',
                    value: '1'
                }).appendTo(form);
                form.submit();
            }
        });
    });
});
</script>

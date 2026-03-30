<?php
// Output buffering untuk mencegah error header (redirect) jika ada output sebelumnya
ob_start();
// Memasukkan inti sistem (koneksi database dan helper)
require_once "../system/module.php";
$db = new DB();

// SECURITY CHECK: Pastikan hanya user dengan Role 'courier' yang bisa melihat halaman ini
if (!$db->hasRole('courier')) {
    // Jika bukan kurir (atau belum login), tendang ke halaman login
    header("Location: ../auth/login.php");
    exit();
}

// Mendapatkan nama file saat ini untuk menentukan menu navigasi yang aktif (active state)
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Courier Panel - ShoppingShoes</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom Style -->
    <link rel="stylesheet" href="../assets/css/courier/style.css">
</head>
<body>

<nav id="sidebar">
    <div class="p-4">
        <h4 class="fw-bold mb-0">👟 CourierPanel</h4>
    </div>
    <div class="nav flex-column mt-4">
        <a href="index.php" class="nav-link <?= $current_page == 'index.php' ? 'active' : '' ?>">
            <i class="bi bi-truck"></i> Pengiriman
        </a>
        <a href="history.php" class="nav-link <?= $current_page == 'history.php' ? 'active' : '' ?>">
            <i class="bi bi-clock-history"></i> Riwayat
        </a>
        <a href="cod_deposit.php" class="nav-link <?= $current_page == 'cod_deposit.php' ? 'active' : '' ?>">
            <i class="bi bi-wallet2"></i> Setor Tunai
        </a>
        <div class="mt-auto px-4 py-4">
            <a href="javascript:void(0)" onclick="confirmLogout('../auth/logout.php')" class="btn btn-outline-light w-100 btn-sm">
                <i class="bi bi-box-arrow-left"></i> Logout
            </a>
        </div>
    </div>
</nav>

<div id="content">
    <div class="top-nav">
        <div class="d-flex align-items-center">
            <h6 class="fw-bold text-dark mb-0 me-2">Kurir: <?= $_SESSION['user_name'] ?></h6>
        </div>
        <div class="text-muted" style="font-size: 0.7rem;">ID: #C-<?= str_pad($_SESSION['user_id'], 3, '0', STR_PAD_LEFT) ?></div>
    </div>

    <!-- Bottom Navigation Bar for Mobile -->
    <div class="bottom-nav">
        <a href="index.php" class="bottom-nav-item <?= $current_page == 'index.php' ? 'active' : '' ?>">
            <i class="bi bi-truck"></i>
            <span>Tugas</span>
        </a>
        <a href="history.php" class="bottom-nav-item <?= $current_page == 'history.php' ? 'active' : '' ?>">
            <i class="bi bi-clock-history"></i>
            <span>Riwayat</span>
        </a>
        <a href="cod_deposit.php" class="bottom-nav-item <?= $current_page == 'cod_deposit.php' ? 'active' : '' ?>">
            <i class="bi bi-wallet2"></i>
            <span>Setor</span>
        </a>
        <a href="javascript:void(0)" onclick="confirmLogout('../auth/logout.php')" class="bottom-nav-item text-danger">
            <i class="bi bi-box-arrow-left"></i>
            <span>Logout</span>
        </a>
    </div>

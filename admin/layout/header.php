<?php
ob_start();
// Menggunakan path absolut untuk memuat modul sistem utama agar tidak error saat dipanggil dari subfolder
require_once __DIR__ . "/../../system/module.php";
$db = new DB();

// Pengecekan Keamanan: Memastikan hanya pengguna dengan role 'admin' yang bisa masuk
if (!$db->hasRole('admin')) {
    // Jika bukan admin, alihkan ke halaman login
    header("Location: " . dirname($_SERVER['PHP_SELF']) . "/../../auth/login.php");
    exit();
}

// Pembantu Path (Path Helper): Menghitung kedalaman folder saat ini dari folder 'admin'
// Ini berguna untuk mengatur path link secara otomatis agar tidak rusak saat pindah folder
$current_url = $_SERVER['PHP_SELF']; 
// Contoh: /ShoppingShoes/admin/produk/index.php

// Cek apakah posisi file saat ini ada langsung di bawah folder 'admin' (Dashboard)
$is_dashboard = (basename(dirname($current_url)) == 'admin');
// Jika di dashboard, prefix kosong. Jika di subfolder (produk, brand, dll), prefix naik satu level (../)
$prefix = $is_dashboard ? "" : "../";
// Prefix untuk aset (CSS/JS) menyesuaikan kedalaman folder
$asset_prefix = $is_dashboard ? "../" : "../../";

$current_page = basename($current_url);
$current_folder = basename(dirname($current_url));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Admin Panel - ShoppingShoes</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- DataTables Bootstrap 5 CSS -->
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom Style -->
    <link rel="stylesheet" href="<?= $asset_prefix ?>assets/css/admin/style.css">
</head>
<body>

<!-- Sidebar -->
<nav id="sidebar">
    <div class="sidebar-header">
        <h4 class="fw-bold mb-0">👟 AdminShoes</h4>
    </div>
    <div class="nav flex-column mt-4">
        <a href="<?= $prefix ?>index.php" class="nav-link <?= ($current_folder == 'admin' && $current_page == 'index.php') ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <div class="px-4 py-2 small text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Katalog Produk</div>
        <a href="<?= $prefix ?>produk/index.php" class="nav-link <?= $current_folder == 'produk' ? 'active' : '' ?>">
            <i class="bi bi-box-seam"></i> Produk
        </a>
        <a href="<?= $prefix ?>kategori/index.php" class="nav-link <?= $current_folder == 'kategori' ? 'active' : '' ?>">
            <i class="bi bi-tags"></i> Kategori
        </a>
        <a href="<?= $prefix ?>brand/index.php" class="nav-link <?= $current_folder == 'brand' ? 'active' : '' ?>">
            <i class="bi bi-award"></i> Brand
        </a>
        <div class="px-4 py-2 mt-2 small text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Transaksi</div>
        <a href="<?= $prefix ?>pesanan/index.php" class="nav-link <?= $current_folder == 'pesanan' && $current_page == 'index.php' ? 'active' : '' ?>">
            <i class="bi bi-cart-check"></i> Pesanan
        </a>
        <a href="<?= $prefix ?>pesanan/setoran_cod.php" class="nav-link <?= $current_folder == 'pesanan' && $current_page == 'setoran_cod.php' ? 'active' : '' ?>">
            <i class="bi bi-wallet2"></i> Setoran COD
        </a>
        <a href="<?= $prefix ?>laporan/index.php" class="nav-link <?= $current_folder == 'laporan' ? 'active' : '' ?>">
            <i class="bi bi-file-earmark-text"></i> Laporan
        </a>
        <div class="px-4 py-2 mt-2 small text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Sistem</div>
        <a href="<?= $prefix ?>user/index.php" class="nav-link <?= $current_folder == 'user' ? 'active' : '' ?>">
            <i class="bi bi-people"></i> Pengguna
        </a>
        <div class="mt-auto px-4 py-4">
            <a href="javascript:void(0)" onclick="confirmLogout('<?= $asset_prefix ?>auth/logout.php')" class="btn btn-outline-light w-100 btn-sm">
                <i class="bi bi-box-arrow-left"></i> Logout
            </a>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div id="content">
    <div class="top-nav">
        <div class="d-flex align-items-center">
            <h5 class="fw-bold text-dark mb-0 me-3">Admin Panel</h5>
            <span class="badge bg-primary rounded-pill small">Active: <?= $_SESSION['user_name'] ?></span>
        </div>
        <div class="text-muted small">v3.5</div>
    </div>

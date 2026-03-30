<?php
// Memasukkan file module sistem untuk mengakses fungsi database dan session
require_once "../system/module.php";
$db = new DB();

// Jika sudah login, dilarang mendaftar lagi, langsung alihkan sesuai role
if ($db->isLoggedIn()) {
    $db->redirectByRole($_SESSION['user_role']);
}

$error = "";
// Logika saat tombol REGISTER ditekan
if (isset($_POST['register'])) {
    // Ambil data dari form dan bersihkan untuk keamanan (SQL Injection)
    $name = $db->escape($_POST['name']);
    $email = $db->escape($_POST['email']);
    // Mengenkripsi password menggunakan algoritma BCRYPT agar aman jika database bocor
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone = $db->escape($_POST['phone']);
    $address = $db->escape($_POST['address']);

    // Validasi: Cek apakah email sudah terdaftar sebelumnya di database
    $check = $db->getValue("SELECT * FROM users WHERE email = '$email'");
    if ($check) {
        // Jika email sudah ada, tampilkan pesan gagal
        echo "<script src='https://code.jquery.com/jquery-3.7.1.min.js'></script>";
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script src='../assets/js/alert.js'></script>";
        echo "<script>
            $(document).ready(function() {
                showError('Registrasi Gagal', 'Email sudah terdaftar!');
            });
        </script>";
    } else {
        // Jika email unik, masukkan data user baru ke tabel 'users'
        // Role default adalah 'user' dan status otomatis 'active'
        $sql = "INSERT INTO users (name, email, password, role, status, phone, address) VALUES ('$name', '$email', '$password', 'user', 'active', '$phone', '$address')";
        
        if ($db->runQuery($sql)) {
            // Jika berhasil disimpan, tampilkan pesan sukses dan arahkan ke halaman login
            echo "<script src='https://code.jquery.com/jquery-3.7.1.min.js'></script>";
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
            echo "<script src='../assets/js/alert.js'></script>";
            echo "<script>
                $(document).ready(function() {
                    showSuccess('Registrasi Berhasil!', 'Akun Anda telah dibuat. Silakan login.').then(() => {
                        window.location.href = 'login.php';
                    });
                });
            </script>";
            exit();
        } else {
            // Pesan jika terjadi gangguan pada server/database
            echo "<script src='https://code.jquery.com/jquery-3.7.1.min.js'></script>";
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
            echo "<script src='../assets/js/alert.js'></script>";
            echo "<script>
                $(document).ready(function() {
                    showError('Registrasi Gagal', 'Sistem sedang sibuk, silakan coba lagi nanti.');
                });
            </script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Join Us - ShoppingShoes</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Main Style -->
    <link rel="stylesheet" href="../assets/css/shop/style.css">
</head>
<body class="auth-body">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card auth-card border-0 p-4 p-sm-5">
                <div class="text-center mb-5">
                    <div class="mb-3 d-inline-block p-3 bg-primary bg-opacity-10 rounded-circle">
                        <span class="fs-1">👟</span>
                    </div>
                    <h2 class="fw-bold text-dark mb-1">Create Account</h2>
                    <p class="text-muted small">Join us to start your shopping journey</p>
                </div>

                <form action="" method="post">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">Full Name</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white bg-opacity-50 border-end-0 text-muted"><i class="bi bi-person"></i></span>
                                <input type="text" name="name" class="form-control border-start-0 ps-0" required placeholder="John Doe">
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white bg-opacity-50 border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" class="form-control border-start-0 ps-0" required placeholder="john@example.com">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white bg-opacity-50 border-end-0 text-muted"><i class="bi bi-lock"></i></span>
                                <input type="password" name="password" class="form-control border-start-0 ps-0" required placeholder="••••••••">
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">Phone Number</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white bg-opacity-50 border-end-0 text-muted"><i class="bi bi-phone"></i></span>
                                <input type="text" name="phone" class="form-control border-start-0 ps-0" required placeholder="0812xxxxxx">
                            </div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">Shipping Address</label>
                        <textarea name="address" class="form-control" rows="2" required placeholder="Full street address, city..."></textarea>
                    </div>
                    <button type="submit" name="register" class="btn btn-primary w-100 py-3 mb-4">CREATE ACCOUNT</button>
                    <div class="text-center">
                        <p class="text-muted small mb-0">Already have an account? <a href="login.php" class="text-primary fw-bold text-decoration-none">Sign In</a></p>
                    </div>
                </form>
            </div>
            <div class="text-center mt-4">
                <a href="../index.php" class="text-muted small text-decoration-none"><i class="bi bi-arrow-left me-1"></i> Back to Store</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>

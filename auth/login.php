<?php
// Memasukkan file module sistem untuk mengakses fungsi database dan session
require_once "../system/module.php";
$db = new DB();

// Jika pengguna sudah login, langsung alihkan ke halaman yang sesuai (Dashboard/Home)
if ($db->isLoggedIn()) {
    $db->redirectByRole($_SESSION['user_role']);
}

$error = "";
// Logika saat tombol LOGIN ditekan
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Memanggil fungsi checkLogin dari class DB untuk memvalidasi akun
    $user = $db->checkLogin($email, $password);
    
    if ($user) {
        $role = $user['role'];
        // Default redirect ke halaman utama user
        $redirect = "../index.php";
        
        // Atur tujuan halaman berdasarkan peran (Role) pengguna
        if ($role == 'admin') $redirect = "../admin/index.php";
        else if ($role == 'courier') $redirect = "../courier/index.php";
        
        // Memuat library notifikasi SweetAlert2 jika login sukses
        echo "<script src='https://code.jquery.com/jquery-3.7.1.min.js'></script>";
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script src='../assets/js/alert.js'></script>";
        echo "<script>
            $(document).ready(function() {
                showSuccess('Login Berhasil!', 'Selamat datang kembali, " . $user['name'] . "').then(() => {
                    window.location.href = '$redirect';
                });
            });
        </script>";
        exit();
    } else {
        // Tampilkan pesan error jika Email atau Password salah
        echo "<script src='https://code.jquery.com/jquery-3.7.1.min.js'></script>";
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script src='../assets/js/alert.js'></script>";
        echo "<script>
            $(document).ready(function() {
                showError('Login Gagal', 'Email atau Password salah!');
            });
        </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Login - ShoppingShoes</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Main Style -->
    <link rel="stylesheet" href="../assets/css/shop/style.css">
</head>
<body class="auth-body">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card auth-card border-0 p-4 p-sm-5">
                <div class="text-center mb-5">
                    <div class="mb-3 d-inline-block p-3 bg-primary bg-opacity-10 rounded-circle">
                        <span class="fs-1">👟</span>
                    </div>
                    <h2 class="fw-bold text-dark mb-1">Welcome Back</h2>
                    <p class="text-muted small">Please enter your details to sign in</p>
                </div>

                <form action="" method="post">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white bg-opacity-50 border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" class="form-control border-start-0 ps-0" required placeholder="name@example.com">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white bg-opacity-50 border-end-0 text-muted"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" class="form-control border-start-0 ps-0" required placeholder="••••••••">
                        </div>
                    </div>
                    <button type="submit" name="login" class="btn btn-primary w-100 py-3 mb-4">SIGN IN</button>
                    <div class="text-center">
                        <p class="text-muted small mb-0">Don't have an account? <a href="register.php" class="text-primary fw-bold text-decoration-none">Create one</a></p>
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

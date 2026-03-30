<?php
// Memulai session agar bisa menghapus data yang tersimpan
session_start();
// Menghapus seluruh data session (ID User, Nama, Role, dll) dari server
session_destroy();
// Mengalihkan pengguna kembali ke halaman login setelah berhasil keluar
header("Location: login.php");
exit();
?>

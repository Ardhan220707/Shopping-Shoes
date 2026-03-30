<?php
// Inisialisasi modul sistem
require_once "../system/module.php";
$db = new DB();

// Logika ketika form 'Add to Cart' dikirimkan via POST
if (isset($_POST['add_to_cart'])) {
    $id = $_POST['product_id'];
    $qty = (int)$_POST['qty'];

    // Jika session keranjang belum ada, buat array kosong
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Jika produk sudah ada di keranjang, tambahkan jumlahnya. Jika belum, set jumlah baru.
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] += $qty;
    } else {
        $_SESSION['cart'][$id] = $qty;
    }
    // Redirect kembali ke halaman keranjang
    header("Location: cart.php");
    exit();
}

// Logika untuk aksi update keranjang (remove, plus, minus) via GET
if (isset($_GET['action'])) {
    $id = $_GET['id'];
    
    // Menghapus produk dari keranjang
    if ($_GET['action'] == 'remove') {
        unset($_SESSION['cart'][$id]);
    } 
    // Menambah jumlah produk (plus)
    else if ($_GET['action'] == 'plus') {
        // Cek stok di database sebelum menambah jumlah
        $p = $db->getValue("SELECT stock FROM products WHERE id = '$id'");
        // Pastikan jumlah di keranjang tidak melebihi stok yang ada
        if ($_SESSION['cart'][$id] < $p['stock']) {
            $_SESSION['cart'][$id]++;
        }
    } 
    // Mengurangi jumlah produk (minus)
    else if ($_GET['action'] == 'minus') {
        // Jika jumlah lebih dari 1, kurangi. Jika cuma 1, hapus dari keranjang.
        if ($_SESSION['cart'][$id] > 1) {
            $_SESSION['cart'][$id]--;
        } else {
            unset($_SESSION['cart'][$id]);
        }
    }
    // Redirect kembali ke halaman keranjang setelah proses selesai
    header("Location: cart.php");
    exit();
}
?>

<?php
require_once "../system/module.php";
$db = new DB();

// Cek autentikasi user
if (!$db->isLoggedIn()) {
    header("Location: ../auth/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['order_id'])) {
    $user_id = $_SESSION['user_id'];
    $order_id = $db->escape($_POST['order_id']);

    // Pastikan pesanan milik user dan statusnya masih 'waiting'
    $order = $db->getValue("SELECT * FROM orders WHERE id = '$order_id' AND user_id = '$user_id'");

    if ($order) {
        if ($order['status'] == 'waiting') {
            // Update status ke 'cancelled'
            $update = $db->runQuery("UPDATE orders SET status = 'cancelled' WHERE id = '$order_id'");
            
            if ($update) {
                // KEMBALIKAN STOK (Pengganti Trigger Database)
                $db->runQuery("UPDATE products p
                             JOIN order_items oi ON p.id = oi.product_id
                             SET p.stock = p.stock + oi.quantity
                             WHERE oi.order_id = '$order_id'");

                header("Location: orders.php?msg=cancelled");
            } else {
                header("Location: orders.php?msg=error");
            }
        } else {
            // Status bukan waiting, tidak bisa dibatalkan
            header("Location: orders.php?msg=invalid_status");
        }
    } else {
        // Pesanan tidak ditemukan atau bukan milik user
        header("Location: orders.php?msg=not_found");
    }
} else {
    header("Location: orders.php");
}
exit();
?>

<?php
require_once "system/module.php";
$db = new DB();

// Multi-query for trigger needs handling because of DELIMITER
// But in PHP mysqli, we can just run the CREATE TRIGGER statement if we don't use DELIMITER keyword
$sql = "
CREATE TRIGGER IF NOT EXISTS restore_stock_after_cancel
AFTER UPDATE ON orders
FOR EACH ROW
BEGIN
    IF NEW.status = 'cancelled' AND OLD.status != 'cancelled' THEN
        UPDATE products p
        JOIN order_items oi ON p.id = oi.product_id
        SET p.stock = p.stock + oi.quantity
        WHERE oi.order_id = NEW.id;
    END IF;
END;
";

if ($db->runQuery($sql)) {
    echo "Trigger created successfully!";
} else {
    echo "Error creating trigger: " . mysqli_error($db->connDB());
}
?>

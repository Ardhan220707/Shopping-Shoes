-- =====================================================
-- MIGRATION: Fitur Pembayaran QRIS & COD
-- =====================================================
USE ShoppingShoes;

-- =====================================================
-- 1. Modifikasi Tabel Orders
-- Tambah kolom payment_method dan payment_status
-- =====================================================

-- Tambah payment_method (qris / cod) jika belum ada
SET @dbname = DATABASE();
SET @tablename = 'orders';
SET @columnname = 'payment_method';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE (table_name = @tablename) AND (table_schema = @dbname) AND (column_name = @columnname)
  ) > 0,
  "SELECT 1",
  CONCAT("ALTER TABLE ", @tablename, " ADD ", @columnname, " ENUM('qris', 'cod') DEFAULT 'qris' AFTER status;")
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Tambah payment_status (unpaid / paid) jika belum ada
SET @columnname2 = 'payment_status';
SET @preparedStatement2 = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE (table_name = @tablename) AND (table_schema = @dbname) AND (column_name = @columnname2)
  ) > 0,
  "SELECT 1",
  CONCAT("ALTER TABLE ", @tablename, " ADD ", @columnname2, " ENUM('unpaid', 'paid') DEFAULT 'unpaid' AFTER payment_method;")
));
PREPARE alterIfNotExists2 FROM @preparedStatement2;
EXECUTE alterIfNotExists2;
DEALLOCATE PREPARE alterIfNotExists2;

-- Set data pesanan lama anggap saja sudah dibayar via qris (agar sistem tidak error)
UPDATE orders SET payment_method = 'qris', payment_status = 'paid' WHERE payment_method IS NULL OR payment_status IS NULL;


-- =====================================================
-- 2. Buat Tabel cod_deposits
-- Untuk menyimpan riwayat setoran uang kurir ke admin
-- =====================================================
CREATE TABLE IF NOT EXISTS cod_deposits (
    id INT PRIMARY KEY AUTO_INCREMENT,
    courier_id INT NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    status ENUM('pending', 'verified') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (courier_id) REFERENCES users(id) ON DELETE CASCADE
);

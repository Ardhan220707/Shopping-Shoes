-- =====================================================
-- MIGRATION: Tambah Jenis Produk (Types) & Update Data
-- =====================================================
USE ShoppingShoes;

-- 1. Buat Tabel Types (Jenis Produk)
CREATE TABLE IF NOT EXISTS types (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL UNIQUE
);

-- 2. Insert Data Jenis Default
INSERT IGNORE INTO types (id, name) VALUES 
(1, 'Sepatu'),
(2, 'Baju'),
(3, 'Celana');

-- 3. Tambahkan kolom type_id di tabel products
-- Menambahkan kolom tapi mengecek dulu supaya tidak error kalau dijalankan berulang
SET @dbname = DATABASE();
SET @tablename = 'products';
SET @columnname = 'type_id';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_name = @tablename)
      AND (table_schema = @dbname)
      AND (column_name = @columnname)
  ) > 0,
  "SELECT 1",
  CONCAT("ALTER TABLE ", @tablename, " ADD ", @columnname, " INT DEFAULT 1 AFTER category_id;")
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- 4. Tambah Foreign Key untuk type_id
-- Kita lakukan cara yang sama agar aman kalau dilaran 2x
SET @constraintname = 'fk_product_type';
SET @preparedStatementFK = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
    WHERE
      (table_name = @tablename)
      AND (table_schema = @dbname)
      AND (constraint_name = @constraintname)
  ) > 0,
  "SELECT 1",
  CONCAT("ALTER TABLE ", @tablename, " ADD CONSTRAINT ", @constraintname, " FOREIGN KEY (type_id) REFERENCES types(id) ON DELETE SET NULL;")
));
PREPARE alterFKIfNotExists FROM @preparedStatementFK;
EXECUTE alterFKIfNotExists;
DEALLOCATE PREPARE alterFKIfNotExists;


-- 5. Set semua produk lama (termasuk yang belum diset) menjadi tipe 1 (Sepatu)
UPDATE products SET type_id = 1 WHERE type_id IS NULL;

-- =====================================================
-- 6. Insert Kategori Tambahan & Produk Baju/Celana (Opsional)
-- =====================================================
INSERT IGNORE INTO categories (id, name) VALUES 
(6, 'Baju Olahraga'),
(7, 'Training Pants');

-- Sample Produk Baju (Type=2)
INSERT INTO products (category_id, type_id, brand_id, name, description, price, stock, image) VALUES
(6, 2, 1, 'Nike Dri-FIT Training Tee', 'Kaos training ringan dengan teknologi Dri-FIT.', 450000.00, 30, 'nike_drifit_tee.jpg'),
(6, 2, 2, 'Adidas Tiro 23 Jersey', 'Jersey sepakbola material aeroready.', 550000.00, 20, 'adidas_tiro_jersey.jpg');

-- Sample Produk Celana (Type=3)
INSERT INTO products (category_id, type_id, brand_id, name, description, price, stock, image) VALUES
(7, 3, 1, 'Nike Tech Fleece Jogger', 'Celana jogger hangat untuk aktif outdoor.', 950000.00, 18, 'nike_tech_jogger.jpg'),
(7, 3, 2, 'Adidas Run Icons Shorts', 'Celana pendek lari Adidas.', 420000.00, 22, 'adidas_run_shorts.jpg');

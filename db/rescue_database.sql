-- EMERGENCY RESCUE SQL FOR SHOPPINGSHOES
-- Run this in phpMyAdmin SQL tab to fix Error #1932

USE ShoppingShoes;

-- 1. Disable FK checks to allow dropping tables
SET FOREIGN_KEY_CHECKS = 0;

-- 2. Drop corrupted tables
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS brands;
DROP TABLE IF EXISTS categories;

-- 3. Recreate foundational tables
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE brands (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT,
    brand_id INT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(12,2) NOT NULL,
    stock INT DEFAULT 0,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (brand_id) REFERENCES brands(id) ON DELETE SET NULL
);

CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    courier_id INT DEFAULT NULL,
    total_price DECIMAL(12,2) NOT NULL,
    shipping_address TEXT NOT NULL,
    phone VARCHAR(20) NOT NULL,
    notes TEXT,
    status ENUM('waiting', 'processed', 'shipping', 'arrived', 'received', 'cancelled') DEFAULT 'waiting',
    latitude VARCHAR(50),
    longitude VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (courier_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price_at_buy DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- 4. Re-enable FK checks
SET FOREIGN_KEY_CHECKS = 1;

-- 5. Restore Initial Data (Categories & Brands)
INSERT INTO categories (id, name) VALUES 
(1, 'Running'), (2, 'Sneakers'), (3, 'Basketball'), (4, 'Football'), (5, 'Lifestyle');

INSERT INTO brands (id, name) VALUES 
(1, 'Nike'), (2, 'Adidas'), (3, 'Puma'), (4, 'Reebok'), (5, 'Vans'), (6, 'Converse'), (7, 'New Balance');

-- 6. Restore Product Data (Top 10 samples to ensure it works)
INSERT INTO products (category_id, brand_id, name, description, price, stock, image) VALUES
(5, 5, 'Vans Old Skool Black', 'Classic skate shoe with side stripe.', 850000.00, 20, 'vans_old_skool.jpg'),
(5, 5, 'Vans Authentic White', 'Clean and simple canvas sneakers.', 750000.00, 15, 'vans_authentic.jpg'),
(3, 1, 'Nike LeBron 21', 'Elite performance for the King.', 2800000.00, 5, 'lebron_21.jpg'),
(1, 2, 'Adidas Ultraboost Light', 'Responsive cushioning.', 3000000.00, 10, 'ultraboost_light.jpg'),
(6, 6, 'Converse Chuck Taylor All Star', 'The original sneaker.', 800000.00, 50, 'chuck_taylor.jpg'),
(5, 1, 'Nike Air Force 1 07', 'All-time best-seller.', 1700000.00, 40, 'af1_07.jpg');

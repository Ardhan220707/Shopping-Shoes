-- Seeder for Categories, Brands, and 50 Products
USE ShoppingShoes;

-- Clear existing data if needed (Optional, proceed with caution)
-- SET FOREIGN_KEY_CHECKS = 0;
-- TRUNCATE TABLE order_items;
-- TRUNCATE TABLE reviews;
-- TRUNCATE TABLE products;
-- TRUNCATE TABLE brands;
-- TRUNCATE TABLE categories;
-- SET FOREIGN_KEY_CHECKS = 1;

-- 1. Insert Categories
INSERT INTO categories (id, name) VALUES 
(1, 'Running'),
(2, 'Sneakers'),
(3, 'Basketball'),
(4, 'Football'),
(5, 'Lifestyle');

-- 2. Insert Brands
INSERT INTO brands (id, name) VALUES 
(1, 'Nike'),
(2, 'Adidas'),
(3, 'Puma'),
(4, 'Reebok'),
(5, 'Vans'),
(6, 'Converse'),
(7, 'New Balance');

-- 3. Insert 50 Products
INSERT INTO products (category_id, brand_id, name, description, price, stock, image) VALUES
-- Category Lifestyle (5) - Vans (5)
(5, 5, 'Vans Old Skool Black', 'Classic skate shoe with side stripe.', 850000.00, 20, 'vans_old_skool.jpg'),
(5, 5, 'Vans Authentic White', 'Clean and simple canvas sneakers.', 750000.00, 15, 'vans_authentic.jpg'),
(5, 5, 'Vans Era Checkerboard', 'Iconic checkerboard patterns.', 900000.00, 10, 'vans_era.jpg'),
(5, 5, 'Vans Sk8-Hi Navy', 'High top skate shoes.', 950000.00, 12, 'vans_sk8hi.jpg'),
(5, 5, 'Vans Slip-On Classic', 'Easy on-off skate shoes.', 700000.00, 25, 'vans_slipon.jpg'),

-- Category Basketball (3) - Nike (1)
(3, 1, 'Nike LeBron 21', 'Elite performance for the King.', 2800000.00, 5, 'lebron_21.jpg'),
(3, 1, 'Nike KD 16', 'Responsive and light.', 2400000.00, 8, 'kd_16.jpg'),
(3, 1, 'Nike Giannis Immortality 3', 'Explosive energy return.', 1200000.00, 15, 'giannis_3.jpg'),
(3, 1, 'Nike Air Jordan 1 High OG', 'The legendary classic.', 3200000.00, 3, 'aj1_high.jpg'),
(3, 1, 'Nike Air Zoom G.T. Cut 2', 'For quick moves on court.', 2600000.00, 6, 'gt_cut_2.jpg'),

-- Category Running (1) - Adidas (2)
(1, 2, 'Adidas Ultraboost Light', 'Responsive cushioning.', 3000000.00, 10, 'ultraboost_light.jpg'),
(1, 2, 'Adidas Adizero Adios Pro 3', 'Competition running shoe.', 3500000.00, 4, 'adios_pro_3.jpg'),
(1, 2, 'Adidas Solarboost 5', 'Daily running comfort.', 2100000.00, 12, 'solarboost_5.jpg'),
(1, 2, 'Adidas Pureboost 22', 'Simple and effective.', 1800000.00, 20, 'pureboost_22.jpg'),
(1, 2, 'Adidas 4DFWD 3', '3D printed midsole technology.', 3200000.00, 7, '4dfwd_3.jpg'),

-- Category Running (1) - Nike (1)
(1, 1, 'Nike Pegasus 40', 'Reliable daily runner.', 1900000.00, 30, 'pegasus_40.jpg'),
(1, 1, 'Nike Vaporfly 3', 'Engineered for speed.', 3800000.00, 2, 'vaporfly_3.jpg'),
(1, 1, 'Nike Invincible 3', 'Maximum cushioning.', 2700000.00, 5, 'invincible_3.jpg'),
(1, 1, 'Nike Structure 25', 'Supportive running shoe.', 1800000.00, 15, 'structure_25.jpg'),
(1, 1, 'Nike Wildhorse 8', 'Rugged trail running.', 2000000.00, 10, 'wildhorse_8.jpg'),

-- Category Sneakers (2) - Converse (6)
(2, 6, 'Converse Chuck Taylor All Star', 'The original sneaker.', 800000.00, 50, 'chuck_taylor.jpg'),
(2, 6, 'Converse Chuck 70 High', 'Premium materials and comfort.', 1200000.00, 20, 'chuck_70_high.jpg'),
(2, 6, 'Converse One Star Pro', 'Suede skate heritage.', 1100000.00, 15, 'one_star_pro.jpg'),
(2, 6, 'Converse Run Star Hike', 'Platform chunky sole.', 1600000.00, 8, 'run_star_hike.jpg'),
(2, 6, 'Converse Jack Purcell', 'Subtle and stylish.', 950000.00, 12, 'jack_purcell.jpg'),

-- Category Lifestyle (5) - New Balance (7)
(5, 7, 'New Balance 550 White', 'Retro basketball style.', 2100000.00, 10, 'nb_550.jpg'),
(5, 7, 'New Balance 530 Grey', 'Classic dad shoe aesthetic.', 1600000.00, 15, 'nb_530.jpg'),
(5, 7, 'New Balance 2002R Protection Pack', 'Rugged and refined.', 2800000.00, 5, 'nb_2002r.jpg'),
(5, 7, 'New Balance 990v6', 'The pinnacle of comfort.', 4000000.00, 3, 'nb_990v6.jpg'),
(5, 7, 'New Balance 327 Sea Salt', '70s inspired modern runner.', 1800000.00, 12, 'nb_327.jpg'),

-- Category Football (4) - Puma (3)
(4, 3, 'Puma Future Ultimate FG', 'Agility and control.', 3200000.00, 6, 'puma_future.jpg'),
(4, 3, 'Puma Ultra Ultimate', 'Lightweight speed boot.', 3200000.00, 6, 'puma_ultra.jpg'),
(4, 3, 'Puma King Ultimate', 'Heritage leather feel.', 2800000.00, 5, 'puma_king.jpg'),
(4, 3, 'Puma Future 7 Match', 'Balance and comfort.', 1400000.00, 15, 'puma_future_match.jpg'),
(4, 3, 'Puma Ultra Match', 'Fast and affordable.', 1200000.00, 20, 'puma_ultra_match.jpg'),

-- Category Lifestyle (5) - Puma (3)
(5, 3, 'Puma Suede Classic', 'Legacy streetwear.', 1100000.00, 25, 'puma_suede.jpg'),
(5, 3, 'Puma Palermo', 'Terrace culture classic.', 1300000.00, 10, 'puma_palermo.jpg'),
(5, 3, 'Puma RS-X Efekt', 'Bold chunky design.', 1800000.00, 8, 'puma_rsx.jpg'),
(5, 3, 'Puma Cali Star', 'West coast minimal.', 1200000.00, 15, 'puma_cali.jpg'),
(5, 3, 'Puma Mayze Wedge', 'Chunky platform style.', 1500000.00, 10, 'puma_mayze.jpg'),

-- Category Sneakers (2) - Reebok (4)
(2, 4, 'Reebok Club C 85', 'Vintage tennis style.', 1200000.00, 20, 'reebok_club_c.jpg'),
(2, 4, 'Reebok Classic Leather', 'Always in style.', 1300000.00, 15, 'reebok_classic.jpg'),
(2, 4, 'Reebok Workout Plus', 'The minimal trainer.', 1100000.00, 12, 'reebok_workout.jpg'),
(2, 4, 'Reebok Nano X4', 'Training performance.', 2000000.00, 10, 'reebok_nano.jpg'),
(2, 4, 'Reebok Pump Omni Zone II', 'Nostalgic basketball.', 1700000.00, 5, 'reebok_pump.jpg'),

-- Category Lifestyle (5) - Nike (1)
(5, 1, 'Nike Air Force 1 07', 'All-time best-seller.', 1700000.00, 40, 'af1_07.jpg'),
(5, 1, 'Nike Dunk Low Panda', 'Trendy and versatile.', 1600000.00, 25, 'dunk_panda.jpg'),
(5, 1, 'Nike Air Max 90', 'Classic cushioning.', 1900000.00, 15, 'air_max_90.jpg'),
(5, 1, 'Nike Air Max 270', 'Modern comfort.', 2300000.00, 12, 'air_max_270.jpg'),
(5, 1, 'Nike Cortez', 'Retro track style.', 1300000.00, 20, 'cortez.jpg');

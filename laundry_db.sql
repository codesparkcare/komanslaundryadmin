-- Database Schema for Komans Laundry Admin & REST Backend API
-- Compatible with MySQL 5.7+ / 8.0+ & MariaDB

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `admin_users`;
DROP TABLE IF EXISTS `customers`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `coupons`;
DROP TABLE IF EXISTS `sliders`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `smtp_settings`;
DROP TABLE IF EXISTS `app_settings`;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. Admin Users
CREATE TABLE `admin_users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `avatar` VARCHAR(255) DEFAULT 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=200&q=80',
  `status` TINYINT(1) DEFAULT 1,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Admin (Password: admin123 -> password_hash or md5 fallback)
INSERT INTO `admin_users` (`id`, `name`, `email`, `password`) VALUES
(1, 'System Administrator', 'admin@laundry.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1Tq4M97XWkX6a.R5uW9O348R14kZ41K'); -- admin123

-- 2. Customers
CREATE TABLE `customers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) DEFAULT '',
  `phone` VARCHAR(30) NOT NULL UNIQUE,
  `avatar` VARCHAR(255) DEFAULT 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=200&q=80',
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `customers` (`id`, `name`, `email`, `phone`) VALUES
(1, 'Alex Morgan', 'alex.morgan@example.com', '+1 555-0199'),
(2, 'Sarah Jenkins', 'sarah.j@example.com', '+1 555-0244'),
(3, 'Michael Brown', 'mbrown@example.com', '+1 555-0811');

-- 3. Categories
CREATE TABLE `categories` (
  `id` VARCHAR(50) PRIMARY KEY,
  `title` VARCHAR(100) NOT NULL,
  `icon` VARCHAR(50) DEFAULT 'checkroom',
  `image_url` TEXT,
  `description` TEXT,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `categories` (`id`, `title`, `icon`, `image_url`, `description`) VALUES
('mens', 'Mens Wear', 'checkroom', 'https://images.unsplash.com/photo-1617137984095-74e4e5e3613f?auto=format&fit=crop&w=400&q=80', 'Shirts, Trousers, Suits, Jackets & Formal wear'),
('womens', 'Womens Wear', 'woman', 'https://images.unsplash.com/photo-1567401893414-76b7b1e5a7a5?auto=format&fit=crop&w=400&q=80', 'Dresses, Sarees, Blouses, Tops & Gowns'),
('kids', 'Kids Wear', 'child_care', 'https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?auto=format&fit=crop&w=400&q=80', 'Kids T-Shirts, Uniforms, Frocks & Sleepwear'),
('household', 'Bedding & Home', 'bed', 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=400&q=80', 'Bedsheets, Curtains, Blankets & Towels'),
('shoes', 'Shoes & Bags', 'roller_skating', 'https://images.unsplash.com/photo-1549298916-b41d501d3772?auto=format&fit=crop&w=400&q=80', 'Sneakers, Formal Shoes, Handbags & Leather Goods');

-- 4. Products
CREATE TABLE `products` (
  `id` VARCHAR(50) PRIMARY KEY,
  `title` VARCHAR(150) NOT NULL,
  `category_id` VARCHAR(50) NOT NULL,
  `image_url` TEXT,
  `wash_fold_price` DECIMAL(10,2) DEFAULT 0.00,
  `wash_iron_price` DECIMAL(10,2) DEFAULT 0.00,
  `steam_iron_price` DECIMAL(10,2) DEFAULT 0.00,
  `dry_clean_price` DECIMAL(10,2) DEFAULT 0.00,
  `description` TEXT,
  `is_popular` TINYINT(1) DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `products` (`id`, `title`, `category_id`, `image_url`, `wash_fold_price`, `wash_iron_price`, `steam_iron_price`, `dry_clean_price`, `description`, `is_popular`) VALUES
('p1', 'Formal Cotton Shirt', 'mens', 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?auto=format&fit=crop&w=400&q=80', 2.50, 3.50, 1.50, 5.00, 'Crisp washing, starch treatment, and wrinkle-free ironing.', 1),
('p2', 'Denim Jeans / Trousers', 'mens', 'https://images.unsplash.com/photo-1542272604-780c96856592?auto=format&fit=crop&w=400&q=80', 3.00, 4.00, 2.00, 6.00, 'Deep stain removal, fabric protection wash.', 1),
('p3', '2-Piece Men Suit', 'mens', 'https://images.unsplash.com/photo-1594938298603-c8148c4dae35?auto=format&fit=crop&w=400&q=80', 8.00, 10.00, 4.50, 14.99, 'Gentle dry cleaning, steam pressing, and suit hanger included.', 1),
('p4', 'Winter Jacket / Coat', 'mens', 'https://images.unsplash.com/photo-1544441893-675973e31985?auto=format&fit=crop&w=400&q=80', 7.00, 9.00, 4.00, 12.50, 'Heavy fabric dry clean with anti-odor conditioning.', 0),
('p5', 'Casual Polo T-Shirt', 'mens', 'https://images.unsplash.com/photo-1586363104862-3a5e2ab60d99?auto=format&fit=crop&w=400&q=80', 2.00, 2.80, 1.20, 4.00, 'Color-lock wash and soft steam press.', 0),
('p6', 'Designer Evening Dress', 'womens', 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=400&q=80', 6.00, 8.00, 3.50, 12.00, 'Delicate hand care wash or premium solvent dry cleaning.', 1),
('p7', 'Silk Saree / Heavy Gown', 'womens', 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=400&q=80', 7.50, 9.50, 4.00, 15.00, 'Specialized silk preservation wash & delicate press.', 1),
('p8', 'Ladies Top / Blouse', 'womens', 'https://images.unsplash.com/photo-1564257631407-4deb1f99d992?auto=format&fit=crop&w=400&q=80', 2.20, 3.00, 1.30, 4.50, 'Gentle cycle wash and soft steam ironing.', 0),
('p9', 'Kids School Uniform', 'kids', 'https://images.unsplash.com/photo-1503944583220-79d8926ad5e2?auto=format&fit=crop&w=400&q=80', 1.80, 2.50, 1.00, 3.50, 'Hygienic anti-bacterial wash for kids daily clothing.', 0),
('p10', 'King Size Blanket / Comforter', 'household', 'https://images.unsplash.com/photo-1584100936595-c0654b55a2e2?auto=format&fit=crop&w=400&q=80', 10.00, 12.00, 5.00, 18.00, 'Deep drum wash, duvet sanitization & dust mite removal.', 1),
('p11', 'Leather Sneakers Deep Clean', 'shoes', 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=400&q=80', 9.00, 11.00, 4.00, 14.00, 'Upper foam scrubbing, sole restoration & deodorizing.', 1);

-- 5. Coupons
CREATE TABLE `coupons` (
  `id` VARCHAR(50) PRIMARY KEY,
  `code` VARCHAR(50) NOT NULL UNIQUE,
  `title` VARCHAR(150) NOT NULL,
  `description` TEXT,
  `discount_value` DECIMAL(10,2) NOT NULL,
  `is_percentage` TINYINT(1) DEFAULT 0,
  `min_order_value` DECIMAL(10,2) DEFAULT 0.00,
  `max_discount_amount` DECIMAL(10,2) DEFAULT 0.00,
  `is_first_order_only` TINYINT(1) DEFAULT 0,
  `expiry_date` DATE NOT NULL,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `coupons` (`id`, `code`, `title`, `description`, `discount_value`, `is_percentage`, `min_order_value`, `max_discount_amount`, `is_first_order_only`, `expiry_date`, `is_active`) VALUES
('cp_welcome', 'WELCOME100', 'First Order Special', 'Get $10 OFF on your first laundry order!', 10.00, 0, 20.00, 10.00, 1, '2027-12-31', 1),
('cp_summer20', 'LAUNDRY20', '20% Mega Savings', 'Save 20% on all dry cleaning and wash services.', 20.00, 1, 25.00, 30.00, 0, '2027-12-31', 1),
('cp_express5', 'EXPRESS5', 'Express Cleaning Discount', 'Flat $5 OFF on express 24h pickup and delivery.', 5.00, 0, 30.00, 5.00, 0, '2027-12-31', 1);

-- 6. Sliders / Banners
CREATE TABLE `sliders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(150) NOT NULL,
  `subtitle` VARCHAR(255),
  `promo_code` VARCHAR(50),
  `bg_theme` VARCHAR(50) DEFAULT 'purple',
  `image_url` TEXT,
  `sort_order` INT DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `sliders` (`id`, `title`, `subtitle`, `promo_code`, `bg_theme`, `image_url`, `sort_order`, `is_active`) VALUES
(1, 'Flat $10 OFF', 'On your 1st Laundry & Dry Clean Order', 'WELCOME100', 'purple', 'https://images.unsplash.com/photo-1517677208171-0bc6725a3e60?auto=format&fit=crop&w=800&q=80', 1, 1),
(2, '20% OFF Summer Special', 'Express Wash & Iron within 24 Hours', 'LAUNDRY20', 'blue', 'https://images.unsplash.com/photo-1545173168-9f1947eebb7f?auto=format&fit=crop&w=800&q=80', 2, 1),
(3, 'Free Pickup & Delivery', 'For all orders over $35', 'FREESHIP', 'teal', 'https://images.unsplash.com/photo-1489274495757-95c7c837b101?auto=format&fit=crop&w=800&q=80', 3, 1);

-- 7. Orders
CREATE TABLE `orders` (
  `id` VARCHAR(50) PRIMARY KEY,
  `customer_name` VARCHAR(100) NOT NULL,
  `customer_phone` VARCHAR(30) NOT NULL,
  `customer_email` VARCHAR(100) NOT NULL,
  `subtotal` DECIMAL(10,2) NOT NULL,
  `discount` DECIMAL(10,2) DEFAULT 0.00,
  `tax` DECIMAL(10,2) DEFAULT 0.00,
  `delivery_fee` DECIMAL(10,2) DEFAULT 0.00,
  `total_amount` DECIMAL(10,2) NOT NULL,
  `status` VARCHAR(50) NOT NULL DEFAULT 'orderPlaced',
  `payment_status` VARCHAR(20) NOT NULL DEFAULT 'unpaid',
  `transaction_id` VARCHAR(100) DEFAULT NULL,
  `pickup_date` DATE NOT NULL,
  `pickup_time_slot` VARCHAR(100) NOT NULL,
  `delivery_date` DATE NOT NULL,
  `delivery_time_slot` VARCHAR(100) NOT NULL,
  `address_json` TEXT NOT NULL,
  `payment_method` VARCHAR(50) DEFAULT 'Cash on Delivery',
  `applied_coupon_code` VARCHAR(50),
  `instructions` TEXT,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `orders` (`id`, `customer_name`, `customer_phone`, `customer_email`, `subtotal`, `discount`, `tax`, `delivery_fee`, `total_amount`, `status`, `payment_status`, `transaction_id`, `pickup_date`, `pickup_time_slot`, `delivery_date`, `delivery_time_slot`, `address_json`, `payment_method`, `applied_coupon_code`, `instructions`, `created_at`) VALUES
('FF100001', 'Alex Morgan', '+1 555-0199', 'alex.morgan@example.com', 25.00, 5.00, 1.00, 3.99, 24.99, 'inWashing', 'unpaid', NULL, '2026-08-12', '10:00 AM - 12:00 PM', '2026-08-14', '02:00 PM - 04:00 PM', '{"street":"742 Evergreen Terrace","city":"Springfield","zipCode":"97477","landmark":"Near Central Park"}', 'Cash on Delivery', 'EXPRESS5', 'Please handle delicate cotton items with extra care.', NOW() - INTERVAL 1 DAY),
('FF100002', 'Sarah Jenkins', '+1 555-0244', 'sarah.j@example.com', 45.00, 10.00, 1.75, 0.00, 36.75, 'delivered', 'paid', 'pay_Razorpay_1002', '2026-08-10', '08:00 AM - 10:00 AM', '2026-08-11', '04:00 PM - 06:00 PM', '{"street":"104 Ocean Drive","city":"Springfield","zipCode":"97478","landmark":"Apt 4B"}', 'Razorpay Online', 'WELCOME100', 'Leave at door if not home.', NOW() - INTERVAL 3 DAY);

-- 8. Order Items
CREATE TABLE `order_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` VARCHAR(50) NOT NULL,
  `product_id` VARCHAR(50) NOT NULL,
  `product_name` VARCHAR(150) NOT NULL,
  `service_type` VARCHAR(50) NOT NULL,
  `unit_price` DECIMAL(10,2) NOT NULL,
  `quantity` INT NOT NULL DEFAULT 1,
  `total_price` DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `order_items` (`order_id`, `product_id`, `product_name`, `service_type`, `unit_price`, `quantity`, `total_price`) VALUES
('FF100001', 'p1', 'Formal Cotton Shirt', 'washIron', 3.50, 4, 14.00),
('FF100001', 'p2', 'Denim Jeans / Trousers', 'washFold', 3.00, 2, 6.00),
('FF100001', 'p5', 'Casual Polo T-Shirt', 'steamIron', 1.20, 5, 6.00),
('FF100002', 'p3', '2-Piece Men Suit', 'dryClean', 14.99, 2, 29.98),
('FF100002', 'p6', 'Designer Evening Dress', 'dryClean', 12.00, 1, 12.00);

-- 9. SMTP Settings (Dynamic Configuration)
CREATE TABLE `smtp_settings` (
  `id` INT PRIMARY KEY DEFAULT 1,
  `host` VARCHAR(150) NOT NULL DEFAULT 'smtp.gmail.com',
  `port` INT NOT NULL DEFAULT 587,
  `username` VARCHAR(150) NOT NULL DEFAULT 'notifications@komanslaundry.com',
  `password` VARCHAR(150) NOT NULL DEFAULT 'password123',
  `sender_email` VARCHAR(150) NOT NULL DEFAULT 'notifications@komanslaundry.com',
  `sender_name` VARCHAR(150) NOT NULL DEFAULT 'Komans Laundry Services',
  `enable_email` TINYINT(1) DEFAULT 1,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `smtp_settings` (`id`, `host`, `port`, `username`, `password`, `sender_email`, `sender_name`, `enable_email`) VALUES
(1, 'smtp.gmail.com', 587, 'notifications@komanslaundry.com', 'password123', 'notifications@komanslaundry.com', 'Komans Laundry Services', 1);

-- 10. App General Settings & Dynamic Razorpay Gateway Configuration
CREATE TABLE `app_settings` (
  `id` INT PRIMARY KEY DEFAULT 1,
  `app_name` VARCHAR(150) NOT NULL DEFAULT 'Komans Laundry',
  `currency_symbol` VARCHAR(10) NOT NULL DEFAULT '$',
  `tax_rate` DECIMAL(5,4) NOT NULL DEFAULT 0.0500,
  `standard_delivery_fee` DECIMAL(10,2) NOT NULL DEFAULT 3.99,
  `express_delivery_fee` DECIMAL(10,2) NOT NULL DEFAULT 7.99,
  `min_order_free_delivery` DECIMAL(10,2) NOT NULL DEFAULT 35.00,
  `enable_cod` TINYINT(1) DEFAULT 1,
  `enable_online_payment` TINYINT(1) DEFAULT 1,
  `enable_razorpay` TINYINT(1) DEFAULT 1,
  `razorpay_key_id` VARCHAR(150) DEFAULT 'rzp_test_laundry123',
  `razorpay_key_secret` VARCHAR(150) DEFAULT 'secret_key_123',
  `time_slots` TEXT,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `app_settings` (`id`, `app_name`, `currency_symbol`, `tax_rate`, `standard_delivery_fee`, `express_delivery_fee`, `min_order_free_delivery`, `enable_cod`, `enable_online_payment`, `enable_razorpay`, `razorpay_key_id`, `razorpay_key_secret`, `time_slots`) VALUES
(1, 'Komans Laundry', '$', 0.0500, 3.99, 7.99, 35.00, 1, 1, 1, 'rzp_test_laundry123', 'secret_key_123', '["08:00 AM - 10:00 AM","10:00 AM - 12:00 PM","02:00 PM - 04:00 PM","04:00 PM - 06:00 PM","06:00 PM - 08:00 PM"]');


-- FashionHub E-commerce Database Schema
-- Created for PHP/MySQL e-commerce application

-- Create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS `fashionhub` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Use the database
USE `fashionhub`;

-- Drop tables if they exist (for fresh start)
DROP TABLE IF EXISTS `payments`;
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `users`;

-- 1. Users table
CREATE TABLE `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'seller', 'customer') NOT NULL DEFAULT 'customer',
    `status` ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'approved',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_email` (`email`),
    INDEX `idx_role` (`role`),
    INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Products table
CREATE TABLE `products` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `seller_id` INT NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `description` TEXT,
    `price` DECIMAL(10,2) NOT NULL,
    `image_url` VARCHAR(500),
    `category` VARCHAR(100) NOT NULL,
    `stock` INT NOT NULL DEFAULT 0,
    `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`seller_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_seller` (`seller_id`),
    INDEX `idx_category` (`category`),
    INDEX `idx_status` (`status`),
    INDEX `idx_price` (`price`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Orders table
CREATE TABLE `orders` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `total_amount` DECIMAL(10,2) NOT NULL,
    `payment_status` ENUM('pending', 'paid', 'failed', 'refunded') NOT NULL DEFAULT 'pending',
    `order_status` ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') NOT NULL DEFAULT 'pending',
    `shipping_address` TEXT,
    `billing_address` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_user` (`user_id`),
    INDEX `idx_payment_status` (`payment_status`),
    INDEX `idx_order_status` (`order_status`),
    INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Order items table (links products to orders)
CREATE TABLE `order_items` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `order_id` INT NOT NULL,
    `product_id` INT NOT NULL,
    `quantity` INT NOT NULL DEFAULT 1,
    `price` DECIMAL(10,2) NOT NULL, -- Price at time of purchase
    `total` DECIMAL(10,2) NOT NULL, -- quantity * price
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
    INDEX `idx_order` (`order_id`),
    INDEX `idx_product` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Payments table
CREATE TABLE `payments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `order_id` INT NOT NULL UNIQUE,
    `transaction_id` VARCHAR(255),
    `amount` DECIMAL(10,2) NOT NULL,
    `status` ENUM('pending', 'success', 'failed', 'refunded') NOT NULL DEFAULT 'pending',
    `payment_method` VARCHAR(50) DEFAULT 'credit_card',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
    INDEX `idx_order` (`order_id`),
    INDEX `idx_transaction` (`transaction_id`),
    INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user (password: admin123)
INSERT INTO `users` (`name`, `email`, `password`, `role`, `status`) VALUES 
('Admin User', 'admin@fashionhub.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'approved');

-- Insert sample seller (pending approval)
INSERT INTO `users` (`name`, `email`, `password`, `role`, `status`) VALUES 
('Sample Seller', 'seller@fashionhub.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'seller', 'pending');

-- Insert sample customer
INSERT INTO `users` (`name`, `email`, `password`, `role`, `status`) VALUES 
('Sample Customer', 'customer@fashionhub.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 'approved');

-- Insert sample products (using the sample seller once approved)
-- Note: These will be inserted after seller approval in real application
INSERT INTO `products` (`seller_id`, `name`, `description`, `price`, `image_url`, `category`, `stock`) VALUES 
(1, 'Quilted Puffer Jacket', 'Warm and stylish winter jacket with quilted design', 950.00, 'assets/Images/product-1.jpg', 'Men', 50),
(1, 'Classic Men\'s Oxford Shirt', 'Premium quality oxford shirt for formal occasions', 2500.00, 'assets/Images/product-2.jpg', 'Men', 30),
(1, 'Leather Biker Jacket', 'Genuine leather biker jacket with premium finish', 2999.00, 'assets/Images/product-3.jpg', 'Men', 20),
(1, 'Luxury Silk Scarf', 'Elegant silk scarf with premium patterns', 999.00, 'assets/Images/product-4.jpg', 'Accessories', 40),
(1, 'Elegant Evening Gown', 'Stunning evening gown for special occasions', 2400.00, 'assets/Images/product-5.jpg', 'Women', 15),
(1, 'Cozy Knit Sweater', 'Comfortable knit sweater perfect for winter', 2500.00, 'assets/Images/product-6.jpg', 'Women', 35),
(1, 'Boho Floral Maxi Dress', 'Beautiful bohemian style floral maxi dress', 3999.00, 'assets/Images/product-7.jpg', 'Women', 25),
(1, 'Athletic Performance Shorts', 'High-performance athletic shorts for active lifestyle', 1599.00, 'assets/Images/product-8.jpg', 'Men', 60);

-- Create view for seller products (helpful for seller dashboard)
CREATE VIEW `seller_products` AS
SELECT 
    p.*,
    u.name as seller_name,
    u.email as seller_email
FROM `products` p
JOIN `users` u ON p.seller_id = u.id
WHERE u.role = 'seller' AND u.status = 'approved' AND p.status = 'active';

-- Create view for order details (helpful for admin dashboard)
CREATE VIEW `order_details` AS
SELECT 
    o.*,
    u.name as customer_name,
    u.email as customer_email,
    COUNT(oi.id) as total_items,
    SUM(oi.total) as order_total
FROM `orders` o
JOIN `users` u ON o.user_id = u.id
LEFT JOIN `order_items` oi ON o.id = oi.order_id
GROUP BY o.id, u.name, u.email;

-- Create view for seller orders (shows orders containing seller's products)
CREATE VIEW `seller_order_summary` AS
SELECT DISTINCT
    o.*,
    u.name as customer_name,
    u.email as customer_email
FROM `orders` o
JOIN `users` u ON o.user_id = u.id
JOIN `order_items` oi ON o.id = oi.order_id
JOIN `products` p ON oi.product_id = p.id
WHERE p.seller_id = (SELECT id FROM users WHERE role = 'seller' LIMIT 1); -- This would be parameterized in actual queries

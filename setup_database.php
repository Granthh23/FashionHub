<?php
// FashionHub Database Setup Script
// Run this ONCE to set up the database and create default admin user

require_once __DIR__ . '/config/db.php';

echo "<h2>FashionHub Database Setup</h2>";

try {
    // First, create the database if it doesn't exist
    $database = new Database();
    $pdo = $database->getConnection();
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS fashionhub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE fashionhub");
    
    echo "<p>✅ Database 'fashionhub' created/verified</p>";
    
    // Create users table
    $createUsersTable = "
        CREATE TABLE IF NOT EXISTS `users` (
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ";
    
    // Create products table
    $createProductsTable = "
        CREATE TABLE IF NOT EXISTS `products` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `name` VARCHAR(255) NOT NULL,
            `description` TEXT,
            `price` DECIMAL(10,2) NOT NULL,
            `category` VARCHAR(100) NOT NULL,
            `image` VARCHAR(255),
            `seller_id` INT,
            `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (`seller_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
            INDEX `idx_category` (`category`),
            INDEX `idx_seller` (`seller_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ";
    
    // Create orders table
    $createOrdersTable = "
        CREATE TABLE IF NOT EXISTS `orders` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `user_id` INT NOT NULL,
            `total_amount` DECIMAL(10,2) NOT NULL,
            `status` ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') NOT NULL DEFAULT 'pending',
            `shipping_address` TEXT,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (`user_id`) REFERENCES `users`(`id`),
            INDEX `idx_user` (`user_id`),
            INDEX `idx_status` (`status`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ";
    
    // Create order_items table
    $createOrderItemsTable = "
        CREATE TABLE IF NOT EXISTS `order_items` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `order_id` INT NOT NULL,
            `product_id` INT NOT NULL,
            `quantity` INT NOT NULL,
            `price` DECIMAL(10,2) NOT NULL,
            FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
            FOREIGN KEY (`product_id`) REFERENCES `products`(`id`),
            INDEX `idx_order` (`order_id`),
            INDEX `idx_product` (`product_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ";
    
    // Execute table creation
    $pdo->exec($createUsersTable);
    echo "<p>✅ Users table created/verified</p>";
    
    $pdo->exec($createProductsTable);
    echo "<p>✅ Products table created/verified</p>";
    
    $pdo->exec($createOrdersTable);
    echo "<p>✅ Orders table created/verified</p>";
    
    $pdo->exec($createOrderItemsTable);
    echo "<p>✅ Order items table created/verified</p>";
    
    // Insert default admin user as backup
    $adminEmail = 'admin@fashionhub.com';
    $adminPassword = hashPassword('admin123');
    
    $checkAdmin = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $checkAdmin->execute([$adminEmail]);
    
    if ($checkAdmin->rowCount() === 0) {
        $insertAdmin = $pdo->prepare("
            INSERT INTO users (name, email, password, role, status) 
            VALUES (?, ?, ?, 'admin', 'approved')
        ");
        $insertAdmin->execute(['Admin User', $adminEmail, $adminPassword]);
        echo "<p>✅ Default admin user created (admin@fashionhub.com / admin123)</p>";
    } else {
        echo "<p>✅ Admin user already exists</p>";
    }
    
    // Insert sample products
    $checkProducts = $pdo->prepare("SELECT COUNT(*) as count FROM products");
    $checkProducts->execute();
    $productCount = $checkProducts->fetch()['count'];
    
    if ($productCount == 0) {
        $sampleProducts = [
            ['Classic White Shirt', 'Premium cotton white shirt', 1299.00, 'mens', 'shirt1.jpg'],
            ['Denim Jeans', 'Comfortable blue denim jeans', 1899.00, 'mens', 'jeans1.jpg'],
            ['Summer Dress', 'Light and breezy summer dress', 2499.00, 'womens', 'dress1.jpg'],
            ['Leather Jacket', 'Genuine leather jacket', 4999.00, 'mens', 'jacket1.jpg'],
            ['Handbag', 'Stylish leather handbag', 3299.00, 'accessories', 'bag1.jpg']
        ];
        
        foreach ($sampleProducts as $product) {
            $insertProduct = $pdo->prepare("
                INSERT INTO products (name, description, price, category, image) 
                VALUES (?, ?, ?, ?, ?)
            ");
            $insertProduct->execute($product);
        }
        echo "<p>✅ Sample products inserted</p>";
    } else {
        echo "<p>✅ Products already exist</p>";
    }
    
    echo "<h3 style='color: green;'>✅ Database Setup Complete!</h3>";
    echo "<p><strong>Next Steps:</strong></p>";
    echo "<ul>";
    echo "<li>Login with static admin: admin@admin.com / admin123</li>";
    echo "<li>Or use backup admin: admin@fashionhub.com / admin123</li>";
    echo "<li>Register sellers and customers at auth/register.php</li>";
    echo "</ul>";
    
} catch(PDOException $e) {
    echo "<h3 style='color: red;'>❌ Database Setup Failed</h3>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
    echo "<p>Please check your MySQL connection and try again.</p>";
}
?>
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ";
    
    // Create orders table
    $createOrdersTable = "
        CREATE TABLE IF NOT EXISTS `orders` (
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ";
    
    // Create order_items table
    $createOrderItemsTable = "
        CREATE TABLE IF NOT EXISTS `order_items` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `order_id` INT NOT NULL,
            `product_id` INT NOT NULL,
            `quantity` INT NOT NULL DEFAULT 1,
            `price` DECIMAL(10,2) NOT NULL,
            `total` DECIMAL(10,2) NOT NULL,
            FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
            FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
            INDEX `idx_order` (`order_id`),
            INDEX `idx_product` (`product_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ";
    
    // Create payments table
    $createPaymentsTable = "
        CREATE TABLE IF NOT EXISTS `payments` (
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ";
    
    // Execute table creation
    echo "<p>Creating database tables...</p>";
    $db->exec($createUsersTable);
    $db->exec($createProductsTable);
    $db->exec($createOrdersTable);
    $db->exec($createOrderItemsTable);
    $db->exec($createPaymentsTable);
    
    // Add image column to products table
    echo "<p>Adding image column to products table...</p>";
    $db->exec("ALTER TABLE products ADD COLUMN image VARCHAR(255) NULL AFTER description");
    
    echo "<p style='color: green;'>✅ All tables created successfully!</p>";
    
    // Check if admin user exists
    $adminExists = fetchOne("SELECT id FROM users WHERE email = 'admin@fashionhub.com'");
    
    if (!$adminExists) {
        // Create default admin user
        $adminData = [
            'name' => 'Admin User',
            'email' => 'admin@fashionhub.com',
            'password' => hashPassword('admin123'),
            'role' => 'admin',
            'status' => 'approved'
        ];
        
        $adminId = insertRecord('users', $adminData);
        
        if ($adminId) {
            echo "<p style='color: green;'>✅ Default admin user created!</p>";
            echo "<p><strong>Email:</strong> admin@fashionhub.com</p>";
            echo "<p><strong>Password:</strong> admin123</p>";
        } else {
            echo "<p style='color: red;'>❌ Failed to create admin user!</p>";
        }
    } else {
        echo "<p style='color: blue;'>ℹ️ Admin user already exists.</p>";
    }
    
    // Check if sample seller exists
    $sellerExists = fetchOne("SELECT id FROM users WHERE email = 'seller@fashionhub.com'");
    
    if (!$sellerExists) {
        // Create sample seller user
        $sellerData = [
            'name' => 'Sample Seller',
            'email' => 'seller@fashionhub.com',
            'password' => hashPassword('seller123'),
            'role' => 'seller',
            'status' => 'pending' // Needs admin approval
        ];
        
        $sellerId = insertRecord('users', $sellerData);
        
        if ($sellerId) {
            echo "<p style='color: green;'>✅ Sample seller user created!</p>";
            echo "<p><strong>Email:</strong> seller@fashionhub.com</p>";
            echo "<p><strong>Password:</strong> seller123</p>";
            echo "<p><strong>Status:</strong> Pending Approval</p>";
        } else {
            echo "<p style='color: red;'>❌ Failed to create seller user!</p>";
        }
    } else {
        echo "<p style='color: blue;'>ℹ️ Sample seller user already exists.</p>";
    }
    
    // Check if sample customer exists
    $customerExists = fetchOne("SELECT id FROM users WHERE email = 'customer@fashionhub.com'");
    
    if (!$customerExists) {
        // Create sample customer user
        $customerData = [
            'name' => 'Sample Customer',
            'email' => 'customer@fashionhub.com',
            'password' => hashPassword('customer123'),
            'role' => 'customer',
            'status' => 'approved'
        ];
        
        $customerId = insertRecord('users', $customerData);
        
        if ($customerId) {
            echo "<p style='color: green;'>✅ Sample customer user created!</p>";
            echo "<p><strong>Email:</strong> customer@fashionhub.com</p>";
            echo "<p><strong>Password:</strong> customer123</p>";
        } else {
            echo "<p style='color: red;'>❌ Failed to create customer user!</p>";
        }
    } else {
        echo "<p style='color: blue;'>ℹ️ Sample customer user already exists.</p>";
    }
    
    // Add some sample products (if admin exists)
    $adminUser = fetchOne("SELECT id FROM users WHERE email = 'admin@fashionhub.com'");
    if ($adminUser) {
        $productCount = fetchOne("SELECT COUNT(*) as count FROM products")['count'];
        
        if ($productCount < 5) {
            $sampleProducts = [
                [
                    'seller_id' => $adminUser['id'],
                    'name' => 'Quilted Puffer Jacket',
                    'description' => 'Warm and stylish winter jacket with quilted design',
                    'price' => 950.00,
                    'image_url' => 'assets/Images/product-1.jpg',
                    'category' => 'Men',
                    'stock' => 50
                ],
                [
                    'seller_id' => $adminUser['id'],
                    'name' => 'Classic Men\'s Oxford Shirt',
                    'description' => 'Premium quality oxford shirt for formal occasions',
                    'price' => 2500.00,
                    'image_url' => 'assets/Images/product-2.jpg',
                    'category' => 'Men',
                    'stock' => 30
                ],
                [
                    'seller_id' => $adminUser['id'],
                    'name' => 'Leather Biker Jacket',
                    'description' => 'Genuine leather biker jacket with premium finish',
                    'price' => 2999.00,
                    'image_url' => 'assets/Images/product-3.jpg',
                    'category' => 'Men',
                    'stock' => 20
                ],
                [
                    'seller_id' => $adminUser['id'],
                    'name' => 'Luxury Silk Scarf',
                    'description' => 'Elegant silk scarf with premium patterns',
                    'price' => 999.00,
                    'image_url' => 'assets/Images/product-4.jpg',
                    'category' => 'Accessories',
                    'stock' => 40
                ],
                [
                    'seller_id' => $adminUser['id'],
                    'name' => 'Elegant Evening Gown',
                    'description' => 'Stunning evening gown for special occasions',
                    'price' => 2400.00,
                    'image_url' => 'assets/Images/product-5.jpg',
                    'category' => 'Women',
                    'stock' => 15
                ]
            ];
            
            foreach ($sampleProducts as $product) {
                insertRecord('products', $product);
            }
            
            echo "<p style='color: green;'>✅ Sample products added!</p>";
        }
    }
    
    echo "<h3 style='color: green; margin-top: 30px;'>🎉 Database Setup Complete!</h3>";
    echo "<p><strong>Next Steps:</strong></p>";
    echo "<ol>";
    echo "<li>Delete this file: <code>setup_database.php</code></li>";
    echo "<li>Go to: <a href='public/index.php'>FashionHub Store</a></li>";
    echo "<li>Login with admin: admin@fashionhub.com / admin123</li>";
    echo "<li>Test the system!</li>";
    echo "</ol>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Database Setup Failed!</p>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
    echo "<p>Please check:</p>";
    echo "<ul>";
    echo "<li>XAMPP MySQL is running</li>";
    echo "<li>Database 'fashionhub' exists</li>";
    echo "<li>User 'root' has permissions</li>";
    echo "</ul>";
}
?>

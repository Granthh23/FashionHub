<?php
// Simple FashionHub Database Setup Script
echo "<h2>FashionHub Database Setup</h2>";

try {
    // Connect to MySQL (without specifying database first)
    $conn = new mysqli("localhost", "root", "");
    
    if ($conn->connect_error) {
        die("<p style='color: red;'>❌ Connection failed: " . $conn->connect_error . "</p>");
    }
    
    echo "<p style='color: green;'>✅ Connected to MySQL server</p>";
    
    // Create database if not exists
    $sql = "CREATE DATABASE IF NOT EXISTS fashionhub";
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color: green;'>✅ Database 'fashionhub' created/verified</p>";
    } else {
        echo "<p style='color: red;'>❌ Error creating database: " . $conn->error . "</p>";
    }
    
    // Select the database
    $conn->select_db("fashionhub");
    
    // Create users table
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'seller', 'customer') NOT NULL DEFAULT 'customer',
        status ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'approved',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color: green;'>✅ Users table created/verified</p>";
    } else {
        echo "<p style='color: red;'>❌ Error creating users table: " . $conn->error . "</p>";
    }
    
    // Create products table
    $sql = "CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        description TEXT,
        price DECIMAL(10,2) NOT NULL,
        category VARCHAR(100),
        image VARCHAR(255),
        stock INT DEFAULT 0,
        seller_id INT,
        status ENUM('active', 'inactive') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color: green;'>✅ Products table created/verified</p>";
    } else {
        echo "<p style='color: red;'>❌ Error creating products table: " . $conn->error . "</p>";
    }
    
    // Create orders table
    $sql = "CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        total_amount DECIMAL(10,2) NOT NULL,
        order_status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
        shipping_address TEXT,
        payment_status ENUM('pending', 'paid', 'failed') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color: green;'>✅ Orders table created/verified</p>";
    } else {
        echo "<p style='color: red;'>❌ Error creating orders table: " . $conn->error . "</p>";
    }
    
    // Create order_items table
    $sql = "CREATE TABLE IF NOT EXISTS order_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT NOT NULL,
        product_id INT NOT NULL,
        quantity INT NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        FOREIGN KEY (order_id) REFERENCES orders(id),
        FOREIGN KEY (product_id) REFERENCES products(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color: green;'>✅ Order items table created/verified</p>";
    } else {
        echo "<p style='color: red;'>❌ Error creating order_items table: " . $conn->error . "</p>";
    }
    
    // Insert default users (check if they exist first)
    $check_admin = $conn->query("SELECT * FROM users WHERE email = 'admin@fashionhub.com'");
    if ($check_admin->num_rows == 0) {
        $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name, email, password, role, status) VALUES 
                ('Admin User', 'admin@fashionhub.com', '$admin_password', 'admin', 'approved')";
        if ($conn->query($sql) === TRUE) {
            echo "<p style='color: green;'>✅ Admin user created (admin@fashionhub.com / admin123)</p>";
        } else {
            echo "<p style='color: red;'>❌ Error creating admin user: " . $conn->error . "</p>";
        }
    } else {
        echo "<p style='color: blue;'>ℹ️ Admin user already exists</p>";
    }
    
    $check_seller = $conn->query("SELECT * FROM users WHERE email = 'seller@fashionhub.com'");
    if ($check_seller->num_rows == 0) {
        $seller_password = password_hash('seller123', PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name, email, password, role, status) VALUES 
                ('Test Seller', 'seller@fashionhub.com', '$seller_password', 'seller', 'pending')";
        if ($conn->query($sql) === TRUE) {
            echo "<p style='color: green;'>✅ Seller user created (seller@fashionhub.com / seller123) - PENDING APPROVAL</p>";
        } else {
            echo "<p style='color: red;'>❌ Error creating seller user: " . $conn->error . "</p>";
        }
    } else {
        echo "<p style='color: blue;'>ℹ️ Seller user already exists</p>";
    }
    
    $check_customer = $conn->query("SELECT * FROM users WHERE email = 'customer@fashionhub.com'");
    if ($check_customer->num_rows == 0) {
        $customer_password = password_hash('customer123', PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name, email, password, role, status) VALUES 
                ('Test Customer', 'customer@fashionhub.com', '$customer_password', 'customer', 'approved')";
        if ($conn->query($sql) === TRUE) {
            echo "<p style='color: green;'>✅ Customer user created (customer@fashionhub.com / customer123)</p>";
        } else {
            echo "<p style='color: red;'>❌ Error creating customer user: " . $conn->error . "</p>";
        }
    } else {
        echo "<p style='color: blue;'>ℹ️ Customer user already exists</p>";
    }
    
    // Insert sample products
    $check_products = $conn->query("SELECT * FROM products LIMIT 1");
    if ($check_products->num_rows == 0) {
        $products = [
            ["Men's T-Shirt", "Comfortable cotton t-shirt", 29.99, "Men's Clothing", "tshirt.jpg", 50],
            ["Women's Dress", "Elegant evening dress", 89.99, "Women's Clothing", "dress.jpg", 30],
            ["Men's Jeans", "Classic blue jeans", 59.99, "Men's Clothing", "jeans.jpg", 40],
            ["Women's Handbag", "Stylish leather handbag", 79.99, "Accessories", "handbag.jpg", 25],
            ["Men's Watch", "Premium wrist watch", 199.99, "Accessories", "watch.jpg", 15]
        ];
        
        foreach ($products as $product) {
            $sql = "INSERT INTO products (name, description, price, category, image, stock, seller_id) VALUES 
                    ('{$product[0]}', '{$product[1]}', {$product[2]}, '{$product[3]}', '{$product[4]}', {$product[5]}, 1)";
            $conn->query($sql);
        }
        echo "<p style='color: green;'>✅ Sample products created</p>";
    } else {
        echo "<p style='color: blue;'>ℹ️ Products already exist</p>";
    }
    
    $conn->close();
    
    echo "<hr>";
    echo "<h2 style='color: green;'>🎉 Database Setup Complete!</h2>";
    echo "<h3>Test Accounts:</h3>";
    echo "<p><strong>Admin:</strong> admin@fashionhub.com / admin123</p>";
    echo "<p><strong>Seller:</strong> seller@fashionhub.com / seller123 (pending approval)</p>";
    echo "<p><strong>Customer:</strong> customer@fashionhub.com / customer123</p>";
    echo "<hr>";
    echo "<h3>Next Steps:</h3>";
    echo "<p>1. <a href='auth/login_fixed.php'>Test Login System</a></p>";
    echo "<p>2. <a href='public/index.php'>Visit Homepage</a></p>";
    echo "<p>3. <a href='admin/dashboard_clean.php'>Admin Dashboard</a> (login as admin first)</p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>

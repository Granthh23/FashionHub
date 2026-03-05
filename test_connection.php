<?php
// Simple database connection test
echo "<h2>FashionHub Database Connection Test</h2>";

try {
    // Test basic MySQL connection
    $conn = new mysqli("localhost", "root", "", "fashionhub");
    
    if ($conn->connect_error) {
        echo "<p style='color: red;'>❌ Connection failed: " . $conn->connect_error . "</p>";
        echo "<p>Trying to create database...</p>";
        
        // Try to create database
        $create_db = new mysqli("localhost", "root", "", "");
        $sql = "CREATE DATABASE IF NOT EXISTS fashionhub";
        if ($create_db->query($sql) === TRUE) {
            echo "<p style='color: green;'>✅ Database 'fashionhub' created successfully</p>";
        } else {
            echo "<p style='color: red;'>❌ Error creating database: " . $create_db->error . "</p>";
        }
        $create_db->close();
        
        // Try connection again
        $conn = new mysqli("localhost", "root", "", "fashionhub");
        if ($conn->connect_error) {
            echo "<p style='color: red;'>❌ Still can't connect: " . $conn->connect_error . "</p>";
        } else {
            echo "<p style='color: green;'>✅ Connected to database successfully</p>";
        }
    } else {
        echo "<p style='color: green;'>✅ Connected to database successfully</p>";
    }
    
    // Check if tables exist
    $tables = ['users', 'products', 'orders', 'order_items', 'payments'];
    foreach ($tables as $table) {
        $result = $conn->query("SHOW TABLES LIKE '$table'");
        if ($result->num_rows > 0) {
            echo "<p style='color: green;'>✅ Table '$table' exists</p>";
        } else {
            echo "<p style='color: orange;'>⚠️ Table '$table' does not exist</p>";
        }
    }
    
    // Check if admin user exists
    $result = $conn->query("SELECT * FROM users WHERE email = 'admin@fashionhub.com'");
    if ($result->num_rows > 0) {
        echo "<p style='color: green;'>✅ Admin user exists</p>";
    } else {
        echo "<p style='color: orange;'>⚠️ Admin user does not exist</p>";
    }
    
    $conn->close();
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h3>Next Steps:</h3>";
echo "<p>1. If database doesn't exist, run: <a href='setup_database.php'>setup_database.php</a></p>";
echo "<p>2. If connection works, test login: <a href='auth/login_fixed.php'>Login Page</a></p>";
?>

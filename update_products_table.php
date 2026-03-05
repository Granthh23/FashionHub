<?php
// Add image column to products table
require_once __DIR__ . '/config/db.php';

try {
    // Get database connection
    $database = new Database();
    $conn = $database->getConnection();
    
    if ($conn) {
        echo "<h2>Updating Products Table</h2>";
        
        // Check if image column already exists
        $checkColumn = $conn->query("SHOW COLUMNS FROM products LIKE 'image'");
        
        if ($checkColumn->rowCount() == 0) {
            // Add image column to products table
            $sql = "ALTER TABLE products ADD COLUMN image VARCHAR(255) NULL AFTER description";
            
            if ($conn->query($sql)) {
                echo "<p style='color: green;'>✅ Image column added successfully to products table!</p>";
            } else {
                echo "<p style='color: red;'>❌ Error adding image column: " . $conn->error . "</p>";
            }
        } else {
            echo "<p style='color: blue;'>ℹ️ Image column already exists in products table.</p>";
        }
        
        // Show current products table structure
        echo "<h3>Current Products Table Structure:</h3>";
        $columns = $conn->query("SHOW COLUMNS FROM products");
        
        echo "<table border='1' style='border-collapse: collapse; margin: 20px 0;'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
        
        while ($row = $columns->fetch()) {
            echo "<tr>";
            echo "<td>" . $row['Field'] . "</td>";
            echo "<td>" . $row['Type'] . "</td>";
            echo "<td>" . $row['Null'] . "</td>";
            echo "<td>" . $row['Key'] . "</td>";
            echo "<td>" . $row['Default'] . "</td>";
            echo "<td>" . $row['Extra'] . "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
        
        // Test insert with image
        echo "<h3>Testing Product Insert with Image:</h3>";
        $testData = [
            'name' => 'Test Product with Image',
            'description' => 'This is a test product',
            'price' => 99.99,
            'category' => 'Men',
            'stock' => 10,
            'status' => 'active',
            'seller_id' => 1,
            'image' => 'test_image.jpg',
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        // First, let's check if we have a seller user
        $sellerCheck = $conn->query("SELECT id FROM users WHERE role = 'seller' LIMIT 1");
        
        if ($sellerCheck->rowCount() > 0) {
            $seller = $sellerCheck->fetch();
            $testData['seller_id'] = $seller['id'];
            
            // Test the insertRecord function
            try {
                $productId = insertRecord('products', $testData);
                
                if ($productId) {
                    echo "<p style='color: green;'>✅ Test product with image inserted successfully! Product ID: " . $productId . "</p>";
                    
                    // Clean up test product
                    $conn->query("DELETE FROM products WHERE id = " . $productId);
                    echo "<p style='color: blue;'>ℹ️ Test product cleaned up.</p>";
                } else {
                    echo "<p style='color: red;'>❌ Failed to insert test product.</p>";
                }
            } catch (Exception $e) {
                echo "<p style='color: red;'>❌ Exception during test insert: " . $e->getMessage() . "</p>";
            }
        } else {
            echo "<p style='color: orange;'>⚠️ No seller user found. Please create a seller account first.</p>";
        }
        
    } else {
        echo "<p style='color: red;'>❌ Database connection failed.</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>

<p><a href="seller/add-product.php">Go to Add Product Page</a></p>
<p><a href="index.php">Go to Home</a></p>

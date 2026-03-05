<?php
// Add test products to database
session_start();
require_once __DIR__ . '/config/db.php';

// Check if user is logged in as seller or admin
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'seller' && $_SESSION['role'] !== 'admin')) {
    die("You must be logged in as seller or admin to add products.");
}

// Get current user
$currentUser = fetchOne("SELECT * FROM users WHERE id = ?", [$_SESSION['user_id']]);

// Test products data
$testProducts = [
    [
        'name' => 'Classic White T-Shirt',
        'description' => 'Premium quality cotton t-shirt, perfect for everyday wear. Comfortable and stylish.',
        'price' => 299.99,
        'category' => 'Men',
        'stock' => 50,
        'image' => null
    ],
    [
        'name' => 'Denim Jeans',
        'description' => 'Classic fit denim jeans with modern styling. Durable and fashionable.',
        'price' => 899.99,
        'category' => 'Men',
        'stock' => 30,
        'image' => null
    ],
    [
        'name' => 'Summer Dress',
        'description' => 'Beautiful floral summer dress, lightweight and perfect for warm weather.',
        'price' => 599.99,
        'category' => 'Women',
        'stock' => 25,
        'image' => null
    ],
    [
        'name' => 'Leather Handbag',
        'description' => 'Genuine leather handbag with multiple compartments. Elegant and practical.',
        'price' => 1299.99,
        'category' => 'Accessories',
        'stock' => 15,
        'image' => null
    ],
    [
        'name' => 'Running Shoes',
        'description' => 'Comfortable running shoes with excellent cushioning and support.',
        'price' => 799.99,
        'category' => 'Shoes',
        'stock' => 40,
        'image' => null
    ],
    [
        'name' => 'Sunglasses',
        'description' => 'Stylish UV protection sunglasses with polarized lenses.',
        'price' => 399.99,
        'category' => 'Glasses',
        'stock' => 35,
        'image' => null
    ],
    [
        'name' => 'Winter Jacket',
        'description' => 'Warm and stylish winter jacket with water-resistant material.',
        'price' => 1599.99,
        'category' => 'Outerwear',
        'stock' => 20,
        'image' => null
    ],
    [
        'name' => 'Casual Shirt',
        'description' => 'Comfortable casual shirt perfect for office and casual outings.',
        'price' => 499.99,
        'category' => 'Men',
        'stock' => 45,
        'image' => null
    ]
];

echo "<h2>Adding Test Products...</h2>";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    foreach ($testProducts as $product) {
        $productData = [
            'seller_id' => $_SESSION['user_id'],
            'name' => $product['name'],
            'description' => $product['description'],
            'price' => $product['price'],
            'category' => $product['category'],
            'stock' => $product['stock'],
            'status' => 'active'
        ];
        
        $productId = insertRecord('products', $productData);
        
        if ($productId) {
            echo "<p style='color: green;'>✓ Added: " . htmlspecialchars($product['name']) . " (ID: $productId)</p>";
        } else {
            echo "<p style='color: red;'>✗ Failed to add: " . htmlspecialchars($product['name']) . "</p>";
        }
    }
    
    echo "<h3 style='color: green;'>Test products added successfully!</h3>";
    echo "<p><a href='public/collection.php'>View Collection</a> | <a href='public/index.php'>Go to Homepage</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>

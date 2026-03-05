<?php
// Collection Page - Display all products
session_start();
require_once __DIR__ . '/config/db.php';

// Get all products from database
try {
    $products = fetchAll("SELECT p.*, u.name as seller_name FROM products p JOIN users u ON p.seller_id = u.id WHERE p.status = 'active' ORDER BY p.created_at DESC");
} catch (Exception $e) {
    $products = [];
    $error = "Database error: " . $e->getMessage();
}

// Get categories for filtering
$categories = ['Men', 'Women', 'Accessories', 'Outerwear', 'Shoes', 'Glasses'];

// Get current category filter
$currentCategory = sanitizeInput($_GET['category'] ?? '');

// Filter products by category if selected
if ($currentCategory && in_array($currentCategory, $categories)) {
    $products = array_filter($products, function($product) use ($currentCategory) {
        return $product['category'] === $currentCategory;
    });
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Collection | FashionHub</title>
    <link rel="stylesheet" href="public/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.css">
    <style>
        .collection-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 0;
            text-align: center;
        }
        
        .collection-header h1 {
            font-size: 48px;
            margin-bottom: 20px;
        }
        
        .collection-header p {
            font-size: 18px;
            opacity: 0.9;
        }
        
        .filter-section {
            padding: 40px 0;
            background: #f8f9fa;
        }
        
        .filter-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .category-filters {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .category-btn {
            padding: 10px 20px;
            border: 2px solid #667eea;
            background: white;
            color: #667eea;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            font-weight: 500;
        }
        
        .category-btn:hover,
        .category-btn.active {
            background: #667eea;
            color: white;
        }
        
        .products-section {
            padding: 60px 0;
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        
        .product-image {
            width: 100%;
            height: 300px;
            object-fit: cover;
            background: #f8f9fa;
        }
        
        .product-info {
            padding: 20px;
        }
        
        .product-name {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #333;
        }
        
        .product-price {
            font-size: 24px;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 10px;
        }
        
        .product-category {
            display: inline-block;
            background: #e3f2fd;
            color: #1976d2;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
            margin-bottom: 10px;
        }
        
        .product-seller {
            color: #666;
            font-size: 14px;
            margin-bottom: 15px;
        }
        
        .product-actions {
            display: flex;
            gap: 10px;
        }
        
        .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
            flex: 1;
            text-align: center;
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
        }
        
        .btn-primary:hover {
            background: #5a6fd8;
        }
        
        .btn-secondary {
            background: #f8f9fa;
            color: #333;
            border: 1px solid #ddd;
        }
        
        .btn-secondary:hover {
            background: #e9ecef;
        }
        
        .no-products {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }
        
        .no-products i {
            font-size: 64px;
            color: #ccc;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <section class="collection-header">
        <div class="container">
            <h1>Our Collection</h1>
            <p>Discover our latest fashion trends and styles</p>
        </div>
    </section>
    
    <section class="filter-section">
        <div class="filter-container">
            <div class="category-filters">
                <a href="collection.php" class="category-btn <?php echo !$currentCategory ? 'active' : ''; ?>">
                    All Products
                </a>
                <?php foreach ($categories as $category): ?>
                    <a href="collection.php?category=<?php echo urlencode($category); ?>" 
                       class="category-btn <?php echo $currentCategory === $category ? 'active' : ''; ?>">
                        <?php echo htmlspecialchars($category); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    
    <section class="products-section">
        <div class="products-grid">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <div class="product-image-container">
                            <?php if ($product['image']): ?>
                                <img src="public/assets/images/products/<?php echo htmlspecialchars($product['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                     class="product-image">
                            <?php else: ?>
                                <img src="public/assets/images/placeholder-product.jpg" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                     class="product-image">
                            <?php endif; ?>
                        </div>
                        <div class="product-info">
                            <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <div class="product-price">₹<?php echo number_format($product['price'], 2); ?></div>
                            <div class="product-category"><?php echo htmlspecialchars($product['category']); ?></div>
                            <div class="product-seller">Sold by: <?php echo htmlspecialchars($product['seller_name']); ?></div>
                            <div class="product-actions">
                                <a href="#" class="btn btn-primary">
                                    <i class="ri-shopping-cart-line"></i> Add to Cart
                                </a>
                                <a href="#" class="btn btn-secondary">
                                    <i class="ri-heart-line"></i> Wishlist
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-products">
                    <i class="ri-shopping-bag-line"></i>
                    <h3>No products found</h3>
                    <p>Check back later for new arrivals!</p>
                </div>
            <?php endif; ?>
        </div>
    </section>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>

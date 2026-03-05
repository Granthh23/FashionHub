<?php
// Collection Page - Display all products
session_start();
require_once __DIR__ . '/../config/db.php';

// Clear any existing session messages to prevent display
unset($_SESSION['error']);
unset($_SESSION['errors']);
unset($_SESSION['success']);
unset($_SESSION['old_input']);

// Get all products from database
try {
    $products = fetchAll("SELECT p.*, u.name as seller_name FROM products p JOIN users u ON p.seller_id = u.id WHERE p.status = 'active' ORDER BY p.created_at DESC");
    error_log("Collection page - Found " . count($products) . " products");
} catch (Exception $e) {
    $products = [];
    $error = "Database error: " . $e->getMessage();
    error_log("Collection page error: " . $e->getMessage());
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
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.css">
    <style>
        .collection-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
        }
        
        .collection-header h1 {
            font-size: 48px;
            margin-bottom: 20px;
        }
        
        .collection-header p {
            font-size: 18px;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .filter-section {
            background: #f8f9fa;
            padding: 40px 0;
            border-bottom: 1px solid #e1e5e9;
        }
        
        .filter-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .category-filters {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .category-btn {
            padding: 12px 24px;
            background: white;
            border: 2px solid #e1e5e9;
            border-radius: 25px;
            text-decoration: none;
            color: #666;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .category-btn:hover {
            border-color: #667eea;
            color: #667eea;
        }
        
        .category-btn.active {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }
        
        .products-section {
            padding: 80px 0;
            background: white;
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
            position: relative;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        
        .product-image {
            width: 100%;
            height: 300px;
            object-fit: cover;
            background: #e9ecef;
        }
        
        .no-products {
            text-align: center;
            padding: 80px 20px;
            color: #666;
        }
        
        .no-products i {
            font-size: 64px;
            color: #ccc;
            margin-bottom: 20px;
        }
        
        .no-products h3 {
            font-size: 24px;
            margin-bottom: 15px;
        }
        
        .no-products p {
            font-size: 16px;
            margin-bottom: 30px;
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
        }
        
        /* Hide any potential error messages */
        .alert, .error, .success-message, .error-message {
            display: none !important;
        }
        
        .product-image-link {
            display: block;
            text-decoration: none;
            transition: transform 0.3s;
        }
        
        .product-image-link:hover {
            transform: scale(1.05);
        }
        
        .product-name-link {
            color: #333;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .product-name-link:hover {
            color: #667eea;
        }
        
        @media (max-width: 768px) {
            .products-grid {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 20px;
            }
            
            .category-filters {
                gap: 10px;
            }
            
            .category-btn {
                padding: 10px 20px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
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
                        <a href="product-details.php?id=<?php echo $product['id']; ?>" class="product-image-link">
                            <?php if ($product['image']): ?>
                                <img src="assets/images/products/<?php echo htmlspecialchars($product['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                     class="product-image">
                            <?php else: ?>
                                <img src="assets/Images/product-<?php echo ((array_search($product['id'], array_column($products, 'id')) % 8) + 1); ?>.jpg" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                     class="product-image">
                            <?php endif; ?>
                        </a>
                        <div class="product-info">
                            <h3 class="product-name"><a href="product-details.php?id=<?php echo $product['id']; ?>" class="product-name-link"><?php echo htmlspecialchars($product['name']); ?></a></h3>
                            <div class="product-price">₹<?php echo number_format($product['price'], 2); ?></div>
                            <div class="product-category"><?php echo htmlspecialchars($product['category']); ?></div>
                            <div class="product-seller">Sold by: <?php echo htmlspecialchars($product['seller_name']); ?></div>
                            <div class="product-actions">
                                <a href="#" class="btn btn-primary" onclick="quickBuy(<?php echo $product['id']; ?>)">
                                    <i class="ri-bolt-line"></i> Quick Buy
                                </a>
                                <a href="#" class="btn btn-secondary" onclick="addToWishlist(<?php echo $product['id']; ?>)">
                                    <i class="ri-heart-line"></i> Wishlist
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-products">
                    <i class="ri-shopping-bag-line"></i>
                    <h3>No Products Available</h3>
                    <p>There are currently no products in our collection. Please check back later or contact our sellers to add products.</p>
                    <div style="margin-top: 20px;">
                        <a href="../seller/add-product.php" class="btn btn-primary">
                            <i class="ri-add-line"></i> Add Product as Seller
                        </a>
                        <a href="index.php" class="btn btn-secondary">
                            <i class="ri-home-line"></i> Go to Homepage
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
    
    <?php include '../includes/footer.php'; ?>
    
    <script>
        function viewProduct(productId) {
            window.location.href = 'product-details.php?id=' + productId;
        }
        
        function quickBuy(productId) {
            fetch('cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `add_to_cart=1&product_id=${productId}&quantity=1`
            }).then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'checkout.php';
                } else {
                    alert('Failed to add product to cart');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error adding product to cart');
            });
        }
        
        function addToWishlist(productId) {
            if (!localStorage.getItem('wishlist')) {
                localStorage.setItem('wishlist', JSON.stringify([]));
            }
            
            let wishlist = JSON.parse(localStorage.getItem('wishlist'));
            if (!wishlist.includes(productId)) {
                wishlist.push(productId);
                localStorage.setItem('wishlist', JSON.stringify(wishlist));
                alert('Product added to wishlist!');
            } else {
                alert('Product already in wishlist!');
            }
        }
    </script>
</body>
</html>

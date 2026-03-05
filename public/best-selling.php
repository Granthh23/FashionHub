<?php
// Best Selling Products Page
session_start();
require_once __DIR__ . '/../config/db.php';

// Get best selling products from database (products with highest order counts)
try {
    $bestSellers = fetchAll("
        SELECT p.*, u.name as seller_name, COUNT(oi.product_id) as order_count
        FROM products p 
        LEFT JOIN order_items oi ON p.id = oi.product_id
        LEFT JOIN orders o ON oi.order_id = o.id
        JOIN users u ON p.seller_id = u.id
        WHERE p.status = 'active' 
        GROUP BY p.id
        ORDER BY order_count DESC, p.created_at DESC
        LIMIT 12
    ");
} catch (Exception $e) {
    $bestSellers = fetchAll("SELECT p.*, u.name as seller_name FROM products p JOIN users u ON p.seller_id = u.id WHERE p.status = 'active' ORDER BY RAND() LIMIT 12");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Best Selling | FashionHub</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.css">
    <style>
        .best-selling-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
        }
        
        .best-selling-header h1 {
            font-size: 48px;
            margin-bottom: 20px;
        }
        
        .best-selling-header p {
            font-size: 18px;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .products-section {
            padding: 80px 0;
            background: #f8f9fa;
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
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        
        .best-seller-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #ff6b6b;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            z-index: 10;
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
            padding: 80px 20px;
            color: #666;
        }
        
        .no-products i {
            font-size: 64px;
            color: #ccc;
            margin-bottom: 20px;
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
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <section class="best-selling-header">
        <div class="container">
            <h1>Best Selling Products</h1>
            <p>Discover our most popular items loved by customers worldwide</p>
        </div>
    </section>
    
    <section class="products-section">
        <div class="products-grid">
            <?php if (!empty($bestSellers)): ?>
                <?php foreach ($bestSellers as $index => $product): ?>
                    <div class="product-card">
                        <div class="best-seller-badge">
                            <i class="ri-fire-line"></i> Best Seller
                        </div>
                        <a href="product-details.php?id=<?php echo $product['id']; ?>" class="product-image-link">
                            <?php if ($product['image']): ?>
                                <img src="assets/images/products/<?php echo htmlspecialchars($product['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                     class="product-image">
                            <?php else: ?>
                                <img src="assets/Images/product-<?php echo (($index % 8) + 1); ?>.jpg" 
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
                    <h3>No best sellers found</h3>
                    <p>Check back later for our top-selling products!</p>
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
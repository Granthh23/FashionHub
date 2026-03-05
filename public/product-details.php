<?php
// Product Details Page
session_start();
require_once __DIR__ . '/../config/db.php';

// Get product ID from URL
$productId = sanitizeInput($_GET['id'] ?? '');

if (empty($productId) || !is_numeric($productId)) {
    header("Location: index.php");
    exit();
}

// Get product details
try {
    $product = fetchOne("
        SELECT p.*, u.name as seller_name, u.email as seller_email 
        FROM products p 
        JOIN users u ON p.seller_id = u.id 
        WHERE p.id = ? AND p.status = 'active'
    ", [$productId]);
    
    if (!$product) {
        header("Location: index.php");
        exit();
    }
    
    // Get related products (same category)
    $relatedProducts = fetchAll("
        SELECT p.*, u.name as seller_name 
        FROM products p 
        JOIN users u ON p.seller_id = u.id 
        WHERE p.category = ? AND p.id != ? AND p.status = 'active' 
        ORDER BY RAND() 
        LIMIT 4
    ", [$product['category'], $productId]);
    
} catch (Exception $e) {
    $product = null;
    $relatedProducts = [];
}

// Handle add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $quantity = intval($_POST['quantity'] ?? 1);
    
    // Initialize cart session if not exists
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // Add product to cart
    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$productId] = [
            'id' => $productId,
            'name' => $product['name'],
            'price' => $product['price'],
            'quantity' => $quantity,
            'image' => $product['image']
        ];
    }
    
    $_SESSION['success'] = "Product added to cart successfully!";
    header("Location: cart.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> | FashionHub</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.css">
    <style>
        .product-details-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .breadcrumb {
            margin-bottom: 30px;
            padding: 15px 0;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
        }
        
        .breadcrumb a {
            color: #667eea;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .breadcrumb a:hover {
            color: #5a6fd8;
        }
        
        .breadcrumb span {
            color: #999;
        }
        
        .product-main {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            margin-bottom: 60px;
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        }
        
        .product-images {
            position: relative;
        }
        
        .main-image {
            width: 100%;
            height: 600px;
            object-fit: cover;
            border-radius: 15px;
            background: #f8f9fa;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .main-image:hover {
            transform: scale(1.02);
        }
        
        .product-info {
            padding: 20px 0;
        }
        
        .product-category {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 8px 20px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .product-title {
            font-size: 42px;
            font-weight: 800;
            color: #2c3e50;
            margin-bottom: 20px;
            line-height: 1.2;
        }
        
        .product-price {
            font-size: 36px;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .price-original {
            font-size: 24px;
            color: #999;
            text-decoration: line-through;
        }
        
        .product-meta {
            display: flex;
            gap: 30px;
            margin-bottom: 30px;
            font-size: 16px;
            color: #666;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 12px;
        }
        
        .product-meta-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .product-meta-item i {
            color: #667eea;
            font-size: 20px;
        }
        
        .stock-info {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 25px;
            padding: 15px 20px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
        }
        
        .stock-available {
            background: #d4edda;
            color: #155724;
        }
        
        .stock-low {
            background: #fff3cd;
            color: #856404;
        }
        
        .stock-out {
            background: #f8d7da;
            color: #721c24;
        }
        
        .product-description {
            color: #666;
            line-height: 1.8;
            margin-bottom: 35px;
            font-size: 16px;
            padding: 25px;
            background: #f8f9fa;
            border-radius: 12px;
            border-left: 4px solid #667eea;
        }
        
        .product-actions {
            display: grid;
            grid-template-columns: auto auto auto;
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .quantity-selector {
            display: flex;
            align-items: center;
            border: 2px solid #e1e5e9;
            border-radius: 12px;
            overflow: hidden;
            background: white;
        }
        
        .quantity-btn {
            background: #f8f9fa;
            border: none;
            padding: 15px 20px;
            cursor: pointer;
            font-size: 18px;
            transition: all 0.3s;
            color: #667eea;
        }
        
        .quantity-btn:hover {
            background: #667eea;
            color: white;
        }
        
        .quantity-input {
            border: none;
            width: 80px;
            text-align: center;
            font-size: 18px;
            font-weight: 600;
            padding: 15px 0;
        }
        
        .btn {
            padding: 15px 30px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary {
            background: #f8f9fa;
            color: #333;
            border: 2px solid #e1e5e9;
        }
        
        .btn-secondary:hover {
            background: #e9ecef;
            border-color: #667eea;
            color: #667eea;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #ff6b6b 0%, #ff5252 100%);
            color: white;
            box-shadow: 0 5px 20px rgba(255, 107, 107, 0.3);
        }
        
        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(255, 107, 107, 0.4);
        }
        
        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none !important;
        }
        
        .related-products {
            margin-top: 60px;
        }
        
        .section-title {
            font-size: 36px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 40px;
            text-align: center;
            position: relative;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 2px;
        }
        
        .related-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }
        
        .related-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: all 0.3s;
            position: relative;
        }
        
        .related-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        
        .related-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            transition: transform 0.3s;
        }
        
        .related-card:hover .related-image {
            transform: scale(1.1);
        }
        
        .related-info {
            padding: 25px;
        }
        
        .related-name {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 12px;
            color: #2c3e50;
        }
        
        .related-price {
            font-size: 24px;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 20px;
        }
        
        .related-actions {
            display: flex;
            gap: 12px;
        }
        
        .btn-sm {
            padding: 10px 20px;
            font-size: 14px;
        }
        
        .alert {
            padding: 20px 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .alert-success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
            border-left: 4px solid #28a745;
        }
        
        .alert-success i {
            font-size: 24px;
            color: #28a745;
        }
        
        @media (max-width: 1024px) {
            .product-main {
                grid-template-columns: 1fr;
                gap: 40px;
                padding: 30px;
            }
            
            .main-image {
                height: 400px;
            }
            
            .product-title {
                font-size: 32px;
            }
            
            .product-actions {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
        }
        
        @media (max-width: 768px) {
            .product-details-container {
                padding: 10px;
            }
            
            .product-main {
                padding: 20px;
            }
            
            .main-image {
                height: 300px;
            }
            
            .product-title {
                font-size: 28px;
            }
            
            .product-price {
                font-size: 28px;
            }
            
            .product-meta {
                flex-direction: column;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="product-details-container">
        <div class="breadcrumb">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="collection.php">Collection</a>
            <span>/</span>
            <span><?php echo htmlspecialchars($product['name']); ?></span>
        </div>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        
        <div class="product-main">
            <div class="product-images">
                <?php if ($product['image']): ?>
                    <img src="assets/images/products/<?php echo htmlspecialchars($product['image']); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>" 
                         class="main-image">
                <?php else: ?>
                    <img src="assets/Images/product-1.jpg" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>" 
                         class="main-image">
                <?php endif; ?>
            </div>
            
            <div class="product-info">
                <div class="product-category"><?php echo htmlspecialchars($product['category']); ?></div>
                <h1 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h1>
                
                <div class="product-price">₹<?php echo number_format($product['price'], 2); ?></div>
                
                <div class="product-meta">
                    <div class="product-meta-item">
                        <i class="ri-store-line"></i>
                        <span><?php echo htmlspecialchars($product['seller_name']); ?></span>
                    </div>
                    <div class="product-meta-item">
                        <i class="ri-star-line"></i>
                        <span>4.5 (128 reviews)</span>
                    </div>
                </div>
                
                <div class="stock-info">
                    <?php if ($product['stock'] > 10): ?>
                        <i class="ri-check-line"></i>
                        <span>In Stock (<?php echo $product['stock']; ?> available)</span>
                    <?php elseif ($product['stock'] > 0): ?>
                        <i class="ri-alert-line stock-low"></i>
                        <span>Only <?php echo $product['stock']; ?> left in stock</span>
                    <?php else: ?>
                        <i class="ri-close-line stock-out"></i>
                        <span>Out of Stock</span>
                    <?php endif; ?>
                </div>
                
                <div class="product-description">
                    <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                </div>
                
                <form method="POST" action="">
                    <div class="product-actions">
                        <div class="quantity-selector">
                            <button type="button" class="quantity-btn" onclick="changeQuantity(-1)">-</button>
                            <input type="number" name="quantity" class="quantity-input" value="1" min="1" max="<?php echo $product['stock']; ?>" id="quantity">
                            <button type="button" class="quantity-btn" onclick="changeQuantity(1)">+</button>
                        </div>
                        
                        <button type="submit" name="add_to_cart" class="btn btn-primary" <?php echo $product['stock'] <= 0 ? 'disabled' : ''; ?>>
                            <i class="ri-shopping-cart-line"></i> Add to Cart
                        </button>
                        
                        <button type="button" class="btn btn-secondary" onclick="quickBuy()">
                            <i class="ri-bolt-line"></i> Quick Buy
                        </button>
                        
                        <button type="button" class="btn btn-danger" onclick="addToWishlist(<?php echo $product['id']; ?>)">
                            <i class="ri-heart-line"></i> Wishlist
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <?php if (!empty($relatedProducts)): ?>
            <div class="related-products">
                <h2 class="section-title">Related Products</h2>
                <div class="related-grid">
                    <?php foreach ($relatedProducts as $index => $related): ?>
                        <div class="related-card">
                            <?php if ($related['image']): ?>
                                <img src="assets/images/products/<?php echo htmlspecialchars($related['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($related['name']); ?>" 
                                     class="related-image">
                            <?php else: ?>
                                <img src="assets/Images/product-<?php echo (($index % 8) + 1); ?>.jpg" 
                                     alt="<?php echo htmlspecialchars($related['name']); ?>" 
                                     class="related-image">
                            <?php endif; ?>
                            <div class="related-info">
                                <h3 class="related-name"><?php echo htmlspecialchars($related['name']); ?></h3>
                                <div class="related-price">₹<?php echo number_format($related['price'], 2); ?></div>
                                <div class="related-actions">
                                    <a href="product-details.php?id=<?php echo $related['id']; ?>" class="btn btn-primary btn-sm">
                                        <i class="ri-eye-line"></i> View
                                    </a>
                                    <button class="btn btn-secondary btn-sm" onclick="quickAddToCart(<?php echo $related['id']; ?>)">
                                        <i class="ri-shopping-cart-line"></i> Add
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <?php include '../includes/footer.php'; ?>
    
    <script>
        function changeQuantity(change) {
            const quantityInput = document.getElementById('quantity');
            const currentValue = parseInt(quantityInput.value);
            const newValue = currentValue + change;
            const maxValue = parseInt(quantityInput.max);
            
            if (newValue >= 1 && newValue <= maxValue) {
                quantityInput.value = newValue;
            }
        }
        
        function quickBuy() {
            // Add to cart and redirect to checkout
            const form = document.querySelector('form');
            const formData = new FormData(form);
            
            fetch('product-details.php', {
                method: 'POST',
                body: formData
            }).then(() => {
                window.location.href = 'checkout.php';
            });
        }
        
        function addToWishlist(productId) {
            // Add to wishlist functionality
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
        
        function quickAddToCart(productId) {
            // Quick add to cart for related products
            fetch('cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `add_to_cart=1&product_id=${productId}&quantity=1`
            }).then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Product added to cart!');
                    updateCartCount();
                }
            });
        }
        
        function updateCartCount() {
            fetch('cart.php?action=count')
                .then(response => response.json())
                .then(data => {
                    const cartCountElements = document.querySelectorAll('.cart-count');
                    cartCountElements.forEach(element => {
                        element.textContent = data.count || 0;
                    });
                });
        }
    </script>
</body>
</html>

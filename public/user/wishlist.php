<?php
// User Wishlist Page
session_start();
require_once __DIR__ . '/../../config/db.php';

// Check if user is logged in and is customer
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../../auth/login.php");
    exit();
}

// Get current user
$currentUser = fetchOne("SELECT * FROM users WHERE id = ?", [$_SESSION['user_id']]);
$userId = $currentUser['id'];

// Get wishlist items (for now, we'll use session-based wishlist)
$wishlistItems = isset($_SESSION['wishlist']) ? $_SESSION['wishlist'] : [];

// Get product details for wishlist items
$wishlistProducts = [];
if (!empty($wishlistItems)) {
    $placeholders = str_repeat('?,', count($wishlistItems) - 1) . '?';
    $wishlistProducts = fetchAll("
        SELECT p.*, u.name as seller_name 
        FROM products p 
        JOIN users u ON p.seller_id = u.id 
        WHERE p.id IN ($placeholders) AND p.status = 'active'
    ", $wishlistItems);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wishlist | FashionHub</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.css">
    <style>
        .dashboard-container {
            display: flex;
            min-height: 100vh;
            background: #f8f9fa;
        }
        
        .sidebar {
            width: 250px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
        }
        
        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
            font-weight: 600;
        }
        
        .sidebar-menu {
            padding: 20px 0;
        }
        
        .menu-item {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
            font-weight: 500;
            gap: 10px;
        }
        
        .menu-item:hover {
            background: rgba(255,255,255,0.1);
            border-left-color: white;
            transform: translateX(5px);
        }
        
        .menu-item.active {
            background: rgba(255,255,255,0.2);
            border-left-color: white;
        }
        
        .menu-item i {
            font-size: 18px;
            width: 20px;
            text-align: center;
        }
        
        .main-content {
            flex: 1;
            margin-left: 260px;
            padding: 20px;
            width: calc(100% - 260px);
        }
        
        .top-header {
            background: white;
            padding: 15px 30px;
            border-bottom: 1px solid #e1e5e9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .page-title {
            font-size: 24px;
            font-weight: 600;
            color: #333;
            margin: 0;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
        
        .content-area {
            padding: 20px;
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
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
        
        .wishlist-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #ff6b6b;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
        }
        
        .product-image {
            width: 100%;
            height: 250px;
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
        
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background: #c82333;
        }
        
        .no-data {
            text-align: center;
            padding: 80px;
            color: #666;
        }
        
        .no-data i {
            font-size: 64px;
            color: #ccc;
            margin-bottom: 20px;
        }
        
        .wishlist-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .wishlist-count {
            background: #667eea;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <i class="ri-shopping-bag-line"></i>
                    <span>FashionHub</span>
                </div>
            </div>
            
            <nav class="sidebar-menu">
                <a href="dashboard.php" class="menu-item">
                    <i class="ri-dashboard-line"></i> Dashboard
                </a>
                <a href="orders.php" class="menu-item">
                    <i class="ri-file-list-line"></i> My Orders
                </a>
                <a href="wishlist.php" class="menu-item active">
                    <i class="ri-heart-line"></i> Wishlist
                </a>
                <a href="profile.php" class="menu-item">
                    <i class="ri-user-line"></i> Profile
                </a>
            </nav>
        </aside>
        
        <main class="main-content">
            <header class="top-header">
                <h1 class="page-title">My Wishlist</h1>
                
                <div class="user-info">
                    <span>Welcome, <?php echo htmlspecialchars($currentUser['name']); ?></span>
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($currentUser['name'], 0, 1)); ?>
                    </div>
                    <a href="../index.php" class="btn btn-primary">
                        <i class="ri-home-line"></i> Back to Shop
                    </a>
                </div>
            </header>
            
            <div class="content-area">
                <div class="wishlist-header">
                    <h3>Saved Items</h3>
                    <div class="wishlist-count">
                        <i class="ri-heart-line"></i> <?php echo count($wishlistProducts); ?> items
                    </div>
                </div>
                
                <?php if (!empty($wishlistProducts)): ?>
                    <div class="products-grid">
                        <?php foreach ($wishlistProducts as $index => $product): ?>
                            <div class="product-card">
                                <div class="wishlist-badge">
                                    <i class="ri-heart-fill"></i>
                                </div>
                                <div class="product-image-container">
                                    <?php if ($product['image']): ?>
                                        <img src="../assets/images/products/<?php echo htmlspecialchars($product['image']); ?>" 
                                             alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                             class="product-image">
                                    <?php else: ?>
                                        <img src="../assets/Images/product-<?php echo (($index % 8) + 1); ?>.jpg" 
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
                                        <a href="#" class="btn btn-primary" onclick="viewProduct(<?php echo $product['id']; ?>)">
                                            <i class="ri-eye-line"></i> View Product
                                        </a>
                                        <a href="#" class="btn btn-danger" onclick="removeFromWishlist(<?php echo $product['id']; ?>)">
                                            <i class="ri-heart-line"></i> Remove
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="no-data">
                        <i class="ri-heart-line"></i>
                        <h3>Your wishlist is empty</h3>
                        <p>Start adding items you love to your wishlist!</p>
                        <a href="../index.php" class="btn btn-primary">
                            <i class="ri-shopping-bag-line"></i> Start Shopping
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
    
    <script>
        function viewProduct(productId) {
            // Redirect to product details page
            window.location.href = '../product-details.php?id=' + productId;
        }
        
        function removeFromWishlist(productId) {
            // Remove from wishlist (session-based for now)
            if (confirm('Are you sure you want to remove this item from your wishlist?')) {
                // This would typically make an AJAX call to remove from database
                alert('Product removed from wishlist!');
                location.reload();
            }
        }
    </script>
</body>
</html>

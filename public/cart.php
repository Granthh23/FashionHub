<?php
// Start session and include database configuration
session_start();
require_once __DIR__ . '/../config/db.php';

// Handle AJAX request for cart count
if (isset($_GET['action']) && $_GET['action'] === 'count') {
    $cartCount = 0;
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $cartCount += $item['quantity'];
        }
    }
    header('Content-Type: application/json');
    echo json_encode(['count' => $cartCount]);
    exit();
}

// Handle add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $productId = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity'] ?? 1);
    
    if ($productId > 0 && $quantity > 0) {
        // Get product details
        $product = fetchOne("SELECT * FROM products WHERE id = ? AND status = 'active'", [$productId]);
        
        if ($product && $product['stock'] >= $quantity) {
            // Initialize cart if not exists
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
                    'image' => $product['image'],
                    'quantity' => $quantity
                ];
            }
            
            // Check if this is an AJAX request
            if (isset($_POST['add_to_cart']) && $_POST['add_to_cart'] === '1') {
                header('Content-Type: application/json');
                echo json_encode(['success' => true, 'message' => 'Product added to cart successfully!']);
                exit();
            }
            
            $_SESSION['success'] = "Product added to cart successfully!";
        } else {
            // Check if this is an AJAX request
            if (isset($_POST['add_to_cart']) && $_POST['add_to_cart'] === '1') {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Product not available or insufficient stock!']);
                exit();
            }
            
            $_SESSION['error'] = "Product not available or insufficient stock!";
        }
    }
    
    // Redirect back to referring page or home
    $redirect = $_SERVER['HTTP_REFERER'] ?? 'index.php';
    header("Location: $redirect");
    exit();
}

// Handle remove from cart
if (isset($_GET['remove']) && is_numeric($_GET['remove'])) {
    $productId = intval($_GET['remove']);
    if (isset($_SESSION['cart'][$productId])) {
        unset($_SESSION['cart'][$productId]);
        $_SESSION['success'] = "Product removed from cart!";
    }
    header("Location: cart.php");
    exit();
}

// Handle update cart quantity
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    if (isset($_SESSION['cart'])) {
        foreach ($_POST['quantities'] as $productId => $quantity) {
            $productId = intval($productId);
            $quantity = intval($quantity);
            
            if ($quantity > 0) {
                // Check stock availability
                $product = fetchOne("SELECT stock FROM products WHERE id = ?", [$productId]);
                if ($product && $product['stock'] >= $quantity) {
                    $_SESSION['cart'][$productId]['quantity'] = $quantity;
                } else {
                    $_SESSION['error'] = "Insufficient stock for product ID: $productId";
                }
            } else {
                unset($_SESSION['cart'][$productId]);
            }
        }
        $_SESSION['success'] = "Cart updated successfully!";
    }
    header("Location: cart.php");
    exit();
}

// Get cart items for display
$cartItems = [];
$totalAmount = 0;

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartItems[] = $item;
        $totalAmount += $item['price'] * $item['quantity'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart | FashionHub</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.css">
    <style>
        .cart-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .cart-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .cart-header h1 {
            font-size: 36px;
            color: #333;
            margin-bottom: 10px;
        }
        
        .cart-table {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            overflow: hidden;
            margin-bottom: 30px;
        }
        
        .cart-table table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .cart-table th,
        .cart-table td {
            padding: 20px;
            text-align: left;
            border-bottom: 1px solid #e1e5e9;
        }
        
        .cart-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
        }
        
        .product-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .product-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }
        
        .product-details h3 {
            margin: 0 0 5px 0;
            font-size: 16px;
            color: #333;
        }
        
        .product-details p {
            margin: 0;
            color: #666;
            font-size: 14px;
        }
        
        .quantity-input {
            width: 80px;
            padding: 8px;
            border: 1px solid #e1e5e9;
            border-radius: 6px;
            text-align: center;
        }
        
        .remove-btn {
            background: none;
            border: none;
            color: #f44336;
            cursor: pointer;
            font-size: 18px;
            transition: color 0.3s;
        }
        
        .remove-btn:hover {
            color: #da190b;
        }
        
        .cart-summary {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 30px;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 16px;
        }
        
        .summary-row.total {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            padding-top: 15px;
            border-top: 2px solid #e1e5e9;
        }
        
        .checkout-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
            margin-top: 20px;
        }
        
        .checkout-btn:hover {
            transform: translateY(-2px);
        }
        
        .empty-cart {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .empty-cart i {
            font-size: 64px;
            color: #ccc;
            margin-bottom: 20px;
        }
        
        .empty-cart h2 {
            color: #666;
            margin-bottom: 20px;
        }
        
        .continue-shopping {
            display: inline-block;
            padding: 12px 24px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            transition: background 0.3s;
        }
        
        .continue-shopping:hover {
            background: #5a6fd8;
        }
        
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: #e8f5e8;
            border: 1px solid #c8e6c9;
            color: #2e7d32;
        }
        
        .alert-error {
            background: #ffebee;
            border: 1px solid #ffcdd2;
            color: #c62828;
        }
    </style>
</head>
<body>

<?php include("../includes/header.php"); ?>

<div class="cart-container">
    <div class="cart-header">
        <h1>Shopping Cart</h1>
    </div>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?php 
                echo $_SESSION['success']; 
                unset($_SESSION['success']);
            ?>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error">
            <?php 
                echo $_SESSION['error']; 
                unset($_SESSION['error']);
            ?>
        </div>
    <?php endif; ?>
    
    <?php if (empty($cartItems)): ?>
        <div class="empty-cart">
            <i class="ri-shopping-cart-line"></i>
            <h2>Your cart is empty</h2>
            <p>Looks like you haven't added any products to your cart yet.</p>
            <a href="index.php" class="continue-shopping">
                <i class="ri-arrow-left-line"></i> Continue Shopping
            </a>
        </div>
    <?php else: ?>
        <div class="cart-table">
            <form method="POST" action="">
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cartItems as $item): ?>
                            <tr>
                                <td>
                                    <div class="product-info">
                                        <img src="<?php echo htmlspecialchars($item['image_url'] ?? 'assets/Images/product-1.jpg'); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="product-image">
                                        <div class="product-details">
                                            <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                                            <p><?php echo htmlspecialchars($item['category'] ?? 'Fashion'); ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td>₹<?php echo number_format($item['price'], 2); ?></td>
                                <td>
                                    <input type="number" name="quantities[<?php echo $item['id']; ?>]" value="<?php echo $item['quantity']; ?>" min="1" max="99" class="quantity-input">
                                </td>
                                <td>₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                <td>
                                    <a href="cart.php?remove=<?php echo $item['id']; ?>" class="remove-btn" onclick="return confirm('Remove this item from cart?')">
                                        <i class="ri-delete-bin-line"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <div style="padding: 20px; text-align: right;">
                    <button type="submit" name="update_cart" class="btn btn-primary">
                        <i class="ri-refresh-line"></i> Update Cart
                    </button>
                </div>
            </form>
        </div>
        
        <div class="cart-summary">
            <div class="summary-row">
                <span>Subtotal:</span>
                <span>₹<?php echo number_format($totalAmount, 2); ?></span>
            </div>
            <div class="summary-row">
                <span>Shipping:</span>
                <span>Free</span>
            </div>
            <div class="summary-row total">
                <span>Total:</span>
                <span>₹<?php echo number_format($totalAmount, 2); ?></span>
            </div>
            
            <a href="checkout.php" class="checkout-btn">
                <i class="ri-lock-line"></i> Proceed to Checkout
            </a>
        </div>
    <?php endif; ?>
</div>

<?php include("../includes/footer.php"); ?>

</body>
</html>

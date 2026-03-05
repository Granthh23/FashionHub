<?php
// Start session and include database configuration
session_start();
require_once __DIR__ . '/../config/db.php';

// Debug: Log that we've reached the checkout page
error_log("Checkout page accessed");
error_log("Request method: " . $_SERVER['REQUEST_METHOD']);
error_log("POST data: " . json_encode($_POST));

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    error_log("User not logged in, redirecting to login");
    $_SESSION['error'] = "Please login to proceed with checkout.";
    header("Location: ../auth/login.php");
    exit();
}

// Check if cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    error_log("Cart is empty, redirecting to cart page");
    $_SESSION['error'] = "Your cart is empty. Add products before checkout.";
    header("Location: cart.php");
    exit();
}

// Get current user
$currentUser = fetchOne("SELECT * FROM users WHERE id = ?", [$_SESSION['user_id']]);

// Calculate total amount
$totalAmount = 0;
foreach ($_SESSION['cart'] as $item) {
    $totalAmount += $item['price'] * $item['quantity'];
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    error_log("Form submitted with POST data");
    
    // Simple test to see if form is submitting
    if (isset($_POST['test_submit'])) {
        error_log("Test submit field found - form is working!");
    }
    
    $shippingAddress = sanitizeInput($_POST['shipping_address'] ?? '');
    $billingAddress = sanitizeInput($_POST['billing_address'] ?? $shippingAddress);
    $cardNumber = sanitizeInput($_POST['card_number'] ?? '');
    $cardName = sanitizeInput($_POST['card_name'] ?? '');
    $expiryDate = sanitizeInput($_POST['expiry_date'] ?? '');
    $cvv = sanitizeInput($_POST['cvv'] ?? '');
    
    error_log("Form fields - Shipping: " . $shippingAddress . ", Card: " . $cardNumber);
    
    // Basic validation
    $errors = [];
    
    if (empty($shippingAddress)) {
        $errors[] = "Shipping address is required.";
    }
    
    if (empty($cardNumber) || strlen($cardNumber) < 16) {
        $errors[] = "Valid card number is required.";
    }
    
    if (empty($cardName)) {
        $errors[] = "Cardholder name is required.";
    }
    
    if (empty($expiryDate)) {
        $errors[] = "Expiry date is required.";
    }
    
    if (empty($cvv) || strlen($cvv) < 3) {
        $errors[] = "Valid CVV is required.";
    }
    
    error_log("Validation errors: " . json_encode($errors));
    
    if (empty($errors)) {
        error_log("Validation passed, proceeding with order creation");
        try {
            // Get database connection
            $database = new Database();
            $db = $database->getConnection();
            
            if (!$db) {
                throw new Exception("Database connection failed");
            }
            
            // Start transaction
            $db->beginTransaction();
            
            // Create order
            $orderData = [
                'user_id' => $_SESSION['user_id'],
                'total_amount' => $totalAmount,
                'payment_status' => 'paid',
                'order_status' => 'pending',
                'shipping_address' => $shippingAddress,
                'billing_address' => $billingAddress
            ];
            
            $orderId = insertRecord('orders', $orderData);
            
            if ($orderId) {
                // Create order items
                foreach ($_SESSION['cart'] as $item) {
                    $orderItemData = [
                        'order_id' => $orderId,
                        'product_id' => $item['id'],
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                        'total' => $item['price'] * $item['quantity']
                    ];
                    
                    insertRecord('order_items', $orderItemData);
                    
                    // Update product stock
                    executeQuery("UPDATE products SET stock = stock - ? WHERE id = ?", [
                        $item['quantity'], 
                        $item['id']
                    ]);
                }
                
                // Create payment record
                $paymentData = [
                    'order_id' => $orderId,
                    'transaction_id' => 'TXN' . time() . rand(1000, 9999),
                    'amount' => $totalAmount,
                    'status' => 'success',
                    'payment_method' => 'credit_card'
                ];
                
                insertRecord('payments', $paymentData);
                
                // Commit transaction
                $db->commit();
                
                // Clear cart
                unset($_SESSION['cart']);
                
                // Set success message
                $_SESSION['success'] = "Order placed successfully! Your order ID is #" . str_pad($orderId, 6, '0', STR_PAD_LEFT);
                
                // Debug: Log the order ID before redirect
                error_log("Order created successfully with ID: " . $orderId);
                error_log("Redirecting to: order_confirmation.php?order_id=" . $orderId);
                
                // Show success message and redirect
                ?>
                <!DOCTYPE html>
                <html lang="en">
                <head>
                    <meta charset="UTF-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                    <title>Order Placed Successfully | FashionHub</title>
                    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.css">
                    <style>
                        * {
                            margin: 0;
                            padding: 0;
                            box-sizing: border-box;
                        }
                        
                        body {
                            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                            min-height: 100vh;
                            display: flex;
                            justify-content: center;
                            align-items: center;
                            padding: 20px;
                        }
                        
                        .success-container {
                            background: white;
                            border-radius: 20px;
                            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
                            padding: 60px 40px;
                            text-align: center;
                            max-width: 500px;
                            width: 100%;
                            position: relative;
                            overflow: hidden;
                            animation: slideIn 0.6s ease-out;
                        }
                        
                        @keyframes slideIn {
                            from {
                                opacity: 0;
                                transform: translateY(30px);
                            }
                            to {
                                opacity: 1;
                                transform: translateY(0);
                            }
                        }
                        
                        .success-icon {
                            width: 100px;
                            height: 100px;
                            background: linear-gradient(135deg, #4caf50 0%, #45a049 100%);
                            border-radius: 50%;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            margin: 0 auto 30px;
                            font-size: 50px;
                            color: white;
                            box-shadow: 0 10px 30px rgba(76, 175, 80, 0.3);
                            animation: pulse 2s infinite;
                        }
                        
                        @keyframes pulse {
                            0% {
                                transform: scale(1);
                            }
                            50% {
                                transform: scale(1.05);
                            }
                            100% {
                                transform: scale(1);
                            }
                        }
                        
                        .success-title {
                            font-size: 32px;
                            color: #2c3e50;
                            margin-bottom: 15px;
                            font-weight: 700;
                        }
                        
                        .order-number {
                            font-size: 20px;
                            font-weight: 600;
                            color: #667eea;
                            margin-bottom: 20px;
                            padding: 12px 20px;
                            background: #f8f9fa;
                            border-radius: 10px;
                            display: inline-block;
                        }
                        
                        .success-message {
                            color: #666;
                            font-size: 16px;
                            margin-bottom: 30px;
                            line-height: 1.6;
                        }
                        
                        .redirect-info {
                            margin-top: 30px;
                            padding: 20px;
                            background: #e3f2fd;
                            border-radius: 12px;
                            border-left: 4px solid #2196f3;
                        }
                        
                        .redirect-info h3 {
                            color: #1976d2;
                            margin-bottom: 10px;
                            font-size: 18px;
                        }
                        
                        .redirect-info p {
                            color: #666;
                            margin: 0;
                            font-size: 15px;
                        }
                        
                        .countdown {
                            font-weight: 700;
                            color: #f44336;
                            font-size: 18px;
                        }
                        
                        .particles {
                            position: absolute;
                            top: 0;
                            left: 0;
                            width: 100%;
                            height: 100%;
                            pointer-events: none;
                            overflow: hidden;
                        }
                        
                        .particle {
                            position: absolute;
                            background: #4caf50;
                            border-radius: 50%;
                            pointer-events: none;
                            animation: float 3s ease-in-out infinite;
                        }
                        
                        @keyframes float {
                            0%, 100% {
                                transform: translateY(0) rotate(0deg);
                                opacity: 0;
                            }
                            10% {
                                opacity: 1;
                            }
                            90% {
                                opacity: 1;
                            }
                            100% {
                                transform: translateY(-100px) rotate(720deg);
                                opacity: 0;
                            }
                        }
                        
                        @media (max-width: 768px) {
                            .success-container {
                                padding: 40px 20px;
                            }
                            
                            .success-title {
                                font-size: 28px;
                            }
                            
                            .order-number {
                                font-size: 18px;
                            }
                        }
                    </style>
                </head>
                <body>
                    <div class="success-container">
                        <div class="particles" id="particles"></div>
                        
                        <div class="success-icon">
                            <i class="ri-check-line"></i>
                        </div>
                        
                        <h1 class="success-title">Order Placed Successfully!</h1>
                        <div class="order-number">Order #<?php echo str_pad($orderId, 6, '0', STR_PAD_LEFT); ?></div>
                        
                        <p class="success-message">
                            🎉 Thank you for your order! Your payment has been received and your order is now being processed. 
                            You'll receive a confirmation email shortly with your order details.
                        </p>
                        
                        <div class="redirect-info">
                            <h3><i class="ri-time-line"></i> Redirecting to Home Page</h3>
                            <p>You will be redirected to the home page in <span class="countdown" id="countdown">5</span> seconds...</p>
                        </div>
                    </div>
                    
                    <script>
                        // Countdown timer
                        let countdown = 5;
                        const countdownElement = document.getElementById('countdown');
                        
                        function updateCountdown() {
                            countdown--;
                            countdownElement.textContent = countdown;
                            
                            if (countdown <= 0) {
                                window.location.href = 'index.php';
                            }
                        }
                        
                        // Update countdown every second
                        setInterval(updateCountdown, 1000);
                        
                        // Create floating particles
                        function createParticles() {
                            const particlesContainer = document.getElementById('particles');
                            const particleCount = 15;
                            
                            for (let i = 0; i < particleCount; i++) {
                                const particle = document.createElement('div');
                                particle.className = 'particle';
                                
                                // Random size
                                const size = Math.random() * 6 + 2;
                                particle.style.width = size + 'px';
                                particle.style.height = size + 'px';
                                
                                // Random position
                                particle.style.left = Math.random() * 100 + '%';
                                particle.style.bottom = '-10px';
                                
                                // Random animation delay
                                particle.style.animationDelay = Math.random() * 3 + 's';
                                
                                // Random color
                                const colors = ['#4caf50', '#667eea', '#764ba2', '#ff6b6b'];
                                particle.style.background = colors[Math.floor(Math.random() * colors.length)];
                                
                                particlesContainer.appendChild(particle);
                            }
                        }
                        
                        // Initialize particles
                        createParticles();
                    </script>
                </body>
                </html>
                <?php
                exit();
                
            } else {
                throw new Exception("Failed to create order.");
            }
            
        } catch (Exception $e) {
            error_log("Exception during order creation: " . $e->getMessage());
            // Rollback transaction if database connection exists
            if (isset($db) && $db) {
                $db->rollBack();
            }
            $errors[] = "Payment processing failed. Please try again. Error: " . $e->getMessage();
        }
    }
    
    // Store errors in session
    if (!empty($errors)) {
        error_log("Storing errors in session: " . json_encode($errors));
        $_SESSION['errors'] = $errors;
        $_SESSION['old_input'] = $_POST;
    } else {
        error_log("No errors to store");
    }
} else {
    error_log("Not a POST request, showing checkout form");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | FashionHub</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.css">
    <style>
        .checkout-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .checkout-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .checkout-header h1 {
            font-size: 36px;
            color: #333;
            margin-bottom: 10px;
        }
        
        .checkout-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }
        
        .checkout-section {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 30px;
        }
        
        .section-title {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e1e5e9;
            border-radius: 6px;
            font-size: 14px;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .order-summary {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
        }
        
        .summary-item.total {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            padding-top: 10px;
            border-top: 2px solid #e1e5e9;
        }
        
        .place-order-btn {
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
        }
        
        .place-order-btn:hover {
            transform: translateY(-2px);
        }
        
        .security-note {
            background: #e8f5e8;
            border: 1px solid #c8e6c9;
            border-radius: 6px;
            padding: 15px;
            margin-top: 20px;
            font-size: 13px;
            color: #2e7d32;
        }
        
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .alert-error {
            background: #ffebee;
            border: 1px solid #ffcdd2;
            color: #c62828;
        }
        
        .alert ul {
            margin: 0;
            padding-left: 20px;
        }
        
        @media (max-width: 768px) {
            .checkout-grid {
                grid-template-columns: 1fr;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<?php include("../includes/header.php"); ?>

<div class="checkout-container">
    <div class="checkout-header">
        <h1>Checkout</h1>
        <p>Complete your order details</p>
    </div>
    
    <?php if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($_SESSION['errors'] as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php unset($_SESSION['errors']); ?>
    <?php endif; ?>
    
    <form method="POST" action="" onsubmit="console.log('Form is submitting!'); return true;">
        <input type="hidden" name="test_submit" value="1">
        <div class="checkout-grid">
            <!-- Billing Information -->
            <div>
                <div class="checkout-section">
                    <h2 class="section-title">
                        <i class="ri-user-line"></i> Billing Information
                    </h2>
                    
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" class="form-control" value="<?php echo htmlspecialchars($currentUser['name']); ?>" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" class="form-control" value="<?php echo htmlspecialchars($currentUser['email']); ?>" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label for="billing_address">Billing Address</label>
                        <textarea id="billing_address" name="billing_address" class="form-control" rows="3" required><?php echo htmlspecialchars($_SESSION['old_input']['billing_address'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="shipping_address">Shipping Address</label>
                        <textarea id="shipping_address" name="shipping_address" class="form-control" rows="3" required><?php echo htmlspecialchars($_SESSION['old_input']['shipping_address'] ?? ''); ?></textarea>
                    </div>
                </div>
            </div>
            
            <!-- Payment Information -->
            <div>
                <div class="checkout-section">
                    <h2 class="section-title">
                        <i class="ri-bank-card-line"></i> Payment Information
                    </h2>
                    
                    <div class="form-group">
                        <label for="card_name">Cardholder Name</label>
                        <input type="text" id="card_name" name="card_name" class="form-control" required value="<?php echo htmlspecialchars($_SESSION['old_input']['card_name'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="card_number">Card Number</label>
                        <input type="text" id="card_number" name="card_number" class="form-control" placeholder="1234 5678 9012 3456" maxlength="19" required value="<?php echo htmlspecialchars($_SESSION['old_input']['card_number'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="expiry_date">Expiry Date</label>
                            <input type="text" id="expiry_date" name="expiry_date" class="form-control" placeholder="MM/YY" maxlength="5" required value="<?php echo htmlspecialchars($_SESSION['old_input']['expiry_date'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="cvv">CVV</label>
                            <input type="text" id="cvv" name="cvv" class="form-control" placeholder="123" maxlength="4" required value="<?php echo htmlspecialchars($_SESSION['old_input']['cvv'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="security-note">
                        <i class="ri-shield-check-line"></i>
                        <strong>Demo Payment Gateway:</strong> This is a simulated payment system for testing purposes. No real transactions will be processed.
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="checkout-section">
                    <h2 class="section-title">
                        <i class="ri-shopping-cart-line"></i> Order Summary
                    </h2>
                    
                    <div class="order-summary">
                        <?php foreach ($_SESSION['cart'] as $item): ?>
                            <div class="summary-item">
                                <span><?php echo htmlspecialchars($item['name']); ?> x <?php echo $item['quantity']; ?></span>
                                <span>₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                            </div>
                        <?php endforeach; ?>
                        
                        <div class="summary-item">
                            <span>Subtotal</span>
                            <span>₹<?php echo number_format($totalAmount, 2); ?></span>
                        </div>
                        
                        <div class="summary-item">
                            <span>Shipping</span>
                            <span>Free</span>
                        </div>
                        
                        <div class="summary-item total">
                            <span>Total</span>
                            <span>₹<?php echo number_format($totalAmount, 2); ?></span>
                        </div>
                    </div>
                    
                    <button type="submit" class="place-order-btn">
                        <i class="ri-lock-line"></i> Place Order
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<?php include("../includes/footer.php"); ?>

<script>
// Format card number input
document.getElementById('card_number').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\s/g, '');
    let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
    e.target.value = formattedValue;
});

// Format expiry date
document.getElementById('expiry_date').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length >= 2) {
        value = value.slice(0, 2) + '/' + value.slice(2, 4);
    }
    e.target.value = value;
});

// Only allow numbers for CVV
document.getElementById('cvv').addEventListener('input', function(e) {
    e.target.value = e.target.value.replace(/\D/g, '');
});

// Clear old input after page load
<?php if (isset($_SESSION['old_input'])): ?>
    <?php unset($_SESSION['old_input']); ?>
<?php endif; ?>
</script>

</body>
</html>

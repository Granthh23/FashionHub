<?php
// Start session and include database configuration
session_start();
require_once __DIR__ . '/../config/db.php';

// Debug: Log that we've reached the order confirmation page
error_log("Order confirmation page accessed");
error_log("GET parameters: " . json_encode($_GET));
error_log("Session user_id: " . ($_SESSION['user_id'] ?? 'Not set'));

// Check if order ID is provided
if (!isset($_GET['order_id']) || !is_numeric($_GET['order_id'])) {
    error_log("Invalid order ID provided");
    $_SESSION['error'] = "Invalid order ID.";
    header("Location: index.php");
    exit();
}

$orderId = intval($_GET['order_id']);

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Please login to view order confirmation.";
    header("Location: ../auth/login.php");
    exit();
}

// Get order details
try {
    error_log("Attempting to fetch order with ID: " . $orderId);
    error_log("User ID: " . $_SESSION['user_id']);
    
    $order = fetchOne("
        SELECT o.*, u.name as customer_name, u.email as customer_email 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        WHERE o.id = ? AND o.user_id = ?
    ", [$orderId, $_SESSION['user_id']]);
    
    error_log("Order query result: " . ($order ? "Found" : "Not found"));
    
    if (!$order) {
        error_log("Order not found for ID: " . $orderId . " and User ID: " . $_SESSION['user_id']);
        $_SESSION['error'] = "Order not found or you don't have permission to view this order.";
        header("Location: index.php");
        exit();
    }
    
    // Get order items
    $orderItems = fetchAll("
        SELECT oi.*, p.name as product_name, p.image 
        FROM order_items oi 
        JOIN products p ON oi.product_id = p.id 
        WHERE oi.order_id = ?
    ", [$orderId]);
    
    error_log("Order items count: " . count($orderItems));
    
} catch (Exception $e) {
    error_log("Database error in order confirmation: " . $e->getMessage());
    $_SESSION['error'] = "Database error: " . $e->getMessage();
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation | FashionHub</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.css">
    <style>
        .confirmation-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
        }
        
        .success-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 60px 40px;
            text-align: center;
            max-width: 600px;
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
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #4caf50 0%, #45a049 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            font-size: 60px;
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
            font-size: 42px;
            color: #2c3e50;
            margin-bottom: 15px;
            font-weight: 800;
        }
        
        .order-number {
            font-size: 28px;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 25px;
            padding: 15px 25px;
            background: #f8f9fa;
            border-radius: 12px;
            display: inline-block;
        }
        
        .success-message {
            color: #666;
            font-size: 18px;
            margin-bottom: 40px;
            line-height: 1.6;
        }
        
        .order-summary {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 40px;
            text-align: left;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 16px;
            color: #666;
        }
        
        .summary-row.total {
            font-size: 20px;
            font-weight: 700;
            color: #2c3e50;
            padding-top: 20px;
            border-top: 2px solid #e1e5e9;
        }
        
        .redirect-timer {
            margin-top: 30px;
            padding: 20px;
            background: #e3f2fd;
            border-radius: 12px;
            border-left: 4px solid #2196f3;
        }
        
        .redirect-timer h3 {
            color: #1976d2;
            margin-bottom: 10px;
            font-size: 18px;
        }
        
        .redirect-timer p {
            color: #666;
            margin: 0;
            font-size: 16px;
        }
        
        .countdown {
            font-weight: 700;
            color: #f44336;
            font-size: 20px;
        }
        
        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }
        
        .btn {
            padding: 15px 30px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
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
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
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
            .success-card {
                padding: 40px 20px;
            }
            
            .success-title {
                font-size: 32px;
            }
            
            .order-number {
                font-size: 24px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>

<div class="confirmation-container">
    <div class="success-card">
        <div class="particles" id="particles"></div>
        
        <div class="success-icon">
            <i class="ri-check-line"></i>
        </div>
        
        <h1 class="success-title">Order Placed Successfully!</h1>
        <div class="order-number">Order #<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></div>
        
        <p class="success-message">
            🎉 Thank you for your order! Your payment has been received and your order is now being processed. 
            You'll receive a confirmation email shortly with your order details.
        </p>
        
        <div class="order-summary">
            <div class="summary-row">
                <span><i class="ri-shopping-bag-line"></i> Total Items:</span>
                <span><?php echo count($orderItems); ?></span>
            </div>
            <div class="summary-row">
                <span><i class="ri-truck-line"></i> Shipping:</span>
                <span>Free</span>
            </div>
            <div class="summary-row">
                <span><i class="ri-secure-payment-line"></i> Payment:</span>
                <span>Paid</span>
            </div>
            <div class="summary-row total">
                <span>Total Amount:</span>
                <span>₹<?php echo number_format($order['total_amount'], 2); ?></span>
            </div>
        </div>
        
        <div class="redirect-timer">
            <h3><i class="ri-time-line"></i> Redirecting to Home Page</h3>
            <p>You will be redirected to the home page in <span class="countdown" id="countdown">10</span> seconds...</p>
        </div>
        
        <div class="action-buttons">
            <a href="index.php" class="btn btn-primary">
                <i class="ri-home-line"></i> Go Home Now
            </a>
            <a href="user/orders.php" class="btn btn-secondary">
                <i class="ri-file-list-line"></i> View Orders
            </a>
        </div>
    </div>
</div>

<script>
// Countdown timer
let countdown = 10;
const countdownElement = document.getElementById('countdown');
const redirectUrl = 'index.php';

function updateCountdown() {
    countdown--;
    countdownElement.textContent = countdown;
    
    if (countdown <= 0) {
        window.location.href = redirectUrl;
    }
}

// Update countdown every second
const countdownInterval = setInterval(updateCountdown, 1000);

// Create floating particles
function createParticles() {
    const particlesContainer = document.getElementById('particles');
    const particleCount = 20;
    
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

// Clear interval if user navigates away
window.addEventListener('beforeunload', () => {
    clearInterval(countdownInterval);
});
</script>

</body>
</html>

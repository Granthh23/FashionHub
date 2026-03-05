<?php
// Seller Orders Page
session_start();
require_once __DIR__ . '/../config/db.php';

// Check if user is logged in and is seller
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'seller') {
    header("Location: ../auth/login.php");
    exit();
}

// Get current seller ID
$sellerId = $_SESSION['user_id'];

// Handle order status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $orderId = intval($_POST['order_id']);
    $newStatus = sanitizeInput($_POST['status']);
    
    // Update order status
    $result = updateRecord('orders', ['order_status' => $newStatus], 'id = ?', [$orderId]);
    
    if ($result) {
        $_SESSION['success'] = "Order status updated successfully.";
    } else {
        $_SESSION['error'] = "Failed to update order status.";
    }
    
    header("Location: orders.php");
    exit();
}

// Handle logout
if (isset($_GET['logout']) && $_GET['logout'] == 1) {
    // Destroy session
    session_destroy();
    
    // Redirect to login page
    header("Location: ../auth/login.php");
    exit();
}

// Get seller's orders
try {
    error_log("Seller ID: " . $sellerId);
    
    $orders = fetchAll("
        SELECT o.*, u.name as customer_name, u.email as customer_email,
               COUNT(oi.id) as item_count, SUM(oi.total) as order_total
        FROM orders o
        JOIN users u ON o.user_id = u.id
        JOIN order_items oi ON o.id = oi.order_id
        JOIN products p ON oi.product_id = p.id
        WHERE p.seller_id = ?
        GROUP BY o.id, u.name, u.email
        ORDER BY o.created_at DESC
    ", [$sellerId]);
    
    error_log("Found " . count($orders) . " orders for seller");
    
    // Debug: Show what we found
    if (empty($orders)) {
        error_log("No orders found. Checking if seller has products...");
        $products = fetchAll("SELECT COUNT(*) as count FROM products WHERE seller_id = ?", [$sellerId]);
        error_log("Seller has " . $products[0]['count'] . " products");
    }
    
} catch (Exception $e) {
    $orders = [];
    $error = "Database error: " . $e->getMessage();
    error_log("Database error: " . $e->getMessage());
}

// Get order statistics
try {
    $stats = [
        'totalOrders' => count($orders),
        'pendingOrders' => 0,
        'processingOrders' => 0,
        'completedOrders' => 0,
        'totalRevenue' => 0
    ];
    
    foreach ($orders as $order) {
        switch ($order['order_status']) {
            case 'pending':
                $stats['pendingOrders']++;
                break;
            case 'processing':
                $stats['processingOrders']++;
                break;
            case 'completed':
                $stats['completedOrders']++;
                break;
        }
        $stats['totalRevenue'] += $order['order_total'];
    }
} catch (Exception $e) {
    $stats = [
        'totalOrders' => 0,
        'pendingOrders' => 0,
        'processingOrders' => 0,
        'completedOrders' => 0,
        'totalRevenue' => 0
    ];
}

// Initialize current user from session
$currentUser = [
    'name' => $_SESSION['user_name'] ?? 'Seller',
    'email' => $_SESSION['email'] ?? 'seller@example.com'
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders | FashionHub</title>
    <link rel="stylesheet" href="../public/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.css">
    <style>
        .dashboard-container {
            display: flex;
            min-height: 100vh;
            background: #f8f9fa;
        }
        
        .sidebar {
            width: 260px;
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
            padding: 0;
        }
        
        .top-header {
            background: white;
            padding: 20px 30px;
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
        
        .logout-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: #dc3545;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.3s;
            border: 2px solid transparent;
        }
        
        .logout-btn:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
        }
        
        .content-area {
            padding: 30px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: white;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            text-align: center;
            border-left: 5px solid #667eea;
            transition: transform 0.3s, box-shadow 0.3s;
            position: relative;
            overflow: hidden;
        }
        
        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.15);
        }
        
        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 28px;
            color: white;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }
        
        .stat-value {
            font-size: 42px;
            font-weight: 800;
            color: #2c3e50;
            margin-bottom: 10px;
            line-height: 1;
        }
        
        .stat-label {
            color: #7f8c8d;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .orders-section {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        
        .section-header {
            padding: 30px 35px;
            border-bottom: 2px solid #f1f3f4;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .section-title {
            font-size: 24px;
            font-weight: 700;
            color: #2c3e50;
        }
        
        .orders-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .orders-table th {
            background: #f8f9fa;
            padding: 20px 20px;
            text-align: left;
            font-weight: 700;
            color: #2c3e50;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e1e5e9;
        }
        
        .orders-table td {
            padding: 25px 20px;
            text-align: left;
            border-bottom: 1px solid #f1f3f4;
            vertical-align: middle;
        }
        
        .orders-table tr:hover {
            background: #f8f9fa;
        }
        
        .order-id {
            font-weight: 800;
            color: #667eea;
            font-size: 16px;
        }
        
        .customer-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .customer-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 16px;
            flex-shrink: 0;
        }
        
        .customer-details {
            flex: 1;
        }
        
        .customer-name {
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 4px;
            font-size: 15px;
        }
        
        .customer-email {
            color: #7f8c8d;
            font-size: 13px;
        }
        
        .order-date {
            color: #7f8c8d;
            font-size: 14px;
        }
        
        .order-total {
            font-weight: 800;
            color: #27ae60;
            font-size: 18px;
        }
        
        .order-status {
            padding: 10px 18px;
            border-radius: 25px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-block;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        
        .status-processing {
            background: #cce5ff;
            color: #004085;
            border: 1px solid #99d6ff;
        }
        
        .status-completed {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .action-buttons {
            display: flex;
            gap: 12px;
            align-items: center;
        }
        
        .btn {
            padding: 12px 18px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }
        
        .btn-success {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            border: none;
        }
        
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
        }
        
        .no-orders {
            text-align: center;
            padding: 100px 20px;
            color: #7f8c8d;
        }
        
        .no-orders i {
            font-size: 100px;
            color: #bdc3c7;
            margin-bottom: 25px;
        }
        
        .no-orders h3 {
            font-size: 28px;
            color: #2c3e50;
            margin-bottom: 15px;
            font-weight: 700;
        }
        
        .no-orders p {
            font-size: 16px;
            margin-bottom: 35px;
            max-width: 450px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.6;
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
        
        .alert-error {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
            border-left: 4px solid #dc3545;
        }
        
        .alert i {
            font-size: 24px;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }
            
            .main-content {
                margin-left: 200px;
            }
            
            .content-area {
                padding: 20px;
            }
            
            .top-header {
                padding: 15px 20px;
            }
            
            .page-title {
                font-size: 20px;
            }
            
            .stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 20px;
            }
            
            .stat-card {
                padding: 25px;
            }
            
            .stat-icon {
                width: 60px;
                height: 60px;
                font-size: 24px;
            }
            
            .stat-value {
                font-size: 32px;
            }
            
            .orders-section {
                overflow-x: auto;
            }
            
            .customer-info {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .action-buttons {
                flex-direction: column;
                gap: 8px;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
        }
        
        @media (max-width: 480px) {
            .sidebar {
                width: 100%;
                position: relative;
                height: auto;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .dashboard-container {
                flex-direction: column;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .top-header {
                padding: 15px;
            }
            
            .page-title {
                font-size: 18px;
            }
            
            .stat-card {
                padding: 20px;
            }
            
            .stat-value {
                font-size: 28px;
            }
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
                <a href="add-product.php" class="menu-item">
                    <i class="ri-add-line"></i> Add Product
                </a>
                <a href="products.php" class="menu-item">
                    <i class="ri-shopping-bag-line"></i> Products
                </a>
                <a href="orders.php" class="menu-item active">
                    <i class="ri-shopping-cart-line"></i> Orders
                </a>
            </nav>
        </aside>
        
        <main class="main-content">
            <header class="top-header">
                <h1 class="page-title">My Orders</h1>
                
                <div class="user-info">
                    <span>Welcome, <?php echo htmlspecialchars($currentUser['name']); ?></span>
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($currentUser['name'], 0, 1)); ?>
                    </div>
                    <a href="?logout=1" class="logout-btn" onclick="return confirm('Are you sure you want to logout?')">
                        <i class="ri-logout-box-line"></i> Logout
                    </a>
                </div>
            </header>
            
            <div class="content-area">
                <?php if (isset($error)): ?>
                    <div class="alert alert-error">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success">
                        <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-error">
                        <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>
                
                <!-- Statistics Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="ri-shopping-cart-line"></i>
                        </div>
                        <div class="stat-value"><?php echo $stats['totalOrders']; ?></div>
                        <div class="stat-label">Total Orders</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="ri-time-line"></i>
                        </div>
                        <div class="stat-value"><?php echo $stats['pendingOrders']; ?></div>
                        <div class="stat-label">Pending</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="ri-truck-line"></i>
                        </div>
                        <div class="stat-value"><?php echo $stats['processingOrders']; ?></div>
                        <div class="stat-label">Processing</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="ri-check-double-line"></i>
                        </div>
                        <div class="stat-value"><?php echo $stats['completedOrders']; ?></div>
                        <div class="stat-label">Completed</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="ri-money-dollar-circle-line"></i>
                        </div>
                        <div class="stat-value">₹<?php echo number_format($stats['totalRevenue'], 2); ?></div>
                        <div class="stat-label">Total Revenue</div>
                    </div>
                </div>
                
                <!-- Orders Table -->
                <div class="orders-section">
                    <div class="section-header">
                        <h2 class="section-title">Recent Orders</h2>
                    </div>
                    <div class="table-container">
                        <?php if (!empty($orders)): ?>
                            <table class="orders-table">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Date</th>
                                        <th>Items</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $order): ?>
                                        <tr>
                                            <td class="order-id">#<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></td>
                                            <td>
                                                <div class="customer-info">
                                                    <div class="customer-avatar">
                                                        <?php echo strtoupper(substr($order['customer_name'], 0, 1)); ?>
                                                    </div>
                                                    <div class="customer-details">
                                                        <div class="customer-name"><?php echo htmlspecialchars($order['customer_name']); ?></div>
                                                        <div class="customer-email"><?php echo htmlspecialchars($order['customer_email']); ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="order-date"><?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></td>
                                            <td><?php echo $order['item_count']; ?></td>
                                            <td class="order-total">₹<?php echo number_format($order['order_total'], 2); ?></td>
                                            <td>
                                                <span class="order-status status-<?php echo $order['order_status']; ?>">
                                                    <?php echo ucfirst($order['order_status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="action-buttons">
                                                    <?php if ($order['order_status'] === 'pending'): ?>
                                                        <form method="POST" style="display: inline;">
                                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                            <input type="hidden" name="status" value="processing">
                                                            <input type="hidden" name="action" value="update_status">
                                                            <button type="submit" class="btn btn-primary">
                                                                <i class="ri-time-line"></i> Process
                                                            </button>
                                                        </form>
                                                    <?php endif; ?>
                                                    
                                                    <?php if ($order['order_status'] === 'processing'): ?>
                                                        <form method="POST" style="display: inline;">
                                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                            <input type="hidden" name="status" value="completed">
                                                            <input type="hidden" name="action" value="update_status">
                                                            <button type="submit" class="btn btn-success">
                                                                <i class="ri-check-line"></i> Complete
                                                            </button>
                                                        </form>
                                                    <?php endif; ?>
                                                    
                                                    <button class="btn btn-primary" onclick="viewOrderDetails(<?php echo $order['id']; ?>)">
                                                        <i class="ri-eye-line"></i> View
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="no-orders">
                                <i class="ri-shopping-bag-line"></i>
                                <h3>No Orders Yet</h3>
                                <p>You haven't received any orders yet. Once customers start ordering your products, they'll appear here.</p>
                                <a href="dashboard.php" class="btn btn-primary">
                                    <i class="ri-home-line"></i> Back to Dashboard
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <script>
        function viewOrderDetails(orderId) {
            // You can implement order details modal or redirect
            alert('Order details for order #' + orderId);
        }
    </script>
</body>
</html>
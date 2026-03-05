<?php
// Start session and include database configuration
session_start();
require_once __DIR__ . '/../config/db.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Get current user
$currentUser = fetchOne("SELECT * FROM users WHERE id = ?", [$_SESSION['user_id']]);

// Flash message functions
function setFlashMessage($type, $message) {
    $_SESSION[$type] = $message;
}

function getFlashMessage($type) {
    $message = $_SESSION[$type] ?? '';
    unset($_SESSION[$type]);
    return $message;
}

function hasFlashMessage($type) {
    return isset($_SESSION[$type]) && !empty($_SESSION[$type]);
}

// Get dashboard statistics
$totalUsers = fetchOne("SELECT COUNT(*) as count FROM users")['count'];
$totalSellers = fetchOne("SELECT COUNT(*) as count FROM users WHERE role = 'seller'")['count'];
$pendingSellers = fetchOne("SELECT COUNT(*) as count FROM users WHERE role = 'seller' AND status = 'pending'")['count'];
$totalProducts = fetchOne("SELECT COUNT(*) as count FROM products")['count'];
$totalOrders = fetchOne("SELECT COUNT(*) as count FROM orders")['count'];
$pendingOrders = fetchOne("SELECT COUNT(*) as count FROM orders WHERE order_status = 'pending'")['count'];

// Get recent pending sellers
$recentSellers = fetchAll("SELECT id, name, email, created_at FROM users WHERE role = 'seller' AND status = 'pending' ORDER BY created_at DESC LIMIT 5");

// Get recent orders
$recentOrders = fetchAll("
    SELECT o.id, o.total_amount, o.order_status, o.created_at, u.name as customer_name 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC 
    LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | FashionHub</title>
    <link rel="stylesheet" href="../public/assets/css/style.css">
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
            display: block;
            padding: 15px 20px;
            color: white;
            text-decoration: none;
            transition: background 0.3s;
            border-left: 3px solid transparent;
        }
        
        .menu-item:hover {
            background: rgba(255,255,255,0.1);
            border-left-color: white;
        }
        
        .menu-item.active {
            background: rgba(255,255,255,0.2);
            border-left-color: white;
        }
        
        .menu-item i {
            margin-right: 10px;
            width: 20px;
        }
        
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 0;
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
            padding: 30px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-left: 4px solid #667eea;
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 15px;
        }
        
        .stat-icon.blue {
            background: #e3f2fd;
            color: #2196f3;
        }
        
        .stat-icon.green {
            background: #e8f5e8;
            color: #4caf50;
        }
        
        .stat-icon.orange {
            background: #fff3e0;
            color: #ff9800;
        }
        
        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #666;
            font-size: 14px;
        }
        
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .card-header {
            padding: 20px 25px;
            border-bottom: 1px solid #e1e5e9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .card-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin: 0;
        }
        
        .card-body {
            padding: 25px;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .table th,
        .table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e1e5e9;
        }
        
        .table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
        }
        
        .table tbody tr:hover {
            background: #f8f9fa;
        }
        
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
        }
        
        .btn-primary:hover {
            background: #5a6fd8;
        }
        
        .btn-success {
            background: #4caf50;
            color: white;
        }
        
        .btn-success:hover {
            background: #45a049;
        }
        
        .btn-danger {
            background: #f44336;
            color: white;
        }
        
        .btn-danger:hover {
            background: #da190b;
        }
        
        .btn-sm {
            padding: 6px 12px;
            font-size: 13px;
        }
        
        .text-center {
            text-align: center;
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
        
        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .badge-success {
            background: #e8f5e8;
            color: #2e7d32;
        }
        
        .badge-warning {
            background: #fff3e0;
            color: #f57c00;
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
                <a href="dashboard_clean.php" class="menu-item active">
                    <i class="ri-dashboard-line"></i> Dashboard
                </a>
                <a href="sellers.php" class="menu-item">
                    <i class="ri-store-line"></i> Seller Management
                </a>
                <a href="users.php" class="menu-item">
                    <i class="ri-user-line"></i> User Management
                </a>
                <a href="products.php" class="menu-item">
                    <i class="ri-shopping-bag-line"></i> All Products
                </a>
                <a href="orders.php" class="menu-item">
                    <i class="ri-shopping-cart-line"></i> Orders
                </a>
            </nav>
        </aside>
        
        <main class="main-content">
            <header class="top-header">
                <h1 class="page-title">Admin Dashboard</h1>
                
                <div class="user-info">
                    <span>Welcome, <?php echo htmlspecialchars($currentUser['name']); ?></span>
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($currentUser['name'], 0, 1)); ?>
                    </div>
                </div>
            </header>
            
            <div class="content-area">
                <?php if (hasFlashMessage('success')): ?>
                    <div class="alert alert-success">
                        <?php echo getFlashMessage('success'); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (hasFlashMessage('error')): ?>
                    <div class="alert alert-error">
                        <?php echo getFlashMessage('error'); ?>
                    </div>
                <?php endif; ?>
                
                <!-- Statistics Grid -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon blue">
                            <i class="ri-user-line"></i>
                        </div>
                        <div class="stat-value"><?php echo number_format($totalUsers); ?></div>
                        <div class="stat-label">Total Users</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon green">
                            <i class="ri-store-line"></i>
                        </div>
                        <div class="stat-value"><?php echo number_format($totalSellers); ?></div>
                        <div class="stat-label">Total Sellers</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon orange">
                            <i class="ri-user-add-line"></i>
                        </div>
                        <div class="stat-value"><?php echo number_format($pendingSellers); ?></div>
                        <div class="stat-label">Pending Sellers</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon blue">
                            <i class="ri-shopping-bag-line"></i>
                        </div>
                        <div class="stat-value"><?php echo number_format($totalProducts); ?></div>
                        <div class="stat-label">Total Products</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon green">
                            <i class="ri-shopping-cart-line"></i>
                        </div>
                        <div class="stat-value"><?php echo number_format($totalOrders); ?></div>
                        <div class="stat-label">Total Orders</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon orange">
                            <i class="ri-time-line"></i>
                        </div>
                        <div class="stat-value"><?php echo number_format($pendingOrders); ?></div>
                        <div class="stat-label">Pending Orders</div>
                    </div>
                </div>
                
                <!-- Pending Sellers Section -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Pending Seller Approvals</h3>
                        <a href="sellers.php" class="btn btn-primary btn-sm">
                            <i class="ri-eye-line"></i> View All
                        </a>
                    </div>
                    <div class="card-body">
                        <?php if (count($recentSellers) > 0): ?>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Registration Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentSellers as $seller): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($seller['name']); ?></td>
                                            <td><?php echo htmlspecialchars($seller['email']); ?></td>
                                            <td><?php echo date('M d, Y', strtotime($seller['created_at'])); ?></td>
                                            <td>
                                                <form method="POST" action="approve_seller.php" style="display: inline;">
                                                    <input type="hidden" name="seller_id" value="<?php echo $seller['id']; ?>">
                                                    <button type="submit" name="action" value="approve" class="btn btn-success btn-sm">
                                                        <i class="ri-check-line"></i> Approve
                                                    </button>
                                                    <button type="submit" name="action" value="reject" class="btn btn-danger btn-sm">
                                                        <i class="ri-close-line"></i> Reject
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p class="text-center">No pending seller approvals at the moment.</p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Recent Orders Section -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Recent Orders</h3>
                        <a href="orders.php" class="btn btn-primary btn-sm">
                            <i class="ri-eye-line"></i> View All
                        </a>
                    </div>
                    <div class="card-body">
                        <?php if (count($recentOrders) > 0): ?>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentOrders as $order): ?>
                                        <tr>
                                            <td>#<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></td>
                                            <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                            <td>₹<?php echo number_format($order['total_amount'], 2); ?></td>
                                            <td>
                                                <span class="badge badge-<?php echo $order['order_status'] === 'pending' ? 'warning' : 'success'; ?>">
                                                    <?php echo ucfirst($order['order_status']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p class="text-center">No orders found.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

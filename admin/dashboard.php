<?php
// Admin Dashboard
session_start();
require_once __DIR__ . '/../config/db.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: ../auth/login.php");
    exit();
}

// Flash message helpers
function getFlashMessage($type) {
    $message = $_SESSION[$type] ?? '';
    unset($_SESSION[$type]);
    return $message;
}

function hasFlashMessage($type) {
    return isset($_SESSION[$type]) && !empty($_SESSION[$type]);
}

// Get dashboard statistics
try {
    $stats = [
        'totalUsers' => fetchOne("SELECT COUNT(*) as count FROM users")['count'] ?? 0,
        'totalSellers' => fetchOne("SELECT COUNT(*) as count FROM users WHERE role = 'seller'")['count'] ?? 0,
        'pendingSellers' => fetchOne("SELECT COUNT(*) as count FROM users WHERE role = 'seller' AND status = 'pending'")['count'] ?? 0,
        'totalProducts' => fetchOne("SELECT COUNT(*) as count FROM products")['count'] ?? 0,
        'totalOrders' => fetchOne("SELECT COUNT(*) as count FROM orders")['count'] ?? 0,
        'pendingOrders' => fetchOne("SELECT COUNT(*) as count FROM orders WHERE order_status = 'pending'")['count'] ?? 0
    ];
    
    // Get pending sellers
    $pendingSellers = fetchAll("SELECT id, name, email, created_at FROM users WHERE role = 'seller' AND status = 'pending' ORDER BY created_at DESC LIMIT 5");
    
    // Get recent orders
    $recentOrders = fetchAll("
        SELECT o.id, o.total_amount, o.order_status, o.created_at, u.name as customer_name 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        ORDER BY o.created_at DESC 
        LIMIT 8
    ");
} catch (Exception $e) {
    $error = "Database error: " . $e->getMessage();
    $stats = ['totalUsers' => 0, 'totalSellers' => 0, 'pendingSellers' => 0, 'totalProducts' => 0, 'totalOrders' => 0, 'pendingOrders' => 0];
    $pendingSellers = [];
    $recentOrders = [];
}

$currentUser = [
    'name' => $_SESSION['user_name'] ?? 'Admin',
    'email' => $_SESSION['email'] ?? 'admin@fashionhub.com'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | FashionHub</title>
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <i class="ri-shopping-bag-line"></i>
                    <span>FashionHub</span>
                </div>
            </div>
            
            <div class="sidebar-label">Main Menu</div>
            <nav class="sidebar-menu">
                <a href="dashboard.php" class="menu-item active">
                    <i class="ri-dashboard-line"></i> Dashboard
                </a>
                <a href="orders.php" class="menu-item">
                    <i class="ri-shopping-cart-line"></i> Orders
                </a>
                <a href="products.php" class="menu-item">
                    <i class="ri-box-3-line"></i> Products
                </a>
            </nav>
            
            <div class="sidebar-label">People</div>
            <nav class="sidebar-menu">
                <a href="sellers.php" class="menu-item">
                    <i class="ri-store-2-line"></i> Sellers
                </a>
                <a href="users.php" class="menu-item">
                    <i class="ri-group-line"></i> Users
                </a>
            </nav>
            
            <div class="sidebar-footer">
                <a href="logout.php">
                    <i class="ri-logout-box-r-line"></i> Sign Out
                </a>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <header class="top-header">
                <h1 class="page-title">Dashboard</h1>
                <div class="user-info">
                    <span>Welcome, <?php echo htmlspecialchars($currentUser['name']); ?></span>
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($currentUser['name'], 0, 1)); ?>
                    </div>
                </div>
            </header>
            
            <div class="content-area">
                <?php if (isset($error)): ?>
                    <div class="alert alert-error">
                        <i class="ri-error-warning-line"></i> <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (hasFlashMessage('success')): ?>
                    <div class="alert alert-success">
                        <i class="ri-check-line"></i> <?php echo getFlashMessage('success'); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (hasFlashMessage('error')): ?>
                    <div class="alert alert-error">
                        <i class="ri-error-warning-line"></i> <?php echo getFlashMessage('error'); ?>
                    </div>
                <?php endif; ?>
                
                <!-- Statistics Grid -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon blue">
                            <i class="ri-group-line"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value"><?php echo number_format($stats['totalUsers']); ?></div>
                            <div class="stat-label">Total Users</div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon green">
                            <i class="ri-store-2-line"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value"><?php echo number_format($stats['totalSellers']); ?></div>
                            <div class="stat-label">Total Sellers</div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon orange">
                            <i class="ri-user-add-line"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value"><?php echo number_format($stats['pendingSellers']); ?></div>
                            <div class="stat-label">Pending Sellers</div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon purple">
                            <i class="ri-box-3-line"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value"><?php echo number_format($stats['totalProducts']); ?></div>
                            <div class="stat-label">Products</div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon blue">
                            <i class="ri-shopping-cart-2-line"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value"><?php echo number_format($stats['totalOrders']); ?></div>
                            <div class="stat-label">Total Orders</div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon orange">
                            <i class="ri-time-line"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value"><?php echo number_format($stats['pendingOrders']); ?></div>
                            <div class="stat-label">Pending Orders</div>
                        </div>
                    </div>
                </div>
                
                <!-- Pending Sellers -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Pending Seller Approvals</h3>
                        <a href="sellers.php" class="btn btn-outline btn-sm">
                            <i class="ri-eye-line"></i> View All
                        </a>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($pendingSellers)): ?>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Applied On</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($pendingSellers as $seller): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($seller['name']); ?></td>
                                            <td><?php echo htmlspecialchars($seller['email']); ?></td>
                                            <td><?php echo date('M d, Y', strtotime($seller['created_at'])); ?></td>
                                            <td class="actions-cell">
                                                <form method="POST" action="approve_seller.php">
                                                    <input type="hidden" name="seller_id" value="<?php echo $seller['id']; ?>">
                                                    <input type="hidden" name="action" value="approve">
                                                    <button type="submit" class="btn btn-success btn-xs">
                                                        <i class="ri-check-line"></i> Approve
                                                    </button>
                                                </form>
                                                <form method="POST" action="approve_seller.php">
                                                    <input type="hidden" name="seller_id" value="<?php echo $seller['id']; ?>">
                                                    <input type="hidden" name="action" value="reject">
                                                    <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Reject this seller?')">
                                                        <i class="ri-close-line"></i> Reject
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="ri-check-double-line"></i>
                                <p>No pending seller approvals</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Recent Orders -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Recent Orders</h3>
                        <a href="orders.php" class="btn btn-outline btn-sm">
                            <i class="ri-eye-line"></i> View All
                        </a>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($recentOrders)): ?>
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
                                            <td><strong>#<?php echo str_pad($order['id'], 5, '0', STR_PAD_LEFT); ?></strong></td>
                                            <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                            <td>₹<?php echo number_format($order['total_amount'], 2); ?></td>
                                            <td>
                                                <?php
                                                $statusMap = [
                                                    'pending' => 'badge-warning',
                                                    'processing' => 'badge-info',
                                                    'shipped' => 'badge-info',
                                                    'delivered' => 'badge-success',
                                                    'cancelled' => 'badge-danger'
                                                ];
                                                $badgeClass = $statusMap[$order['order_status']] ?? 'badge-secondary';
                                                ?>
                                                <span class="badge <?php echo $badgeClass; ?>">
                                                    <?php echo ucfirst($order['order_status']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="ri-shopping-cart-line"></i>
                                <p>No orders yet</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

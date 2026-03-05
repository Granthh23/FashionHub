<?php
// Orders Management
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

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

// Handle order status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $orderId = intval($_POST['order_id'] ?? 0);
    $newStatus = $_POST['new_status'] ?? '';
    $validStatuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
    
    if ($orderId > 0 && in_array($newStatus, $validStatuses)) {
        $result = updateRecord('orders', ['order_status' => $newStatus], 'id = ?', [$orderId]);
        if ($result) {
            $_SESSION['success'] = "Order #" . str_pad($orderId, 5, '0', STR_PAD_LEFT) . " updated to " . ucfirst($newStatus) . ".";
        } else {
            $_SESSION['error'] = "Failed to update order status.";
        }
    } else {
        $_SESSION['error'] = "Invalid order or status.";
    }
    header("Location: orders.php");
    exit();
}

// Fetch all orders
$orders = [];
$error = '';
try {
    $orders = fetchAll("
        SELECT o.id, o.total_amount, o.payment_status, o.order_status, o.shipping_address, o.created_at, 
               u.name as customer_name, u.email as customer_email
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        ORDER BY o.created_at DESC
    ");
} catch (Exception $e) {
    $error = "Failed to fetch orders: " . $e->getMessage();
}

$currentUser = ['name' => $_SESSION['user_name'] ?? 'Admin'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders | FashionHub Admin</title>
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.css">
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo"><i class="ri-shopping-bag-line"></i><span>FashionHub</span></div>
            </div>
            <div class="sidebar-label">Main Menu</div>
            <nav class="sidebar-menu">
                <a href="dashboard.php" class="menu-item"><i class="ri-dashboard-line"></i> Dashboard</a>
                <a href="orders.php" class="menu-item active"><i class="ri-shopping-cart-line"></i> Orders</a>
                <a href="products.php" class="menu-item"><i class="ri-box-3-line"></i> Products</a>
            </nav>
            <div class="sidebar-label">People</div>
            <nav class="sidebar-menu">
                <a href="sellers.php" class="menu-item"><i class="ri-store-2-line"></i> Sellers</a>
                <a href="users.php" class="menu-item"><i class="ri-group-line"></i> Users</a>
            </nav>
            <div class="sidebar-footer">
                <a href="logout.php"><i class="ri-logout-box-r-line"></i> Sign Out</a>
            </div>
        </aside>
        
        <main class="main-content">
            <header class="top-header">
                <h1 class="page-title">Orders</h1>
                <div class="user-info">
                    <span>Welcome, <?php echo htmlspecialchars($currentUser['name']); ?></span>
                    <div class="user-avatar"><?php echo strtoupper(substr($currentUser['name'], 0, 1)); ?></div>
                </div>
            </header>
            
            <div class="content-area">
                <?php if (hasFlashMessage('success')): ?>
                    <div class="alert alert-success"><i class="ri-check-line"></i> <?php echo getFlashMessage('success'); ?></div>
                <?php endif; ?>
                <?php if (hasFlashMessage('error')): ?>
                    <div class="alert alert-error"><i class="ri-error-warning-line"></i> <?php echo getFlashMessage('error'); ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-error"><i class="ri-error-warning-line"></i> <?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">All Orders</h3>
                        <span class="badge badge-info"><?php echo count($orders); ?> Total</span>
                    </div>
                    <div class="card-body">
                        <?php if (count($orders) > 0): ?>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Amount</th>
                                        <th>Payment</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $order): ?>
                                        <tr>
                                            <td><strong>#<?php echo str_pad($order['id'], 5, '0', STR_PAD_LEFT); ?></strong></td>
                                            <td>
                                                <?php echo htmlspecialchars($order['customer_name']); ?>
                                                <br><small style="color: #8b8fa3;"><?php echo htmlspecialchars($order['customer_email']); ?></small>
                                            </td>
                                            <td><strong>₹<?php echo number_format($order['total_amount'], 2); ?></strong></td>
                                            <td>
                                                <?php
                                                $payStyles = [
                                                    'pending' => 'badge-warning',
                                                    'paid' => 'badge-success',
                                                    'failed' => 'badge-danger',
                                                    'refunded' => 'badge-secondary'
                                                ];
                                                $payCls = $payStyles[$order['payment_status']] ?? 'badge-secondary';
                                                ?>
                                                <span class="badge <?php echo $payCls; ?>"><?php echo ucfirst($order['payment_status']); ?></span>
                                            </td>
                                            <td>
                                                <?php
                                                $orderStyles = [
                                                    'pending' => 'badge-warning',
                                                    'processing' => 'badge-info',
                                                    'shipped' => 'badge-info',
                                                    'delivered' => 'badge-success',
                                                    'cancelled' => 'badge-danger'
                                                ];
                                                $orderCls = $orderStyles[$order['order_status']] ?? 'badge-secondary';
                                                ?>
                                                <span class="badge <?php echo $orderCls; ?>"><?php echo ucfirst($order['order_status']); ?></span>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                            <td>
                                                <?php if ($order['order_status'] !== 'delivered' && $order['order_status'] !== 'cancelled'): ?>
                                                    <form method="POST" action="orders.php" style="display: inline;">
                                                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                        <input type="hidden" name="update_status" value="1">
                                                        <select name="new_status" onchange="this.form.submit()" style="padding: 5px 8px; border: 1px solid #e0e0e0; border-radius: 6px; font-size: 12px; cursor: pointer; background: white;">
                                                            <option value="">Update...</option>
                                                            <?php
                                                            $nextStatuses = [
                                                                'pending' => ['processing', 'cancelled'],
                                                                'processing' => ['shipped', 'cancelled'],
                                                                'shipped' => ['delivered']
                                                            ];
                                                            $available = $nextStatuses[$order['order_status']] ?? [];
                                                            foreach ($available as $s):
                                                            ?>
                                                                <option value="<?php echo $s; ?>"><?php echo ucfirst($s); ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </form>
                                                <?php else: ?>
                                                    <span class="text-muted">—</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="ri-shopping-cart-line"></i>
                                <p>No orders found</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

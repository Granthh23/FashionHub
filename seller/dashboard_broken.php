<?php
// Start session and include database configuration
session_start();
require_once __DIR__ . '/../config/db.php';

// Check if user is logged in and is seller
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'seller') {
    header("Location: ../auth/login.php");
    exit();
}

// Check if seller is approved
if ($_SESSION['status'] !== 'approved') {
    header("Location: ../auth/login.php");
    exit();
}

// Get current user
$currentUser = fetchOne("SELECT * FROM users WHERE id = ?", [$_SESSION['user_id']]);
$sellerId = $currentUser['id'];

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

// Get seller statistics
try {
    // Test database connection first
    $testQuery = fetchOne("SELECT 1 as test");
    if (!$testQuery) {
        $error = "Database connection failed";
    } else {
        $totalProducts = fetchOne("SELECT COUNT(*) as count FROM products WHERE seller_id = ?", [$sellerId])['count'];
        $activeProducts = fetchOne("SELECT COUNT(*) as count FROM products WHERE seller_id = ? AND status = 'active'", [$sellerId])['count'];
        $totalOrders = fetchOne("SELECT COUNT(DISTINCT o.id) as count FROM orders o JOIN order_items oi ON o.id = oi.order_id JOIN products p ON oi.product_id = p.id WHERE p.seller_id = ?", [$sellerId])['count'];
        $pendingOrders = fetchOne("SELECT COUNT(DISTINCT o.id) as count FROM orders o JOIN order_items oi ON o.id = oi.order_id JOIN products p ON oi.product_id = p.id WHERE p.seller_id = ? AND o.order_status = 'pending'", [$sellerId])['count'];
        
        // Get seller's recent products
        $recentProducts = fetchAll("SELECT id, name, price, stock, status, created_at FROM products WHERE seller_id = ? ORDER BY created_at DESC LIMIT 5", [$sellerId]);
        
        // Get seller's recent orders
        $recentOrders = fetchAll("
            SELECT DISTINCT o.id, o.total_amount, o.order_status, o.created_at, u.name as customer_name 
            FROM orders o 
            JOIN order_items oi ON o.id = oi.order_id 
            JOIN products p ON oi.product_id = p.id 
            JOIN users u ON o.user_id = u.id 
            WHERE p.seller_id = ? 
            ORDER BY o.created_at DESC 
            LIMIT 5
        ", [$sellerId]);
    }
} catch (Exception $e) {
    $error = "Database error: " . $e->getMessage();
    $totalProducts = 0;
    $activeProducts = 0;
    $totalOrders = 0;
    $pendingOrders = 0;
    $recentProducts = [];
    $recentOrders = [];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Dashboard | FashionHub</title>
    <link rel="stylesheet" href="../public/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.css">
    <style>
        .dashboard-container {
            display: flex;
            min-height: 100vh;
            background: #f8f9fa;
        }
        
        .sidebar {
            /* Statistics Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="ri-shopping-bag-line"></i>
                </div>
                <div class="stat-value"><?php echo number_format($totalProducts); ?></div>
                <div class="stat-label">Total Products</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="ri-check-line"></i>
                </div>
                <div class="stat-value"><?php echo number_format($activeProducts); ?></div>
                <div class="stat-label">Active Products</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon orange">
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
        
        <!-- Recent Products Section -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Recent Products</h3>
                <a href="add-product.php" class="btn btn-primary btn-sm">
                    <i class="ri-add-line"></i> Add Product
                </a>
            </div>
            <div class="content-area">
                <?php if (isset($error)): ?>
                    <div class="alert alert-error">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (hasFlashMessage('success')): ?>
                    <div class="alert alert-success">
                        <?php echo getFlashMessage('success'); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (count($recentProducts) > 0): ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product Name</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Status</th>
                                    <th>Added Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentProducts as $product): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                                        <td>₹<?php echo number_format($product['price'], 2); ?></td>
                                        <td><?php echo $product['stock']; ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo $product['status'] === 'active' ? 'success' : 'warning'; ?>">
                                                <?php echo ucfirst($product['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($product['created_at'])); ?></td>
                                        <td>
                                            <a href="edit-product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary btn-sm">
                                                <i class="ri-edit-line"></i> Edit
                                            </a>
                                            <a href="delete-product.php?id=<?php echo $product['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this product?')">
                                                <i class="ri-delete-bin-line"></i> Delete
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-center">No products found. <a href="add-product.php">Add your first product</a>.</p>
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
                    <div class="table-responsive">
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
                    </div>
                <?php else: ?>
                    <p class="text-center">No orders found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>
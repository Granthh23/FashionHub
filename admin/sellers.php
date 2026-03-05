<?php
// Manage Sellers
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

// Handle approval/rejection from this page
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $sellerId = $_POST['seller_id'] ?? '';
    
    if (in_array($action, ['approve', 'reject']) && $sellerId) {
        $status = ($action === 'approve') ? 'approved' : 'rejected';
        $result = updateRecord('users', ['status' => $status], 'id = ?', [$sellerId]);
        
        if ($result) {
            $_SESSION['success'] = "Seller " . ucfirst($action) . "d successfully.";
        } else {
            $_SESSION['error'] = "Failed to update seller status.";
        }
        header("Location: sellers.php");
        exit();
    }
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

// Fetch all sellers
$sellers = [];
$error = '';
try {
    $sellers = fetchAll("SELECT id, name, email, status, created_at FROM users WHERE role = 'seller' ORDER BY created_at DESC");
} catch (Exception $e) {
    $error = "Failed to fetch sellers: " . $e->getMessage();
}

$currentUser = ['name' => $_SESSION['user_name'] ?? 'Admin'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Sellers | FashionHub</title>
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.css">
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
            <div class="sidebar-label">Main Menu</div>
            <nav class="sidebar-menu">
                <a href="dashboard.php" class="menu-item"><i class="ri-dashboard-line"></i> Dashboard</a>
                <a href="orders.php" class="menu-item"><i class="ri-shopping-cart-line"></i> Orders</a>
                <a href="products.php" class="menu-item"><i class="ri-box-3-line"></i> Products</a>
            </nav>
            <div class="sidebar-label">People</div>
            <nav class="sidebar-menu">
                <a href="sellers.php" class="menu-item active"><i class="ri-store-2-line"></i> Sellers</a>
                <a href="users.php" class="menu-item"><i class="ri-group-line"></i> Users</a>
            </nav>
            <div class="sidebar-footer">
                <a href="logout.php"><i class="ri-logout-box-r-line"></i> Sign Out</a>
            </div>
        </aside>
        
        <main class="main-content">
            <header class="top-header">
                <h1 class="page-title">Manage Sellers</h1>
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
                        <h3 class="card-title">All Sellers</h3>
                        <span class="badge badge-info"><?php echo count($sellers); ?> Total</span>
                    </div>
                    <div class="card-body">
                        <?php if (count($sellers) > 0): ?>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Status</th>
                                        <th>Joined</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($sellers as $seller): ?>
                                        <tr>
                                            <td>#<?php echo str_pad($seller['id'], 5, '0', STR_PAD_LEFT); ?></td>
                                            <td><strong><?php echo htmlspecialchars($seller['name']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($seller['email']); ?></td>
                                            <td>
                                                <?php
                                                $statusStyles = [
                                                    'pending' => 'badge-warning',
                                                    'approved' => 'badge-success',
                                                    'rejected' => 'badge-danger'
                                                ];
                                                $cls = $statusStyles[$seller['status']] ?? 'badge-secondary';
                                                ?>
                                                <span class="badge <?php echo $cls; ?>"><?php echo ucfirst($seller['status']); ?></span>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($seller['created_at'])); ?></td>
                                            <td class="actions-cell">
                                                <?php if ($seller['status'] === 'pending'): ?>
                                                    <form method="POST" action="sellers.php">
                                                        <input type="hidden" name="seller_id" value="<?php echo $seller['id']; ?>">
                                                        <input type="hidden" name="action" value="approve">
                                                        <button type="submit" class="btn btn-success btn-xs"><i class="ri-check-line"></i> Approve</button>
                                                    </form>
                                                    <form method="POST" action="sellers.php">
                                                        <input type="hidden" name="seller_id" value="<?php echo $seller['id']; ?>">
                                                        <input type="hidden" name="action" value="reject">
                                                        <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Reject this seller?')"><i class="ri-close-line"></i> Reject</button>
                                                    </form>
                                                <?php elseif ($seller['status'] === 'approved'): ?>
                                                    <span class="text-muted">Active</span>
                                                <?php else: ?>
                                                    <form method="POST" action="sellers.php">
                                                        <input type="hidden" name="seller_id" value="<?php echo $seller['id']; ?>">
                                                        <input type="hidden" name="action" value="approve">
                                                        <button type="submit" class="btn btn-outline btn-xs"><i class="ri-refresh-line"></i> Re-approve</button>
                                                    </form>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="ri-store-2-line"></i>
                                <p>No sellers found</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
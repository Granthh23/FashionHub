<?php
// User Management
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

// Fetch all users
$users = [];
$error = '';
try {
    $users = fetchAll("SELECT id, name, email, role, status, created_at FROM users ORDER BY created_at DESC");
} catch (Exception $e) {
    $error = "Failed to fetch users: " . $e->getMessage();
}

$currentUser = ['name' => $_SESSION['user_name'] ?? 'Admin'];

// Count by role
$counts = ['admin' => 0, 'seller' => 0, 'customer' => 0];
foreach ($users as $u) {
    $counts[$u['role']] = ($counts[$u['role']] ?? 0) + 1;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users | FashionHub Admin</title>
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
                <a href="orders.php" class="menu-item"><i class="ri-shopping-cart-line"></i> Orders</a>
                <a href="products.php" class="menu-item"><i class="ri-box-3-line"></i> Products</a>
            </nav>
            <div class="sidebar-label">People</div>
            <nav class="sidebar-menu">
                <a href="sellers.php" class="menu-item"><i class="ri-store-2-line"></i> Sellers</a>
                <a href="users.php" class="menu-item active"><i class="ri-group-line"></i> Users</a>
            </nav>
            <div class="sidebar-footer">
                <a href="logout.php"><i class="ri-logout-box-r-line"></i> Sign Out</a>
            </div>
        </aside>
        
        <main class="main-content">
            <header class="top-header">
                <h1 class="page-title">Users</h1>
                <div class="user-info">
                    <span>Welcome, <?php echo htmlspecialchars($currentUser['name']); ?></span>
                    <div class="user-avatar"><?php echo strtoupper(substr($currentUser['name'], 0, 1)); ?></div>
                </div>
            </header>
            
            <div class="content-area">
                <?php if ($error): ?>
                    <div class="alert alert-error"><i class="ri-error-warning-line"></i> <?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <!-- Quick Stats -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon blue"><i class="ri-group-line"></i></div>
                        <div class="stat-content">
                            <div class="stat-value"><?php echo count($users); ?></div>
                            <div class="stat-label">Total Users</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon green"><i class="ri-user-line"></i></div>
                        <div class="stat-content">
                            <div class="stat-value"><?php echo $counts['customer']; ?></div>
                            <div class="stat-label">Customers</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon purple"><i class="ri-store-2-line"></i></div>
                        <div class="stat-content">
                            <div class="stat-value"><?php echo $counts['seller']; ?></div>
                            <div class="stat-label">Sellers</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon orange"><i class="ri-shield-user-line"></i></div>
                        <div class="stat-content">
                            <div class="stat-value"><?php echo $counts['admin']; ?></div>
                            <div class="stat-label">Admins</div>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">All Users</h3>
                        <span class="badge badge-info"><?php echo count($users); ?> Total</span>
                    </div>
                    <div class="card-body">
                        <?php if (count($users) > 0): ?>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                        <th>Joined</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($users as $user): ?>
                                        <tr>
                                            <td>#<?php echo str_pad($user['id'], 5, '0', STR_PAD_LEFT); ?></td>
                                            <td><strong><?php echo htmlspecialchars($user['name']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                                            <td>
                                                <?php
                                                $roleStyles = [
                                                    'admin' => 'badge-danger',
                                                    'seller' => 'badge-info',
                                                    'customer' => 'badge-success'
                                                ];
                                                $roleCls = $roleStyles[$user['role']] ?? 'badge-secondary';
                                                ?>
                                                <span class="badge <?php echo $roleCls; ?>"><?php echo ucfirst($user['role']); ?></span>
                                            </td>
                                            <td>
                                                <?php
                                                $statusStyles = [
                                                    'pending' => 'badge-warning',
                                                    'approved' => 'badge-success',
                                                    'rejected' => 'badge-danger'
                                                ];
                                                $statusCls = $statusStyles[$user['status']] ?? 'badge-secondary';
                                                ?>
                                                <span class="badge <?php echo $statusCls; ?>"><?php echo ucfirst($user['status']); ?></span>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="ri-group-line"></i>
                                <p>No users found</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

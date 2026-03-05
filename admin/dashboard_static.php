<?php
// Static Admin Dashboard - No Database Required for Basic Functions
session_start();

// Check if user is logged in as admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login_static.php");
    exit();
}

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

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login_static.php");
    exit();
}

// Handle seller approval (static simulation)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $sellerId = $_POST['seller_id'] ?? '';
    
    if ($action === 'approve' || $action === 'reject') {
        $message = ($action === 'approve') 
            ? "Seller has been approved successfully."
            : "Seller has been rejected.";
            
        setFlashMessage('success', $message);
        header("Location: dashboard_static.php");
        exit();
    }
}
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
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background: #f8f9fa;
        }
        
        .dashboard-container {
            display: flex;
            min-height: 100vh;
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
        
        .stat-icon.blue { background: #e3f2fd; color: #2196f3; }
        .stat-icon.green { background: #e8f5e8; color: #4caf50; }
        .stat-icon.orange { background: #fff3e0; color: #ff9800; }
        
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
        
        .table th, .table td {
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
        
        .btn-primary { background: #667eea; color: white; }
        .btn-primary:hover { background: #5a6fd8; }
        .btn-success { background: #4caf50; color: white; }
        .btn-success:hover { background: #45a049; }
        .btn-danger { background: #f44336; color: white; }
        .btn-danger:hover { background: #da190b; }
        .btn-sm { padding: 6px 12px; font-size: 13px; }
        
        .text-center { text-align: center; }
        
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
        
        .badge-danger {
            background: #ffebee;
            color: #c62828;
        }
        
        .logout-btn {
            background: #f44336;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 500;
        }
        
        .logout-btn:hover {
            background: #da190b;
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
                <a href="dashboard_static.php" class="menu-item active">
                    <i class="ri-dashboard-line"></i> Dashboard
                </a>
                <a href="#" class="menu-item">
                    <i class="ri-store-line"></i> Seller Management
                </a>
                <a href="#" class="menu-item">
                    <i class="ri-user-line"></i> User Management
                </a>
                <a href="#" class="menu-item">
                    <i class="ri-shopping-bag-line"></i> All Products
                </a>
                <a href="#" class="menu-item">
                    <i class="ri-shopping-cart-line"></i> Orders
                </a>
            </nav>
        </aside>
        
        <main class="main-content">
            <header class="top-header">
                <h1 class="page-title">Admin Dashboard</h1>
                
                <div class="user-info">
                    <span>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?>
                    </div>
                    <a href="?logout=true" class="logout-btn">
                        <i class="ri-logout-box-line"></i> Logout
                    </a>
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
                        <div class="stat-value">156</div>
                        <div class="stat-label">Total Users</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon green">
                            <i class="ri-store-line"></i>
                        </div>
                        <div class="stat-value">24</div>
                        <div class="stat-label">Total Sellers</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon orange">
                            <i class="ri-user-add-line"></i>
                        </div>
                        <div class="stat-value">8</div>
                        <div class="stat-label">Pending Sellers</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon blue">
                            <i class="ri-shopping-bag-line"></i>
                        </div>
                        <div class="stat-value">342</div>
                        <div class="stat-label">Total Products</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon green">
                            <i class="ri-shopping-cart-line"></i>
                        </div>
                        <div class="stat-value">89</div>
                        <div class="stat-label">Total Orders</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon orange">
                            <i class="ri-time-line"></i>
                        </div>
                        <div class="stat-value">12</div>
                        <div class="stat-label">Pending Orders</div>
                    </div>
                </div>
                
                <!-- Pending Sellers Section -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Pending Seller Approvals</h3>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Registration Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>John Smith</td>
                                    <td>john@example.com</td>
                                    <td>Jan 15, 2024</td>
                                    <td><span class="badge badge-warning">Pending</span></td>
                                    <td>
                                        <form method="POST" action="" style="display: inline;">
                                            <input type="hidden" name="seller_id" value="1">
                                            <button type="submit" name="action" value="approve" class="btn btn-success btn-sm">
                                                <i class="ri-check-line"></i> Approve
                                            </button>
                                            <button type="submit" name="action" value="reject" class="btn btn-danger btn-sm">
                                                <i class="ri-close-line"></i> Reject
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Sarah Johnson</td>
                                    <td>sarah@example.com</td>
                                    <td>Jan 14, 2024</td>
                                    <td><span class="badge badge-warning">Pending</span></td>
                                    <td>
                                        <form method="POST" action="" style="display: inline;">
                                            <input type="hidden" name="seller_id" value="2">
                                            <button type="submit" name="action" value="approve" class="btn btn-success btn-sm">
                                                <i class="ri-check-line"></i> Approve
                                            </button>
                                            <button type="submit" name="action" value="reject" class="btn btn-danger btn-sm">
                                                <i class="ri-close-line"></i> Reject
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Mike Wilson</td>
                                    <td>mike@example.com</td>
                                    <td>Jan 13, 2024</td>
                                    <td><span class="badge badge-warning">Pending</span></td>
                                    <td>
                                        <form method="POST" action="" style="display: inline;">
                                            <input type="hidden" name="seller_id" value="3">
                                            <button type="submit" name="action" value="approve" class="btn btn-success btn-sm">
                                                <i class="ri-check-line"></i> Approve
                                            </button>
                                            <button type="submit" name="action" value="reject" class="btn btn-danger btn-sm">
                                                <i class="ri-close-line"></i> Reject
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Recent Orders Section -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Recent Orders</h3>
                    </div>
                    <div class="card-body">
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
                                <tr>
                                    <td>#000001</td>
                                    <td>Alice Brown</td>
                                    <td>₹1,299.00</td>
                                    <td><span class="badge badge-success">Delivered</span></td>
                                    <td>Jan 20, 2024</td>
                                </tr>
                                <tr>
                                    <td>#000002</td>
                                    <td>Bob Davis</td>
                                    <td>₹899.00</td>
                                    <td><span class="badge badge-warning">Processing</span></td>
                                    <td>Jan 20, 2024</td>
                                </tr>
                                <tr>
                                    <td>#000003</td>
                                    <td>Carol White</td>
                                    <td>₹2,499.00</td>
                                    <td><span class="badge badge-warning">Pending</span></td>
                                    <td>Jan 19, 2024</td>
                                </tr>
                                <tr>
                                    <td>#000004</td>
                                    <td>David Lee</td>
                                    <td>₹599.00</td>
                                    <td><span class="badge badge-success">Delivered</span></td>
                                    <td>Jan 19, 2024</td>
                                </tr>
                                <tr>
                                    <td>#000005</td>
                                    <td>Emma Garcia</td>
                                    <td>₹1,899.00</td>
                                    <td><span class="badge badge-warning">Processing</span></td>
                                    <td>Jan 18, 2024</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

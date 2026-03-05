<?php
// Shared dashboard layout for Admin and Seller
// This file provides consistent UI structure for both dashboards

function renderDashboardHeader($title, $userRole, $userName) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo htmlspecialchars($title); ?> | FashionHub</title>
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
            
            .sidebar-logo i {
                font-size: 28px;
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
                position: sticky;
                top: 0;
                z-index: 100;
            }
            
            .page-title {
                font-size: 24px;
                font-weight: 600;
                color: #333;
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
            
            .user-dropdown {
                position: relative;
            }
            
            .dropdown-toggle {
                background: none;
                border: none;
                cursor: pointer;
                display: flex;
                align-items: center;
                gap: 8px;
                padding: 8px 12px;
                border-radius: 8px;
                transition: background 0.3s;
            }
            
            .dropdown-toggle:hover {
                background: #f8f9fa;
            }
            
            .dropdown-menu {
                position: absolute;
                top: 100%;
                right: 0;
                background: white;
                border: 1px solid #e1e5e9;
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.1);
                min-width: 200px;
                display: none;
                z-index: 1000;
            }
            
            .dropdown-menu.show {
                display: block;
            }
            
            .dropdown-item {
                display: block;
                padding: 12px 16px;
                color: #333;
                text-decoration: none;
                transition: background 0.3s;
            }
            
            .dropdown-item:hover {
                background: #f8f9fa;
            }
            
            .dropdown-divider {
                border-top: 1px solid #e1e5e9;
                margin: 4px 0;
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
            
            .stat-icon.red {
                background: #ffebee;
                color: #f44336;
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
            
            .btn-warning {
                background: #ff9800;
                color: white;
            }
            
            .btn-warning:hover {
                background: #e68900;
            }
            
            .btn-sm {
                padding: 6px 12px;
                font-size: 13px;
            }
            
            .badge {
                padding: 4px 8px;
                border-radius: 12px;
                font-size: 12px;
                font-weight: 500;
            }
            
            .badge-success {
                background: #e8f5e8;
                color: #4caf50;
            }
            
            .badge-warning {
                background: #fff3e0;
                color: #ff9800;
            }
            
            .badge-danger {
                background: #ffebee;
                color: #f44336;
            }
            
            .badge-info {
                background: #e3f2fd;
                color: #2196f3;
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
            
            .alert-warning {
                background: #fff3e0;
                border: 1px solid #ffe0b2;
                color: #f57c00;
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
                padding: 10px 15px;
                border: 1px solid #e1e5e9;
                border-radius: 6px;
                font-size: 14px;
            }
            
            .form-control:focus {
                outline: none;
                border-color: #667eea;
                box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            }
            
            .text-center {
                text-align: center;
            }
            
            .text-right {
                text-align: right;
            }
            
            .mb-0 {
                margin-bottom: 0;
            }
            
            @media (max-width: 768px) {
                .sidebar {
                    transform: translateX(-100%);
                    transition: transform 0.3s;
                }
                
                .sidebar.show {
                    transform: translateX(0);
                }
                
                .main-content {
                    margin-left: 0;
                }
                
                .stats-grid {
                    grid-template-columns: 1fr;
                }
            }
        </style>
    </head>
    <body>
    <?php
}

function renderDashboardSidebar($userRole) {
    ?>
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <i class="ri-shopping-bag-line"></i>
                <span>FashionHub</span>
            </div>
        </div>
        
        <nav class="sidebar-menu">
            <?php if ($userRole === 'admin'): ?>
                <a href="dashboard.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : ''; ?>">
                    <i class="ri-dashboard-line"></i> Dashboard
                </a>
                <a href="sellers.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) === 'sellers.php' ? 'active' : ''; ?>">
                    <i class="ri-store-line"></i> Seller Management
                </a>
                <a href="users.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) === 'users.php' ? 'active' : ''; ?>">
                    <i class="ri-user-line"></i> User Management
                </a>
                <a href="products.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) === 'products.php' ? 'active' : ''; ?>">
                    <i class="ri-shopping-bag-line"></i> All Products
                </a>
                <a href="orders.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) === 'orders.php' ? 'active' : ''; ?>">
                    <i class="ri-shopping-cart-line"></i> Orders
                </a>
            <?php elseif ($userRole === 'seller'): ?>
                <a href="dashboard.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : ''; ?>">
                    <i class="ri-dashboard-line"></i> Dashboard
                </a>
                <a href="products.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) === 'products.php' ? 'active' : ''; ?>">
                    <i class="ri-shopping-bag-line"></i> My Products
                </a>
                <a href="add-product.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) === 'add-product.php' ? 'active' : ''; ?>">
                    <i class="ri-add-line"></i> Add Product
                </a>
                <a href="orders.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) === 'orders.php' ? 'active' : ''; ?>">
                    <i class="ri-shopping-cart-line"></i> Orders
                </a>
            <?php endif; ?>
        </nav>
    </aside>
    <?php
}

function renderDashboardTopHeader($title, $userName, $userRole) {
    ?>
    <header class="top-header">
        <h1 class="page-title"><?php echo htmlspecialchars($title); ?></h1>
        
        <div class="user-info">
            <span>Welcome, <?php echo htmlspecialchars($userName); ?></span>
            <div class="user-dropdown">
                <button class="dropdown-toggle" onclick="toggleDropdown()">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($userName, 0, 1)); ?>
                    </div>
                    <i class="ri-arrow-down-s-line"></i>
                </button>
                
                <div class="dropdown-menu" id="userDropdown">
                    <a href="#" class="dropdown-item">
                        <i class="ri-user-line"></i> Profile
                    </a>
                    <a href="#" class="dropdown-item">
                        <i class="ri-settings-line"></i> Settings
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="../auth/logout.php" class="dropdown-item">
                        <i class="ri-logout-box-line"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </header>
    
    <script>
        function toggleDropdown() {
            document.getElementById('userDropdown').classList.toggle('show');
        }
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('userDropdown');
            const toggle = document.querySelector('.dropdown-toggle');
            
            if (!toggle.contains(event.target) && !dropdown.contains(event.target)) {
                dropdown.classList.remove('show');
            }
        });
    </script>
    <?php
}

function renderDashboardFooter() {
    ?>
    </body>
    </html>
    <?php
}
?>

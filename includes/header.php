<nav class="navbar">
    <div class="logo">
        <a href="../public/index.php" class="fh-logo">
            Fashion<span>Hub</span>
        </a>
    </div>

    <ul class="menu">
        <li><a href="../public/index.php">Home</a></li>
        <li><a href="../public/collection.php">Collection</a></li>

        <!-- PRODUCTS DROPDOWN -->
        <li class="dropdown">
            <a href="products.php">Products</a>

            <div class="mega-menu">
                <div class="mega-col">
                    <h4>Men</h4>
                    <a href="men.php">Clothing</a>
                    <a href="men.php">Shoes</a>
                    <a href="men.php">Accessories</a>
                </div>

                <div class="mega-col">
                    <h4>Women</h4>
                    <a href="women.php">Clothing</a>
                    <a href="women.php">Shoes</a>
                    <a href="women.php">Bags</a>
                </div>

                <div class="mega-col">
                    <h4>More</h4>
                    <a href="accessories.php">Accessories</a>
                    <a href="outerwear.php">Outerwear</a>
                    <a href="shoes.php">Shoes</a>
                    <a href="glasses.php">Glasses</a>
                </div>
            </div>
        </li>

        <li><a href="../public/best-selling.php">Best Selling</a></li>
    </ul>
    
    <!-- User Actions -->
    <div class="user-actions">
        <?php if (isset($_SESSION['user_id'])): ?>
            <!-- Logged in user -->
            <a href="../public/cart.php" class="cart-link">
                <i class="ri-shopping-cart-line"></i>
                <span class="cart-count">0</span>
            </a>
            <div class="user-dropdown">
                <a href="#" class="user-name">
                    <i class="ri-user-line"></i>
                    <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?>
                </a>
                <div class="dropdown-menu">
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <a href="../admin/dashboard.php">
                            <i class="ri-dashboard-line"></i> Admin Dashboard
                        </a>
                    <?php elseif ($_SESSION['role'] === 'seller'): ?>
                        <a href="../seller/dashboard.php">
                            <i class="ri-store-line"></i> Seller Dashboard
                        </a>
                    <?php else: ?>
                        <a href="../public/user/dashboard.php">
                            <i class="ri-user-line"></i> My Account
                        </a>
                        <a href="../public/user/orders.php">
                            <i class="ri-file-list-line"></i> My Orders
                        </a>
                    <?php endif; ?>
                    <a href="../auth/logout.php">
                        <i class="ri-logout-box-line"></i> Logout
                    </a>
                </div>
            </div>
        <?php else: ?>
            <!-- Not logged in -->
            <a href="../auth/login.php" class="login-btn">
                <i class="ri-login-box-line"></i> Login
            </a>
            <a href="../auth/register.php" class="register-btn">
                <i class="ri-user-add-line"></i> Register
            </a>
        <?php endif; ?>
    </div>
</nav>

<style>
.user-actions {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-left: auto;
}

.cart-link {
    display: flex;
    align-items: center;
    gap: 5px;
    color: #333;
    text-decoration: none;
    font-weight: 500;
    position: relative;
}

.cart-link:hover {
    color: #667eea;
}

.cart-count {
    background: #667eea;
    color: white;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: 600;
}

.login-btn, .register-btn {
    display: flex;
    align-items: center;
    gap: 5px;
    color: #333;
    text-decoration: none;
    font-weight: 500;
    padding: 8px 16px;
    border: 1px solid #e1e5e9;
    border-radius: 6px;
    transition: all 0.3s;
}

.login-btn:hover, .register-btn:hover {
    background: #f8f9fa;
    border-color: #667eea;
    color: #667eea;
}

.user-dropdown {
    position: relative;
}

.user-name {
    display: flex;
    align-items: center;
    gap: 5px;
    color: #333;
    text-decoration: none;
    font-weight: 500;
    padding: 8px 16px;
    border: 1px solid #e1e5e9;
    border-radius: 6px;
    transition: all 0.3s;
}

.user-name:hover {
    background: #f8f9fa;
    border-color: #667eea;
    color: #667eea;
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

.user-dropdown:hover .dropdown-menu {
    display: block;
}

.dropdown-menu a {
    display: block;
    padding: 12px 16px;
    color: #333;
    text-decoration: none;
    transition: background 0.3s;
}

.dropdown-menu a:hover {
    background: #f8f9fa;
}

.dropdown-menu a i {
    margin-right: 8px;
    width: 16px;
}

@media (max-width: 768px) {
    .user-actions {
        gap: 10px;
    }
    
    .login-btn, .register-btn, .user-name {
        padding: 6px 12px;
        font-size: 14px;
    }
}
</style>

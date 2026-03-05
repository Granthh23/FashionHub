<?php
// Products Management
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

// Flash helpers
function getFlashMessage($type) {
    $message = $_SESSION[$type] ?? '';
    unset($_SESSION[$type]);
    return $message;
}

function hasFlashMessage($type) {
    return isset($_SESSION[$type]) && !empty($_SESSION[$type]);
}

// Handle Add Product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = sanitizeInput($_POST['name'] ?? '');
    $description = sanitizeInput($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $category = sanitizeInput($_POST['category'] ?? '');
    $stock = intval($_POST['stock'] ?? 0);
    $status = sanitizeInput($_POST['status'] ?? 'active');
    $sellerId = intval($_POST['seller_id'] ?? 0);
    
    if (empty($name) || $price <= 0 || empty($category) || $sellerId <= 0) {
        $_SESSION['error'] = "Please fill in all required fields.";
    } else {
        // Handle image upload
        $image = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../public/assets/Images/products/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileName = time() . '_' . basename($_FILES['image']['name']);
            $targetFile = $uploadDir . $fileName;
            $imageType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
            
            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (in_array($imageType, $allowedTypes)) {
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                    $image = $fileName;
                } else {
                    $_SESSION['error'] = "Failed to upload image.";
                }
            } else {
                $_SESSION['error'] = "Only JPG, JPEG, PNG, GIF, WEBP images allowed.";
            }
        }
        
        if (!isset($_SESSION['error'])) {
            try {
                $productData = [
                    'name' => $name,
                    'description' => $description,
                    'price' => $price,
                    'category' => $category,
                    'stock' => $stock,
                    'status' => $status,
                    'seller_id' => $sellerId,
                    'created_at' => date('Y-m-d H:i:s')
                ];
                
                if ($image) {
                    $productData['image'] = $image;
                }
                
                $result = insertRecord('products', $productData);
                if ($result) {
                    $_SESSION['success'] = "Product '{$name}' added successfully!";
                } else {
                    $_SESSION['error'] = "Failed to add product.";
                }
            } catch (Exception $e) {
                $_SESSION['error'] = "Error: " . $e->getMessage();
            }
        }
    }
    header("Location: products.php");
    exit();
}

// Handle product deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_product'])) {
    $productId = intval($_POST['product_id'] ?? 0);
    if ($productId > 0) {
        try {
            $result = executeQuery("DELETE FROM products WHERE id = ?", [$productId]);
            if ($result) {
                $_SESSION['success'] = "Product deleted successfully.";
            } else {
                $_SESSION['error'] = "Failed to delete product.";
            }
        } catch (Exception $e) {
            $_SESSION['error'] = "Error: " . $e->getMessage();
        }
    }
    header("Location: products.php");
    exit();
}

// Handle product status toggle
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_status'])) {
    $productId = intval($_POST['product_id'] ?? 0);
    $newStatus = $_POST['new_status'] ?? '';
    if ($productId > 0 && in_array($newStatus, ['active', 'inactive'])) {
        $result = updateRecord('products', ['status' => $newStatus], 'id = ?', [$productId]);
        if ($result) {
            $_SESSION['success'] = "Product status updated.";
        } else {
            $_SESSION['error'] = "Failed to update product.";
        }
    }
    header("Location: products.php");
    exit();
}

// Fetch all products with seller info
$products = [];
$sellers = [];
$error = '';
try {
    $products = fetchAll("
        SELECT p.id, p.name, p.price, p.category, p.stock, p.status, p.created_at, p.image_url,
               u.name as seller_name
        FROM products p 
        JOIN users u ON p.seller_id = u.id 
        ORDER BY p.created_at DESC
    ");
    // Get sellers for the add product dropdown
    $sellers = fetchAll("SELECT id, name, email FROM users WHERE role = 'seller' AND status = 'approved' ORDER BY name");
} catch (Exception $e) {
    $error = "Failed to fetch data: " . $e->getMessage();
}

$currentUser = ['name' => $_SESSION['user_name'] ?? 'Admin'];
$categories = ['Men', 'Women', 'Accessories', 'Outerwear', 'Shoes', 'Glasses'];
$showForm = isset($_GET['add']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products | FashionHub Admin</title>
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.css">
    <style>
        /* Add Product Form Styles */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .form-grid .form-group.full-width {
            grid-column: 1 / -1;
        }
        .form-group {
            margin-bottom: 4px;
        }
        .form-label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            font-size: 13px;
            color: #374151;
        }
        .form-label .required {
            color: #dc2626;
        }
        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid #e5e7eb;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            transition: border-color 0.2s, box-shadow 0.2s;
            background: #fff;
        }
        .form-control:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }
        textarea.form-control {
            resize: vertical;
            min-height: 80px;
        }
        select.form-control {
            cursor: pointer;
        }
        .form-hint {
            font-size: 12px;
            color: #9ca3af;
            margin-top: 4px;
        }
        .form-actions {
            display: flex;
            gap: 10px;
            padding-top: 8px;
        }
        .add-product-toggle {
            margin-bottom: 20px;
        }
    </style>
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
                <a href="products.php" class="menu-item active"><i class="ri-box-3-line"></i> Products</a>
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
                <h1 class="page-title">Products</h1>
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
                
                <!-- Add Product Section -->
                <?php if ($showForm): ?>
                <div class="card" style="margin-bottom: 24px;">
                    <div class="card-header">
                        <h3 class="card-title"><i class="ri-add-circle-line" style="margin-right: 6px;"></i> Add New Product</h3>
                        <a href="products.php" class="btn btn-outline btn-sm"><i class="ri-close-line"></i> Cancel</a>
                    </div>
                    <div class="card-body card-body-padded">
                        <form method="POST" action="products.php" enctype="multipart/form-data">
                            <input type="hidden" name="add_product" value="1">
                            <div class="form-grid">
                                <div class="form-group full-width">
                                    <label class="form-label">Product Name <span class="required">*</span></label>
                                    <input type="text" name="name" class="form-control" placeholder="e.g. Classic Oxford Shirt" required>
                                </div>
                                
                                <div class="form-group full-width">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control" placeholder="Product description..."></textarea>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Price (₹) <span class="required">*</span></label>
                                    <input type="number" name="price" class="form-control" placeholder="0.00" step="0.01" min="0.01" required>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Stock Quantity <span class="required">*</span></label>
                                    <input type="number" name="stock" class="form-control" placeholder="0" min="0" value="0" required>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Category <span class="required">*</span></label>
                                    <select name="category" class="form-control" required>
                                        <option value="">Select Category</option>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?php echo $cat; ?>"><?php echo $cat; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Seller <span class="required">*</span></label>
                                    <select name="seller_id" class="form-control" required>
                                        <option value="">Select Seller</option>
                                        <?php foreach ($sellers as $seller): ?>
                                            <option value="<?php echo $seller['id']; ?>">
                                                <?php echo htmlspecialchars($seller['name']); ?> (<?php echo htmlspecialchars($seller['email']); ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-control">
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Product Image</label>
                                    <input type="file" name="image" class="form-control" accept="image/*">
                                    <div class="form-hint">JPG, PNG, GIF, WEBP — Max 5MB</div>
                                </div>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn btn-success">
                                    <i class="ri-save-line"></i> Save Product
                                </button>
                                <a href="products.php" class="btn btn-outline">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Products Table -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">All Products</h3>
                        <div style="display: flex; gap: 10px; align-items: center;">
                            <span class="badge badge-info"><?php echo count($products); ?> Total</span>
                            <?php if (!$showForm): ?>
                                <a href="products.php?add=1" class="btn btn-success btn-sm">
                                    <i class="ri-add-line"></i> Add Product
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if (count($products) > 0): ?>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Category</th>
                                        <th>Stock</th>
                                        <th>Seller</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($products as $product): ?>
                                        <tr>
                                            <td>#<?php echo str_pad($product['id'], 5, '0', STR_PAD_LEFT); ?></td>
                                            <td><strong><?php echo htmlspecialchars($product['name']); ?></strong></td>
                                            <td>₹<?php echo number_format($product['price'], 2); ?></td>
                                            <td><span class="badge badge-secondary"><?php echo htmlspecialchars($product['category']); ?></span></td>
                                            <td>
                                                <?php if ($product['stock'] <= 0): ?>
                                                    <span class="badge badge-danger">Out of Stock</span>
                                                <?php elseif ($product['stock'] <= 5): ?>
                                                    <span class="badge badge-warning"><?php echo $product['stock']; ?> left</span>
                                                <?php else: ?>
                                                    <span style="color: #059669; font-weight: 600;"><?php echo $product['stock']; ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($product['seller_name']); ?></td>
                                            <td>
                                                <span class="badge <?php echo $product['status'] === 'active' ? 'badge-success' : 'badge-danger'; ?>">
                                                    <?php echo ucfirst($product['status']); ?>
                                                </span>
                                            </td>
                                            <td class="actions-cell">
                                                <form method="POST" action="products.php">
                                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                                    <input type="hidden" name="toggle_status" value="1">
                                                    <input type="hidden" name="new_status" value="<?php echo $product['status'] === 'active' ? 'inactive' : 'active'; ?>">
                                                    <button type="submit" class="btn <?php echo $product['status'] === 'active' ? 'btn-warning' : 'btn-success'; ?> btn-xs">
                                                        <i class="<?php echo $product['status'] === 'active' ? 'ri-eye-off-line' : 'ri-eye-line'; ?>"></i>
                                                        <?php echo $product['status'] === 'active' ? 'Deactivate' : 'Activate'; ?>
                                                    </button>
                                                </form>
                                                <form method="POST" action="products.php" onsubmit="return confirm('Delete this product permanently?')">
                                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                                    <input type="hidden" name="delete_product" value="1">
                                                    <button type="submit" class="btn btn-danger btn-xs">
                                                        <i class="ri-delete-bin-line"></i> Delete
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="ri-box-3-line"></i>
                                <p>No products found</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

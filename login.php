<?php
// Mixed Login System - Static Admin + Database Users
session_start();
require_once 'config/db_simple.php';

// Static admin credentials
$static_admin = [
    'username' => 'admin',
    'password' => 'admin123',
    'role' => 'admin',
    'name' => 'Admin User',
    'redirect' => 'admin/dashboard.php'
];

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

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Validation
    $errors = array();
    
    if (empty($username)) {
        $errors[] = "Username is required.";
    }
    
    if (empty($password)) {
        $errors[] = "Password is required.";
    }
    
    // Check static admin first
    if (empty($errors)) {
        if ($username === $static_admin['username'] && $password === $static_admin['password']) {
            // Admin login successful
            $_SESSION['user_id'] = 1;
            $_SESSION['user_name'] = $static_admin['name'];
            $_SESSION['user_role'] = $static_admin['role'];
            $_SESSION['user_status'] = 'approved';
            $_SESSION['logged_in'] = true;
            
            setFlashMessage('success', "Welcome back, " . $static_admin['name'] . "!");
            header("Location: " . $static_admin['redirect']);
            exit();
        } else {
            // Check database for other users (sellers/customers)
            $user = fetchOne("SELECT * FROM users WHERE email = ?", array($username));
            
            if ($user && verifyPassword($password, $user['password'])) {
                // Check seller approval status
                if ($user['role'] === 'seller' && $user['status'] === 'pending') {
                    $errors[] = "Your seller account is awaiting admin approval. You will be notified once approved.";
                } elseif ($user['role'] === 'seller' && $user['status'] === 'rejected') {
                    $errors[] = "Your seller account has been rejected. Please contact support.";
                } else {
                    // Successful login for sellers and customers
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_role'] = $user['role'];
                    $_SESSION['user_status'] = $user['status'];
                    $_SESSION['logged_in'] = true;
                    
                    setFlashMessage('success', "Welcome back, " . $user['name'] . "!");
                    
                    // Redirect based on role
                    switch ($user['role']) {
                        case 'seller':
                            header("Location: seller/dashboard.php");
                            break;
                        case 'customer':
                            header("Location: public/index.php");
                            break;
                        default:
                            header("Location: public/index.php");
                            break;
                    }
                    exit();
                }
            } else {
                $errors[] = "Invalid username or password.";
            }
        }
    }
    
    // Store errors in session
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old_input'] = $_POST;
        header("Location: login.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | FashionHub</title>
    <link rel="stylesheet" href="public/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.css">
    <style>
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
        }
        
        .login-card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 450px;
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .login-header h1 {
            color: #333;
            font-size: 32px;
            margin-bottom: 10px;
        }
        
        .login-header p {
            color: #666;
            font-size: 16px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .btn-login {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
        }
        
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .alert-error {
            background: #fee;
            border: 1px solid #fcc;
            color: #c33;
        }
        
        .alert-success {
            background: #efe;
            border: 1px solid #cfc;
            color: #3c3;
        }
        
        .alert ul {
            margin: 0;
            padding-left: 20px;
        }
        
        .credentials-info {
            background: #f8f9ff;
            border: 1px solid #e1e5e9;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .credentials-info h4 {
            margin: 0 0 10px 0;
            color: #333;
            font-size: 14px;
        }
        
        .credentials-info p {
            margin: 5px 0;
            font-size: 13px;
            color: #666;
        }
        
        .credentials-info strong {
            color: #667eea;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h1>Welcome Back</h1>
                <p>Login to your FashionHub account</p>
            </div>
            
            <?php if (hasFlashMessage('success')): ?>
                <div class="alert alert-success">
                    <?php echo getFlashMessage('success'); ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])): ?>
                <div class="alert alert-error">
                    <ul>
                        <?php foreach ($_SESSION['errors'] as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php unset($_SESSION['errors']); ?>
            <?php endif; ?>
            
            <div class="credentials-info">
                <h4><i class="ri-information-line"></i> Login Credentials</h4>
                <p><strong>Admin (Static):</strong> username: admin, password: admin123</p>
                <p><strong>Sellers/Customers:</strong> Use email and password from database</p>
                <p><small>Register new sellers/customers at register.php</small></p>
            </div>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required 
                           value="<?php echo htmlspecialchars($_SESSION['old_input']['username'] ?? ''); ?>"
                           placeholder="Enter username">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required 
                           placeholder="Enter password">
                </div>
                
                <button type="submit" class="btn-login">Sign In</button>
            </form>
        </div>
    </div>
    
    <script>
        // Clear old input after page load
        <?php if (isset($_SESSION['old_input'])): ?>
            <?php unset($_SESSION['old_input']); ?>
        <?php endif; ?>
    </script>
</body>
</html>

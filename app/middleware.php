<?php
// Start session for all pages
session_start();

// Include database configuration
require_once __DIR__ . '/../config/db.php';

// Authentication middleware functions
class AuthMiddleware {
    
    // Check if user is logged in
    public static function isLoggedIn() {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
    
    // Get current user role
    public static function getUserRole() {
        return $_SESSION['user_role'] ?? null;
    }
    
    // Get current user ID
    public static function getUserId() {
        return $_SESSION['user_id'] ?? null;
    }
    
    // Get current user data
    public static function getCurrentUser() {
        if (!self::isLoggedIn()) {
            return null;
        }
        
        $userId = self::getUserId();
        return fetchOne("SELECT * FROM users WHERE id = ?", [$userId]);
    }
    
    // Require user to be logged in
    public static function requireAuth() {
        if (!self::isLoggedIn()) {
            $_SESSION['error'] = "Please login to continue.";
            header("Location: ../auth/login.php");
            exit();
        }
    }
    
    // Require specific role
    public static function requireRole($role) {
        self::requireAuth();
        
        if (self::getUserRole() !== $role) {
            $_SESSION['error'] = "Access denied. Insufficient permissions.";
            header("Location: ../auth/login.php");
            exit();
        }
    }
    
    // Require admin role
    public static function requireAdmin() {
        self::requireRole('admin');
    }
    
    // Require seller role
    public static function requireSeller() {
        self::requireAuth();
        
        if (self::getUserRole() !== 'seller') {
            $_SESSION['error'] = "Access denied. Seller account required.";
            header("Location: ../auth/login.php");
            exit();
        }
        
        // Check if seller is approved
        $user = self::getCurrentUser();
        if ($user['status'] !== 'approved') {
            $_SESSION['error'] = "Your seller account is " . $user['status'] . ". Please wait for admin approval.";
            header("Location: ../auth/login.php");
            exit();
        }
    }
    
    // Require customer role
    public static function requireCustomer() {
        self::requireRole('customer');
    }
    
    // Check if current user can access admin area
    public static function canAccessAdmin() {
        return self::isLoggedIn() && self::getUserRole() === 'admin';
    }
    
    // Check if current user can access seller area
    public static function canAccessSeller() {
        if (!self::isLoggedIn() || self::getUserRole() !== 'seller') {
            return false;
        }
        
        $user = self::getCurrentUser();
        return $user['status'] === 'approved';
    }
    
    // Check if current user can access customer area
    public static function canAccessCustomer() {
        return self::isLoggedIn() && self::getUserRole() === 'customer';
    }
    
    // Login user
    public static function login($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_status'] = $user['status'];
        $_SESSION['logged_in'] = true;
    }
    
    // Logout user
    public static function logout() {
        session_destroy();
        header("Location: ../auth/login.php");
        exit();
    }
    
    // Redirect based on role
    public static function redirectBasedOnRole($role) {
        switch ($role) {
            case 'admin':
                header("Location: ../admin/dashboard.php");
                break;
            case 'seller':
                header("Location: ../seller/dashboard.php");
                break;
            case 'customer':
                header("Location: ../public/index.php");
                break;
            default:
                header("Location: ../public/index.php");
                break;
        }
        exit();
    }
}

// Helper functions for flash messages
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

// Initialize flash message arrays if not exists
if (!isset($_SESSION['success'])) $_SESSION['success'] = '';
if (!isset($_SESSION['error'])) $_SESSION['error'] = '';
if (!isset($_SESSION['warning'])) $_SESSION['warning'] = '';
if (!isset($_SESSION['info'])) $_SESSION['info'] = '';
?>

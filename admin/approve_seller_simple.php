<?php
// Start session and include database configuration
session_start();
require_once __DIR__ . '/../config/db_simple.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../auth/login_fixed.php");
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

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sellerId = intval($_POST['seller_id'] ?? 0);
    $action = sanitizeInput($_POST['action'] ?? '');
    
    if ($sellerId > 0 && in_array($action, ['approve', 'reject'])) {
        // Get seller info
        $seller = fetchOne("SELECT name, email FROM users WHERE id = ? AND role = 'seller'", [$sellerId]);
        
        if ($seller) {
            $newStatus = ($action === 'approve') ? 'approved' : 'rejected';
            
            // Update seller status
            $updated = updateRecord('users', 
                ['status' => $newStatus], 
                'id = ?', 
                [$sellerId]
            );
            
            if ($updated) {
                $message = ($action === 'approve') 
                    ? "Seller {$seller['name']} has been approved successfully."
                    : "Seller {$seller['name']} has been rejected.";
                    
                setFlashMessage('success', $message);
            } else {
                setFlashMessage('error', 'Failed to update seller status. Please try again.');
            }
        } else {
            setFlashMessage('error', 'Seller not found.');
        }
    } else {
        setFlashMessage('error', 'Invalid request.');
    }
    
    // Redirect back to dashboard
    header("Location: dashboard_simple.php");
    exit();
}

// If not POST request, redirect to dashboard
header("Location: dashboard_simple.php");
exit();
?>

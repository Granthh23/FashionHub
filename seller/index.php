<?php
// Seller Dashboard Entry Point
session_start();

// Check if user is logged in and is seller
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'seller') {
    header("Location: ../auth/login.php");
    exit();
}

// Redirect to main dashboard
header("Location: dashboard.php");
exit();
?>

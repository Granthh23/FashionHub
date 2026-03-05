<?php
// Admin Dashboard Entry Point
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Redirect to main dashboard
header("Location: dashboard.php");
exit();
?>

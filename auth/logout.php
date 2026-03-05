<?php
// Start session and include middleware
require_once __DIR__ . '/../app/middleware.php';

// Logout the user
AuthMiddleware::logout();
?>
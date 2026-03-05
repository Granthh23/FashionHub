<?php
include_once __DIR__ . '/../helpers/auth.php';

if (!isAdmin()) {
    header("Location: ../auth/login.php");
    exit;
}
?>

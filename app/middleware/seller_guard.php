<?php
include_once __DIR__ . '/../helpers/auth.php';

if (!isSeller()) {
    header("Location: ../auth/login.php");
    exit;
}
?>

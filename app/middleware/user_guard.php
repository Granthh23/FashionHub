<?php
include_once __DIR__ . '/../helpers/auth.php';

if (!isUser()) {
    header("Location: ../auth/login.php");
    exit;
}
?>

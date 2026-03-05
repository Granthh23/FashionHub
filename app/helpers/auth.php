<?php
session_start();

function isAdmin() {
    return isset($_SESSION['admin_id']);
}

function isSeller() {
    return isset($_SESSION['seller_id']);
}

function isUser() {
    return isset($_SESSION['user_id']);
}
?>

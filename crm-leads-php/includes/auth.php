<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireLogin(string $basePath = ''): void {
    if (empty($_SESSION['user_id'])) {
        header("Location: {$basePath}login.php");
        exit;
    }
}
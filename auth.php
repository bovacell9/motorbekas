<?php
// auth.php - simple session-based auth guard
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Adjust this session key to match your login code (e.g. 'user', 'username', 'id')
if (empty($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

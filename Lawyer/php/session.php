<?php
// php/session.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Global authorization protection check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Lawyer') {
    echo json_encode(["status" => "unauthorized", "message" => "Access denied. Please log in."]);
    exit();
}
?>
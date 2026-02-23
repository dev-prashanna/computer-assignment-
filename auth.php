<?php
// auth.php - Session and authentication helpers

session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: index.php');
        exit;
    }
}

function currentUser() {
    return [
        'id'       => $_SESSION['user_id'] ?? null,
        'username' => $_SESSION['username'] ?? null,
    ];
}

function logout() {
    session_destroy();
    header('Location: index.php');
    exit;
}
?>

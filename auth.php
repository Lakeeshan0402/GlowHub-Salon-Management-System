<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function get_user_name() {
    return isset($_SESSION['user_name']) ? $_SESSION['user_name'] : "Guest";
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
}
?>
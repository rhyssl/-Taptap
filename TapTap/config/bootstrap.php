<?php
define('ROOT_PATH', dirname(__DIR__));

require_once ROOT_PATH . '/config/session.php';
require_once ROOT_PATH . '/config/database.php';

function url($path = '') {
    return BASE_URL . '/index.php?url=' . $path;
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

function getCurrentUsername() {
    return $_SESSION['username'] ?? null;
}

function getCurrentFullName() {
    return $_SESSION['full_name'] ?? null;
}

function displaySuccess() {
    if (isset($_SESSION['success'])) {
        $msg = $_SESSION['success'];
        unset($_SESSION['success']);
        return '<div class="alert alert-success alert-dismissible fade show">' .
               htmlspecialchars($msg) .
               '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
    return '';
}

function displayError() {
    if (isset($_SESSION['error'])) {
        $msg = $_SESSION['error'];
        unset($_SESSION['error']);
        return '<div class="alert alert-danger alert-dismissible fade show">' .
               htmlspecialchars($msg) .
               '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
    return '';
}

function escape($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
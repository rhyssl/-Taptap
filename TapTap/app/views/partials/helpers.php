<?php
// Helper functions for views

function isLoggedIn() {
    return hasSession('user_id');
}

function getCurrentUserId() {
    return getSession('user_id');
}

function getCurrentUsername() {
    return getSession('username');
}

function getCurrentFullName() {
    return getSession('full_name');
}

function displaySuccess() {
    if (hasSession('success')) {
        $message = getSession('success');
        removeSession('success');
        return '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    ' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>';
    }
    return '';
}

function displayError() {
    if (hasSession('error')) {
        $message = getSession('error');
        removeSession('error');
        return '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    ' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>';
    }
    return '';
}

function getBaseUrl() {
    return BASE_URL;
}
?>
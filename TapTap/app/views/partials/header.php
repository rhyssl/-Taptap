<?php require_once ROOT_PATH . '/config/bootstrap.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>TapTap - Social Network</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-dark: #000000;
            --primary-yellow: #ffc107;
            --primary-white: #ffffff;
            --gray-light: #f8f9fa;
        }
        body {
            background-color: var(--gray-light);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar-dark {
            background-color: var(--primary-dark) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
        .navbar-brand i {
            color: var(--primary-yellow);
        }
        .nav-link:hover {
            color: var(--primary-yellow) !important;
        }
        .card {
            border: none;
            border-radius: 12px;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .btn-warning {
            background-color: var(--primary-yellow);
            border-color: var(--primary-yellow);
            color: var(--primary-dark);
            font-weight: 500;
        }
        .btn-warning:hover {
            background-color: #e0a800;
            border-color: #e0a800;
            color: var(--primary-dark);
        }
        .rounded-circle {
            object-fit: cover;
            border: 3px solid var(--primary-yellow);
        }
        @keyframes heartbeat {
            0% { transform: scale(1); }
            50% { transform: scale(1.3); }
            100% { transform: scale(1); }
        }
        .like-btn .fa-heart.text-danger {
            animation: heartbeat 0.3s ease-in-out;
        }
        @media (max-width: 768px) {
            .container {
                padding-left: 15px;
                padding-right: 15px;
            }
            .card-body {
                padding: 1rem;
            }
            .navbar-brand {
                font-size: 1.2rem;
            }
            .rounded-circle {
                width: 40px !important;
                height: 40px !important;
            }
        }
        .form-control:focus {
            border-color: var(--primary-yellow);
            box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25);
        }
        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(0,0,0,0.1);
            border-radius: 50%;
            border-top-color: var(--primary-yellow);
            animation: spin 0.6s linear infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <?php if (isLoggedIn()): ?>
        <?php include ROOT_PATH . '/app/views/partials/navbar.php'; ?>
    <?php endif; ?>

    <main class="container mt-4">
        <?= displaySuccess() ?>
        <?= displayError() ?>
        <!-- Additional flash messages from other controllers can be added here -->
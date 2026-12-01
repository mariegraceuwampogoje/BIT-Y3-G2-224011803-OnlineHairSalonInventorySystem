<?php

require_once __DIR__ . '/includes/bootstrap.php';

if (!empty($_SESSION['user_id'])) {
    redirect('dashboard.php');
}

$message = '';
$messageType = '';

if (isPost()) {
    requireCsrf();

    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $message = 'Email and password are required.';
        $messageType = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
        $messageType = 'error';
    } else {
        $user = $authController->login($email, $password);

        if (!$user) {
            $message = 'Incorrect email or password.';
            $messageType = 'error';
        } else {
            session_regenerate_id(true);
            refreshCSRFToken();

            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            redirect('dashboard.php');
        }
    }
}

$pageTitle = 'Login';
$showNav = false;
include __DIR__ . '/views/auth/login.php';

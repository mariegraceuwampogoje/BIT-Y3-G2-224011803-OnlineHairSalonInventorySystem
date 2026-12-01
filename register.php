<?php

require_once __DIR__ . '/includes/bootstrap.php';

if (!empty($_SESSION['user_id'])) {
    redirect('dashboard.php');
}

$message = '';
$messageType = '';

if (isPost()) {
    requireCsrf();

    $username = trim((string)($_POST['username'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $confirm = (string)($_POST['confirm_password'] ?? '');

    if ($username === '' || $email === '' || $password === '' || $confirm === '') {
        $message = 'All fields are required.';
        $messageType = 'error';
    } elseif (strlen($username) > 100 || strlen($email) > 150) {
        $message = 'Username or email is too long.';
        $messageType = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
        $messageType = 'error';
    } elseif (strlen($password) < 8) {
        $message = 'Password must contain at least 8 characters.';
        $messageType = 'error';
    } elseif ($password !== $confirm) {
        $message = 'Passwords do not match.';
        $messageType = 'error';
    } else {
        try {
            $authController->register($username, $email, $password);
            $_POST = [];
            refreshCSRFToken();
            $message = 'Registration successful! You can now log in.';
            $messageType = 'success';
        } catch (Throwable $e) {
            $message = $e->getMessage();
            $messageType = 'error';
        }
    }
}

$pageTitle = 'Register';
$showNav = false;
include __DIR__ . '/views/auth/register.php';

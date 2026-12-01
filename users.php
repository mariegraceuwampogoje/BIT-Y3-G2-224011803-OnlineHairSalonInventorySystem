<?php

require_once __DIR__ . '/includes/bootstrap.php';
requireAuth();
requireAdmin();

$message = '';
$error = '';
$currentUserId = (int)$_SESSION['user_id'];

if (isPost()) {
    requireCsrf();
    $action = (string)($_POST['action'] ?? '');

    try {
        if ($action === 'add') {
            $userController->store($_POST);
            $message = 'User added successfully.';
        } elseif ($action === 'update') {
            $userController->update($_POST, $currentUserId);
            $message = 'User updated successfully.';
        } elseif ($action === 'delete') {
            $userId = positiveInt($_POST['user_id'] ?? null);
            if ($userId === null) {
                throw new InvalidArgumentException('Invalid user ID.');
            }
            $userController->destroy($userId, $currentUserId);
            $message = 'User deleted successfully.';
        } else {
            throw new InvalidArgumentException('Unknown action.');
        }
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

$editUser = null;
$editId = isset($_GET['edit']) ? positiveInt($_GET['edit']) : null;

if ($editId !== null) {
    $editUser = $userController->show($editId);

    if (!$editUser) {
        $error = 'User not found.';
    }
}

$users = $userController->index();

$pageTitle = 'Users';
include __DIR__ . '/views/users/index.php';

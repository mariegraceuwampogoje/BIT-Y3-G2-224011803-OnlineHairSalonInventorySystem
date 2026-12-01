<?php

require_once __DIR__ . '/includes/bootstrap.php';
requireAuth();

$message = '';
$error = '';

if (isPost()) {
    requireCsrf();
    $action = (string)($_POST['action'] ?? '');

    try {
        if ($action === 'add') {
            $categoryController->store($_POST);
            $message = 'Category added successfully.';
        } elseif ($action === 'update') {
            $categoryController->update($_POST);
            $message = 'Category updated successfully.';
        } elseif ($action === 'delete') {
            $categoryId = positiveInt($_POST['category_id'] ?? null);
            if ($categoryId === null) {
                throw new InvalidArgumentException('Invalid category ID.');
            }
            $categoryController->destroy($categoryId);
            $message = 'Category deleted successfully.';
        } else {
            throw new InvalidArgumentException('Unknown action.');
        }
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

$editCategory = null;
$editId = isset($_GET['edit']) ? positiveInt($_GET['edit']) : null;

if ($editId !== null) {
    $editCategory = $categoryController->show($editId);

    if (!$editCategory) {
        $error = 'Category not found.';
    }
}

$categories = $categoryController->index();

$pageTitle = 'Categories';
include __DIR__ . '/views/categories/index.php';

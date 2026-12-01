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
            $productController->store($_POST);
            $message = 'Product added successfully.';
        } elseif ($action === 'update') {
            $productController->update($_POST);
            $message = 'Product updated successfully.';
        } elseif ($action === 'activate' || $action === 'deactivate') {
            $productId = positiveInt($_POST['product_id'] ?? null);
            if ($productId === null) {
                throw new InvalidArgumentException('Invalid product ID.');
            }
            $productController->changeStatus($productId, $action === 'activate' ? 1 : 0);
            $message = $action === 'activate'
                ? 'Product activated successfully.'
                : 'Product deactivated successfully.';
        } elseif ($action === 'delete') {
            $productId = positiveInt($_POST['product_id'] ?? null);
            if ($productId === null) {
                throw new InvalidArgumentException('Invalid product ID.');
            }
            $productController->destroy($productId);
            $message = 'Product deleted successfully.';
        } else {
            throw new InvalidArgumentException('Unknown action.');
        }
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

$editProduct = null;
$editId = isset($_GET['edit']) ? positiveInt($_GET['edit']) : null;

if ($editId !== null) {
    $editProduct = $productController->show($editId);

    if (!$editProduct) {
        $error = 'Product not found.';
    }
}

$products = $productController->index();
$categories = $productController->categories();

$pageTitle = 'Products';
include __DIR__ . '/views/products/index.php';

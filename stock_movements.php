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
            $movementController->store($_POST);
            $message = 'Stock movement recorded successfully.';
        } elseif ($action === 'update') {
            $movementController->update($_POST);
            $message = 'Stock movement updated successfully. Stock levels were recalculated.';
        } elseif ($action === 'delete') {
            $movementId = positiveInt($_POST['movement_id'] ?? null);
            if ($movementId === null) {
                throw new InvalidArgumentException('Invalid stock movement ID.');
            }
            $movementController->destroy($movementId);
            $message = 'Stock movement deleted successfully. Stock levels were recalculated.';
        } else {
            throw new InvalidArgumentException('Unknown action.');
        }
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

$editMovement = null;
$editId = isset($_GET['edit']) ? positiveInt($_GET['edit']) : null;

if ($editId !== null) {
    $editMovement = $movementController->show($editId);

    if (!$editMovement) {
        $error = 'Stock movement not found.';
    }
}

$movements = $movementController->index();
$products = $productController->options();
$suppliers = $supplierController->options();

$pageTitle = 'Stock Movements';
include __DIR__ . '/views/stock_movements/index.php';

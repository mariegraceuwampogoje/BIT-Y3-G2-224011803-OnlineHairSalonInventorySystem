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
            $supplierController->store($_POST);
            $message = 'Supplier added successfully.';
        } elseif ($action === 'update') {
            $supplierController->update($_POST);
            $message = 'Supplier updated successfully.';
        } elseif ($action === 'delete') {
            $supplierId = positiveInt($_POST['supplier_id'] ?? null);
            if ($supplierId === null) {
                throw new InvalidArgumentException('Invalid supplier ID.');
            }
            $supplierController->destroy($supplierId);
            $message = 'Supplier deleted successfully.';
        } else {
            throw new InvalidArgumentException('Unknown action.');
        }
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

$editSupplier = null;
$editId = isset($_GET['edit']) ? positiveInt($_GET['edit']) : null;

if ($editId !== null) {
    $editSupplier = $supplierController->show($editId);

    if (!$editSupplier) {
        $error = 'Supplier not found.';
    }
}

$suppliers = $supplierController->index();

$pageTitle = 'Suppliers';
include __DIR__ . '/views/suppliers/index.php';

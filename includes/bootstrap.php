<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(generateCSRFToken()) . '">';
}

function isPost(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function requirePost(): void
{
    if (!isPost()) {
        http_response_code(405);
        exit('Method not allowed.');
    }
}

function requireCsrf(): void
{
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        exit('Invalid security token. Please refresh the page and try again.');
    }
}

function positiveInt($value): ?int
{
    if (!ctype_digit((string)$value) || (int)$value < 1) {
        return null;
    }

    return (int)$value;
}

function money($value): string
{
    return number_format((float)$value, 2);
}

require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/DashboardController.php';
require_once __DIR__ . '/../controllers/CategoryController.php';
require_once __DIR__ . '/../controllers/ProductController.php';
require_once __DIR__ . '/../controllers/SupplierController.php';
require_once __DIR__ . '/../controllers/StockMovementController.php';
require_once __DIR__ . '/../controllers/UserController.php';

$authController = new AuthController($pdo);
$dashboardController = new DashboardController($pdo);
$categoryController = new CategoryController($pdo);
$productController = new ProductController($pdo);
$supplierController = new SupplierController($pdo);
$movementController = new StockMovementController($pdo);
$userController = new UserController($pdo);

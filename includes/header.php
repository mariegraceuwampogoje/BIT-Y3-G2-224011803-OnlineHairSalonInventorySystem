<?php

$pageTitle = $pageTitle ?? 'Hair Salon Inventory';
$showNav = $showNav ?? true;
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
$currentRole = $_SESSION['role'] ?? 'staff';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="assets/css/style.css?v=20261130b">
</head>
<body>
<?php if ($showNav): ?>
<nav class="navbar">
    <a class="brand" href="dashboard.php">
        <span class="brand-mark">HS</span>
        <span>
            <strong>Hair Salon</strong>
            <small>Inventory System</small>
        </span>
    </a>

    <div class="nav-links">
        <a class="nav-link <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>" href="dashboard.php">Dashboard</a>
        <a class="nav-link <?= $currentPage === 'products.php' ? 'active' : '' ?>" href="products.php">Products</a>
        <a class="nav-link <?= $currentPage === 'categories.php' ? 'active' : '' ?>" href="categories.php">Categories</a>
        <a class="nav-link <?= $currentPage === 'suppliers.php' ? 'active' : '' ?>" href="suppliers.php">Suppliers</a>
        <a class="nav-link <?= $currentPage === 'stock_movements.php' ? 'active' : '' ?>" href="stock_movements.php">Movements</a>
        <?php if ($currentRole === 'admin'): ?>
            <a class="nav-link <?= $currentPage === 'users.php' ? 'active' : '' ?>" href="users.php">Users</a>
        <?php endif; ?>
    </div>

    <div class="nav-account">
        <span class="nav-user">Welcome, <?= e($_SESSION['username'] ?? 'User') ?></span>
        <span class="role-pill <?= e($currentRole) ?>"><?= e(ucfirst($currentRole)) ?></span>
        <form method="POST" action="logout.php" class="logout-form">
            <?= csrfField() ?>
            <button type="submit" class="logout-button">Logout</button>
        </form>
    </div>
</nav>
<?php endif; ?>

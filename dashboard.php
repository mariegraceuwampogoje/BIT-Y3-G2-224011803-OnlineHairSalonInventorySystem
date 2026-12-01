<?php

require_once __DIR__ . '/includes/bootstrap.php';
requireAuth();

$summary = $dashboardController->summary();
$lowStockProducts = $dashboardController->lowStockProducts();
$recentMovements = $dashboardController->recentMovements();
$categoryBreakdown = $dashboardController->categoryBreakdown();

$hour = (int)date('G');
$greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
$username = $_SESSION['username'] ?? 'there';
$role = $_SESSION['role'] ?? 'staff';

$pageTitle = 'Welcome Dashboard';
include __DIR__ . '/views/dashboard/index.php';

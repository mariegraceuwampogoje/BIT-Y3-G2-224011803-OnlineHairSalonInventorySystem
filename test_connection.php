<?php

require_once __DIR__ . '/includes/bootstrap.php';
requireAdmin();

header('Content-Type: application/json; charset=utf-8');

echo json_encode([
    'success' => true,
    'message' => 'Database connection and administrator session verified.'
]);

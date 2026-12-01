<?php

require_once __DIR__ . '/../includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed.'
    ]);
    exit;
}

if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'Please log in first.'
    ]);
    exit;
}

try {
    $search = trim((string)($_GET['q'] ?? ''));

    if (strlen($search) > 100) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Search term is too long.'
        ]);
        exit;
    }

    if ($search === '') {
        echo json_encode([
            'success' => true,
            'products' => []
        ]);
        exit;
    }

    $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search);
    $term = '%' . $escaped . '%';

    $stmt = $pdo->prepare(
        "SELECT p.product_id, p.name, p.brand, p.stock,
                p.reorder_level, p.price, c.name AS category_name
         FROM products p
         INNER JOIN categories c ON c.category_id = p.category_id
         WHERE p.is_active = 1
           AND (p.name LIKE :name_term ESCAPE '!'
                OR p.brand LIKE :brand_term ESCAPE '!'
                OR c.name LIKE :category_term ESCAPE '!')
         ORDER BY p.name ASC
         LIMIT 20"
    );
    $stmt->execute([
        ':name_term' => $term,
        ':brand_term' => $term,
        ':category_term' => $term
    ]);
    $products = $stmt->fetchAll();

    echo json_encode([
        'success' => true,
        'count' => count($products),
        'products' => $products
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log('Product search error: ' . $e->getMessage());

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Unable to search products.'
    ]);
}

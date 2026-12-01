<?php

class DashboardController
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function summary(): array
    {
        return [
            'products' => (int)$this->pdo
                ->query("SELECT COUNT(*) FROM products")
                ->fetchColumn(),
            'active_products' => (int)$this->pdo
                ->query("SELECT COUNT(*) FROM products WHERE is_active = 1")
                ->fetchColumn(),
            'categories' => (int)$this->pdo
                ->query("SELECT COUNT(*) FROM categories")
                ->fetchColumn(),
            'suppliers' => (int)$this->pdo
                ->query("SELECT COUNT(*) FROM suppliers")
                ->fetchColumn(),
            'movements' => (int)$this->pdo
                ->query("SELECT COUNT(*) FROM stock_movements")
                ->fetchColumn(),
            'today_movements' => (int)$this->pdo
                ->query("SELECT COUNT(*) FROM stock_movements WHERE DATE(movement_date) = CURDATE()")
                ->fetchColumn(),
            'inventory_value' => (float)$this->pdo
                ->query("SELECT COALESCE(SUM(stock * price), 0) FROM products WHERE is_active = 1")
                ->fetchColumn(),
            'low_stock' => (int)$this->pdo
                ->query("SELECT COUNT(*) FROM products WHERE is_active = 1 AND stock <= reorder_level")
                ->fetchColumn(),
            'out_of_stock' => (int)$this->pdo
                ->query("SELECT COUNT(*) FROM products WHERE is_active = 1 AND stock = 0")
                ->fetchColumn()
        ];
    }

    public function lowStockProducts(): array
    {
        return $this->pdo->query(
            "SELECT name, stock, reorder_level
             FROM products
             WHERE is_active = 1 AND stock <= reorder_level
             ORDER BY stock ASC
             LIMIT 8"
        )->fetchAll();
    }

    public function recentMovements(int $limit = 6): array
    {
        $limit = max(1, min(20, $limit));
        $statement = $this->pdo->prepare(
            "SELECT p.name AS product_name,
                    sm.type,
                    sm.quantity,
                    sm.movement_date
             FROM stock_movements sm
             INNER JOIN products p ON p.product_id = sm.product_id
             ORDER BY sm.movement_date DESC, sm.movement_id DESC
             LIMIT :limit"
        );
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    public function categoryBreakdown(int $limit = 5): array
    {
        $limit = max(1, min(20, $limit));
        $statement = $this->pdo->prepare(
            "SELECT c.name AS category_name,
                    COUNT(p.product_id) AS product_count,
                    COALESCE(SUM(p.stock), 0) AS stock_total
             FROM categories c
             LEFT JOIN products p
                 ON p.category_id = c.category_id AND p.is_active = 1
             GROUP BY c.category_id, c.name
             ORDER BY product_count DESC, c.name ASC
             LIMIT :limit"
        );
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }
}

<?php

class Product
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        $sql = "SELECT p.product_id, p.name, p.brand, p.category_id,
                       c.name AS category_name, p.stock, p.reorder_level,
                       p.price, p.is_active, p.created_at
                FROM products p
                INNER JOIN categories c ON c.category_id = p.category_id
                ORDER BY p.product_id DESC";

        return $this->pdo->query($sql)->fetchAll();
    }

    public function options(): array
    {
        $sql = "SELECT p.product_id, p.name, p.brand, p.stock
                FROM products p
                WHERE p.is_active = 1
                ORDER BY p.name ASC";

        return $this->pdo->query($sql)->fetchAll();
    }

    public function findById(int $productId): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT p.*, c.name AS category_name
             FROM products p
             INNER JOIN categories c ON c.category_id = p.category_id
             WHERE p.product_id = :id
             LIMIT 1"
        );
        $stmt->execute([':id' => $productId]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function create(
        string $name,
        string $brand,
        int $categoryId,
        int $stock,
        int $reorderLevel,
        float $price
    ): bool {
        $stmt = $this->pdo->prepare(
            "INSERT INTO products
                (name, brand, category_id, stock, reorder_level, price)
             VALUES
                (:name, :brand, :category_id, :stock, :reorder_level, :price)"
        );

        return $stmt->execute([
            ':name' => $name,
            ':brand' => $brand,
            ':category_id' => $categoryId,
            ':stock' => $stock,
            ':reorder_level' => $reorderLevel,
            ':price' => $price
        ]);
    }

    public function update(
        int $productId,
        string $name,
        string $brand,
        int $categoryId,
        int $reorderLevel,
        float $price
    ): bool {
        $stmt = $this->pdo->prepare(
            "UPDATE products
             SET name = :name,
                 brand = :brand,
                 category_id = :category_id,
                 reorder_level = :reorder_level,
                 price = :price
             WHERE product_id = :id"
        );

        return $stmt->execute([
            ':name' => $name,
            ':brand' => $brand,
            ':category_id' => $categoryId,
            ':reorder_level' => $reorderLevel,
            ':price' => $price,
            ':id' => $productId
        ]);
    }

    public function setActive(int $productId, int $isActive): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE products SET is_active = :is_active WHERE product_id = :id"
        );

        return $stmt->execute([
            ':is_active' => $isActive,
            ':id' => $productId
        ]);
    }

    public function delete(int $productId): bool
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM products WHERE product_id = :id"
        );

        return $stmt->execute([':id' => $productId]);
    }
}

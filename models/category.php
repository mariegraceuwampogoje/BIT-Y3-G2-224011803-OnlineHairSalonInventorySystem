<?php

class Category
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        $sql = "SELECT c.category_id, c.name, c.description, c.created_at,
                       COUNT(p.product_id) AS product_count
                FROM categories c
                LEFT JOIN products p ON p.category_id = c.category_id
                GROUP BY c.category_id, c.name, c.description, c.created_at
                ORDER BY c.name ASC";

        return $this->pdo->query($sql)->fetchAll();
    }

    public function options(): array
    {
        return $this->pdo->query(
            "SELECT category_id, name FROM categories ORDER BY name ASC"
        )->fetchAll();
    }

    public function findById(int $categoryId): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM categories WHERE category_id = :id LIMIT 1"
        );
        $stmt->execute([':id' => $categoryId]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function create(string $name, ?string $description): bool
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO categories (name, description) VALUES (:name, :description)"
        );

        return $stmt->execute([
            ':name' => $name,
            ':description' => $description
        ]);
    }

    public function update(int $categoryId, string $name, ?string $description): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE categories
             SET name = :name, description = :description
             WHERE category_id = :id"
        );

        return $stmt->execute([
            ':name' => $name,
            ':description' => $description,
            ':id' => $categoryId
        ]);
    }

    public function delete(int $categoryId): bool
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM categories WHERE category_id = :id"
        );

        return $stmt->execute([':id' => $categoryId]);
    }
}

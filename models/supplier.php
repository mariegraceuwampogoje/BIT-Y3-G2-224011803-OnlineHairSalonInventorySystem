<?php

class Supplier
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        return $this->pdo->query(
            "SELECT supplier_id, name, phone, email, created_at
             FROM suppliers
             ORDER BY supplier_id DESC"
        )->fetchAll();
    }

    public function options(): array
    {
        return $this->pdo->query(
            "SELECT supplier_id, name FROM suppliers ORDER BY name ASC"
        )->fetchAll();
    }

    public function findById(int $supplierId): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM suppliers WHERE supplier_id = :id LIMIT 1"
        );
        $stmt->execute([':id' => $supplierId]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function create(string $name, string $phone, ?string $email): bool
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO suppliers (name, phone, email)
             VALUES (:name, :phone, :email)"
        );

        return $stmt->execute([
            ':name' => $name,
            ':phone' => $phone,
            ':email' => $email
        ]);
    }

    public function update(int $supplierId, string $name, string $phone, ?string $email): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE suppliers
             SET name = :name, phone = :phone, email = :email
             WHERE supplier_id = :id"
        );

        return $stmt->execute([
            ':name' => $name,
            ':phone' => $phone,
            ':email' => $email,
            ':id' => $supplierId
        ]);
    }

    public function delete(int $supplierId): bool
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM suppliers WHERE supplier_id = :id"
        );

        return $stmt->execute([':id' => $supplierId]);
    }
}

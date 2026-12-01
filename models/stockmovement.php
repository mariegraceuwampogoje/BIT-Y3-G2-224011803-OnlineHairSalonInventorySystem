<?php

class StockMovement
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        $sql = "SELECT sm.movement_id, sm.product_id, sm.type, sm.quantity,
                       sm.movement_date, sm.supplier_id,
                       p.name AS product_name, p.brand,
                       c.name AS category_name,
                       s.name AS supplier_name
                FROM stock_movements sm
                INNER JOIN products p ON p.product_id = sm.product_id
                INNER JOIN categories c ON c.category_id = p.category_id
                LEFT JOIN suppliers s ON s.supplier_id = sm.supplier_id
                ORDER BY sm.movement_id DESC";

        return $this->pdo->query($sql)->fetchAll();
    }

    public function findById(int $movementId): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT sm.*, p.name AS product_name, p.brand, p.stock,
                    s.name AS supplier_name
             FROM stock_movements sm
             INNER JOIN products p ON p.product_id = sm.product_id
             LEFT JOIN suppliers s ON s.supplier_id = sm.supplier_id
             WHERE sm.movement_id = :id
             LIMIT 1"
        );
        $stmt->execute([':id' => $movementId]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function create(
        int $productId,
        string $type,
        int $quantity,
        ?int $supplierId = null,
        ?string $movementDate = null
    ): bool {
        $this->assertMovement($type, $quantity, $supplierId);
        $date = $this->normalizeDate($movementDate);

        $this->pdo->beginTransaction();

        try {
            $product = $this->lockProduct($productId);
            $this->assertSupplier($supplierId);

            $stock = (int)$product['stock'];

            if ($type === 'out' && $quantity > $stock) {
                throw new RuntimeException('Not enough stock available.');
            }

            $stock += ($type === 'in') ? $quantity : -$quantity;

            $this->setStock($productId, $stock);

            $stmt = $this->pdo->prepare(
                "INSERT INTO stock_movements
                    (product_id, type, quantity, movement_date, supplier_id)
                 VALUES
                    (:product_id, :type, :quantity, :movement_date, :supplier_id)"
            );
            $stmt->execute([
                ':product_id' => $productId,
                ':type' => $type,
                ':quantity' => $quantity,
                ':movement_date' => $date,
                ':supplier_id' => $supplierId
            ]);

            $this->pdo->commit();

            return true;
        } catch (Throwable $e) {
            $this->rollBackSafely();
            throw $e;
        }
    }

    public function update(
        int $movementId,
        string $type,
        int $quantity,
        ?int $supplierId = null,
        ?string $movementDate = null
    ): bool {
        $this->assertMovement($type, $quantity, $supplierId);
        $date = $this->normalizeDate($movementDate);

        $this->pdo->beginTransaction();

        try {
            $stmt = $this->pdo->prepare(
                "SELECT sm.*, p.stock
                 FROM stock_movements sm
                 INNER JOIN products p ON p.product_id = sm.product_id
                 WHERE sm.movement_id = :id
                 LIMIT 1
                 FOR UPDATE"
            );
            $stmt->execute([':id' => $movementId]);
            $movement = $stmt->fetch();

            if (!$movement) {
                throw new RuntimeException('Stock movement not found.');
            }

            $this->assertSupplier($supplierId);

            $stock = (int)$movement['stock'];
            $stock += ($movement['type'] === 'in')
                ? -(int)$movement['quantity']
                : (int)$movement['quantity'];

            if ($stock < 0) {
                throw new RuntimeException('Stored stock is inconsistent. Ask an administrator to review movements.');
            }

            if ($type === 'out' && $quantity > $stock) {
                throw new RuntimeException('Not enough stock available for this update.');
            }

            $stock += ($type === 'in') ? $quantity : -$quantity;

            $this->setStock((int)$movement['product_id'], $stock);

            $update = $this->pdo->prepare(
                "UPDATE stock_movements
                 SET type = :type,
                     quantity = :quantity,
                     movement_date = :movement_date,
                     supplier_id = :supplier_id
                 WHERE movement_id = :id"
            );
            $update->execute([
                ':type' => $type,
                ':quantity' => $quantity,
                ':movement_date' => $date,
                ':supplier_id' => $supplierId,
                ':id' => $movementId
            ]);

            $this->pdo->commit();

            return true;
        } catch (Throwable $e) {
            $this->rollBackSafely();
            throw $e;
        }
    }

    public function delete(int $movementId): bool
    {
        $this->pdo->beginTransaction();

        try {
            $stmt = $this->pdo->prepare(
                "SELECT sm.*, p.stock
                 FROM stock_movements sm
                 INNER JOIN products p ON p.product_id = sm.product_id
                 WHERE sm.movement_id = :id
                 LIMIT 1
                 FOR UPDATE"
            );
            $stmt->execute([':id' => $movementId]);
            $movement = $stmt->fetch();

            if (!$movement) {
                throw new RuntimeException('Stock movement not found.');
            }

            $stock = (int)$movement['stock'];
            $stock += ($movement['type'] === 'in')
                ? -(int)$movement['quantity']
                : (int)$movement['quantity'];

            if ($stock < 0) {
                throw new RuntimeException('Stored stock is inconsistent. Ask an administrator to review movements.');
            }

            $this->setStock((int)$movement['product_id'], $stock);

            $delete = $this->pdo->prepare(
                "DELETE FROM stock_movements WHERE movement_id = :id"
            );
            $delete->execute([':id' => $movementId]);

            $this->pdo->commit();

            return true;
        } catch (Throwable $e) {
            $this->rollBackSafely();
            throw $e;
        }
    }

    private function assertMovement(string $type, int $quantity, ?int $supplierId): void
    {
        if (!in_array($type, ['in', 'out'], true)) {
            throw new InvalidArgumentException('Please select a valid movement type.');
        }

        if ($quantity < 1) {
            throw new InvalidArgumentException('Quantity must be greater than zero.');
        }

        if ($type === 'in' && $supplierId === null) {
            throw new InvalidArgumentException('Please select the supplier for stock received.');
        }
    }

    private function assertSupplier(?int $supplierId): void
    {
        if ($supplierId === null) {
            return;
        }

        $stmt = $this->pdo->prepare(
            "SELECT supplier_id FROM suppliers WHERE supplier_id = :id LIMIT 1"
        );
        $stmt->execute([':id' => $supplierId]);

        if (!$stmt->fetch()) {
            throw new InvalidArgumentException('Selected supplier does not exist.');
        }
    }

    private function lockProduct(int $productId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT product_id, name, stock
             FROM products
             WHERE product_id = :id
             LIMIT 1
             FOR UPDATE"
        );
        $stmt->execute([':id' => $productId]);
        $product = $stmt->fetch();

        if (!$product) {
            throw new RuntimeException('Product not found.');
        }

        return $product;
    }

    private function setStock(int $productId, int $stock): void
    {
        $stmt = $this->pdo->prepare(
            "UPDATE products SET stock = :stock WHERE product_id = :id"
        );
        $stmt->execute([
            ':stock' => $stock,
            ':id' => $productId
        ]);
    }

    private function normalizeDate(?string $movementDate): string
    {
        if ($movementDate === null || trim($movementDate) === '') {
            return date('Y-m-d H:i:s');
        }

        $date = DateTime::createFromFormat('Y-m-d\TH:i', $movementDate);

        if (!$date || $date->format('Y-m-d\TH:i') !== $movementDate) {
            throw new InvalidArgumentException('Please enter a valid movement date.');
        }

        return $date->format('Y-m-d H:i:s');
    }

    private function rollBackSafely(): void
    {
        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }
    }
}

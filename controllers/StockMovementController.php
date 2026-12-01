<?php

require_once __DIR__ . '/../models/stockmovement.php';

class StockMovementController
{
    private StockMovement $stockMovementModel;

    public function __construct(PDO $pdo)
    {
        $this->stockMovementModel = new StockMovement($pdo);
    }

    public function index(): array
    {
        return $this->stockMovementModel->getAll();
    }

    public function show(int $movementId): ?array
    {
        return $this->stockMovementModel->findById($movementId);
    }

    public function store(array $data): bool
    {
        $productId = positiveInt($data['product_id'] ?? null);
        $type = (string)($data['type'] ?? '');
        $quantity = positiveInt($data['quantity'] ?? null);
        $supplierId = $type === 'in' ? positiveInt($data['supplier_id'] ?? null) : null;
        $date = trim((string)($data['movement_date'] ?? ''));

        if ($productId === null) {
            throw new InvalidArgumentException('Please select a valid product.');
        }

        if ($quantity === null) {
            throw new InvalidArgumentException('Quantity must be a whole number greater than zero.');
        }

        if ($type === 'in' && $supplierId === null) {
            throw new InvalidArgumentException('Please select the supplier for stock received.');
        }

        return $this->stockMovementModel->create(
            $productId,
            $type,
            $quantity,
            $supplierId,
            $date !== '' ? $date : null
        );
    }

    public function update(array $data): bool
    {
        $movementId = positiveInt($data['movement_id'] ?? null);
        $type = (string)($data['type'] ?? '');
        $quantity = positiveInt($data['quantity'] ?? null);
        $supplierId = $type === 'in' ? positiveInt($data['supplier_id'] ?? null) : null;
        $date = trim((string)($data['movement_date'] ?? ''));

        if ($movementId === null) {
            throw new InvalidArgumentException('Invalid stock movement ID.');
        }

        if ($quantity === null) {
            throw new InvalidArgumentException('Quantity must be a whole number greater than zero.');
        }

        if ($type === 'in' && $supplierId === null) {
            throw new InvalidArgumentException('Please select the supplier for stock received.');
        }

        return $this->stockMovementModel->update(
            $movementId,
            $type,
            $quantity,
            $supplierId,
            $date !== '' ? $date : null
        );
    }

    public function destroy(int $movementId): bool
    {
        return $this->stockMovementModel->delete($movementId);
    }
}

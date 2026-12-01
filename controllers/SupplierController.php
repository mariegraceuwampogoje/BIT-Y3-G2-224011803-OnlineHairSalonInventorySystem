<?php

require_once __DIR__ . '/../models/supplier.php';

class SupplierController
{
    private Supplier $supplierModel;

    public function __construct(PDO $pdo)
    {
        $this->supplierModel = new Supplier($pdo);
    }

    public function index(): array
    {
        return $this->supplierModel->getAll();
    }

    public function options(): array
    {
        return $this->supplierModel->options();
    }

    public function show(int $supplierId): ?array
    {
        return $this->supplierModel->findById($supplierId);
    }

    public function store(array $data): bool
    {
        $name = trim((string)($data['name'] ?? ''));
        $phone = trim((string)($data['phone'] ?? ''));
        $email = $this->email($data['email'] ?? null);

        if ($name === '' || strlen($name) > 150 || strlen($phone) > 30) {
            throw new InvalidArgumentException('Enter a valid supplier name and phone number.');
        }

        try {
            return $this->supplierModel->create($name, $phone, $email);
        } catch (PDOException $e) {
            throw $this->databaseError($e, 'That email address is already registered.');
        }
    }

    public function update(array $data): bool
    {
        $supplierId = positiveInt($data['supplier_id'] ?? null);
        $name = trim((string)($data['name'] ?? ''));
        $phone = trim((string)($data['phone'] ?? ''));
        $email = $this->email($data['email'] ?? null);

        if ($supplierId === null) {
            throw new InvalidArgumentException('Invalid supplier ID.');
        }

        if ($name === '' || strlen($name) > 150 || strlen($phone) > 30) {
            throw new InvalidArgumentException('Enter a valid supplier name and phone number.');
        }

        try {
            return $this->supplierModel->update($supplierId, $name, $phone, $email);
        } catch (PDOException $e) {
            throw $this->databaseError($e, 'That email address is already registered.');
        }
    }

    public function destroy(int $supplierId): bool
    {
        try {
            return $this->supplierModel->delete($supplierId);
        } catch (PDOException $e) {
            throw $this->databaseError($e, 'Unable to delete this supplier.');
        }
    }

    private function email($value): ?string
    {
        $email = trim((string)($value ?? ''));

        if ($email === '') {
            return null;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
            throw new InvalidArgumentException('Please enter a valid email address.');
        }

        return $email;
    }

    private function databaseError(PDOException $e, string $duplicateMessage): RuntimeException
    {
        error_log($e->getMessage());

        return new RuntimeException(
            $e->getCode() === '23000'
                ? $duplicateMessage
                : 'Unable to complete the request. Please try again.'
        );
    }
}

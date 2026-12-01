<?php

require_once __DIR__ . '/../models/product.php';
require_once __DIR__ . '/../models/category.php';

class ProductController
{
    private Product $productModel;
    private Category $categoryModel;

    public function __construct(PDO $pdo)
    {
        $this->productModel = new Product($pdo);
        $this->categoryModel = new Category($pdo);
    }

    public function index(): array
    {
        return $this->productModel->getAll();
    }

    public function options(): array
    {
        return $this->productModel->options();
    }

    public function categories(): array
    {
        return $this->categoryModel->options();
    }

    public function show(int $productId): ?array
    {
        return $this->productModel->findById($productId);
    }

    public function store(array $data): bool
    {
        $name = trim((string)($data['name'] ?? ''));
        $brand = trim((string)($data['brand'] ?? ''));
        $categoryId = positiveInt($data['category_id'] ?? null);
        $stock = $this->wholeNumber($data['stock'] ?? null, 'stock quantity');
        $reorderLevel = $this->wholeNumber($data['reorder_level'] ?? null, 'reorder level');
        $price = $this->price($data['price'] ?? null);

        if ($name === '' || strlen($name) > 150 || $brand === '' || strlen($brand) > 100) {
            throw new InvalidArgumentException('Enter a valid product name and brand.');
        }

        if ($categoryId === null || !$this->categoryModel->findById($categoryId)) {
            throw new InvalidArgumentException('Please select a valid category.');
        }

        try {
            return $this->productModel->create(
                $name,
                $brand,
                $categoryId,
                $stock,
                $reorderLevel,
                $price
            );
        } catch (PDOException $e) {
            throw $this->databaseError($e, 'A product with that name and brand already exists.');
        }
    }

    public function update(array $data): bool
    {
        $productId = positiveInt($data['product_id'] ?? null);
        $name = trim((string)($data['name'] ?? ''));
        $brand = trim((string)($data['brand'] ?? ''));
        $categoryId = positiveInt($data['category_id'] ?? null);
        $reorderLevel = $this->wholeNumber($data['reorder_level'] ?? null, 'reorder level');
        $price = $this->price($data['price'] ?? null);

        if ($productId === null) {
            throw new InvalidArgumentException('Invalid product ID.');
        }

        if ($name === '' || strlen($name) > 150 || $brand === '' || strlen($brand) > 100) {
            throw new InvalidArgumentException('Enter a valid product name and brand.');
        }

        if ($categoryId === null || !$this->categoryModel->findById($categoryId)) {
            throw new InvalidArgumentException('Please select a valid category.');
        }

        try {
            return $this->productModel->update(
                $productId,
                $name,
                $brand,
                $categoryId,
                $reorderLevel,
                $price
            );
        } catch (PDOException $e) {
            throw $this->databaseError($e, 'A product with that name and brand already exists.');
        }
    }

    public function changeStatus(int $productId, int $isActive): bool
    {
        if (!in_array($isActive, [0, 1], true)) {
            throw new InvalidArgumentException('Invalid product status.');
        }

        return $this->productModel->setActive($productId, $isActive);
    }

    public function destroy(int $productId): bool
    {
        try {
            return $this->productModel->delete($productId);
        } catch (PDOException $e) {
            throw $this->databaseError(
                $e,
                'This product has stock movements and cannot be deleted.'
            );
        }
    }

    private function wholeNumber($value, string $field): int
    {
        if (!ctype_digit((string)$value) || (int)$value < 0) {
            throw new InvalidArgumentException('Enter a valid ' . $field . '.');
        }

        return (int)$value;
    }

    private function price($value): float
    {
        $price = trim((string)$value);

        if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $price)) {
            throw new InvalidArgumentException('Enter a valid price with at most two decimals.');
        }

        return (float)$price;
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

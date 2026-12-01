<?php

require_once __DIR__ . '/../models/category.php';

class CategoryController
{
    private Category $categoryModel;

    public function __construct(PDO $pdo)
    {
        $this->categoryModel = new Category($pdo);
    }

    public function index(): array
    {
        return $this->categoryModel->getAll();
    }

    public function options(): array
    {
        return $this->categoryModel->options();
    }

    public function show(int $categoryId): ?array
    {
        return $this->categoryModel->findById($categoryId);
    }

    public function store(array $data): bool
    {
        $name = trim((string)($data['name'] ?? ''));
        $description = trim((string)($data['description'] ?? ''));

        if ($name === '' || strlen($name) > 100) {
            throw new InvalidArgumentException('Enter a category name of 100 characters or fewer.');
        }

        if (strlen($description) > 255) {
            throw new InvalidArgumentException('Description must be 255 characters or fewer.');
        }

        try {
            return $this->categoryModel->create($name, $description !== '' ? $description : null);
        } catch (PDOException $e) {
            throw $this->databaseError($e, 'A category with that name already exists.');
        }
    }

    public function update(array $data): bool
    {
        $categoryId = positiveInt($data['category_id'] ?? null);
        $name = trim((string)($data['name'] ?? ''));
        $description = trim((string)($data['description'] ?? ''));

        if ($categoryId === null) {
            throw new InvalidArgumentException('Invalid category ID.');
        }

        if ($name === '' || strlen($name) > 100) {
            throw new InvalidArgumentException('Enter a category name of 100 characters or fewer.');
        }

        if (strlen($description) > 255) {
            throw new InvalidArgumentException('Description must be 255 characters or fewer.');
        }

        try {
            return $this->categoryModel->update(
                $categoryId,
                $name,
                $description !== '' ? $description : null
            );
        } catch (PDOException $e) {
            throw $this->databaseError($e, 'A category with that name already exists.');
        }
    }

    public function destroy(int $categoryId): bool
    {
        try {
            return $this->categoryModel->delete($categoryId);
        } catch (PDOException $e) {
            throw $this->databaseError(
                $e,
                'This category is assigned to products and cannot be deleted.'
            );
        }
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

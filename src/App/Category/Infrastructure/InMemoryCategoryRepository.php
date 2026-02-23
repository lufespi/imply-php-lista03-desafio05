<?php

namespace App\Category\Infrastructure;

use App\Category\CategoryRepositoryInterface;
use App\Category\Domain\Category;

class InMemoryCategoryRepository implements CategoryRepositoryInterface
{
    private const SESSION_KEY = 'categories_storage';

    public function __construct()
    {
        $this->initSession();
    }

    private function initSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = [];
        }
    }

    public function create(Category $category): Category
    {
        $_SESSION[self::SESSION_KEY][$category->getId()] = $this->serialize($category);
        return $category;
    }

    public function findAll(): array
    {
        $categories = [];
        foreach ($_SESSION[self::SESSION_KEY] as $data) {
            $categories[] = $this->deserialize($data);
        }
        return $categories;
    }

    public function findById(string $id): ?Category // Retorna nulo tambem
    {
        if (!isset($_SESSION[self::SESSION_KEY][$id])) {
            return null;
        }
        return $this->deserialize($_SESSION[self::SESSION_KEY][$id]);
    }

    public function update(string $id, Category $category): ?Category
    {
        if (!isset($_SESSION[self::SESSION_KEY][$id])) {
            return null;
        }

        $_SESSION[self::SESSION_KEY][$id] = $this->serialize($category);
        return $category;
    }

    public function delete(string $id): bool
    {
        if (!isset($_SESSION[self::SESSION_KEY][$id])) {
            return false;
        }

        unset($_SESSION[self::SESSION_KEY][$id]);
        return true;
    }

    private function serialize(Category $category): array
    {
        return [
            'id' => $category->getId(),
            'name' => $category->getName()
        ];
    }

    private function deserialize(array $data): Category
    {
        return new Category(
            $data['name'],
            $data['id']
        );
    }
}

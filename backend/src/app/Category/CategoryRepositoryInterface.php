<?php

namespace App\Category;

use App\Category\Domain\Category;

interface CategoryRepositoryInterface
{
    public function create(Category $category): Category;
    public function findAll(): array;
    public function findById(string $id): ?Category;
    public function update(string $id, Category $category): ?Category;
    public function delete(string $id): bool;
}

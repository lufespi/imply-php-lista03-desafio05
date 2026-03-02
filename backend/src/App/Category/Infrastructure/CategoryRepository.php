<?php

namespace App\Category\Infrastructure;

use App\Category\CategoryRepositoryInterface;
use App\Category\Domain\Category;
use Database\Connection;
use Database\QueryBuilder;

class CategoryRepository implements CategoryRepositoryInterface
{
    private QueryBuilder $qb;

    public function __construct()
    {
        $this->qb = new QueryBuilder(Connection::getInstance());
    }

    public function create(Category $category): Category
    {
        $this->qb->table('categories')->insert([
            'id'   => $category->getId(),
            'name' => $category->getName(),
        ]);
        return $category;
    }

    public function findAll(): array
    {
        $rows = $this->qb->table('categories')
                         ->select(['id', 'name'])
                         ->get();
        return array_map(fn($r) => $this->hydrate($r), $rows);
    }

    public function findById(string $id): ?Category
    {
        $row = $this->qb->table('categories')
                        ->select(['id', 'name'])
                        ->where('id', $id)
                        ->first();
        return $row ? $this->hydrate($row) : null;
    }

    public function update(string $id, Category $category): ?Category
    {
        $affected = $this->qb->table('categories')
                             ->where('id', $id)
                             ->update(['name' => $category->getName()]);
        return $affected > 0 ? $category : null;
    }

    public function delete(string $id): bool
    {
        return $this->qb->table('categories')->where('id', $id)->delete() > 0;
    }

    private function hydrate(array $row): Category
    {
        return new Category($row['name'], $row['id']);
    }
}

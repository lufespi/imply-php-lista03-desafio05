<?php

namespace App\Product\Infrastructure;

use App\Product\ProductRepositoryInterface;
use App\Product\Domain\Product;
use Database\Connection;
use Database\QueryBuilder;

class ProductRepository implements ProductRepositoryInterface
{
    private QueryBuilder $qb;
    private \PDO         $pdo;

    public function __construct()
    {
        $this->pdo = Connection::getInstance();
        $this->qb  = new QueryBuilder($this->pdo);
    }

    public function create(Product $product): Product
    {
        $this->qb->table('products')->insert([
            'id'             => $product->getId(),
            'name'           => $product->getName(),
            'category_id'    => $product->getCategoryId(),
            'price_in_cents' => $product->getPrice(),
            'stock'          => $product->getStock(),
        ]);
        return $product;
    }

    public function findAll(): array
    {
        $rows = $this->qb->table('products')
                         ->select(['id', 'name', 'category_id', 'price_in_cents', 'stock'])
                         ->get();
        return array_map(fn($r) => $this->hydrate($r), $rows);
    }

    public function findById(string $id): ?Product
    {
        $row = $this->qb->table('products')
                        ->select(['id', 'name', 'category_id', 'price_in_cents', 'stock'])
                        ->where('id', $id)
                        ->first();
        return $row ? $this->hydrate($row) : null;
    }

    public function update(string $id, Product $product): ?Product
    {
        $affected = $this->qb->table('products')
                             ->where('id', $id)
                             ->update([
                                 'name'           => $product->getName(),
                                 'category_id'    => $product->getCategoryId(),
                                 'price_in_cents' => $product->getPrice(),
                                 'stock'          => $product->getStock(),
                             ]);
        return $affected > 0 ? $product : null;
    }

    public function delete(string $id): bool
    {
        $this->pdo->beginTransaction();
        try {
            $this->qb->table('movements')->where('product_id', $id)->delete();
            $deleted = $this->qb->table('products')->where('id', $id)->delete() > 0;
            $this->pdo->commit();
            return $deleted;
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    private function hydrate(array $row): Product
    {
        return new Product(
            $row['name'],
            (int) $row['price_in_cents'],
            (int) $row['stock'],
            $row['category_id'],
            $row['id']
        );
    }
}

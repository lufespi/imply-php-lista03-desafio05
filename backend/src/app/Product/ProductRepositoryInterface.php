<?php

namespace App\Product;

use App\Product\Domain\Product;

interface ProductRepositoryInterface
{
    public function create(Product $product): Product;
    public function findAll(): array;
    public function findById(string $id): ?Product;
    public function update(string $id, Product $product): ?Product;
    public function delete(string $id): bool;
}

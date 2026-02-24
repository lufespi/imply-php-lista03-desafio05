<?php

namespace App\Product\Infrastructure;

use App\Product\ProductRepositoryInterface;
use App\Product\Domain\Product;

class InMemoryProductRepository implements ProductRepositoryInterface
{
    private const SESSION_KEY = 'products_storage';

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

    public function create(Product $product): Product
    {
        $_SESSION[self::SESSION_KEY][$product->getId()] = $this->serialize($product);
        return $product;
    }

    public function findAll(): array
    {
        $products = [];
        foreach ($_SESSION[self::SESSION_KEY] as $data) {
            $products[] = $this->deserialize($data);
        }
        return $products;
    }

    public function findById(string $id): ?Product
    {
        if (!isset($_SESSION[self::SESSION_KEY][$id])) {
            return null;
        }
        return $this->deserialize($_SESSION[self::SESSION_KEY][$id]);
    }

    public function update(string $id, Product $product): ?Product
    {
        if (!isset($_SESSION[self::SESSION_KEY][$id])) {
            return null;
        }

        $_SESSION[self::SESSION_KEY][$id] = $this->serialize($product);
        return $product;
    }

    public function delete(string $id): bool
    {
        if (!isset($_SESSION[self::SESSION_KEY][$id])) {
            return false;
        }

        unset($_SESSION[self::SESSION_KEY][$id]);
        return true;
    }

    private function serialize(Product $product): array
    {
        return [
            'id' => $product->getId(),
            'name' => $product->getName(),
            'price_in_cents' => $product->getPrice(),
            'stock' => $product->getStock(),
            'category_id' => $product->getCategoryId()
        ];
    }

    private function deserialize(array $data): Product
    {
        return new Product(
            $data['name'],
            $data['price_in_cents'],
            $data['stock'],
            $data['category_id'],
            $data['id']
        );
    }
}

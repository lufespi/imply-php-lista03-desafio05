<?php

namespace App\Product\UseCases;

use App\Product\ProductRepositoryInterface;
use App\Product\Domain\Product;
use App\Category\CategoryRepositoryInterface;

class UpdateProductUseCase
{
    private ProductRepositoryInterface $repository;
    private CategoryRepositoryInterface $category_repository;

    public function __construct(ProductRepositoryInterface $repository, CategoryRepositoryInterface $category_repository)
    {
        $this->repository = $repository;
        $this->category_repository = $category_repository;
    }

    public function execute(string $id, array $data): ?Product
    {
        $existing_product = $this->repository->findById($id);
        
        if (!$existing_product) {
            return null;
        }

        if (isset($data['category_id'])) {
            $category = $this->category_repository->findById($data['category_id']);
            if (!$category) {
                throw new \InvalidArgumentException('Categoria não encontrada');
            }
        }

        $updated_product = new Product(
            $data['name'] ?? $existing_product->getName(),
            $data['price_in_cents'] ?? $existing_product->getPrice(),
            $data['stock'] ?? $existing_product->getStock(),
            $data['category_id'] ?? $existing_product->getCategoryId(),
            $id
        );

        return $this->repository->update($id, $updated_product);
    }
}

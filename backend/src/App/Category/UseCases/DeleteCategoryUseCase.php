<?php

namespace App\Category\UseCases;

use App\Category\CategoryRepositoryInterface;
use App\Product\ProductRepositoryInterface;

class DeleteCategoryUseCase
{
    private CategoryRepositoryInterface $repository;
    private ProductRepositoryInterface $product_repository;

    public function __construct(
        CategoryRepositoryInterface $repository,
        ProductRepositoryInterface $product_repository
    ) {
        $this->repository = $repository;
        $this->product_repository = $product_repository;
    }

    public function execute(string $id): bool
    {
        $category = $this->repository->findById($id);
        if (!$category) {
            return false;
        }

        $products = $this->product_repository->findAll();
        foreach ($products as $product) {
            if ($product->getCategoryId() === $id) {
                throw new \InvalidArgumentException('Não é possível deletar categoria com produtos vinculados');
            }
        }

        return $this->repository->delete($id);
    }
}

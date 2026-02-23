<?php

namespace App\Category\UseCases;

use App\Category\CategoryRepositoryInterface;
use App\Product\ProductRepositoryInterface;

class DeleteCategoryUseCase
{
    private CategoryRepositoryInterface $repository;
    private ProductRepositoryInterface $productRepository;

    public function __construct(
        CategoryRepositoryInterface $repository,
        ProductRepositoryInterface $productRepository
    ) {
        $this->repository = $repository;
        $this->productRepository = $productRepository;
    }

    public function execute(string $id): bool
    {
        // Verificar se categoria existe
        $category = $this->repository->findById($id);
        if (!$category) {
            return false;
        }

        // Verificar se tem produtos vinculados
        $products = $this->productRepository->findAll();
        foreach ($products as $product) {
            if ($product->getCategoryId() === $id) {
                throw new \InvalidArgumentException('Não é possível deletar categoria com produtos vinculados');
            }
        }

        return $this->repository->delete($id);
    }
}

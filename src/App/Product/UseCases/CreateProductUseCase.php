<?php

namespace App\Product\UseCases;

use App\Product\ProductRepositoryInterface;
use App\Product\Domain\Product;
use App\Category\CategoryRepositoryInterface;

class CreateProductUseCase
{
    private ProductRepositoryInterface $repository;
    private CategoryRepositoryInterface $category_repository;

    public function __construct(ProductRepositoryInterface $repository, CategoryRepositoryInterface $category_repository)
    {
        $this->repository = $repository;
        $this->category_repository = $category_repository;
    }

    public function execute(array $data): Product
    {

        $category = $this->category_repository->findById($data['category_id']);

        if (!$category) {
            throw new \InvalidArgumentException('Categoria não encontrada');
        }


        if ($data['price_in_cents'] < 0) {
            throw new \InvalidArgumentException('Preço não pode ser negativo');
        }


        if ($data['stock'] < 0) {
            throw new \InvalidArgumentException('Estoque não pode ser negativo');
        }

        $product = new Product(
            $data['name'],
            $data['price_in_cents'],
            $data['stock'],
            $data['category_id']
        );

        return $this->repository->create($product);
    }
}

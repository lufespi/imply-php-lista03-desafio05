<?php

namespace App\Product\UseCases;

use App\Product\ProductRepositoryInterface;
use App\Product\Domain\Product;
use App\Category\CategoryRepositoryInterface;
use App\Movement\MovementRepositoryInterface;
use App\Movement\Domain\Movement;
use App\Movement\Domain\MovementType;
use App\Movement\Domain\MovementReason;

class CreateProductUseCase
{
    private ProductRepositoryInterface $repository;
    private CategoryRepositoryInterface $category_repository;
    private MovementRepositoryInterface $movement_repository;

    public function __construct(
        ProductRepositoryInterface $repository,
        CategoryRepositoryInterface $category_repository,
        MovementRepositoryInterface $movement_repository
    ) {
        $this->repository          = $repository;
        $this->category_repository = $category_repository;
        $this->movement_repository = $movement_repository;
    }

    public function execute(array $data): Product
    {
        $category = $this->category_repository->findById($data['category_id']);

        if (!$category) {
            throw new \InvalidArgumentException('Categoria não encontrada');
        }

        $product = new Product(
            $data['name'],
            $data['price_in_cents'],
            $data['stock'],
            $data['category_id']
        );

        $product = $this->repository->create($product);

        if ($product->getStock() > 0) {
            $this->movement_repository->create(new Movement(
                $product->getId(),
                MovementType::ENTRADA,
                $product->getStock(),
                MovementReason::REPOSICAO
            ));
        }

        return $product;
    }
}

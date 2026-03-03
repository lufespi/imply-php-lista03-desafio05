<?php

namespace App\Product\UseCases;

use App\Product\ProductRepositoryInterface;
use App\Product\Domain\Product;
use App\Category\CategoryRepositoryInterface;
use App\Movement\MovementRepositoryInterface;
use App\Movement\Domain\Movement;
use App\Movement\Domain\MovementType;
use App\Movement\Domain\MovementReason;

class UpdateProductUseCase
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

        $old_stock = $existing_product->getStock();
        $new_stock = isset($data['stock']) ? (int)$data['stock'] : $old_stock;

        $updated_product = new Product(
            $data['name'] ?? $existing_product->getName(),
            $data['price_in_cents'] ?? $existing_product->getPrice(),
            $new_stock,
            $data['category_id'] ?? $existing_product->getCategoryId(),
            $id
        );

        $result = $this->repository->update($id, $updated_product);

        $diff = $new_stock - $old_stock;
        if ($diff > 0) {
            $this->movement_repository->create(new Movement(
                $id,
                MovementType::ENTRADA,
                $diff,
                MovementReason::REAJUSTE
            ));
        } elseif ($diff < 0) {
            $this->movement_repository->create(new Movement(
                $id,
                MovementType::SAIDA,
                abs($diff),
                MovementReason::REAJUSTE
            ));
        }

        return $result;
    }
}

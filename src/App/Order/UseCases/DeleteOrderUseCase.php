<?php

namespace App\Order\UseCases;

use App\Order\OrderRepositoryInterface;
use App\Product\ProductRepositoryInterface;
use App\Movement\MovementRepositoryInterface;
use App\Movement\Domain\Movement;
use App\Movement\Domain\MovementType;
use App\Movement\Domain\MovementReason;

class DeleteOrderUseCase
{
    private OrderRepositoryInterface $repository;
    private ProductRepositoryInterface $product_repository;
    private MovementRepositoryInterface $movement_repository;

    public function __construct(OrderRepositoryInterface $repository, ProductRepositoryInterface $product_repository, MovementRepositoryInterface $movement_repository)
    {
        $this->repository = $repository;
        $this->product_repository = $product_repository;
        $this->movement_repository = $movement_repository;
    }

    public function execute(string $id): bool
    {
        $order = $this->repository->findById($id);
        
        if (!$order) {
            return false;
        }

        foreach ($order->getItems() as $item) {
            $product = $this->product_repository->findById($item->getProductId());
            
            if ($product) {
                $product->increaseStock($item->getQuantity());
                $this->product_repository->update($product->getId(), $product);

                $movement = new Movement(
                    $product->getId(),
                    MovementType::ENTRADA,
                    $item->getQuantity(),
                    MovementReason::REAJUSTE,
                    $id
                );
                $this->movement_repository->create($movement);
            }
        }

        return $this->repository->delete($id);
    }
}

<?php

namespace App\Product\UseCases;

use App\Product\ProductRepositoryInterface;
use App\Order\OrderRepositoryInterface;

class DeleteProductUseCase
{
    private ProductRepositoryInterface $repository;
    private OrderRepositoryInterface $order_repository;

    public function __construct(ProductRepositoryInterface $repository, OrderRepositoryInterface $order_repository) 
    {
        $this->repository = $repository;
        $this->order_repository = $order_repository;
    }

    public function execute(string $id): bool
    {
        
        $product = $this->repository->findById($id);
        if (!$product) {
            return false;
        }

        $orders = $this->order_repository->findAll();
        foreach ($orders as $order) {
            foreach ($order->getItems() as $item) {
                if ($item->getProductId() === $id) {
                    throw new \InvalidArgumentException('Não é possível deletar um produto vinculado a um pedido!');
                }
            }
        }

        return $this->repository->delete($id);
    }
}

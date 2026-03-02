<?php

namespace App\Order\UseCases;

use App\Order\OrderRepositoryInterface;
use App\Order\Domain\Order;
use App\Order\Domain\OrderItem;
use App\Product\ProductRepositoryInterface;
use App\Movement\MovementRepositoryInterface;
use App\Movement\Domain\Movement;
use App\Movement\Domain\MovementType;
use App\Movement\Domain\MovementReason;

class UpdateOrderUseCase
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

    public function execute(string $id, array $data): ?Order
    {
        $existing_order = $this->repository->findById($id);
        
        if (!$existing_order) {
            return null;
        }

        if (!isset($data['items']) || empty($data['items'])) {
            throw new \InvalidArgumentException('Pedido deve conter ao menos um item');
        }

        foreach ($existing_order->getItems() as $old_item) {
            $product = $this->product_repository->findById($old_item->getProductId());
            if ($product) {
                $product->increaseStock($old_item->getQuantity());
                $this->product_repository->update($product->getId(), $product);
            }
        }

        $new_items = [];
        foreach ($data['items'] as $item_data) {
            if ($item_data['quantity'] <= 0) {
                throw new \InvalidArgumentException('Quantidade deve ser maior que zero');
            }

            $product = $this->product_repository->findById($item_data['product_id']);
            if (!$product) {
                throw new \InvalidArgumentException("Produto {$item_data['product_id']} não encontrado");
            }

            if ($product->getStock() < $item_data['quantity']) {
                throw new \InvalidArgumentException("Estoque insuficiente para o produto {$product->getName()}");
            }

            $unit_price = $product->getPrice();

            $item = new OrderItem(
                $id,
                $item_data['product_id'],
                $item_data['quantity'],
                $unit_price
            );
            $new_items[] = $item;

            $product->reduceStock($item_data['quantity']);
            $this->product_repository->update($product->getId(), $product);

            $movement = new Movement(
                $product->getId(),
                MovementType::SAIDA,
                $item_data['quantity'],
                MovementReason::VENDA,
                $id
            );
            $this->movement_repository->create($movement);
        }

        $updated_order = new Order(
            $new_items,
            $id,
            $existing_order->getDateTime()
        );

        return $this->repository->update($id, $updated_order);
    }
}

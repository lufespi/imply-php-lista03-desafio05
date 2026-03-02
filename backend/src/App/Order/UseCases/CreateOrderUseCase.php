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

class CreateOrderUseCase
{
    private OrderRepositoryInterface $repository;
    private ProductRepositoryInterface $product_repository;
    private MovementRepositoryInterface $movement_repository;

    public function __construct(
        OrderRepositoryInterface $repository,
        ProductRepositoryInterface $product_repository,
        MovementRepositoryInterface $movement_repository
    ) {
        $this->repository = $repository;
        $this->product_repository = $product_repository;
        $this->movement_repository = $movement_repository;
    }

    public function execute(array $data): Order
    {
        if (empty($data['items'])) {
            throw new \InvalidArgumentException('Pedido deve conter ao menos um item');
        }

        $order_id = uniqid('order_', true);
        $items    = [];

        // --- First pass: validate stock, deduct quantities, build items ---
        foreach ($data['items'] as $item_data) {
            $product = $this->product_repository->findById($item_data['product_id']);
            if (!$product) {
                throw new \InvalidArgumentException("Produto {$item_data['product_id']} não encontrado");
            }

            if ($product->getStock() < $item_data['quantity']) {
                throw new \InvalidArgumentException("Estoque insuficiente para o produto {$product->getName()}");
            }

            $items[] = [
                'item'    => new OrderItem(
                    $order_id,
                    $item_data['product_id'],
                    $item_data['quantity'],
                    $product->getPrice()
                ),
                'product' => $product,
                'qty'     => $item_data['quantity'],
            ];
        }

        // --- Persist order (with items) BEFORE movements (FK: movements.order_id → orders.id) ---
        $order = new Order(
            array_column($items, 'item'),
            $order_id
        );
        $order = $this->repository->create($order);

        // --- Second pass: deduct stock + record movements ---
        foreach ($items as $entry) {
            $entry['product']->reduceStock($entry['qty']);
            $this->product_repository->update($entry['product']->getId(), $entry['product']);

            $this->movement_repository->create(new Movement(
                $entry['product']->getId(),
                MovementType::SAIDA,
                $entry['qty'],
                MovementReason::VENDA,
                $order_id
            ));
        }

        return $order;
    }
}

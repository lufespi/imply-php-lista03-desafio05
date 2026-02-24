<?php

namespace App\Order\Infrastructure;

use App\Order\OrderRepositoryInterface;
use App\Order\Domain\Order;
use App\Order\Domain\OrderItem;

class InMemoryOrderRepository implements OrderRepositoryInterface
{
    private const SESSION_KEY = 'orders_storage';

    public function __construct()
    {
        $this->initSession();
    }

    private function initSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = [];
        }
    }

    public function create(Order $order): Order
    {
        $_SESSION[self::SESSION_KEY][$order->getId()] = $this->serialize($order);
        return $order;
    }

    public function findAll(): array
    {
        $orders = [];
        foreach ($_SESSION[self::SESSION_KEY] as $data) {
            $orders[] = $this->deserialize($data);
        }
        return $orders;
    }

    public function findById(string $id): ?Order
    {
        if (!isset($_SESSION[self::SESSION_KEY][$id])) {
            return null;
        }
        return $this->deserialize($_SESSION[self::SESSION_KEY][$id]);
    }

    public function update(string $id, Order $order): ?Order
    {
        if (!isset($_SESSION[self::SESSION_KEY][$id])) {
            return null;
        }

        $_SESSION[self::SESSION_KEY][$id] = $this->serialize($order);
        return $order;
    }

    public function delete(string $id): bool
    {
        if (!isset($_SESSION[self::SESSION_KEY][$id])) {
            return false;
        }

        unset($_SESSION[self::SESSION_KEY][$id]);
        return true;
    }

    private function serialize(Order $order): array
    {
        $items = [];
        foreach ($order->getItems() as $item) {
            $items[] = [
                'order_id' => $item->getOrderId(),
                'product_id' => $item->getProductId(),
                'quantity' => $item->getQuantity(),
                'unit_price' => $item->getUnitPrice()
            ];
        }

        return [
            'id' => $order->getId(),
            'items' => $items,
            'date_time' => $order->getDateTime()->format('Y-m-d H:i:s')
        ];
    }

    private function deserialize(array $data): Order
    {
        $items = [];
        foreach ($data['items'] as $item_data) {
            $items[] = new OrderItem(
                $item_data['order_id'],
                $item_data['product_id'],
                $item_data['quantity'],
                $item_data['unit_price']
            );
        }

        return new Order(
            $items,
            $data['id'],
            new \DateTime($data['date_time'])
        );
    }
}

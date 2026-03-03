<?php

namespace App\Order\Infrastructure;

use App\Order\OrderRepositoryInterface;
use App\Order\Domain\Order;
use App\Order\Domain\OrderItem;
use Database\Connection;
use Database\QueryBuilder;

class OrderRepository implements OrderRepositoryInterface
{
    private QueryBuilder $qb;
    private \PDO         $pdo; // kept for transactions

    public function __construct()
    {
        $pdo       = Connection::getInstance();
        $this->pdo = $pdo;
        $this->qb  = new QueryBuilder($pdo);
    }

    public function create(Order $order): Order
    {
        $this->pdo->beginTransaction();
        try {
            $this->qb->table('orders')->insert([
                'id'         => $order->getId(),
                'order_date' => $order->getDateTime()->format('Y-m-d H:i:s'),
            ]);

            $this->insertItems($order);

            $this->pdo->commit();
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
        return $order;
    }

    public function findAll(): array
    {
        $rows = $this->qb->table('orders')
                         ->select(['id', 'order_date'])
                         ->get();
        return array_map(fn($r) => $this->hydrateOrder($r), $rows);
    }

    public function findById(string $id): ?Order
    {
        $row = $this->qb->table('orders')
                        ->select(['id', 'order_date'])
                        ->where('id', $id)
                        ->first();
        return $row ? $this->hydrateOrder($row) : null;
    }

    public function update(string $id, Order $order): ?Order
    {
        $existing = $this->qb->table('orders')->where('id', $id)->first();
        if (!$existing) {
            return null;
        }

        $this->pdo->beginTransaction();
        try {
            $this->qb->table('products_orders')->where('order_id', $id)->delete();
            $this->insertItems($order);

            $this->pdo->commit();
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
        return $order;
    }

    public function delete(string $id): bool
    {
        $this->pdo->beginTransaction();
        try {
            $this->qb->table('products_orders')->where('order_id', $id)->delete();
            $deleted = $this->qb->table('orders')->where('id', $id)->delete() > 0;
            $this->pdo->commit();
            return $deleted;
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    private function insertItems(Order $order): void
    {
        foreach ($order->getItems() as $item) {
            $this->qb->table('products_orders')->insert([
                'product_id'          => $item->getProductId(),
                'order_id'            => $item->getOrderId(),
                'quantity'            => $item->getQuantity(),
                'unit_price_in_cents' => $item->getUnitPrice(),
            ]);
        }
    }

    private function hydrateOrder(array $row): Order
    {
        $items = $this->fetchItems($row['id']);
        return new Order($items, $row['id'], new \DateTime($row['order_date']));
    }

    private function fetchItems(string $order_id): array
    {
        $rows = $this->qb->table('products_orders')
                         ->select(['order_id', 'product_id', 'quantity', 'unit_price_in_cents'])
                         ->where('order_id', $order_id)
                         ->get();

        return array_map(
            fn($r) => new OrderItem(
                $r['order_id'],
                $r['product_id'],
                (int) $r['quantity'],
                (int) $r['unit_price_in_cents']
            ),
            $rows
        );
    }
}

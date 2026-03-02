<?php

namespace App\Order;

use App\Order\Domain\Order;

interface OrderRepositoryInterface
{
    public function create(Order $order): Order;
    public function findAll(): array;
    public function findById(string $id): ?Order;
    public function update(string $id, Order $order): ?Order;
    public function delete(string $id): bool;
}

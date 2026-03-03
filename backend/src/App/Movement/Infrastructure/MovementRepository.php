<?php

namespace App\Movement\Infrastructure;

use App\Movement\MovementRepositoryInterface;
use App\Movement\Domain\Movement;
use Database\Connection;
use Database\QueryBuilder;

class MovementRepository implements MovementRepositoryInterface
{
    private QueryBuilder $qb;

    public function __construct()
    {
        $this->qb = new QueryBuilder(Connection::getInstance());
    }

    public function create(Movement $movement): Movement
    {
        $this->qb->table('movements')->insert([
            'id'         => $movement->getId(),
            'product_id' => $movement->getProductId(),
            'order_id'   => $movement->getOrderId(),
            'type'       => $movement->getType()->value,
            'quantity'   => $movement->getQuantity(),
            'moved_at'   => $movement->getDateTime()->format('Y-m-d H:i:s'),
            'reason'     => $movement->getReason()->value,
        ]);
        return $movement;
    }

    public function list(): array
    {
        return $this->qb
            ->table('movements')
            ->select([
                'movements.id',
                'movements.product_id',
                'p.name AS product_name',
                'movements.order_id',
                'movements.type',
                'movements.quantity',
                'movements.moved_at',
                'movements.reason',
            ])
            ->join('products p', 'movements.product_id', '=', 'p.id')
            ->orderBy('movements.moved_at', 'DESC')
            ->get();
    }
}

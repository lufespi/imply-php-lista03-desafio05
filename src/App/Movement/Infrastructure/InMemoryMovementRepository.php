<?php

namespace App\Movement\Infrastructure;

use App\Movement\MovementRepositoryInterface;
use App\Movement\Domain\Movement;
use App\Movement\Domain\MovementType;
use App\Movement\Domain\MovementReason;

class InMemoryMovementRepository implements MovementRepositoryInterface
{
    private const SESSION_KEY = 'movements_storage';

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

    public function create(Movement $movement): Movement
    {
        $_SESSION[self::SESSION_KEY][$movement->getId()] = $this->serialize($movement);
        return $movement;
    }

    private function serialize(Movement $movement): array
    {
        return [
            'id' => $movement->getId(),
            'product_id' => $movement->getProductId(),
            'order_id' => $movement->getOrderId(),
            'type' => $movement->getType()->value,
            'quantity' => $movement->getQuantity(),
            'reason' => $movement->getReason()->value,
            'date_time' => $movement->getDateTime()->format('Y-m-d H:i:s')
        ];
    }

    private function deserialize(array $data): Movement
    {
        return new Movement(
            $data['product_id'],
            MovementType::from($data['type']),
            $data['quantity'],
            MovementReason::from($data['reason']),
            $data['order_id'] ?? null,
            $data['id'],
            new \DateTime($data['date_time'])
        );
    }
}

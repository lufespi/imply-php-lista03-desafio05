<?php

namespace App\Order\Domain;

class OrderItem
{
    private string $order_id;
    private string $product_id;
    private int $quantity;
    private int $price_in_cents;

    public function __construct(string $order_id, string $product_id, int $quantity, int $unit_price)
    {
        $this->validateQuantity($quantity);
        $this->order_id = $order_id;
        $this->product_id = $product_id;
        $this->quantity = $quantity;
        $this->price_in_cents = $unit_price;
    }

    private function validateQuantity(int $quantity): void
    {
        if ($quantity < 0) {
            throw new \InvalidArgumentException('Quantidade deve ser maior que zero');
        }
    }

    public function getOrderId(): string
    {
        return $this->order_id;
    }

    public function getProductId(): string
    {
        return $this->product_id;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function getUnitPrice(): int
    {
        return $this->price_in_cents;
    }

    public function getSubtotal(): int
    {
        return $this->price_in_cents * $this->quantity;
    }

    public function toArray(): array
    {
        return [
            'order_id' => $this->order_id,
            'product_id' => $this->product_id,
            'quantity' => $this->quantity,
            'unit_price' => $this->price_in_cents,
            'subtotal' => $this->getSubtotal(),
        ];
    }
}

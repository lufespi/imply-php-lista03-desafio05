<?php

namespace App\Movement\Domain;

class Movement
{
    private string $id;
    private string $product_id;
    private ?string $order_id;
    private MovementType $type;
    private int $quantity;
    private \DateTime $date_time;
    private MovementReason $reason;

    public function __construct(
        string $product_id,
        MovementType $type,
        int $quantity,
        MovementReason $reason,
        ?string $order_id = null,
        ?string $id = null,
        ?\DateTime $date_time = null
    ) {
        $this->id = $id ?? uniqid('move_', true);
        $this->product_id = $product_id;
        $this->order_id = $order_id;
        $this->type = $type;
        $this->quantity = $quantity;
        $this->date_time = $date_time ?? new \DateTime();
        $this->reason = $reason;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getProductId(): string
    {
        return $this->product_id;
    }

    public function getOrderId(): ?string
    {
        return $this->order_id;
    }

    public function getType(): MovementType
    {
        return $this->type;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function getDateTime(): \DateTime
    {
        return $this->date_time;
    }

    public function getReason(): MovementReason
    {
        return $this->reason;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'order_id' => $this->order_id,
            'type' => $this->type->value,
            'quantity' => $this->quantity,
            'date_time' => $this->date_time->format('d-m-Y H:i:s'),
            'reason' => $this->reason->value,
        ];
    }
}

<?php

namespace App\Order\Domain;

class Order
{
    private string $id;
    private \DateTime $date_time;

    /** @var OrderItem[] */ 
    private array $items;

    public function __construct(
        array $items = [],
        ?string $id = null,
        ?\DateTime $date_time = null
    ) {
        $this->id = $id ?? uniqid('order_', true);
        $this->items = $items;
        $this->date_time = $date_time ?? new \DateTime();
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getDateTime(): \DateTime
    {
        return $this->date_time;
    }

    public function getItems(): array
    {
        return $this->items;
    }

    public function getTotal(): int
    {
        return array_reduce(
            $this->items, 
            function ($carry, OrderItem $item): int 
            {
                return $carry + $item->getSubtotal();
            }, 
            0);
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'date_time' => $this->date_time->format('d-m-Y H:i:s'),
            'items' => array_map(fn($item) => $item->toArray(), $this->items),
            'total' => $this->getTotal(),
        ];
    }
}

<?php

namespace App\Product\Domain;

class Product
{
    private string $id;
    private string $name;
    private int $price_in_cents;
    private int $stock;
    private string $category_id;

    public function __construct(
        string $name,
        int $price_in_cents,
        int $stock,
        string $category_id,
        ?string $id = null
    ) {
        $this->id = $id ?? uniqid('prod_', true);
        $this->name = $name;
        $this->price_in_cents = $price_in_cents;
        $this->stock = $stock;
        $this->category_id = $category_id;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getPrice(): int
    {
        return $this->price_in_cents;
    }

    public function setPrice(int $price_in_cents): void
    {
        if ($price_in_cents < 0) {
            throw new \InvalidArgumentException('Preço não pode ser negativo');
        }
        $this->price_in_cents = $price_in_cents;
    }

    public function getStock(): int
    {
        return $this->stock;
    }

    public function setStock(int $stock): void
    {
        if ($stock < 0) {
            throw new \InvalidArgumentException('Estoque não pode ser negativo');
        }
        $this->stock = $stock;
    }

    public function getCategoryId(): string
    {
        return $this->category_id;
    }

    public function setCategoryId(string $category_id): void
    {
        $this->category_id = $category_id;
    }

    public function reduceStock(int $quantity): void
    {
        if ($this->stock < $quantity) {
            throw new \InvalidArgumentException('Estoque insuficiente');
        }
        $this->stock -= $quantity;
    }

    public function increaseStock(int $quantity): void
    {
        $this->stock += $quantity;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'price_in_cents' => $this->price_in_cents,
            'stock' => $this->stock,
            'category_id' => $this->category_id,
        ];
    }
}

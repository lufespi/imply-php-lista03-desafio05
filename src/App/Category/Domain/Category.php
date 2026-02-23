<?php

namespace App\Category\Domain;

class Category
{
    private string $id;
    private string $name;

    public function __construct(
        string $name,
        ?string $id = null
    ) {
        $this->id = $id ?? uniqid('cat_', true);
        $this->name = $name;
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
        if (empty(trim($name))) {
            throw new \InvalidArgumentException('Nome da categoria não pode ser vazio');
        }
        $this->name = $name;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
        ];
    }
}

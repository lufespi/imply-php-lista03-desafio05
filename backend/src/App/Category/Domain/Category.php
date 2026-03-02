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
        $this->validateName($name);
        $this->id = $id ?? uniqid('cat_', true);
        $this->name = $name;
    }

    private function validateName(string $name): void
    {
        if (empty(trim($name))) {
            throw new \InvalidArgumentException('Nome da categoria não pode ser vazio');
        }
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
        ];
    }
}

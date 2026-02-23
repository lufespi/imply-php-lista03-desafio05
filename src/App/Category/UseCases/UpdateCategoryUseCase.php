<?php

namespace App\Category\UseCases;

use App\Category\CategoryRepositoryInterface;
use App\Category\Domain\Category;

class UpdateCategoryUseCase
{
    private CategoryRepositoryInterface $repository;

    public function __construct(CategoryRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function execute(string $id, array $data): ?Category
    {
        $existing_category = $this->repository->findById($id);
        
        if (!$existing_category) {
            return null;
        }

        // Validar nome não vazio se fornecido
        if (isset($data['name']) && empty(trim($data['name']))) {
            throw new \InvalidArgumentException('Nome da categoria não pode ser vazio');
        }

        $updated_category = new Category(
            $data['name'] ?? $existing_category->getName(),
            $id
        );

        return $this->repository->update($id, $updated_category);
    }
}

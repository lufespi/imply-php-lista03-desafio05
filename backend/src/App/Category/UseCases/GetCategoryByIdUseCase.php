<?php

namespace App\Category\UseCases;

use App\Category\CategoryRepositoryInterface;
use App\Category\Domain\Category;

class GetCategoryByIdUseCase
{
    private CategoryRepositoryInterface $repository;

    public function __construct(CategoryRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function execute(string $id): ?Category
    {
        return $this->repository->findById($id);
    }
}

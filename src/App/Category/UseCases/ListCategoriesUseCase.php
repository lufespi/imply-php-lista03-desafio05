<?php

namespace App\Category\UseCases;

use App\Category\CategoryRepositoryInterface;

class ListCategoriesUseCase
{
    private CategoryRepositoryInterface $repository;

    public function __construct(CategoryRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function execute(): array
    {
        return $this->repository->findAll();
    }
}

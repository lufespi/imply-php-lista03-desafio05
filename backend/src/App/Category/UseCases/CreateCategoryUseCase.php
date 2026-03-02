<?php

namespace App\Category\UseCases;

use App\Category\CategoryRepositoryInterface;
use App\Category\Domain\Category;

class CreateCategoryUseCase
{
    private CategoryRepositoryInterface $repository;

    public function __construct(CategoryRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function execute(array $data): Category
    {
        $category = new Category($data['name']);

        return $this->repository->create($category);
    }
}

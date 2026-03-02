<?php

namespace App\Product\UseCases;

use App\Product\ProductRepositoryInterface;

class ListProductsUseCase
{
    private ProductRepositoryInterface $repository;

    public function __construct(ProductRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function execute(): array
    {
        return $this->repository->findAll();
    }
}

<?php

namespace App\Product\UseCases;

use App\Product\ProductRepositoryInterface;
use App\Product\Domain\Product;

class GetProductByIdUseCase
{
    private ProductRepositoryInterface $repository;

    public function __construct(ProductRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function execute(string $id): ?Product
    {
        return $this->repository->findById($id);
    }
}

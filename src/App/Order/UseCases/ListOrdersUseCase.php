<?php

namespace App\Order\UseCases;

use App\Order\OrderRepositoryInterface;

class ListOrdersUseCase
{
    private OrderRepositoryInterface $repository;

    public function __construct(OrderRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function execute(): array
    {
        return $this->repository->findAll();
    }
}

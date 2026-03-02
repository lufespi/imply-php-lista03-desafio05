<?php

namespace App\Order\UseCases;

use App\Order\OrderRepositoryInterface;
use App\Order\Domain\Order;

class GetOrderByIdUseCase
{
    private OrderRepositoryInterface $repository;

    public function __construct(OrderRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function execute(string $id): ?Order
    {
        return $this->repository->findById($id);
    }
}

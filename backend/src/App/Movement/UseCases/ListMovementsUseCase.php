<?php

namespace App\Movement\UseCases;

use App\Movement\MovementRepositoryInterface;

class ListMovementsUseCase
{
    private MovementRepositoryInterface $repository;

    public function __construct(MovementRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function execute(): array
    {
        return $this->repository->list();
    }
}

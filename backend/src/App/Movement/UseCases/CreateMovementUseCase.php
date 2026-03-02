<?php

namespace App\Movement\UseCases;

use App\Movement\MovementRepositoryInterface;
use App\Movement\Domain\Movement;

class CreateMovementUseCase
{
    private MovementRepositoryInterface $repository;

    public function __construct(MovementRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function execute(Movement $movement): Movement
    {
        return $this->repository->create($movement);
    }
}

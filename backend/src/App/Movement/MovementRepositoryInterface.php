<?php

namespace App\Movement;

use App\Movement\Domain\Movement;

interface MovementRepositoryInterface
{
    public function create(Movement $movement): Movement;
    public function list(): array;
}

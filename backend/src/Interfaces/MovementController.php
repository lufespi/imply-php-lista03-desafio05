<?php

namespace Interfaces;

use App\Movement\Infrastructure\MovementRepository;
use App\Movement\UseCases\CreateMovementUseCase;
use App\Movement\UseCases\ListMovementsUseCase;
use App\Movement\Domain\Movement;
use App\Movement\Domain\MovementType;
use App\Movement\Domain\MovementReason;
use App\Product\Infrastructure\ProductRepository;

class MovementController extends BaseController
{
    private MovementRepository $repository;
    private ProductRepository  $product_repository;

    public function __construct()
    {
        $this->repository         = new MovementRepository();
        $this->product_repository = new ProductRepository();
    }

    public function list(): void
    {
        try {
            $use_case  = new ListMovementsUseCase($this->repository);
            $movements = $use_case->execute();

            $this->jsonResponse(['data' => $movements], 200);
        } catch (\Throwable $e) {
            $this->errorResponse($e->getMessage(), 500);
        }
    }

    public function create(): void
    {
        try {
            $data = $this->getRequestBody();

            $this->validateRequired($data, ['product_id', 'type', 'quantity', 'reason']);
            $this->validateNumeric($data['quantity'], 'quantity');

            $type = MovementType::tryFrom($data['type']);
            if (!$type) {
                $this->errorResponse('Tipo inválido. Use: entrada ou saida', 400);
            }

            $reason = MovementReason::tryFrom($data['reason']);
            if (!$reason) {
                $this->errorResponse('Motivo inválido. Use: venda, reajuste ou reposicao', 400);
            }

            $quantity = (int)$data['quantity'];
            if ($quantity <= 0) {
                $this->errorResponse('Quantidade deve ser maior que zero', 400);
            }

            $product = $this->product_repository->findById($data['product_id']);
            if (!$product) {
                $this->errorResponse('Produto não encontrado', 404);
            }

            if ($type === MovementType::SAIDA && $product->getStock() < $quantity) {
                $this->errorResponse('Estoque insuficiente para registrar saída', 400);
            }

            $movement = new Movement(
                $data['product_id'],
                $type,
                $quantity,
                $reason
            );

            $use_case = new CreateMovementUseCase($this->repository);
            $use_case->execute($movement);

            // Ajusta o estoque do produto
            $new_stock = $type === MovementType::ENTRADA
                ? $product->getStock() + $quantity
                : $product->getStock() - $quantity;

            $this->product_repository->update($data['product_id'], new \App\Product\Domain\Product(
                $product->getName(),
                $product->getPrice(),
                $new_stock,
                $product->getCategoryId(),
                $product->getId()
            ));

            $this->jsonResponse($movement->toArray(), 201);
        } catch (\InvalidArgumentException $e) {
            $this->errorResponse($e->getMessage(), 400);
        } catch (\Throwable $e) {
            $this->errorResponse($e->getMessage(), 500);
        }
    }
}

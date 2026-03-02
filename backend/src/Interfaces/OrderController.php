<?php

namespace Interfaces;

use App\Order\Infrastructure\OrderRepository;
use App\Order\UseCases\CreateOrderUseCase;
use App\Order\UseCases\ListOrdersUseCase;
use App\Order\UseCases\GetOrderByIdUseCase;
use App\Order\UseCases\UpdateOrderUseCase;
use App\Order\UseCases\DeleteOrderUseCase;
use App\Product\Infrastructure\ProductRepository;
use App\Movement\Infrastructure\MovementRepository;

class OrderController extends BaseController
{
    private OrderRepository $repository;
    private ProductRepository $product_repository;
    private MovementRepository $movement_repository;

    public function __construct()
    {
        $this->repository = new OrderRepository();
        $this->product_repository = new ProductRepository();
        $this->movement_repository = new MovementRepository();
    }

    public function create(): void
    {
        try {
            $data = $this->getRequestBody();

            $this->validateRequired($data, ['items']);

            if (!is_array($data['items']) || empty($data['items'])) {
                $this->errorResponse('Pedido deve conter pelo menos um item (não pode ser array vazio)!', 400);
            }

            foreach ($data['items'] as $item) {
                if (!isset($item['product_id']) || !isset($item['quantity'])) {
                    $this->errorResponse('Cada item deve ter product_id e quantity', 400);
                }
                $this->validateNumeric($item['quantity'], 'quantity');
            }

            $use_case = new CreateOrderUseCase(
                $this->repository,
                $this->product_repository,
                $this->movement_repository
            );
            $order = $use_case->execute($data);

            $this->jsonResponse($order->toArray(), 201);
        } catch (\InvalidArgumentException $e) {
            $this->errorResponse($e->getMessage(), 400);
        } catch (\Exception $e) {
            $this->errorResponse('Erro interno do servidor', 500);
        }
    }

    public function list(): void
    {
        try {
            $params = $this->getQueryParams();

            if (isset($params['id'])) {
                $this->getById();
                return;
            }

            $use_case = new ListOrdersUseCase($this->repository);
            $orders = $use_case->execute();

            $result = array_map(fn($o) => $o->toArray(), $orders);
            $this->jsonResponse(['data' => $result], 200);
        } catch (\Exception $e) {
            $this->errorResponse('Erro interno do servidor', 500);
        }
    }

    public function getById(): void
    {
        try {
            $params = $this->getQueryParams();

            if (!isset($params['id'])) {
                $this->errorResponse('ID não fornecido', 400);
            }

            $use_case = new GetOrderByIdUseCase($this->repository);
            $order = $use_case->execute($params['id']);

            if (!$order) {
                $this->errorResponse('Pedido não encontrado', 404);
            }

            $this->jsonResponse($order->toArray(), 200);
        } catch (\Exception $e) {
            $this->errorResponse('Erro interno do servidor', 500);
        }
    }

    public function update(): void
    {
        try {
            $data = $this->getRequestBody();

            if (!isset($data['id'])) {
                $this->errorResponse('ID não fornecido', 400);
            }

            if (isset($data['items'])) {
                if (!is_array($data['items']) || empty($data['items'])) {
                    $this->errorResponse('Pedido deve conter pelo menos um item (não pode ser array vazio)!', 400);
                }

                foreach ($data['items'] as $item) {
                    if (!isset($item['product_id']) || !isset($item['quantity'])) {
                        $this->errorResponse('Cada item deve ter product_id e quantity', 400);
                    }
                    $this->validateNumeric($item['quantity'], 'quantity');
                }
            }

            $use_case = new UpdateOrderUseCase(
                $this->repository,
                $this->product_repository,
                $this->movement_repository
            );
            $order = $use_case->execute($data['id'], $data);

            if (!$order) {
                $this->errorResponse('Pedido não encontrado', 404);
            }

            $this->jsonResponse($order->toArray(), 200);
        } catch (\InvalidArgumentException $e) {
            $this->errorResponse($e->getMessage(), 400);
        } catch (\Exception $e) {
            $this->errorResponse('Erro interno do servidor', 500);
        }
    }

    public function delete(): void
    {
        try {
            $body   = $this->getRequestBody();
            $params = $this->getQueryParams();
            $id     = $body['id'] ?? $params['id'] ?? null;

            if (!isset($id)) {
                $this->errorResponse('ID não fornecido', 400);
            }

            $use_case = new DeleteOrderUseCase(
                $this->repository,
                $this->product_repository,
                $this->movement_repository
            );
            $deleted = $use_case->execute($id);

            if (!$deleted) {
                $this->errorResponse('Pedido não encontrado', 404);
            }

            http_response_code(204);
            exit;
        } catch (\InvalidArgumentException $e) {
            $this->errorResponse($e->getMessage(), 400);
        } catch (\Exception $e) {
            $this->errorResponse('Erro interno do servidor', 500);
        }
    }
}

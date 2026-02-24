<?php

namespace Interfaces;

use App\Product\Infrastructure\InMemoryProductRepository;
use App\Product\UseCases\CreateProductUseCase;
use App\Product\UseCases\ListProductsUseCase;
use App\Product\UseCases\GetProductByIdUseCase;
use App\Product\UseCases\UpdateProductUseCase;
use App\Product\UseCases\DeleteProductUseCase;
use App\Category\Infrastructure\InMemoryCategoryRepository;
use App\Order\Infrastructure\InMemoryOrderRepository;

class ProductController extends BaseController
{
    private InMemoryProductRepository $repository;
    private InMemoryCategoryRepository $category_repository;
    private InMemoryOrderRepository $order_repository;

    public function __construct()
    {
        $this->repository = new InMemoryProductRepository();
        $this->category_repository = new InMemoryCategoryRepository();
        $this->order_repository = new InMemoryOrderRepository();
    }

    public function create(): void
    {
        try {
            $data = $this->getRequestBody();

            // Validações
            $this->validateRequired($data, ['name', 'price_in_cents', 'stock', 'category_id']);
            $this->validateNumeric($data['price_in_cents'], 'price_in_cents');
            $this->validateNumeric($data['stock'], 'stock');

            $use_case = new CreateProductUseCase($this->repository, $this->category_repository);
            $product = $use_case->execute($data);

            $this->jsonResponse($product->toArray(), 201);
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

            // Se há ID na query string, busca por ID
            if (isset($params['id'])) {
                $this->getById();
                return;
            }

            $use_case = new ListProductsUseCase($this->repository);
            $products = $use_case->execute();

            $result = array_map(fn($p) => $p->toArray(), $products);
            $this->jsonResponse($result, 200);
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

            $use_case = new GetProductByIdUseCase($this->repository);
            $product = $use_case->execute($params['id']);

            if (!$product) {
                $this->errorResponse('Produto não encontrado', 404);
            }

            $this->jsonResponse($product->toArray(), 200);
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

            // Validações condicionais
            if (isset($data['price_in_cents'])) {
                $this->validateNumeric($data['price_in_cents'], 'price_in_cents');
            }
            if (isset($data['stock'])) {
                $this->validateNumeric($data['stock'], 'stock');
            }

            $use_case = new UpdateProductUseCase($this->repository, $this->category_repository);
            $product = $use_case->execute($data['id'], $data);

            if (!$product) {
                $this->errorResponse('Produto não encontrado', 404);
            }

            $this->jsonResponse($product->toArray(), 200);
        } catch (\InvalidArgumentException $e) {
            $this->errorResponse($e->getMessage(), 400);
        } catch (\Exception $e) {
            $this->errorResponse('Erro interno do servidor', 500);
        }
    }

    public function delete(): void
    {
        try {
            $params = $this->getQueryParams();

            if (!isset($params['id'])) {
                $this->errorResponse('ID não fornecido', 400);
            }

            $use_case = new DeleteProductUseCase($this->repository, $this->order_repository);
            $deleted = $use_case->execute($params['id']);

            if (!$deleted) {
                $this->errorResponse('Produto não encontrado', 404);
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

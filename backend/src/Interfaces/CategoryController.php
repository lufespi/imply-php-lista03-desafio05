<?php

namespace Interfaces;

use App\Category\Infrastructure\CategoryRepository;
use App\Category\UseCases\CreateCategoryUseCase;
use App\Category\UseCases\ListCategoriesUseCase;
use App\Category\UseCases\GetCategoryByIdUseCase;
use App\Category\UseCases\UpdateCategoryUseCase;
use App\Category\UseCases\DeleteCategoryUseCase;
use App\Product\Infrastructure\ProductRepository;

class CategoryController extends BaseController
{
    private CategoryRepository $repository;
    private ProductRepository $product_repository;

    public function __construct()
    {
        $this->repository = new CategoryRepository();
        $this->product_repository = new ProductRepository();
    }

    public function create(): void
    {
        try {
            $data = $this->getRequestBody();

            $this->validateRequired($data, ['name']);

            $use_case = new CreateCategoryUseCase($this->repository);
            $category = $use_case->execute($data);

            $this->jsonResponse($category->toArray(), 201);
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

            $use_case = new ListCategoriesUseCase($this->repository);
            $categories = $use_case->execute();

            $result = array_map(fn($c) => $c->toArray(), $categories);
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

            $use_case = new GetCategoryByIdUseCase($this->repository);
            $category = $use_case->execute($params['id']);

            if (!$category) {
                $this->errorResponse('Categoria não encontrada', 404);
            }

            $this->jsonResponse($category->toArray(), 200);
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

            $use_case = new UpdateCategoryUseCase($this->repository);
            $category = $use_case->execute($data['id'], $data);

            if (!$category) {
                $this->errorResponse('Categoria não encontrada', 404);
            }

            $this->jsonResponse($category->toArray(), 200);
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

            $use_case = new DeleteCategoryUseCase($this->repository, $this->product_repository);
            $deleted = $use_case->execute($id);

            if (!$deleted) {
                $this->errorResponse('Categoria não encontrada', 404);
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

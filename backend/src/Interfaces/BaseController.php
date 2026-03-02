<?php

namespace Interfaces;

abstract class BaseController
{
    protected function getRequestBody(): array
    {
        $body = file_get_contents('php://input');
        return json_decode($body, true) ?? [];
    }

    protected function getQueryParams(): array
    {
        return $_GET ?? [];
    }

    protected function jsonResponse(array $data, int $status_code = 200): void
    {
        http_response_code($status_code);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function errorResponse(string $message, int $status_code = 400): void
    {
        $this->jsonResponse(['error' => $message], $status_code);
    }

    protected function validateRequired(array $data, array $required_fields): bool
    {
        foreach ($required_fields as $field) {
            if (!isset($data[$field]) || $data[$field] === '' || $data[$field] === null) {
                $this->errorResponse("Campo obrigatório ausente: {$field}", 400);
                return false;
            }
        }
        return true;
    }

    protected function validateNumeric(mixed $value, string $field_name): bool
    {
        if (!is_numeric($value)) {
            $this->errorResponse("Campo {$field_name} deve ser numérico", 400);
            return false;
        }
        return true;
    }
}

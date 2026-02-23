<?php

namespace Http;

class Dispatcher
{
    public static function dispatch(array $routes): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $parsed = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        if ($parsed !== null) {
            $uri = $parsed;
        } else {
            $uri = '/';
        }
        
        $uri = rtrim($uri, '/');
        if (empty($uri)) {
            $uri = '/';
        }

        foreach ($routes as $route) {
            if ($route['method'] === $method && $route['path'] === $uri) {
                self::executeAction($route['action']);
                return;
            }
        }

        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Rota não encontrada']);
        exit;
    }

    private static function executeAction(string $action): void
    {
        [$controller, $method] = explode('@', $action);
        
        $controller_class = "Interfaces\\{$controller}";
        
        if (!class_exists($controller_class)) {
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Controller não encontrado']);
            exit;
        }

        $controller_instance = new $controller_class();
        
        if (!method_exists($controller_instance, $method)) {
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Método não encontrado']);
            exit;
        }

        $controller_instance->$method();
    }
}
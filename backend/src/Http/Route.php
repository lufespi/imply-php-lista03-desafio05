<?php

namespace Http;

class Route
{
    private static array $routes = [];

    public static function get(string $path, string $action): void
    {
        self::$routes[] = [
            'path' => $path,
            'action' => $action,
            'method' => 'GET'
        ];
    }

    public static function post(string $path, string $action): void
    {
        self::$routes[] = [
            'path' => $path,
            'action' => $action,
            'method' => 'POST'
        ];
    }

    public static function put(string $path, string $action): void
    {
        self::$routes[] = [
            'path' => $path,
            'action' => $action,
            'method' => 'PUT'
        ];
    }

    public static function delete(string $path, string $action): void
    {
        self::$routes[] = [
            'path' => $path,
            'action' => $action,
            'method' => 'DELETE'
        ];
    }

    public static function view(string $path, string $file): void
    {
        self::$routes[] = [
            'path' => $path,
            'view' => $file,
            'method' => 'GET'
        ];
    }

    public static function routes(): array
    {
        return self::$routes;
    }
}

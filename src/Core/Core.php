<?php

namespace Core;

class Core
{
    public static function dispatch(array $routes)
    {
        header('Content-Type: application/json');
        echo json_encode($routes, JSON_PRETTY_PRINT);
    }
}
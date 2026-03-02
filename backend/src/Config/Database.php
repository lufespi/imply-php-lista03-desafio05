<?php

namespace Config;

class Database
{
    public static function get(): array
    {
        return [
            'host'     => $_ENV['PG_HOST'] ?? getenv('PG_HOST'),
            'port'     => $_ENV['PG_PORT'] ?? getenv('PG_PORT'),
            'dbname'   => $_ENV['PG_DB']   ?? getenv('PG_DB'),
            'user'     => $_ENV['PG_USER'] ?? getenv('PG_USER'),
            'password' => $_ENV['PG_PASS'] ?? getenv('PG_PASS')
        ];
    }
}

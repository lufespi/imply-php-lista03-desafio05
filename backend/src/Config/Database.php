<?php

namespace Config;

class Database
{
    public static function get(): array
    {
        return [
            'driver'   => getenv('DB_DRIVER') ?: getenv('DB_DRIVER'),
            'host'     => getenv('DB_HOST') ?: getenv('PG_HOST'),
            'port'     => getenv('DB_PORT') ?: getenv('PG_PORT'),
            'dbname'   => getenv('DB_NAME') ?: getenv('PG_DB'),
            'user'     => getenv('DB_USER') ?: getenv('PG_USER'),
            'password' => getenv('DB_PASS') ?: getenv('PG_PASS'),
        ];
    }
}
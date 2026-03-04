<?php

namespace Config;

class Database
{
    public static function get(): array
    {
        return [
            'host'     => getenv('PG_HOST'),
            'port'     => getenv('PG_PORT'),
            'dbname'   => getenv('PG_DB'),
            'user'     => getenv('PG_USER'),
            'password' => getenv('PG_PASS')
        ];
    }
}
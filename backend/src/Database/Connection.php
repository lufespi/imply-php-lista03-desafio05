<?php

namespace Database;

use Config\Database;
use Database\Drivers\DatabaseDriverInterface;
use Database\Drivers\PostgreSQLDriver;

class Connection
{
    private static ?\PDO $instance = null;

    private function __construct() {}

    public static function getInstance(): \PDO
    {
        if (self::$instance === null) {
            $config = Database::get();
            $driver = self::resolveDriver($config['driver']);
            
            self::$instance = $driver->connect($config);
        }

        return self::$instance;
    }

    private static function resolveDriver(string $driverName): DatabaseDriverInterface
    {
        return match (strtolower($driverName)) {
            'pgsql', 'postgresql', 'postgres' => new PostgreSQLDriver(),
            default => throw new \InvalidArgumentException("Driver não suportado: {$driverName}")
        };
    }
}

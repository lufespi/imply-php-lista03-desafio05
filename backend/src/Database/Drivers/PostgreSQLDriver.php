<?php

namespace Database\Drivers;

class PostgreSQLDriver implements DatabaseDriverInterface
{
    public function connect(array $config): \PDO
    {
        $dsn = $this->getDsn($config);
        
        return new \PDO(
            $dsn,
            $config['user'],
            $config['password'],
            $this->getDefaultOptions()
        );
    }

    public function getDsn(array $config): string
    {
        return sprintf(
            'pgsql:host=%s;port=%s;dbname=%s',
            $config['host'],
            $config['port'],
            $config['dbname']
        );
    }

    public function getDefaultOptions(): array
    {
        return [
            \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            \PDO::ATTR_EMULATE_PREPARES   => false,
        ];
    }
}

<?php

namespace Database\Drivers;

interface DatabaseDriverInterface
{
    public function connect(array $config): \PDO;
    
    public function getDsn(array $config): string;
    
    public function getDefaultOptions(): array;
}

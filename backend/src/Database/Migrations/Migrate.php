<?php

// docker compose exec app php /var/www/html/src/Database/Migrations/migrate.php

require_once __DIR__ . '/../../autoload.php';

use Database\Connection;
use Database\Migration;

try {
    $pdo       = Connection::getInstance();
    $migration = new Migration($pdo, __DIR__);

    $success = $migration->run(verbose: true);

    exit($success ? 0 : 1);
} catch (\Throwable $e) {
    echo "\n[ERRO] {$e->getMessage()}\n";
    exit(1);
}

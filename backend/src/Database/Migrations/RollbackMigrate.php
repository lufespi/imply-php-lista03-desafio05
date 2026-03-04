<?php

// docker compose exec app php /var/www/html/src/Database/Migrations/RollbackMigrate.php

require_once __DIR__ . '/../../autoload.php';

use Database\Connection;
use Database\Migration;

try {
    $pdo       = Connection::getInstance();
    $migration = new Migration($pdo, __DIR__);

    echo "\n=== Revertendo Migrations ===\n\n";

    $success = $migration->rollback(verbose: true);

    if ($success) {
        echo "\nRollback concluído com sucesso!\n\n";
        exit(0);
    } else {
        echo "\nRollback concluído com erros.\n\n";
        exit(1);
    }
} catch (\Throwable $e) {
    echo "\n[ERRO] {$e->getMessage()}\n";
    exit(1);
}

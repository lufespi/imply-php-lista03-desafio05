<?php

require_once __DIR__ . "/../src/autoload.php";

use Database\Connection;
use Database\Migration;
use Http\Dispatcher;
use Http\Route;

try {
    $migration = new Migration(
        Connection::getInstance(),
        __DIR__ . '/../src/Database/Migrations'
    );
    $migration->run();
} catch (\Throwable $e) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Migration failed: ' . $e->getMessage()]);
    exit;
}

require_once __DIR__ . "/../src/Routes/api.php";

Dispatcher::dispatch(Route::routes());

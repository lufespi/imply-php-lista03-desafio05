<?php

require_once __DIR__ . "/../src/autoload.php";

date_default_timezone_set('America/Sao_Paulo');

use Http\Dispatcher;
use Http\Route;

require_once __DIR__ . "/../src/Routes/api.php";

Dispatcher::dispatch(Route::routes());
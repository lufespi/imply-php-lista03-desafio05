<?php

require_once __DIR__ . "/../src/autoload.php";

use Http\Dispatcher;
use Http\Route;

require_once __DIR__ . "/../src/Routes/api.php";

Dispatcher::dispatch(Route::routes());
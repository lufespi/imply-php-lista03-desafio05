<?php

require_once __DIR__ . "/../src/autoload.php";
require_once __DIR__ . "/../src/Routes/api.php";

use Http\Dispatcher;
use Http\Route;

Dispatcher::dispatch(Route::routes());
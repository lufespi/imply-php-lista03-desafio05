<?php

function autoload($class)
{
    $base_dir = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR;
    
    $file = $base_dir . str_replace('\\', DIRECTORY_SEPARATOR, $class) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
}

spl_autoload_register('autoload');
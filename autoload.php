<?php

function autoload($class)
{
    $base_dir = __DIR__ . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR;
    
    // Converte namespace para caminho de arquivo
    // App\Product\Domain\Product -> App/Product/Domain/Product.php
    $file = $base_dir . str_replace('\\', DIRECTORY_SEPARATOR, $class) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
}

spl_autoload_register('autoload');
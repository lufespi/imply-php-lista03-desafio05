<?php

define('DS', DIRECTORY_SEPARATOR);

// Confere se autoload existe antes de executar a aplicação
if (file_exists('autoload.php')) {
    include 'autoload.php';
} else {
    die('Erro ao carregar o bootstrap.');
}
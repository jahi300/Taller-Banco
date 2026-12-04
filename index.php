<?php

use Controller\BancoController;
use View\BancoView;

spl_autoload_register(function (string $class): void {
    $path = __DIR__ . '/src/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($path)) {
        require_once $path;
    }
});

$vista = new BancoView();
$controller = new BancoController($vista);

$controller->mostrarBanco();

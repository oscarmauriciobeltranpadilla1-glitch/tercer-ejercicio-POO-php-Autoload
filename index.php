<?php

use controller\bancoController;
use view\vistaBanco;

spl_autoload_register(function (string $class) {
    $path = str_replace('\\', '/', $class) . '.php';
    $path = __DIR__ . '/src/' . $path;
    require_once $path;
});

$vista = new vistaBanco();
$controller = new bancoController($vista);
$controller->ejecutar();
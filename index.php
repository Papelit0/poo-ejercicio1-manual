<?php

use Controller\citaController;
use View\VistaCita;

spl_autoload_register(function (string $class) {
    $path = str_replace("\\", "/", $class) . ".php";
    $path = 'src/' . $path;
    require $path;
});

$vista = new VistaCita();
$mostrarController = new citaController($vista);

$mostrarController->mostrarCita();
<?php
session_start();

// Obtener el nombre del controlador y la acción desde la URL
$controlador = $_GET['c'] ?? 'Dashboard';
$accion = $_GET['a'] ?? 'index';

$nombreClase = $controlador . 'Controller';
$archivo = __DIR__ . '/controllers/' . $nombreClase . '.php';

if (!file_exists($archivo)) {
    http_response_code(404);
    echo "No se encontró el archivo del controlador: $archivo";
    exit;
}

require_once $archivo;

// Si el archivo define una clase con el nombre esperado
if (class_exists($nombreClase)) {
    $obj = new $nombreClase();
    if (method_exists($obj, $accion)) {
        $obj->$accion();
    } else {
        http_response_code(404);
        echo "No se encontró el método '$accion' en el controlador '$nombreClase'";
    }
} elseif (!class_exists($nombreClase)) {
    // Es procedural: verificamos si hay variable $action en el controlador
    if (!function_exists($accion)) {
        // No es una clase ni función: se espera que el controlador maneje el switch automáticamente
        // Esto está bien para controladores como ProyectoController.php que hacen:
        // $action = $_GET['a'] ?? 'index'; switch($action) {...}
        // Así que NO hay que hacer nada más aquí.
    }
}

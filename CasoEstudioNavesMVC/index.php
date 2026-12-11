<?php
// Punto de entrada de la aplicacion (router)
// Ejemplo: index.php?c=naves&a=consulta

session_start();

require_once "config/Database.php";
require_once "helpers/Sesion.php";

// Controladores permitidos
$controladores = [
    "login"     => "LoginController",
    "dashboard" => "DashboardController",
    "naves"     => "NavesController"
];

$c = $_GET["c"] ?? "login";
$a = $_GET["a"] ?? "index";

if (!isset($controladores[$c])) {
    $c = "login";
}

$nombreClase = $controladores[$c];
require_once "controllers/" . $nombreClase . ".php";

$controlador = new $nombreClase();

if (!method_exists($controlador, $a)) {
    $a = "index";
}

$controlador->$a();

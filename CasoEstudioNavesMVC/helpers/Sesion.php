<?php
// Funciones para el manejo de la sesion

// Revisa si hay un usuario logueado
function haySesion() {
    return isset($_SESSION["usuario"]);
}

// Si no hay sesion manda al login
function validarSesion() {
    if (!haySesion()) {
        header("Location: index.php?c=login");
        exit;
    }
}

// Para las peticiones con fetch: si no hay sesion responde JSON con error 401
function validarSesionAjax() {
    if (!haySesion()) {
        http_response_code(401);
        header("Content-Type: application/json; charset=utf-8");
        echo json_encode(["ok" => false, "mensaje" => "La sesión expiró, vuelva a iniciar sesión."], JSON_UNESCAPED_UNICODE);
        exit;
    }
}

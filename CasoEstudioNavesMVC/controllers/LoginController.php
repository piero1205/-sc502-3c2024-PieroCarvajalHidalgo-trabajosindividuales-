<?php
require_once "models/LoginModel.php";

class LoginController {

    // Muestra el formulario de login
    public function index() {
        // Si ya inicio sesion lo mandamos al dashboard
        if (haySesion()) {
            header("Location: index.php?c=dashboard");
            exit;
        }
        $error = "";
        require "views/login/login.php";
    }

    // Recibe el formulario y valida contra la BD
    public function validar() {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: index.php?c=login");
            exit;
        }

        $usuario = trim($_POST["usuario"] ?? "");
        $contrasenna = trim($_POST["contrasenna"] ?? "");
        $error = "";

        if ($usuario === "" || $contrasenna === "") {
            $error = "Debe ingresar usuario y contraseña.";
        } else {
            try {
                $modelo = new LoginModel();
                $datos = $modelo->validarUsuario($usuario, $contrasenna);

                if ($datos) {
                    session_regenerate_id(true);
                    $_SESSION["usuario"] = $datos["Usuario"];
                    $_SESSION["nombre"] = $datos["Nombre"];
                    header("Location: index.php?c=dashboard");
                    exit;
                }
                $error = "Usuario o contraseña incorrectos.";
            } catch (PDOException $e) {
                $error = "No se pudo conectar con la base de datos.";
            }
        }

        require "views/login/login.php";
    }

    // Cierra la sesion
    public function salir() {
        $_SESSION = [];
        session_destroy();
        header("Location: index.php?c=login");
        exit;
    }
}

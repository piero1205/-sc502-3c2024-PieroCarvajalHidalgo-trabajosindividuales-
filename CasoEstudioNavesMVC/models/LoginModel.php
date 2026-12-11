<?php
class LoginModel {
    private $db;

    public function __construct() {
        $this->db = Database::conectar();
    }

    // Valida usuario y contrasena, devuelve los datos del usuario o null
    public function validarUsuario($usuario, $contrasenna) {
        $stmt = $this->db->prepare("CALL sp_ValidarUsuario(:usuario)");
        $stmt->execute([":usuario" => $usuario]);
        $fila = $stmt->fetch();
        $stmt->closeCursor();

        if ($fila && password_verify($contrasenna, $fila["Contrasenna"])) {
            return $fila;
        }
        return null;
    }
}

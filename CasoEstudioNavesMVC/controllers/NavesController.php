<?php
require_once "models/NavesModel.php";

class NavesController {
    private $estadosValidos = ["Disponible", "En misión", "Mantenimiento"];

    // ---------- Vistas ----------

    // Vista: Consulta de naves
    public function consulta() {
        validarSesion();

        $titulo = "Consulta de Naves";
        $scripts = ["consulta.js"];
        require "views/layout/header.php";
        require "views/naves/consulta.php";
        require "views/layout/footer.php";
    }

    // Vista: Asignacion de mision
    public function asignar() {
        validarSesion();

        $titulo = "Asignar Misión";
        $scripts = ["asignar.js"];
        require "views/layout/header.php";
        require "views/naves/asignar.php";
        require "views/layout/footer.php";
    }

    // Si llaman a la accion por defecto, mostramos la consulta
    public function index() {
        $this->consulta();
    }

    // ---------- Acciones que responden JSON (fetch) ----------

    // Lista de naves con filtros
    public function listar() {
        validarSesionAjax();

        $estado = trim($_GET["estado"] ?? "");
        $nombre = trim($_GET["nombre"] ?? "");

        // Validaciones de los filtros
        if ($estado !== "" && !in_array($estado, $this->estadosValidos)) {
            $this->responderJSON(["ok" => false, "mensaje" => "El estado seleccionado no es válido."], 400);
        }
        if (mb_strlen($nombre) > 50) {
            $this->responderJSON(["ok" => false, "mensaje" => "La búsqueda no puede tener más de 50 caracteres."], 400);
        }
        if (!preg_match("/^[\p{L}0-9 \-]*$/u", $nombre)) {
            $this->responderJSON(["ok" => false, "mensaje" => "La búsqueda solo permite letras, números, espacios y guiones."], 400);
        }

        try {
            $modelo = new NavesModel();
            $naves = $modelo->consultarNaves($estado, $nombre);
            $this->responderJSON(["ok" => true, "naves" => $naves]);
        } catch (PDOException $e) {
            $this->responderJSON(["ok" => false, "mensaje" => "Error al consultar las naves."], 500);
        }
    }

    // Naves disponibles para el dropdown
    public function disponibles() {
        validarSesionAjax();

        try {
            $modelo = new NavesModel();
            $naves = $modelo->navesDisponibles();
            $this->responderJSON(["ok" => true, "naves" => $naves]);
        } catch (PDOException $e) {
            $this->responderJSON(["ok" => false, "mensaje" => "Error al cargar las naves disponibles."], 500);
        }
    }

    // Guarda la asignacion de la mision
    public function guardarMision() {
        validarSesionAjax();

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            $this->responderJSON(["ok" => false, "mensaje" => "Método no permitido."], 405);
        }

        // Los datos vienen en JSON desde fetch
        $datos = json_decode(file_get_contents("php://input"), true);
        if (!is_array($datos)) {
            $datos = [];
        }

        $idNave = filter_var($datos["idNave"] ?? null, FILTER_VALIDATE_INT);
        $piloto = trim($datos["piloto"] ?? "");
        $destino = trim($datos["destino"] ?? "");

        // Validaciones del lado del servidor
        $errores = [];

        if ($idNave === false || $idNave <= 0) {
            $errores[] = "Debe seleccionar una nave válida.";
        }
        if (mb_strlen($piloto) < 3 || mb_strlen($piloto) > 50) {
            $errores[] = "El piloto debe tener entre 3 y 50 caracteres.";
        } elseif (!preg_match("/^[\p{L} .]+$/u", $piloto)) {
            $errores[] = "El nombre del piloto solo puede tener letras y espacios.";
        }
        if (mb_strlen($destino) < 3 || mb_strlen($destino) > 50) {
            $errores[] = "El destino debe tener entre 3 y 50 caracteres.";
        } elseif (!preg_match("/^[\p{L}0-9 .\-]+$/u", $destino)) {
            $errores[] = "El destino solo puede tener letras, números, espacios y guiones.";
        }

        if (count($errores) > 0) {
            $this->responderJSON(["ok" => false, "mensaje" => implode(" ", $errores)], 400);
        }

        try {
            $modelo = new NavesModel();
            $actualizado = $modelo->asignarMision($idNave, $piloto, $destino);

            if (!$actualizado) {
                // Puede pasar si otra persona ya le asigno mision a la nave
                $this->responderJSON(["ok" => false, "mensaje" => "La nave ya no está disponible."], 409);
            }

            $this->responderJSON([
                "ok" => true,
                "mensaje" => "Misión asignada correctamente.",
                "redireccion" => "index.php?c=naves&a=consulta&asignada=1"
            ]);
        } catch (PDOException $e) {
            $this->responderJSON(["ok" => false, "mensaje" => "Error al asignar la misión."], 500);
        }
    }

    // Funcion para responder en formato JSON
    private function responderJSON($data, $codigo = 200) {
        http_response_code($codigo);
        header("Content-Type: application/json; charset=utf-8");
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}

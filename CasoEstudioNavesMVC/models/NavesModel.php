<?php
class NavesModel {
    private $db;

    public function __construct() {
        $this->db = Database::conectar();
    }

    // Consulta las naves filtrando por estado y nombre (las disponibles primero)
    public function consultarNaves($estado, $nombre) {
        $stmt = $this->db->prepare("CALL sp_ConsultarNaves(:estado, :nombre)");
        $stmt->execute([
            ":estado" => $estado,
            ":nombre" => $nombre
        ]);
        $datos = $stmt->fetchAll();
        $stmt->closeCursor();
        return $datos;
    }

    // Lista solo las naves disponibles
    public function navesDisponibles() {
        $stmt = $this->db->prepare("CALL sp_NavesDisponibles()");
        $stmt->execute();
        $datos = $stmt->fetchAll();
        $stmt->closeCursor();
        return $datos;
    }

    // Asigna la mision. Devuelve true si se actualizo la nave
    public function asignarMision($idNave, $piloto, $destino) {
        $stmt = $this->db->prepare("CALL sp_AsignarMision(:id, :piloto, :destino)");
        $stmt->execute([
            ":id" => $idNave,
            ":piloto" => $piloto,
            ":destino" => $destino
        ]);
        $resultado = $stmt->fetch();
        $stmt->closeCursor();
        return isset($resultado["FilasAfectadas"]) && $resultado["FilasAfectadas"] > 0;
    }
}

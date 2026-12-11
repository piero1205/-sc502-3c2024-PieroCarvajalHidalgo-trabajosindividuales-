
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS CasoEstudioNaves
    CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE CasoEstudioNaves;

DROP PROCEDURE IF EXISTS sp_listar_naves;
DROP PROCEDURE IF EXISTS sp_insertar_nave;
DROP PROCEDURE IF EXISTS sp_actualizar_estado_nave;
DROP PROCEDURE IF EXISTS sp_eliminar_nave;

DROP TABLE IF EXISTS NavesSistema;

CREATE TABLE NavesSistema (
    IdNave          BIGINT       NOT NULL AUTO_INCREMENT,
    NombreNave      VARCHAR(50)  NOT NULL,
    Modelo          VARCHAR(50)  NOT NULL,
    Capacidad       INT          NOT NULL,
    Estado          VARCHAR(20)  NOT NULL,
    PilotoAsignado  VARCHAR(50)  NULL,
    Destino         VARCHAR(50)  NULL,
    FechaSalida     DATETIME     NULL,
    PRIMARY KEY (IdNave)
);

INSERT INTO NavesSistema
(NombreNave,Modelo,Capacidad,Estado,PilotoAsignado,Destino,FechaSalida)
VALUES ('Nebula X1','Exploradora',8,'Disponible',NULL,NULL,NULL);

INSERT INTO NavesSistema
(NombreNave,Modelo,Capacidad,Estado,PilotoAsignado,Destino,FechaSalida)
VALUES ('Titan Z4','Carga',20,'Mantenimiento',NULL,NULL,NULL);

INSERT INTO NavesSistema
(NombreNave,Modelo,Capacidad,Estado,PilotoAsignado,Destino,FechaSalida)
VALUES ('Orion V2','Combate',5,'Disponible',NULL,NULL,NULL);

-- Tabla de usuarios para el login
DROP TABLE IF EXISTS Usuarios;

CREATE TABLE Usuarios (
    IdUsuario    INT          NOT NULL AUTO_INCREMENT,
    Usuario      VARCHAR(50)  NOT NULL UNIQUE,
    Contrasenna  VARCHAR(255) NOT NULL,
    Nombre       VARCHAR(100) NOT NULL,
    PRIMARY KEY (IdUsuario)
);

-- Usuario de prueba: admin / Admin123 (la contrasena se guarda encriptada con password_hash)
INSERT INTO Usuarios (Usuario, Contrasenna, Nombre)
VALUES ('admin', '$2y$10$9OOcPuUmXAZUYDn2imuJbOXfCyjRgtf5JcdjmbiZp0ZKe98OBDZ2O', 'Comandante Admin');


DROP PROCEDURE IF EXISTS sp_ValidarUsuario;
DROP PROCEDURE IF EXISTS sp_ConsultarNaves;
DROP PROCEDURE IF EXISTS sp_NavesDisponibles;
DROP PROCEDURE IF EXISTS sp_AsignarMision;

DELIMITER $$

CREATE PROCEDURE sp_ValidarUsuario(IN pUsuario VARCHAR(50))
BEGIN
    SELECT IdUsuario, Usuario, Contrasenna, Nombre
    FROM Usuarios
    WHERE Usuario = pUsuario;
END$$

CREATE PROCEDURE sp_ConsultarNaves(IN pEstado VARCHAR(20), IN pNombre VARCHAR(50))
BEGIN
    SELECT IdNave, NombreNave, Modelo, Capacidad, Estado,
           PilotoAsignado, Destino, FechaSalida
    FROM NavesSistema
    WHERE (pEstado = '' OR Estado = pEstado)
      AND (pNombre = '' OR NombreNave LIKE CONCAT('%', pNombre, '%'))
    ORDER BY CASE WHEN Estado = 'Disponible' THEN 0 ELSE 1 END,
             NombreNave;
END$$

CREATE PROCEDURE sp_NavesDisponibles()
BEGIN
    SELECT IdNave, NombreNave, Modelo, Capacidad
    FROM NavesSistema
    WHERE Estado = 'Disponible'
    ORDER BY NombreNave;
END$$

CREATE PROCEDURE sp_AsignarMision(IN pIdNave BIGINT, IN pPiloto VARCHAR(50), IN pDestino VARCHAR(50))
BEGIN
    UPDATE NavesSistema
    SET Estado = 'En misión',
        PilotoAsignado = pPiloto,
        Destino = pDestino,
        FechaSalida = NOW()
    WHERE IdNave = pIdNave
      AND Estado = 'Disponible';

    SELECT ROW_COUNT() AS FilasAfectadas;
END$$

DELIMITER ;

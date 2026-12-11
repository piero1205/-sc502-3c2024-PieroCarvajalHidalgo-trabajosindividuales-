<?php
// Conexion a la base de datos con PDO
class Database {
    private static $host = "127.0.0.1";
    private static $port = "3306";
    private static $db = "CasoEstudioNaves";
    private static $user = "root";
    private static $pass = "";
    private static $charset = "utf8mb4";

    public static function conectar() {
        $dsn = "mysql:host=" . self::$host . ";port=" . self::$port . ";dbname=" . self::$db . ";charset=" . self::$charset;
        $opciones = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        return new PDO($dsn, self::$user, self::$pass, $opciones);
    }
}

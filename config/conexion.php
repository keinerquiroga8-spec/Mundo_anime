<?php 
class Conexion
{
    private static string $host = 'localhost';
    private static string $dbname = 'mundo_anime';
    private static string $usuario = 'root';
    private static string $password = '';
    // Aquí hago la conexión principal con la base de datos.
    public static function conectar(): ?PDO
    {
        try {
            $dsn = 'mysql:host=' . self::$host . ';dbname=' . self::$dbname . ';charset=utf8mb4';
            $opciones = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            return new PDO($dsn, self::$usuario, self::$password, $opciones);
        } catch (PDOException $e) {
            return null;
        }
    }
}

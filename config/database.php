<?php
/**
 * Clase Database
 * Se encarga únicamente de crear la conexión PDO a MySQL.
 */
class Database
{
    // Credenciales LOCALES (XAMPP). En InfinityFree se cambian por las remotas.
    private string $host   = 'sql208.infinityfree.com';
private string $dbname = 'if0_43630473_dblibreria';   // el nombre COMPLETO de tu base
private string $user   = 'if0_43630473';
private string $pass   = 'Pochi1977';
    private string $charset = 'utf8mb4';

    private ?PDO $conexion = null;

    public function getConnection(): PDO
    {
        if ($this->conexion === null) {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset={$this->charset}";
            $opciones = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                $this->conexion = new PDO($dsn, $this->user, $this->pass, $opciones);
            } catch (PDOException $e) {
                die('Error de conexión a la base de datos: ' . htmlspecialchars($e->getMessage()));
            }
        }

        return $this->conexion;
    }
}

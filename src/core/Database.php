<?php

namespace App\Core;

use PDO;
use PDOException;

class Database
{
    // Guarda la única instancia de la clase
    private static ?Database $instance = null;
    //guarda la conexion pdo con la que haremos consultas
    private PDO $connection;

    // El constructor es privado para que nadie pueda hacer "new Database()"
    private function __construct()
    {
        //lee las variables del .env y sino pone esas por defecto
        $host    = $_ENV['DB_HOST'] ?? '127.0.0.1';
        $port    = $_ENV['DB_PORT'] ?? '3306';
        $db      = $_ENV['DB_NAME'] ?? 'clinicadb';
        $user    = $_ENV['DB_USER'] ?? 'root';
        $pass    = $_ENV['DB_PASS'] ?? '';
        $charset = 'utf8mb4';
        //cadena que necesita pdo para saber a que base de datos conectarse
        $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";


        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            //para que las consultas devuelvan array asociativos
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            //usa prepared reales del servidor
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {
            $this->connection = new PDO($dsn, $user, $pass, $options);
        } catch (PDOException $e) {
            throw new PDOException("Error de conexion: " . $e->getMessage());
        }
    }

    // El unico punto de acceso a la instancia
    //aqui es donde se crea la base por primera vez
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    // Devuelve la conexion PDO
    public function getConnection(): PDO
    {
        return $this->connection;
    }

    // Evita que el Singleton pueda ser clonado
    private function __clone() {}
}
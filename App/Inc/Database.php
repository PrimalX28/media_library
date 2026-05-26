<?php
namespace App\Inc;
use PDO;
use PDOException;
if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__));
}

if (!defined('BASE_URL')) {
    define('BASE_URL', '/MVC-MediaLibrary');
}

class Database
{
    private static ?PDO $connection = null;

    public static function getConnection(): PDO
    {
        if (self::$connection === null) {

            $host = '127.0.0.1';
            $port = '3307';
            $dbname = 'database01';
            $user = 'root';
            $pass = '';

            try {
                $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8";

                self::$connection = new PDO(
                    $dsn,
                    $user,
                    $pass,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false
                    ]
                );

            } catch (PDOException $e) {
                die('Database Connection Failed: ' . $e->getMessage());
            }
        }

        return self::$connection;
    }
}
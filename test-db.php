<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/App/Inc/Database.php';

use Dotenv\Dotenv;
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();

try {
    $db = Database::getConnection();
    echo "OK: Connected to DB\n";
} catch (PDOException $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

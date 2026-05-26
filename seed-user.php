<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/App/Inc/Database.php';

use Dotenv\Dotenv;
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();

$email = 'obito123@gmail.com';
$password = 'obito123';
$name = 'obito';

try {
    $db = Database::getConnection();

    $stmt = $db->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $exists = $stmt->fetchColumn();

    if ($exists) {
        echo "User already exists (id={$exists}).\n";
        exit;
    }

    $hashed = password_hash($password, PASSWORD_BCRYPT);

    $stmt = $db->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
    $stmt->execute([$name, $email, $hashed]);

    echo "Created user {$email}\n";
} catch (PDOException $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

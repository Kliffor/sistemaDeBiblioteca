<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'library_hub_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Start session for authentication
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8';
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    die('Erro ao conectar ao banco de dados: ' . $e->getMessage());
}

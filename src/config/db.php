<?php
// Ocultar errores internos de PHP al usuario final y asegurar cookie de sesión
ini_set('display_errors', '0');
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'path' => '/',
    ]);
    session_start();
}

// Conexión PDO a PostgreSQL usando las variables de entorno del contenedor
$dbHost = getenv('DB_HOST') ?: 'db';
$dbPort = getenv('DB_PORT') ?: '5432';
$dbName = getenv('DB_NAME') ?: 'protesis_ortesis_db';
$dbUser = getenv('DB_USER') ?: 'protesis_user';
$dbPass = getenv('DB_PASSWORD') ?: '';

$dsn = "pgsql:host=$dbHost;port=$dbPort;dbname=$dbName";

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    exit('Error de conexión con la base de datos.');
}

<?php
declare(strict_types=1);

$servidor   = 'localhost';
$baseDatos  = 'IAW';
$usuario    = 'php';
$contrasena = 'Php2026!';

try {
    $conexion = new PDO(
        "mysql:host=$servidor;dbname=$baseDatos;charset=utf8mb4",
        $usuario,
        $contrasena,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Error de conectividad con la base de datos.');
}
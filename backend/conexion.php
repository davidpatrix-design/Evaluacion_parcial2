<?php
$host = 'localhost';
$db = 'gestion_escolar';
$usuario = 'root';
$contrasena = '';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $usuario, $contrasena);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => 'No se pudo conectar con la base de datos. Verifique la configuración.']);
    exit;
}
header('Content-Type: application/json; charset=utf-8');

<?php
require_once __DIR__ . '/../../app/config/conexion.php';

header('Content-Type: application/json');

$marca = $_GET['marca'] ?? '';

if (empty($marca)) {
    echo json_encode([]);
    exit();
}

try {
    $stmt = $conexion->prepare("
        SELECT DISTINCT modelo 
        FROM vehiculo 
        WHERE marca = ? AND estado = 'disponible'
        ORDER BY modelo ASC
    ");
    $stmt->execute([$marca]);
    $modelos = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo json_encode($modelos);
} catch (PDOException $e) {
    echo json_encode([]);
}
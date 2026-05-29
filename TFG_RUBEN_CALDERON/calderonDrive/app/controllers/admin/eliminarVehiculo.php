<?php
session_start();
require_once __DIR__ . '/../../config/conexion.php';

header('Content-Type: application/json');

if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'admin') {
    echo json_encode(['ok' => false, 'error' => 'Acceso denegado']);
    exit();
}

$id_vehiculo = isset($_POST['id_vehiculo']) ? (int)$_POST['id_vehiculo'] : 0;
if (!$id_vehiculo) {
    echo json_encode(['ok' => false, 'error' => 'ID inválido']);
    exit();
}

try {
    // Comprobar que no tiene compras completadas asociadas
    $stmtCheck = $conexion->prepare("
        SELECT COUNT(*) FROM compra_vehiculo
        WHERE id_vehiculo = :id AND estado = 'completada'
    ");
    $stmtCheck->execute([':id' => $id_vehiculo]);
    if ($stmtCheck->fetchColumn() > 0) {
        echo json_encode(['ok' => false, 'error' => 'No se puede eliminar un vehículo con compras completadas']);
        exit();
    }

    $stmt = $conexion->prepare("DELETE FROM vehiculo WHERE id_vehiculo = :id");
    $stmt->execute([':id' => $id_vehiculo]);

    echo json_encode(['ok' => true, 'mensaje' => 'Vehículo eliminado correctamente.']);

} catch (PDOException $e) {
    echo json_encode(['ok' => false, 'error' => 'Error en la base de datos: ' . $e->getMessage()]);
}
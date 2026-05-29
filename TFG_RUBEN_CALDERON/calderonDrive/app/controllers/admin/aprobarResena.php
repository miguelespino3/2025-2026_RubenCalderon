<?php
session_start();
require_once __DIR__ . '/../../config/conexion.php';

header('Content-Type: application/json');

if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'admin') {
    echo json_encode(['ok' => false, 'error' => 'Acceso denegado']);
    exit();
}

$id_resena = isset($_POST['id_resena']) ? (int)$_POST['id_resena'] : 0;
if (!$id_resena) {
    echo json_encode(['ok' => false, 'error' => 'ID inválido']);
    exit();
}

try {
    $stmt = $conexion->prepare("UPDATE resena SET activa = 1 WHERE id_resena = :id");
    $stmt->execute([':id' => $id_resena]);

    echo json_encode(['ok' => true, 'mensaje' => 'Reseña aprobada correctamente.']);

} catch (PDOException $e) {
    echo json_encode(['ok' => false, 'error' => 'Error en la base de datos']);
}
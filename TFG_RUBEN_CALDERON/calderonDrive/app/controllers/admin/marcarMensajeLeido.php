<?php
session_start();
require_once __DIR__ . '/../../config/conexion.php';

header('Content-Type: application/json');

if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'admin') {
    echo json_encode(['ok' => false, 'error' => 'Acceso denegado']);
    exit();
}

$id_contacto = isset($_POST['id_contacto']) ? (int)$_POST['id_contacto'] : 0;
if (!$id_contacto) {
    echo json_encode(['ok' => false, 'error' => 'ID inválido']);
    exit();
}

try {
    $stmt = $conexion->prepare("UPDATE contacto SET leido = 1 WHERE id_contacto = :id");
    $stmt->execute([':id' => $id_contacto]);

    echo json_encode(['ok' => true]);

} catch (PDOException $e) {
    echo json_encode(['ok' => false, 'error' => 'Error en la base de datos']);
}
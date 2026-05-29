<?php
session_start();
require_once __DIR__ . '/../../config/conexion.php';

header('Content-Type: application/json');

if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'admin') {
    echo json_encode(['ok' => false, 'error' => 'Acceso denegado']);
    exit();
}

$id = (int)($_POST['id_usuario'] ?? 0);

if (!$id) {
    echo json_encode(['ok' => false, 'error' => 'ID no válido']);
    exit();
}

// Proteger: no puede eliminarse a sí mismo
if ($id === (int)$_SESSION['id_usuario']) {
    echo json_encode(['ok' => false, 'error' => 'No puedes eliminarte a ti mismo']);
    exit();
}

// Proteger: no eliminar si es el único admin
try {
    $totalAdmins = $conexion->query("SELECT COUNT(*) FROM usuario WHERE rol = 'admin'")->fetchColumn();
    $esAdmin = $conexion->prepare("SELECT rol FROM usuario WHERE id_usuario = ?");
    $esAdmin->execute([$id]);
    $rolUsuario = $esAdmin->fetchColumn();

    if ($rolUsuario === 'admin' && $totalAdmins <= 1) {
        echo json_encode(['ok' => false, 'error' => 'No puedes eliminar el único administrador']);
        exit();
    }

    $stmt = $conexion->prepare("DELETE FROM usuario WHERE id_usuario = ?");
    $stmt->execute([$id]);

    echo json_encode(['ok' => true, 'mensaje' => 'Usuario eliminado correctamente']);

} catch (PDOException $e) {
    echo json_encode(['ok' => false, 'error' => 'Error en la base de datos: ' . $e->getMessage()]);
}
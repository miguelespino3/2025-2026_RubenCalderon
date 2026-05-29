<?php
session_start();
require_once __DIR__ . '/../config/conexion.php';

header('Content-Type: application/json');

if (!isset($_SESSION['id_usuario'])) {
    echo json_encode(['ok' => false, 'horas' => []]);
    exit();
}

$fecha = trim($_GET['fecha'] ?? '');

if (empty($fecha)) {
    echo json_encode(['ok' => true, 'horas' => []]);
    exit();
}

try {
    $sql  = "SELECT hora FROM cita WHERE fecha = :fecha AND estado_cita != 'cancelada'";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':fecha', $fecha);
    $stmt->execute();
    $horasRaw = $stmt->fetchAll(PDO::FETCH_COLUMN);

    // Normalizar HH:MM:SS → HH:MM por si MySQL devuelve segundos
    $horas = array_map(fn($h) => substr($h, 0, 5), $horasRaw);

    echo json_encode(['ok' => true, 'horas' => $horas]);

} catch (PDOException $e) {
    error_log("Error horasOcupadas: " . $e->getMessage());
    echo json_encode(['ok' => false, 'horas' => []]);
}
exit();
?>
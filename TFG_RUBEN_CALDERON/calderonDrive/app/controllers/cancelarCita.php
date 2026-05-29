<?php
session_start();
require_once __DIR__ . '/../config/conexion.php';

header('Content-Type: application/json');

// Solo usuarios logueados
if (!isset($_SESSION['id_usuario'])) {
    echo json_encode(['ok' => false, 'mensaje' => 'No autorizado']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['ok' => false, 'mensaje' => 'Método no permitido']);
    exit();
}

$idCita    = intval($_POST['id_cita'] ?? 0);
$idCliente = $_SESSION['id_cliente'] ?? null;

if (!$idCita || !$idCliente) {
    echo json_encode(['ok' => false, 'mensaje' => 'Datos incorrectos']);
    exit();
}

try {
    // Verificamos que la cita pertenece al cliente — seguridad importante
    // Un usuario no puede cancelar la cita de otro usuario
    $sqlCheck = "SELECT id_cita, estado_cita FROM cita 
                 WHERE id_cita = :id_cita AND id_cliente = :id_cliente LIMIT 1";
    $stmtCheck = $conexion->prepare($sqlCheck);
    $stmtCheck->bindParam(':id_cita',   $idCita);
    $stmtCheck->bindParam(':id_cliente', $idCliente);
    $stmtCheck->execute();

    $cita = $stmtCheck->fetch(PDO::FETCH_ASSOC);

    if (!$cita) {
        echo json_encode(['ok' => false, 'mensaje' => 'Cita no encontrada']);
        exit();
    }

    if ($cita['estado_cita'] === 'cancelada') {
        echo json_encode(['ok' => false, 'mensaje' => 'Esta cita ya está cancelada']);
        exit();
    }

    // Cancelar la cita
    $sqlUpdate = "UPDATE cita SET estado_cita = 'cancelada' WHERE id_cita = :id_cita";
    $stmtUpdate = $conexion->prepare($sqlUpdate);
    $stmtUpdate->bindParam(':id_cita', $idCita);
    $stmtUpdate->execute();

    echo json_encode(['ok' => true, 'mensaje' => 'Cita cancelada correctamente']);

} catch (PDOException $e) {
    error_log("Error cancelarCita: " . $e->getMessage());
    echo json_encode(['ok' => false, 'mensaje' => 'Error del servidor, inténtalo más tarde.']);
}
exit();
?>
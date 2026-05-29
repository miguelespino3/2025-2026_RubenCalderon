<?php
session_start();
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

header('Content-Type: application/json');

if (!isset($_SESSION['id_usuario'])) {
    echo json_encode(['ok' => false, 'mensaje' => 'No autorizado']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['ok' => false, 'mensaje' => 'Método no permitido']);
    exit();
}

$idCliente = $_SESSION['id_cliente'] ?? null;
if (!$idCliente) {
    echo json_encode(['ok' => false, 'mensaje' => 'No tienes perfil de cliente']);
    exit();
}

$tipoCita = trim($_POST['tipo_cita'] ?? '');
$fecha    = trim($_POST['fecha']     ?? '');
$hora     = trim($_POST['hora']      ?? '');
$notas    = trim($_POST['notas']     ?? '');

if (empty($tipoCita) || empty($fecha) || empty($hora)) {
    echo json_encode(['ok' => false, 'mensaje' => 'Por favor rellena todos los campos obligatorios.']);
    exit();
}

if ($fecha < date('Y-m-d')) {
    echo json_encode(['ok' => false, 'mensaje' => 'La fecha no puede ser anterior a hoy.']);
    exit();
}

if ($hora < '09:00' || $hora > '19:00') {
    echo json_encode(['ok' => false, 'mensaje' => 'El horario disponible es de 09:00 a 19:00.']);
    exit();
}

$minutos = (int)substr($hora, 3, 2);
if ($minutos !== 0 && $minutos !== 30) {
    echo json_encode(['ok' => false, 'mensaje' => 'Las citas solo pueden ser en punto (:00) o y media (:30).']);
    exit();
}

$tiposValidos = ['Prueba de conducción', 'Consulta de compra', 'Mantenimiento y revisión'];
if (!in_array($tipoCita, $tiposValidos, true)) {
    $tipoCitaLower    = mb_strtolower($tipoCita, 'UTF-8');
    $tiposValidosLower = array_map(fn($t) => mb_strtolower($t, 'UTF-8'), $tiposValidos);
    if (!in_array($tipoCitaLower, $tiposValidosLower)) {
        echo json_encode(['ok' => false, 'mensaje' => 'Tipo de servicio no válido.']);
        exit();
    }
}

try {
    // Comprobar disponibilidad
    $stmtCheck = $conexion->prepare("SELECT id_cita FROM cita WHERE fecha = :fecha AND hora = :hora AND estado_cita != 'cancelada' LIMIT 1");
    $stmtCheck->execute([':fecha' => $fecha, ':hora' => $hora]);
    if ($stmtCheck->rowCount() > 0) {
        echo json_encode(['ok' => false, 'mensaje' => 'Ya hay una cita reservada en esa fecha y hora.']);
        exit();
    }

    // Insertar cita
    $stmt = $conexion->prepare("INSERT INTO cita (fecha, hora, tipo_cita, estado_cita, id_cliente, notas) VALUES (:fecha, :hora, :tipo_cita, 'pendiente', :id_cliente, :notas)");
    $stmt->execute([':fecha' => $fecha, ':hora' => $hora, ':tipo_cita' => $tipoCita, ':id_cliente' => $idCliente, ':notas' => ($notas !== '' ? $notas : null)]);

    // Formatear fecha para el email
    $fechaFormateada = date('d/m/Y', strtotime($fecha));
    $horaFormateada  = substr($hora, 0, 5);
    $nombre          = $_SESSION['nombre'] ?? 'Cliente';
    $emailCliente    = $_SESSION['email']  ?? '';

    // Email al cliente
    if (!empty($emailCliente)) {
        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host       = 'sandbox.smtp.mailtrap.io';
            $mail->SMTPAuth   = true;
            $mail->Username   = '4e6e2d61c83dac';
            $mail->Password   = '131ca91d39125b';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 2525;
            $mail->CharSet    = 'UTF-8';

            $mail->setFrom('noreply@calderondrive.es', 'Calderón Drive');
            $mail->addAddress($emailCliente, $nombre);

            $mail->isHTML(true);
            $mail->Subject = 'Cita confirmada — Calderón Drive';
            $mail->Body    = "
            <!DOCTYPE html><html lang='es'><head><meta charset='UTF-8'></head>
            <body style='margin:0;padding:0;background:#0a0a0a;font-family:Arial,sans-serif;'>
            <table width='100%' cellpadding='0' cellspacing='0' style='background:#0a0a0a;padding:40px 20px;'>
            <tr><td align='center'>
            <table width='600' cellpadding='0' cellspacing='0' style='background:#111113;border:1px solid rgba(212,160,23,0.2);border-radius:16px;overflow:hidden;max-width:600px;width:100%;'>
            <tr><td style='background:linear-gradient(135deg,#0a0a0a,#1a1506);padding:40px 40px 30px;text-align:center;border-bottom:1px solid rgba(212,160,23,0.15);'>
                <p style='color:#d4a017;font-size:11px;text-transform:uppercase;letter-spacing:4px;margin:0 0 8px;font-weight:700;'>Calderón Drive</p>
                <h1 style='color:#f0e6c8;font-size:26px;font-weight:400;margin:0;font-style:italic;'>Cita solicitada</h1>
            </td></tr>
            <tr><td style='padding:36px 40px;'>
                <p style='color:#aaa;font-size:14px;line-height:1.8;margin:0 0 24px;'>
                    Estimado/a <strong style='color:#f0e6c8;'>{$nombre}</strong>, hemos recibido correctamente tu solicitud de cita.
                </p>
                <div style='background:rgba(212,160,23,0.08);border:1px solid rgba(212,160,23,0.3);border-radius:12px;padding:24px;margin:24px 0;'>
                    <p style='color:#d4a017;font-size:11px;text-transform:uppercase;letter-spacing:3px;font-weight:700;margin:0 0 16px;'>Detalles de tu cita</p>
                    <table width='100%' cellpadding='0' cellspacing='0'>
                        <tr><td style='color:#999;font-size:13px;padding:6px 0;'>Servicio</td><td style='color:#f0e6c8;font-size:14px;text-align:right;font-weight:700;'>{$tipoCita}</td></tr>
                        <tr><td style='color:#999;font-size:13px;padding:6px 0;'>Fecha</td><td style='color:#f0e6c8;font-size:14px;text-align:right;font-weight:700;'>{$fechaFormateada}</td></tr>
                        <tr><td style='color:#999;font-size:13px;padding:6px 0;'>Hora</td><td style='color:#f0e6c8;font-size:14px;text-align:right;font-weight:700;'>{$horaFormateada}</td></tr>
                    </table>
                </div>
                <p style='color:#aaa;font-size:13px;line-height:1.8;'>
                    Nuestro equipo revisará tu solicitud y recibirás una confirmación final. Si necesitas cancelar o modificar la cita, contáctanos en 
                    <strong style='color:#d4a017;'>calderondrive@info.es</strong> o llámanos al <strong style='color:#f0e6c8;'>+34 654 611 122</strong>.
                </p>
            </td></tr>
            <tr><td style='background:rgba(0,0,0,0.3);padding:24px 40px;border-top:1px solid rgba(212,160,23,0.1);text-align:center;'>
                <p style='color:#444;font-size:11px;line-height:1.8;margin:0;'>
                    Calderón Drive · Calle de la Excelencia, 8 · Fregenal de la Sierra<br>
                    +34 654 611 122 · calderondrive@info.es
                </p>
            </td></tr>
            </table></td></tr></table>
            </body></html>";
            $mail->send();
        } catch (Exception $e) {
            error_log("Error email cita cliente: " . $e->getMessage());
        }
    }

    // Email al admin
    try {
        $mailAdmin = new PHPMailer(true);
        $mailAdmin->isSMTP();
        $mailAdmin->Host       = 'sandbox.smtp.mailtrap.io';
        $mailAdmin->SMTPAuth   = true;
        $mailAdmin->Username   = '4e6e2d61c83dac';
        $mailAdmin->Password   = '131ca91d39125b';
        $mailAdmin->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mailAdmin->Port       = 2525;
        $mailAdmin->CharSet    = 'UTF-8';

        $mailAdmin->setFrom('noreply@calderondrive.es', 'Calderón Drive');
        $mailAdmin->addAddress('calderondrive@info.es', 'Calderón Drive Admin');

        $mailAdmin->isHTML(true);
        $mailAdmin->Subject = "Nueva cita solicitada — {$nombre}";
        $mailAdmin->Body    = "
        <div style='font-family:Arial,sans-serif;max-width:600px;margin:0 auto;background:#1f2226;padding:30px;'>
            <h2 style='color:#d4a017;margin:0 0 20px;'>Nueva solicitud de cita</h2>
            <table style='width:100%;border-collapse:collapse;'>
                <tr><td style='color:#888;padding:8px 0;'>Cliente</td><td style='color:#fff;font-weight:700;'>{$nombre}</td></tr>
                <tr><td style='color:#888;padding:8px 0;'>Email</td><td style='color:#fff;'>{$emailCliente}</td></tr>
                <tr><td style='color:#888;padding:8px 0;'>Servicio</td><td style='color:#fff;'>{$tipoCita}</td></tr>
                <tr><td style='color:#888;padding:8px 0;'>Fecha</td><td style='color:#d4a017;font-weight:700;'>{$fechaFormateada}</td></tr>
                <tr><td style='color:#888;padding:8px 0;'>Hora</td><td style='color:#d4a017;font-weight:700;'>{$horaFormateada}</td></tr>
            </table>
        </div>";
        $mailAdmin->send();
    } catch (Exception $e) {
        error_log("Error email cita admin: " . $e->getMessage());
    }

    echo json_encode(['ok' => true, 'mensaje' => 'Cita solicitada correctamente.']);

} catch (PDOException $e) {
    error_log("Error guardarCita: " . $e->getMessage());
    echo json_encode(['ok' => false, 'mensaje' => 'Error del servidor, inténtalo más tarde.']);
}
exit();
<?php
session_start();
require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

header('Content-Type: application/json');

if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'admin') {
    echo json_encode(['ok' => false, 'error' => 'Acceso denegado']);
    exit();
}

$id_cita = isset($_POST['id_cita']) ? (int)$_POST['id_cita'] : 0;
if (!$id_cita) {
    echo json_encode(['ok' => false, 'error' => 'ID inválido']);
    exit();
}

try {
    $stmt = $conexion->prepare("
        SELECT ci.*, u.nombre, u.email
        FROM cita ci
        JOIN cliente c ON ci.id_cliente = c.id_cliente
        JOIN usuario u ON c.id_usuario = u.id_usuario
        WHERE ci.id_cita = :id
    ");
    $stmt->execute([':id' => $id_cita]);
    $cita = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$cita) {
        echo json_encode(['ok' => false, 'error' => 'Cita no encontrada']);
        exit();
    }
    if (in_array($cita['estado_cita'], ['cancelada', 'completada'])) {
        echo json_encode(['ok' => false, 'error' => 'Esta cita no se puede cancelar porque ya fue procesada']);
        exit();
    }

    $conexion->prepare("UPDATE cita SET estado_cita = 'cancelada' WHERE id_cita = :id")
             ->execute([':id' => $id_cita]);

    $nombre          = $cita['nombre'];
    $emailCliente    = $cita['email'];
    $fechaFormateada = date('d/m/Y', strtotime($cita['fecha']));
    $horaFormateada  = substr($cita['hora'], 0, 5);
    $tipoCita        = $cita['tipo_cita'];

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
        $mail->Subject = "Cita cancelada — {$fechaFormateada} | Calderón Drive";
        $mail->Body = "
        <!DOCTYPE html><html lang='es'><head><meta charset='UTF-8'></head>
        <body style='margin:0;padding:0;background:#0a0a0a;font-family:Arial,sans-serif;'>
        <table width='100%' cellpadding='0' cellspacing='0' style='background:#0a0a0a;padding:40px 20px;'>
        <tr><td align='center'>
        <table width='600' cellpadding='0' cellspacing='0' style='background:#111113;border:1px solid rgba(212,160,23,0.2);border-radius:16px;overflow:hidden;max-width:600px;width:100%;'>
        <tr><td style='background:linear-gradient(135deg,#0a0a0a,#1a1506);padding:40px;text-align:center;border-bottom:1px solid rgba(212,160,23,0.15);'>
            <p style='color:#d4a017;font-size:11px;text-transform:uppercase;letter-spacing:4px;margin:0 0 8px;font-weight:700;'>Calderón Drive</p>
            <h1 style='color:#f0e6c8;font-size:26px;font-weight:400;margin:0;font-style:italic;'>Cita cancelada</h1>
        </td></tr>
        <tr><td style='padding:36px 40px;'>
            <p style='color:#aaa;font-size:14px;line-height:1.8;margin:0 0 24px;'>
                Estimado/a <strong style='color:#f0e6c8;'>{$nombre}</strong>, lamentamos informarte de que tu cita ha sido cancelada.
            </p>
            <div style='background:rgba(248,113,113,0.06);border:1px solid rgba(248,113,113,0.25);border-radius:12px;padding:24px;margin:0 0 20px;'>
                <p style='color:#f87171;font-size:11px;text-transform:uppercase;letter-spacing:3px;font-weight:700;margin:0 0 16px;'>Cita cancelada</p>
                <table width='100%' cellpadding='0' cellspacing='0'>
                    <tr><td style='color:#999;font-size:13px;padding:6px 0;'>Servicio</td><td style='color:#f0e6c8;font-size:13px;text-align:right;'>{$tipoCita}</td></tr>
                    <tr><td style='color:#999;font-size:13px;padding:6px 0;'>Fecha</td><td style='color:#f0e6c8;font-size:13px;text-align:right;'>{$fechaFormateada}</td></tr>
                    <tr><td style='color:#999;font-size:13px;padding:6px 0;'>Hora</td><td style='color:#f0e6c8;font-size:13px;text-align:right;'>{$horaFormateada}</td></tr>
                </table>
            </div>
            <p style='color:#aaa;font-size:13px;line-height:1.8;'>
                Puedes solicitar una nueva cita desde nuestra web o contactarnos directamente en
                <strong style='color:#d4a017;'>calderondrive@info.es</strong> o al
                <strong style='color:#f0e6c8;'>+34 654 611 122</strong>. Disculpa las molestias.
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
        error_log("Error email cancelarCita: " . $e->getMessage());
    }

    echo json_encode(['ok' => true, 'mensaje' => 'Cita cancelada y email enviado al cliente.']);

} catch (PDOException $e) {
    echo json_encode(['ok' => false, 'error' => 'Error en la base de datos: ' . $e->getMessage()]);
}
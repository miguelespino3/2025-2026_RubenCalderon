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

$id_compra = isset($_POST['id_compra']) ? (int)$_POST['id_compra'] : 0;
if (!$id_compra) {
    echo json_encode(['ok' => false, 'error' => 'ID inválido']);
    exit();
}

try {
    $stmt = $conexion->prepare("
        SELECT cv.*, v.marca, v.modelo, v.año, v.precio, v.id_vehiculo,
               v.combustible, v.km, v.transmision,
               u.nombre AS cliente_nombre, u.apellido1 AS cliente_apellido,
               u.email AS cliente_email
        FROM compra_vehiculo cv
        JOIN vehiculo v ON cv.id_vehiculo = v.id_vehiculo
        JOIN cliente c ON cv.id_cliente = c.id_cliente
        JOIN usuario u ON c.id_usuario = u.id_usuario
        WHERE cv.id_compra = :id
    ");
    $stmt->execute([':id' => $id_compra]);
    $compra = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$compra) {
        echo json_encode(['ok' => false, 'error' => 'Compra no encontrada']);
        exit();
    }
    if ($compra['estado'] !== 'pendiente') {
        echo json_encode(['ok' => false, 'error' => 'Esta compra ya fue procesada']);
        exit();
    }

    $conexion->beginTransaction();
    $conexion->prepare("UPDATE compra_vehiculo SET estado = 'completada' WHERE id_compra = :id")
             ->execute([':id' => $id_compra]);
    $conexion->prepare("UPDATE vehiculo SET estado = 'vendido' WHERE id_vehiculo = :id")
             ->execute([':id' => $compra['id_vehiculo']]);
    $conexion->commit();

    // Datos email
    $nombre   = trim($compra['cliente_nombre'] . ' ' . ($compra['cliente_apellido'] ?? ''));
    $email    = $compra['cliente_email'];
    $vehiculo = $compra['marca'] . ' ' . $compra['modelo'];
    $precio   = number_format($compra['precio'], 0, ',', '.');
    $metodo   = ucfirst($compra['metodo_pago']);
    $numFact  = 'FACT-' . date('Y') . '-' . str_pad($id_compra, 5, '0', STR_PAD_LEFT);
    $fecha    = date('d/m/Y');

    // Detalle financiación si aplica
    $detalleFinanciacion = '';
    if ($compra['metodo_pago'] === 'financiacion' && !empty($compra['plazo_meses'])) {
        $entrada    = number_format($compra['entrada'] ?? 0, 0, ',', '.');
        $financiado = $compra['precio'] - ($compra['entrada'] ?? 0);
        $tae        = 0.069;
        $tm         = $tae / 12;
        $pl         = $compra['plazo_meses'];
        $cuota      = $financiado * ($tm * pow(1 + $tm, $pl)) / (pow(1 + $tm, $pl) - 1);
        $cuotaFmt   = number_format($cuota, 0, ',', '.');
        $detalleFinanciacion = "
        <tr><td style='color:#999;font-size:13px;padding:4px 0;'>Entrada</td><td style='color:#f0e6c8;text-align:right;'>{$entrada} €</td></tr>
        <tr><td style='color:#999;font-size:13px;padding:4px 0;'>Plazo</td><td style='color:#f0e6c8;text-align:right;'>{$pl} meses</td></tr>
        <tr><td style='color:#999;font-size:13px;padding:4px 0;'>Cuota mensual</td><td style='color:#d4a017;text-align:right;font-weight:700;'>{$cuotaFmt} €/mes</td></tr>";
    }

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
        $mail->addAddress($email, $nombre);
        $mail->isHTML(true);
        $mail->Subject = "Compra confirmada — {$vehiculo} | Calderón Drive";
        $mail->Body = "
        <!DOCTYPE html><html lang='es'><head><meta charset='UTF-8'></head>
        <body style='margin:0;padding:0;background:#0a0a0a;font-family:Arial,sans-serif;'>
        <table width='100%' cellpadding='0' cellspacing='0' style='background:#0a0a0a;padding:40px 20px;'>
        <tr><td align='center'>
        <table width='600' cellpadding='0' cellspacing='0' style='background:#111113;border:1px solid rgba(212,160,23,0.2);border-radius:16px;overflow:hidden;max-width:600px;width:100%;'>
        <tr><td style='background:linear-gradient(135deg,#0a0a0a,#1a1506);padding:40px;text-align:center;border-bottom:1px solid rgba(212,160,23,0.15);'>
            <p style='color:#d4a017;font-size:11px;text-transform:uppercase;letter-spacing:4px;margin:0 0 8px;font-weight:700;'>Calderón Drive</p>
            <h1 style='color:#f0e6c8;font-size:28px;font-weight:400;margin:0;font-style:italic;'>¡Compra confirmada!</h1>
            <p style='color:#666;font-size:12px;margin:10px 0 0;'>Nº Factura: <strong style='color:#d4a017;'>{$numFact}</strong></p>
        </td></tr>
        <tr><td style='padding:36px 40px;'>
            <p style='color:#aaa;font-size:14px;line-height:1.8;margin:0 0 24px;'>
                Estimado/a <strong style='color:#f0e6c8;'>{$nombre}</strong>, tu compra ha sido confirmada. ¡Enhorabuena!
            </p>
            <div style='background:rgba(212,160,23,0.08);border:1px solid rgba(212,160,23,0.3);border-radius:12px;padding:24px;margin:0 0 20px;'>
                <p style='color:#d4a017;font-size:11px;text-transform:uppercase;letter-spacing:3px;font-weight:700;margin:0 0 16px;'>Detalle de la compra</p>
                <table width='100%' cellpadding='0' cellspacing='0'>
                    <tr><td style='color:#999;font-size:13px;padding:4px 0;'>Vehículo</td><td style='color:#f0e6c8;font-size:14px;text-align:right;font-weight:700;'>{$vehiculo}</td></tr>
                    <tr><td style='color:#999;font-size:13px;padding:4px 0;'>Año</td><td style='color:#f0e6c8;font-size:13px;text-align:right;'>{$compra['año']}</td></tr>
                    <tr><td style='color:#999;font-size:13px;padding:4px 0;'>Método de pago</td><td style='color:#f0e6c8;font-size:13px;text-align:right;'>{$metodo}</td></tr>
                    <tr><td style='color:#999;font-size:13px;padding:4px 0;'>Fecha</td><td style='color:#f0e6c8;font-size:13px;text-align:right;'>{$fecha}</td></tr>
                    <tr><td style='color:#999;font-size:13px;padding:4px 0;'>Nº Factura</td><td style='color:#d4a017;font-size:13px;text-align:right;font-weight:700;'>{$numFact}</td></tr>
                    {$detalleFinanciacion}
                    <tr style='border-top:1px solid rgba(255,255,255,0.07);'>
                        <td style='color:#aaa;font-size:12px;padding:12px 0 0;font-weight:700;text-transform:uppercase;'>Total</td>
                        <td style='color:#d4a017;font-size:22px;font-weight:700;text-align:right;font-style:italic;padding:12px 0 0;'>{$precio} €</td>
                    </tr>
                </table>
            </div>
            <div style='background:rgba(74,222,128,0.05);border:1px solid rgba(74,222,128,0.2);border-radius:12px;padding:20px;'>
                <p style='color:#4ade80;font-size:13px;font-weight:700;margin:0 0 8px;'>Próximos pasos</p>
                <p style='color:#aaa;font-size:13px;line-height:1.8;margin:0;'>
                    Nuestro equipo contactará contigo en las próximas <strong style='color:#f0e6c8;'>24–48 horas</strong>
                    para coordinar la entrega. Cualquier consulta: <strong style='color:#d4a017;'>+34 654 611 122</strong>
                </p>
            </div>
        </td></tr>
        <tr><td style='background:rgba(0,0,0,0.3);padding:24px 40px;border-top:1px solid rgba(212,160,23,0.1);text-align:center;'>
            <p style='color:#444;font-size:11px;line-height:1.8;margin:0;'>
                Calderón Drive · Calle de la Excelencia, 8 · Fregenal de la Sierra<br>
                +34 654 611 122 · calderondrive@info.es · <em>Excellence in Motion</em>
            </p>
        </td></tr>
        </table></td></tr></table>
        </body></html>";
        $mail->send();
    } catch (Exception $e) {
        error_log("Error email confirmarCompra: " . $e->getMessage());
    }

    echo json_encode([
        'ok'      => true,
        'mensaje' => "Compra confirmada. {$vehiculo} marcado como vendido. Email enviado a {$email}."
    ]);

} catch (PDOException $e) {
    if ($conexion->inTransaction()) $conexion->rollBack();
    echo json_encode(['ok' => false, 'error' => 'Error en la base de datos: ' . $e->getMessage()]);
}
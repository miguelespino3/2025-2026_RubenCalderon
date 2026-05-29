<?php
session_start();
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['ok' => false, 'mensaje' => 'Método no permitido']);
    exit();
}

$nombre  = trim($_POST['nombre']  ?? '');
$email   = trim($_POST['email']   ?? '');
$asunto  = trim($_POST['asunto']  ?? '');
$mensaje = trim($_POST['mensaje'] ?? '');

if (empty($nombre) || empty($email) || empty($asunto) || empty($mensaje)) {
    echo json_encode(['ok' => false, 'mensaje' => 'Por favor rellena todos los campos.']);
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['ok' => false, 'mensaje' => 'El formato del email no es válido.']);
    exit();
}

// Configuración SMTP Mailtrap
define('SMTP_HOST',   'sandbox.smtp.mailtrap.io');
define('SMTP_PORT',   2525);
define('SMTP_USER',   '4e6e2d61c83dac');
define('SMTP_PASS',   '131ca91d39125b');
define('EMAIL_FROM',  'noreply@calderondrive.es');
define('EMAIL_ADMIN', 'calderondrive@info.es');

try {
    // Guardar en BD
    $sql  = "INSERT INTO contacto (nombre, email, asunto, mensaje, fecha) 
             VALUES (:nombre, :email, :asunto, :mensaje, NOW())";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':nombre',  $nombre);
    $stmt->bindParam(':email',   $email);
    $stmt->bindParam(':asunto',  $asunto);
    $stmt->bindParam(':mensaje', $mensaje);
    $stmt->execute();

    // ==========================================
    // EMAIL 1 — Notificación al concesionario
    // ==========================================
    $mail1 = new PHPMailer(true);
    $mail1->isSMTP();
    $mail1->Host       = SMTP_HOST;
    $mail1->SMTPAuth   = true;
    $mail1->Username   = SMTP_USER;
    $mail1->Password   = SMTP_PASS;
    $mail1->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail1->Port       = SMTP_PORT;
    $mail1->CharSet    = 'UTF-8';

    $mail1->setFrom(EMAIL_FROM, 'Calderon Drive');
    $mail1->addAddress(EMAIL_ADMIN, 'Calderon Drive');
    $mail1->addReplyTo($email, $nombre);

    $mail1->isHTML(true);
    $mail1->Subject = 'Nuevo mensaje de contacto — ' . $nombre;
    $mail1->Body    = "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
            <div style='background: #1f2226; padding: 30px; border-bottom: 3px solid #d4a017;'>
                <h1 style='color: #d4a017; margin: 0; font-size: 24px;'>Calderon Drive</h1>
                <p style='color: #888; margin: 5px 0 0;'>Nuevo mensaje de contacto</p>
            </div>
            <div style='background: #2a2d31; padding: 30px;'>
                <table style='width: 100%; border-collapse: collapse;'>
                    <tr>
                        <td style='padding: 10px 0; color: #888; width: 120px;'>Nombre</td>
                        <td style='padding: 10px 0; color: #fff; font-weight: bold;'>{$nombre}</td>
                    </tr>
                    <tr>
                        <td style='padding: 10px 0; color: #888;'>Email</td>
                        <td style='padding: 10px 0; color: #fff;'>{$email}</td>
                    </tr>
                    <tr>
                        <td style='padding: 10px 0; color: #888;'>Asunto</td>
                        <td style='padding: 10px 0; color: #fff;'>{$asunto}</td>
                    </tr>
                </table>
                <div style='margin-top: 20px; padding-top: 20px; border-top: 1px solid #3d4148;'>
                    <p style='color: #888; margin: 0 0 10px;'>Mensaje</p>
                    <p style='color: #fff; line-height: 1.6; margin: 0;'>{$mensaje}</p>
                </div>
            </div>
            <div style='background: #1f2226; padding: 20px; text-align: center;'>
                <p style='color: #555; font-size: 12px; margin: 0;'>© Calderon Drive — Excellence in Motion</p>
            </div>
        </div>
    ";
    $mail1->send();

    // ==========================================
    // EMAIL 2 — Confirmación al cliente (independiente)
    // ==========================================
    try {
        $mail2 = new PHPMailer(true);
        $mail2->isSMTP();
        $mail2->Host       = SMTP_HOST;
        $mail2->SMTPAuth   = true;
        $mail2->Username   = SMTP_USER;
        $mail2->Password   = SMTP_PASS;
        $mail2->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail2->Port       = SMTP_PORT;
        $mail2->CharSet    = 'UTF-8';

        $mail2->setFrom(EMAIL_FROM, 'Calderon Drive');
        $mail2->addAddress($email, $nombre);

        $mail2->isHTML(true);
        $mail2->Subject = 'Hemos recibido tu mensaje — Calderon Drive';
        $mail2->Body    = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
                <div style='background: #1f2226; padding: 30px; border-bottom: 3px solid #d4a017;'>
                    <h1 style='color: #d4a017; margin: 0; font-size: 24px;'>Calderon Drive</h1>
                    <p style='color: #888; margin: 5px 0 0;'>Excellence in Motion</p>
                </div>
                <div style='background: #2a2d31; padding: 30px;'>
                    <h2 style='color: #fff; margin: 0 0 15px;'>Gracias por contactarnos, {$nombre}</h2>
                    <p style='color: #aaa; line-height: 1.8; margin: 0 0 20px;'>
                        Hemos recibido tu mensaje correctamente. Nuestro equipo lo revisará 
                        y se pondrá en contacto contigo en menos de 24 horas.
                    </p>
                    <div style='background: #1f2226; padding: 20px; border-left: 3px solid #d4a017; margin-top: 20px;'>
                        <p style='color: #888; margin: 0 0 5px; font-size: 12px; text-transform: uppercase; letter-spacing: 1px;'>Tu mensaje</p>
                        <p style='color: #fff; margin: 0; line-height: 1.6;'>{$mensaje}</p>
                    </div>
                </div>
                <div style='background: #1f2226; padding: 20px; text-align: center;'>
                    <p style='color: #d4a017; font-size: 13px; margin: 0 0 5px;'>Calderon Drive</p>
                    <p style='color: #555; font-size: 12px; margin: 0;'>Calle de la Excelencia, 8 — Fregenal de la Sierra, Badajoz</p>
                </div>
            </div>
        ";
        $mail2->send();
    } catch (Exception $e) {
        error_log("Error email cliente: " . $e->getMessage());
        // No afecta al resultado principal
    }

    echo json_encode(['ok' => true, 'mensaje' => 'Mensaje enviado correctamente.']);

} catch (Exception $e) {
    error_log("Error contacto: " . $e->getMessage());
    echo json_encode(['ok' => false, 'mensaje' => 'Error al enviar el mensaje. Inténtalo más tarde.']);
} catch (PDOException $e) {
    error_log("Error BD contacto: " . $e->getMessage());
    echo json_encode(['ok' => false, 'mensaje' => 'Error del servidor, inténtalo más tarde.']);
}
exit();
?>
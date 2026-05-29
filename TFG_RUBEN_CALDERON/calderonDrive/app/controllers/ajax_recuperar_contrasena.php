<?php
session_start();
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['ok' => false, 'error' => 'metodo_no_permitido']);
    exit();
}

define('SMTP_HOST',   'sandbox.smtp.mailtrap.io');
define('SMTP_PORT',   2525);
define('SMTP_USER',   '4e6e2d61c83dac');
define('SMTP_PASS',   '131ca91d39125b');
define('EMAIL_FROM',  'noreply@calderondrive.es');

$accion = trim($_POST['accion'] ?? '');

// ==========================================
// ACCIÓN 1 — Solicitar código
// ==========================================
if ($accion === 'solicitar') {

    $email = trim($_POST['email'] ?? '');

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['ok' => false, 'error' => 'email_invalido']);
        exit();
    }

    try {
        $stmt = $conexion->prepare("SELECT id_usuario, nombre FROM usuario WHERE email = :email LIMIT 1");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        // Siempre responder ok para no revelar si el email existe
        if (!$usuario) {
            echo json_encode(['ok' => true]);
            exit();
        }

        // Generar código de 6 dígitos
        $codigo    = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expira_en = (new DateTime())->modify('+15 minutes')->format('Y-m-d H:i:s');

        // Invalidar códigos anteriores
        $del = $conexion->prepare("UPDATE recuperacion_contrasena SET usado = 1 WHERE id_usuario = :id");
        $del->bindParam(':id', $usuario['id_usuario']);
        $del->execute();

        // Guardar nuevo código
        $ins = $conexion->prepare("INSERT INTO recuperacion_contrasena (id_usuario, codigo, expira_en) VALUES (:id, :codigo, :expira)");
        $ins->bindParam(':id',     $usuario['id_usuario']);
        $ins->bindParam(':codigo', $codigo);
        $ins->bindParam(':expira', $expira_en);
        $ins->execute();

        // Enviar email con código
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom(EMAIL_FROM, 'Calderón Drive');
        $mail->addAddress($email, $usuario['nombre']);
        $mail->isHTML(true);
        $mail->Subject = 'Código de verificación — Calderón Drive';
        $mail->Body    = "
        <!DOCTYPE html><html lang='es'><head><meta charset='UTF-8'></head>
        <body style='margin:0;padding:0;background:#0a0a0a;font-family:Arial,sans-serif;'>
        <table width='100%' cellpadding='0' cellspacing='0' style='background:#0a0a0a;padding:40px 20px;'>
        <tr><td align='center'>
        <table width='600' cellpadding='0' cellspacing='0' style='background:#111113;border:1px solid rgba(212,160,23,0.2);border-radius:16px;overflow:hidden;max-width:600px;width:100%;'>
        <tr><td style='background:linear-gradient(135deg,#0a0a0a,#1a1506);padding:40px;text-align:center;border-bottom:1px solid rgba(212,160,23,0.15);'>
            <p style='color:#d4a017;font-size:11px;text-transform:uppercase;letter-spacing:4px;margin:0 0 8px;font-weight:700;'>Calderón Drive</p>
            <h1 style='color:#f0e6c8;font-size:26px;font-weight:400;margin:0;font-style:italic;'>Código de verificación</h1>
        </td></tr>
        <tr><td style='padding:36px 40px;'>
            <p style='color:#aaa;font-size:14px;line-height:1.8;margin:0 0 24px;'>
                Estimado/a <strong style='color:#f0e6c8;'>{$usuario['nombre']}</strong>, usa el siguiente código para restablecer tu contraseña.
            </p>
            <div style='background:rgba(212,160,23,0.06);border:1px solid rgba(212,160,23,0.25);border-radius:12px;padding:32px;margin:0 0 24px;text-align:center;'>
                <p style='color:#d4a017;font-size:11px;text-transform:uppercase;letter-spacing:3px;font-weight:700;margin:0 0 16px;'>Tu código de verificación</p>
                <p style='color:#f0e6c8;font-size:42px;font-weight:700;letter-spacing:12px;margin:0;font-family:monospace;'>{$codigo}</p>
            </div>
            <div style='background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.06);border-radius:10px;padding:16px 20px;'>
                <p style='color:#666;font-size:12px;line-height:1.7;margin:0;'>
                    ⏱ Este código es válido durante <strong style='color:#d4a017;'>15 minutos</strong>.<br>
                    Si no has solicitado este cambio, ignora este email.
                </p>
            </div>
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

        echo json_encode(['ok' => true]);

    } catch (Exception $e) {
        error_log("Error PHPMailer recuperar: " . $e->getMessage());
        echo json_encode(['ok' => false, 'error' => 'servidor']);
    } catch (PDOException $e) {
        error_log("Error BD recuperar: " . $e->getMessage());
        echo json_encode(['ok' => false, 'error' => 'servidor']);
    }
    exit();
}

// ==========================================
// ACCIÓN 2 — Verificar código y restablecer
// ==========================================
if ($accion === 'restablecer') {

    $codigo    = trim($_POST['codigo']    ?? '');
    $password  = trim($_POST['password']  ?? '');
    $password2 = trim($_POST['password2'] ?? '');

    if (empty($codigo) || empty($password) || empty($password2)) {
        echo json_encode(['ok' => false, 'error' => 'campos_vacios']);
        exit();
    }

    if ($password !== $password2) {
        echo json_encode(['ok' => false, 'error' => 'passwords_no_coinciden']);
        exit();
    }

    if (strlen($password) < 6) {
        echo json_encode(['ok' => false, 'error' => 'password_corta']);
        exit();
    }

    try {
        $stmt = $conexion->prepare("
            SELECT id, id_usuario, expira_en, usado
            FROM recuperacion_contrasena
            WHERE codigo = :codigo AND usado = 0
            ORDER BY id DESC
            LIMIT 1
        ");
        $stmt->bindParam(':codigo', $codigo);
        $stmt->execute();
        $registro = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$registro) {
            echo json_encode(['ok' => false, 'error' => 'codigo_invalido']);
            exit();
        }

        $ahora  = new DateTime();
        $expira = new DateTime($registro['expira_en']);
        if ($ahora > $expira) {
            echo json_encode(['ok' => false, 'error' => 'codigo_expirado']);
            exit();
        }

        // Actualizar contraseña
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $upd  = $conexion->prepare("UPDATE usuario SET password = :password, intentos_fallidos = 0, bloqueado_hasta = NULL WHERE id_usuario = :id");
        $upd->bindParam(':password', $hash);
        $upd->bindParam(':id',       $registro['id_usuario']);
        $upd->execute();

        // Marcar código como usado
        $del = $conexion->prepare("UPDATE recuperacion_contrasena SET usado = 1 WHERE id = :id");
        $del->bindParam(':id', $registro['id']);
        $del->execute();

        echo json_encode(['ok' => true]);

    } catch (PDOException $e) {
        error_log("Error BD restablecer: " . $e->getMessage());
        echo json_encode(['ok' => false, 'error' => 'servidor']);
    }
    exit();
}

echo json_encode(['ok' => false, 'error' => 'accion_invalida']);
exit();
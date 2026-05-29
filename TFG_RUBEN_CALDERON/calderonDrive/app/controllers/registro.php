<?php
session_start();
define('BASE_URL', '/proyectoFinalGrado/calderonDrive/app/views/');
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'metodo_no_permitido']);
    exit();
}

header('Content-Type: application/json');

$nombre   = trim($_POST['nombre']   ?? '');
$apellido = trim($_POST['apellido'] ?? '');
$email    = trim($_POST['email']    ?? '');
$password = $_POST['password']      ?? '';
$telefono = trim($_POST['telefono'] ?? '');
$dni      = trim($_POST['dni']      ?? '');

if (empty($nombre) || empty($email) || empty($password)) {
    echo json_encode(['ok' => false, 'error' => 'campos_vacios']);
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['ok' => false, 'error' => 'email_invalido']);
    exit();
}

if (strlen($password) < 6) {
    echo json_encode(['ok' => false, 'error' => 'password_corta']);
    exit();
}

try {
    $sqlCheck = "SELECT id_usuario FROM usuario WHERE email = :email LIMIT 1";
    $stmtCheck = $conexion->prepare($sqlCheck);
    $stmtCheck->bindParam(':email', $email);
    $stmtCheck->execute();

    if ($stmtCheck->rowCount() > 0) {
        echo json_encode(['ok' => false, 'error' => 'email_existe']);
        exit();
    }

    $conexion->beginTransaction();

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $rol = 'cliente';

    $sqlUsuario = "INSERT INTO usuario (nombre, apellido1, email, password, rol) 
                   VALUES (:nombre, :apellido, :email, :password, :rol)";
    $stmtUsuario = $conexion->prepare($sqlUsuario);
    $stmtUsuario->bindParam(':nombre',   $nombre);
    $stmtUsuario->bindParam(':apellido', $apellido);
    $stmtUsuario->bindParam(':email',    $email);
    $stmtUsuario->bindParam(':password', $passwordHash);
    $stmtUsuario->bindParam(':rol',      $rol);
    $stmtUsuario->execute();

    $idUsuario = $conexion->lastInsertId();

    $telefonoVal = !empty($telefono) ? $telefono : null;
    $dniVal      = !empty($dni)      ? $dni      : null;

    $sqlCliente = "INSERT INTO cliente (id_usuario, telefono, dni) 
                   VALUES (:id_usuario, :telefono, :dni)";
    $stmtCliente = $conexion->prepare($sqlCliente);
    $stmtCliente->bindParam(':id_usuario', $idUsuario);
    $stmtCliente->bindParam(':telefono',   $telefonoVal);
    $stmtCliente->bindParam(':dni',        $dniVal);
    $stmtCliente->execute();

    $idCliente = $conexion->lastInsertId();

    $conexion->commit();

    // ==========================================
    // EMAIL BIENVENIDA
    // ==========================================
    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = 'sandbox.smtp.mailtrap.io';
        $mail->SMTPAuth   = true;
        $mail->Username   = '4e6e2d61c83dac';
        $mail->Password   = '131ca91d39125b';
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 2525;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom('noreply@calderondrive.es', 'Calderón Drive');
        $mail->addAddress($email, $nombre);
        $mail->isHTML(true);
        $mail->Subject = '¡Bienvenido a Calderón Drive, ' . $nombre . '!';
        $mail->Body = '
        <div style="font-family:Arial,sans-serif;max-width:600px;margin:0 auto;background:#0a0a0a;color:#ffffff;padding:40px 30px;border-radius:12px;">
            <div style="text-align:center;margin-bottom:30px;">
                <h1 style="font-family:Georgia,serif;font-style:italic;color:#d4a017;font-size:2rem;margin:0;">Calderón Drive</h1>
                <p style="color:rgba(255,255,255,0.4);font-size:0.75rem;letter-spacing:0.3em;text-transform:uppercase;margin-top:5px;">Excellence in Motion</p>
            </div>
            <h2 style="color:#ffffff;font-family:Georgia,serif;font-weight:400;font-size:1.5rem;">Bienvenido, <em style="color:#d4a017;">' . htmlspecialchars($nombre) . '</em></h2>
            <p style="color:rgba(255,255,255,0.7);line-height:1.8;">Tu cuenta ha sido creada correctamente. Ya puedes acceder a nuestro catálogo de vehículos premium, solicitar citas y gestionar tus compras desde tu área personal.</p>
            <div style="background:rgba(212,160,23,0.08);border:1px solid rgba(212,160,23,0.25);border-radius:8px;padding:20px;margin:25px 0;">
                <p style="margin:0;color:rgba(255,255,255,0.6);font-size:0.85rem;"><strong style="color:#d4a017;">Tu email:</strong> ' . htmlspecialchars($email) . '</p>
            </div>
            <div style="text-align:center;margin-top:30px;">
                <a href="http://localhost/proyectoFinalGrado/calderonDrive/app/views/vehiculos.php" 
                   style="display:inline-block;background:linear-gradient(45deg,#b8880f,#d4a017);color:#121212;padding:14px 35px;border-radius:50px;text-decoration:none;font-weight:700;font-size:0.85rem;letter-spacing:0.15em;text-transform:uppercase;">
                    Ver Vehículos
                </a>
            </div>
            <p style="color:rgba(255,255,255,0.3);font-size:0.75rem;text-align:center;margin-top:30px;border-top:1px solid rgba(255,255,255,0.08);padding-top:20px;">
                © 2026 Calderón Drive · Todos los derechos reservados
            </p>
        </div>';

        $mail->send();
    } catch (Exception $e) {
        error_log("Error email bienvenida: " . $e->getMessage());
    }

    // Iniciar sesión
    session_regenerate_id(true);
    $_SESSION['id_usuario'] = $idUsuario;
    $_SESSION['id_cliente'] = $idCliente;
    $_SESSION['nombre']     = $nombre;
    $_SESSION['email']      = $email;
    $_SESSION['rol']        = $rol;

    echo json_encode([
        'ok'       => true,
        'redirect' => BASE_URL . 'inicio.php'
    ]);

} catch (PDOException $e) {
    $conexion->rollBack();
    error_log("Error registro: " . $e->getMessage());
    echo json_encode(['ok' => false, 'error' => 'servidor']);
}
exit();
?>
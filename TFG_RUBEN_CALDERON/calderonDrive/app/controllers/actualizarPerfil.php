<?php
session_start();
require_once __DIR__ . '/../config/conexion.php';

header('Content-Type: application/json');

if (!isset($_SESSION['id_usuario'])) {
    echo json_encode(['ok' => false, 'mensaje' => 'No autorizado']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['ok' => false, 'mensaje' => 'Método no permitido']);
    exit();
}

$idUsuario = $_SESSION['id_usuario'];
$nombre    = trim($_POST['nombre']    ?? '');
$apellido1 = trim($_POST['apellido1'] ?? '');
$email     = trim($_POST['email']     ?? '');
$dni       = trim($_POST['dni']       ?? '');
$direccion = trim($_POST['direccion'] ?? '');
$password  = $_POST['password']       ?? '';

if (empty($nombre) || empty($email)) {
    echo json_encode(['ok' => false, 'mensaje' => 'El nombre y el email son obligatorios.']);
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['ok' => false, 'mensaje' => 'El formato del email no es válido.']);
    exit();
}

if (!empty($password) && strlen($password) < 6) {
    echo json_encode(['ok' => false, 'mensaje' => 'La contraseña debe tener mínimo 6 caracteres.']);
    exit();
}

try {
    // Comprobar email duplicado
    $stmtCheck = $conexion->prepare("SELECT id_usuario FROM usuario WHERE email = :email AND id_usuario != :id LIMIT 1");
    $stmtCheck->execute([':email' => $email, ':id' => $idUsuario]);
    if ($stmtCheck->rowCount() > 0) {
        echo json_encode(['ok' => false, 'mensaje' => 'Este email ya está en uso por otro usuario.']);
        exit();
    }

    // Gestión de foto de perfil
    $fotoRuta = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $fotoTmp  = $_FILES['foto']['tmp_name'];
        $fotoMime = mime_content_type($fotoTmp);

        $tiposPermitidos = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        if (!in_array($fotoMime, $tiposPermitidos)) {
            echo json_encode(['ok' => false, 'mensaje' => 'Formato de imagen no permitido. Usa JPG, PNG o WEBP.']);
            exit();
        }

        if ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
            echo json_encode(['ok' => false, 'mensaje' => 'La imagen no puede superar 2MB.']);
            exit();
        }

        $dirDestino = __DIR__ . '/../../public/img/usuarios/';
        if (!is_dir($dirDestino)) {
            mkdir($dirDestino, 0755, true);
        }

        $extension = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $nombreFoto = 'usuario_' . $idUsuario . '_' . time() . '.' . strtolower($extension);
        $rutaCompleta = $dirDestino . $nombreFoto;

        if (move_uploaded_file($fotoTmp, $rutaCompleta)) {
            $fotoRuta = '../../public/img/usuarios/' . $nombreFoto;

            // Borrar foto anterior si existe y no es la por defecto
            $stmtFotoActual = $conexion->prepare("SELECT foto FROM usuario WHERE id_usuario = :id LIMIT 1");
            $stmtFotoActual->execute([':id' => $idUsuario]);
            $fotoActual = $stmtFotoActual->fetchColumn();
            if ($fotoActual && strpos($fotoActual, 'avatarLogin') === false && file_exists(__DIR__ . '/../../' . ltrim($fotoActual, './../../'))) {
                @unlink(__DIR__ . '/../../' . ltrim(str_replace('../../', '', $fotoActual), '/'));
            }
        } else {
            echo json_encode(['ok' => false, 'mensaje' => 'Error al subir la imagen.']);
            exit();
        }
    }

    // Construir SQL dinámico
    $campos = "nombre = :nombre, apellido1 = :apellido1, email = :email, dni = :dni, direccion = :direccion";
    $params = [':nombre' => $nombre, ':apellido1' => $apellido1, ':email' => $email, ':dni' => $dni, ':direccion' => $direccion, ':id' => $idUsuario];

    if (!empty($password)) {
        $campos .= ', password = :password';
        $params[':password'] = password_hash($password, PASSWORD_DEFAULT);
    }

    if ($fotoRuta) {
        $campos .= ', foto = :foto';
        $params[':foto'] = $fotoRuta;
    }

    $stmt = $conexion->prepare("UPDATE usuario SET $campos WHERE id_usuario = :id");
    $stmt->execute($params);

    // Actualizar sesión
    $_SESSION['nombre'] = $nombre;
    $_SESSION['email']  = $email;
    if ($fotoRuta) $_SESSION['foto'] = $fotoRuta;

    echo json_encode([
        'ok'      => true,
        'mensaje' => 'Perfil actualizado correctamente.',
        'foto'    => $fotoRuta ?? null,
    ]);

} catch (PDOException $e) {
    error_log("Error actualizarPerfil: " . $e->getMessage());
    echo json_encode(['ok' => false, 'mensaje' => 'Error del servidor, inténtalo más tarde.']);
}
exit();
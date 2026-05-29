<?php
session_start();
define('BASE_URL', '/proyectoFinalGrado/calderonDrive/app/views/');
require_once __DIR__ . '/../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'metodo_no_permitido']);
    exit();
}

header('Content-Type: application/json');

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    echo json_encode(['ok' => false, 'error' => 'campos_vacios']);
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['ok' => false, 'error' => 'email_invalido']);
    exit();
}

try {
    $sql  = "SELECT * FROM usuario WHERE email = :email LIMIT 1";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        echo json_encode(['ok' => false, 'error' => 'credenciales']);
        exit();
    }

    // ── Comprobar si está bloqueado ──────────────────────────────
    if (!empty($usuario['bloqueado_hasta'])) {
        $ahora     = new DateTime();
        $bloqueado = new DateTime($usuario['bloqueado_hasta']);
        if ($ahora < $bloqueado) {
            $minutos = ceil(($bloqueado->getTimestamp() - $ahora->getTimestamp()) / 60);
            echo json_encode([
                'ok'    => false,
                'error' => 'cuenta_bloqueada',
                'minutos' => $minutos,
            ]);
            exit();
        } else {
            // Bloqueo expirado — resetear
            $reset = $conexion->prepare("UPDATE usuario SET intentos_fallidos = 0, bloqueado_hasta = NULL WHERE id_usuario = :id");
            $reset->bindParam(':id', $usuario['id_usuario']);
            $reset->execute();
            $usuario['intentos_fallidos'] = 0;
            $usuario['bloqueado_hasta']   = null;
        }
    }

    if ($usuario && password_verify($password, $usuario['password'])) {

        // ── Login correcto — resetear intentos ───────────────────
        $reset = $conexion->prepare("UPDATE usuario SET intentos_fallidos = 0, bloqueado_hasta = NULL WHERE id_usuario = :id");
        $reset->bindParam(':id', $usuario['id_usuario']);
        $reset->execute();

        session_regenerate_id(true);

        $sqlCliente  = "SELECT id_cliente FROM cliente WHERE id_usuario = :id_usuario LIMIT 1";
        $stmtCliente = $conexion->prepare($sqlCliente);
        $stmtCliente->bindParam(':id_usuario', $usuario['id_usuario']);
        $stmtCliente->execute();
        $cliente = $stmtCliente->fetch(PDO::FETCH_ASSOC);

        $_SESSION['id_usuario'] = $usuario['id_usuario'];
        $_SESSION['id_cliente'] = $cliente['id_cliente'] ?? null;
        $_SESSION['nombre']     = $usuario['nombre'];
        $_SESSION['rol']        = $usuario['rol'];
        $_SESSION['email']      = $usuario['email'];
        $_SESSION['foto']       = $usuario['foto'] ?? null;

        if ($usuario['rol'] === 'admin') {
            echo json_encode([
                'ok'       => true,
                'redirect' => '/proyectoFinalGrado/calderonDrive/app/views/admin/panel.php'
            ]);
            exit();
        }

        $redirect          = trim($_POST['redirect'] ?? '');
        $paginasPermitidas = ['servicios.php', 'inicio.php', 'dashboard.php', 'vehiculos.php', 'cesta.php'];
        $redirectBase      = explode('?', $redirect)[0];
        $destino           = in_array($redirectBase, $paginasPermitidas) ? $redirect : 'inicio.php';

        echo json_encode([
            'ok'       => true,
            'redirect' => BASE_URL . $destino
        ]);

    } else {

        // ── Login incorrecto — sumar intento ─────────────────────
        $intentos = (int)$usuario['intentos_fallidos'] + 1;

        if ($intentos >= 5) {
            // Bloquear 15 minutos
            $bloqueadoHasta = (new DateTime())->modify('+15 minutes')->format('Y-m-d H:i:s');
            $upd = $conexion->prepare("UPDATE usuario SET intentos_fallidos = :intentos, bloqueado_hasta = :hasta WHERE id_usuario = :id");
            $upd->bindParam(':intentos', $intentos);
            $upd->bindParam(':hasta',    $bloqueadoHasta);
            $upd->bindParam(':id',       $usuario['id_usuario']);
            $upd->execute();
            echo json_encode([
                'ok'      => false,
                'error'   => 'cuenta_bloqueada',
                'minutos' => 15,
            ]);
        } else {
            $restantes = 5 - $intentos;
            $upd = $conexion->prepare("UPDATE usuario SET intentos_fallidos = :intentos WHERE id_usuario = :id");
            $upd->bindParam(':intentos', $intentos);
            $upd->bindParam(':id',       $usuario['id_usuario']);
            $upd->execute();
            echo json_encode([
                'ok'        => false,
                'error'     => 'credenciales',
                'restantes' => $restantes,
            ]);
        }
    }

} catch (PDOException $e) {
    error_log("Error login: " . $e->getMessage());
    echo json_encode(['ok' => false, 'error' => 'servidor']);
}
exit();
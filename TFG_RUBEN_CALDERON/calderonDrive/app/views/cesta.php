<?php
session_start();
require_once __DIR__ . '/../../app/config/conexion.php';
require_once __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$pagina_actual = basename($_SERVER['SCRIPT_NAME']);

function enviarEmailConfirmacion(array $d): bool {
    $para      = $d['email'];
    $nombre    = $d['nombre'];
    $metodo    = $d['metodo_pago'];
    $pedido    = $d['num_pedido'];
    $vehs      = $d['vehiculos'];
    $total     = $d['total'];
    $entrada   = $d['entrada']     ?? 0;
    $plazo     = $d['plazo_meses'] ?? 0;
    $total_fmt = number_format($total, 0, ',', '.');

    $lineas_html = '';
    foreach ($vehs as $v) {
        $pf = number_format($v['precio'], 0, ',', '.');
        $lineas_html .= "<tr>
            <td style='padding:8px 0;color:#f0e6c8;font-size:15px;font-family:Arial,sans-serif;'>{$v['marca']} {$v['modelo']}</td>
            <td style='padding:8px 0;color:#d4a017;font-size:15px;text-align:right;font-weight:700;font-family:Arial,sans-serif;'>{$pf} €</td></tr>";
    }

    if ($metodo === 'financiacion') {
        $entrada_fmt = number_format($entrada, 0, ',', '.');
        $financiado  = $total - $entrada;
        $cuota_txt   = '';
        if ($plazo > 0 && $financiado > 0) {
            $tm    = 0.069 / 12;
            $cuota = $financiado * ($tm * pow(1+$tm,$plazo)) / (pow(1+$tm,$plazo)-1);
            $cuota_txt = number_format($cuota, 0, ',', '.') . ' €/mes';
        }
        $instrH = "
        <div style='background:rgba(212,160,23,0.08);border:1px solid rgba(212,160,23,0.3);border-radius:12px;padding:20px;margin:24px 0;'>
            <p style='color:#d4a017;font-size:11px;text-transform:uppercase;letter-spacing:3px;font-weight:700;margin:0 0 12px;font-family:Arial,sans-serif;'>Condiciones de financiación solicitadas</p>
            <table width='100%' cellpadding='0' cellspacing='0'>
                <tr><td style='color:#999;font-size:13px;padding:4px 0;font-family:Arial,sans-serif;'>Importe inicial</td><td style='color:#f0e6c8;font-size:13px;text-align:right;'>{$entrada_fmt} €</td></tr>
                <tr><td style='color:#999;font-size:13px;padding:4px 0;font-family:Arial,sans-serif;'>Plazo solicitado</td><td style='color:#f0e6c8;font-size:13px;text-align:right;'>{$plazo} meses</td></tr>
                " . ($cuota_txt ? "<tr><td style='color:#999;font-size:13px;padding:4px 0;'>Cuota estimada</td><td style='color:#d4a017;font-size:15px;text-align:right;font-weight:700;'>{$cuota_txt}</td></tr>" : "") . "
            </table>
        </div>
        <p style='color:#aaa;font-size:13px;line-height:1.8;font-family:Arial,sans-serif;'>Un asesor se pondrá en contacto en las próximas <strong style='color:#f0e6c8;'>24–48 horas</strong>.</p>";
        $metodo_txt = 'Financiación a plazos';

    } elseif ($metodo === 'transferencia') {
        $instrH = "
        <div style='background:rgba(212,160,23,0.08);border:1px solid rgba(212,160,23,0.3);border-radius:12px;padding:20px;margin:24px 0;'>
            <p style='color:#d4a017;font-size:11px;text-transform:uppercase;letter-spacing:3px;font-weight:700;margin:0 0 12px;font-family:Arial,sans-serif;'>Datos para la transferencia</p>
            <table width='100%' cellpadding='0' cellspacing='0'>
                <tr><td style='color:#999;font-size:13px;padding:4px 0;font-family:Arial,sans-serif;'>Beneficiario</td><td style='color:#f0e6c8;font-size:13px;text-align:right;'>Calderón Drive S.L.</td></tr>
                <tr><td style='color:#999;font-size:13px;padding:4px 0;font-family:Arial,sans-serif;'>IBAN</td><td style='color:#f0e6c8;font-size:13px;text-align:right;font-family:monospace;'>ES91 2100 0418 4502 0005 1332</td></tr>
                <tr><td style='color:#999;font-size:13px;padding:4px 0;font-family:Arial,sans-serif;'>Concepto</td><td style='color:#f0e6c8;font-size:13px;text-align:right;'>Pedido #{$pedido}</td></tr>
                <tr><td style='color:#999;font-size:13px;padding:4px 0;font-family:Arial,sans-serif;'>Importe exacto</td><td style='color:#d4a017;font-size:16px;text-align:right;font-weight:700;'>{$total_fmt} €</td></tr>
            </table>
        </div>
        <p style='color:#aaa;font-size:13px;line-height:1.8;font-family:Arial,sans-serif;'>Tras confirmar el ingreso recibirá su <strong style='color:#f0e6c8;'>factura</strong> y la <strong style='color:#f0e6c8;'>fecha de recogida</strong>.</p>";
        $metodo_txt = 'Transferencia bancaria';

    } else {
        $instrH = "
        <div style='background:rgba(212,160,23,0.08);border:1px solid rgba(212,160,23,0.3);border-radius:12px;padding:20px;margin:24px 0;'>
            <p style='color:#d4a017;font-size:11px;text-transform:uppercase;letter-spacing:3px;font-weight:700;margin:0 0 12px;font-family:Arial,sans-serif;'>Próximos pasos</p>
            <p style='color:#f0e6c8;font-size:14px;line-height:1.8;margin:0;font-family:Arial,sans-serif;'>
                Pase por nuestras instalaciones en <strong>Calle de la Excelencia, 8 — Fregenal de la Sierra</strong><br>
                Horario: <strong>lunes a viernes, 09:00 – 20:00</strong>
            </p>
        </div>
        <p style='color:#aaa;font-size:13px;line-height:1.8;font-family:Arial,sans-serif;'>Llame antes al <strong style='color:#f0e6c8;'>+34 654 611 122</strong>.</p>";
        $metodo_txt = 'Pago en efectivo en concesionario';
    }

    $html = "<!DOCTYPE html><html lang='es'><head><meta charset='UTF-8'></head>
    <body style='margin:0;padding:0;background:#0a0a0a;font-family:Georgia,serif;'>
    <table width='100%' cellpadding='0' cellspacing='0' style='background:#0a0a0a;padding:40px 20px;'>
    <tr><td align='center'>
    <table width='600' cellpadding='0' cellspacing='0' style='background:#111113;border:1px solid rgba(212,160,23,0.2);border-radius:16px;overflow:hidden;max-width:600px;width:100%;'>
    <tr><td style='background:linear-gradient(135deg,#0a0a0a,#1a1506);padding:40px 40px 30px;text-align:center;border-bottom:1px solid rgba(212,160,23,0.15);'>
        <p style='color:#d4a017;font-size:11px;text-transform:uppercase;letter-spacing:4px;margin:0 0 8px;font-family:Arial,sans-serif;font-weight:700;'>Calderón Drive</p>
        <h1 style='color:#f0e6c8;font-size:26px;font-weight:400;margin:0;font-style:italic;'>Solicitud recibida</h1>
        <p style='color:#666;font-size:12px;margin:10px 0 0;font-family:Arial,sans-serif;'>Nº de pedido: <strong style='color:#d4a017;'>{$pedido}</strong></p>
    </td></tr>
    <tr><td style='padding:36px 40px;'>
        <p style='color:#aaa;font-size:14px;line-height:1.8;margin:0 0 24px;font-family:Arial,sans-serif;'>
            Estimado/a <strong style='color:#f0e6c8;'>{$nombre}</strong>, hemos recibido correctamente su solicitud.
        </p>
        <div style='background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.07);border-radius:10px;padding:20px;margin-bottom:24px;'>
            <p style='color:#d4a017;font-size:11px;text-transform:uppercase;letter-spacing:3px;font-weight:700;margin:0 0 16px;font-family:Arial,sans-serif;'>Vehículo(s) solicitado(s)</p>
            <table width='100%' cellpadding='0' cellspacing='0'>
                {$lineas_html}
                <tr style='border-top:1px solid rgba(255,255,255,0.07);'>
                    <td style='padding:12px 0 0;color:#aaa;font-size:12px;font-family:Arial,sans-serif;font-weight:700;text-transform:uppercase;'>Total</td>
                    <td style='padding:12px 0 0;color:#d4a017;font-size:18px;font-weight:700;text-align:right;font-style:italic;font-family:Arial,sans-serif;'>{$total_fmt} €</td>
                </tr>
            </table>
        </div>
        <p style='color:#aaa;font-size:13px;font-family:Arial,sans-serif;margin:0 0 4px;'>Método de pago:</p>
        <p style='color:#f0e6c8;font-size:14px;font-weight:700;font-family:Arial,sans-serif;margin:0 0 20px;'>{$metodo_txt}</p>
        {$instrH}
    </td></tr>
    <tr><td style='background:rgba(0,0,0,0.3);padding:24px 40px;border-top:1px solid rgba(212,160,23,0.1);text-align:center;'>
        <p style='color:#444;font-size:11px;line-height:1.8;margin:0;font-family:Arial,sans-serif;'>
            Calderón Drive · Calle de la Excelencia, 8 · Fregenal de la Sierra<br>
            +34 654 611 122 · calderondrive@info.es
        </p>
    </td></tr>
    </table></td></tr></table></body></html>";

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
        $mail->addAddress($para, $nombre);
        $mail->isHTML(true);
        $mail->Subject = "Calderón Drive — Confirmación de solicitud #{$pedido}";
        $mail->Body    = $html;
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Error email cesta: " . $e->getMessage());
        return false;
    }
}

// ==========================================
// POST — procesar compra
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['id_cliente'])) {
    header('Content-Type: application/json');

    $ids         = $_POST['ids']         ?? '';
    $metodo_pago = $_POST['metodo_pago'] ?? 'transferencia';
    $entrada     = (float)($_POST['entrada']     ?? 0);
    $plazo_meses = (int)($_POST['plazo_meses']   ?? 0);
    $idCliente   = (int)$_SESSION['id_cliente'];

    if (!in_array($metodo_pago, ['transferencia', 'contado', 'financiacion'])) {
        echo json_encode(['ok' => false, 'error' => 'Método de pago no válido.']);
        exit();
    }

    if ($metodo_pago === 'financiacion' && $plazo_meses <= 0) {
        echo json_encode(['ok' => false, 'error' => 'Selecciona el número de cuotas.']);
        exit();
    }

    $idsArray = array_filter(array_map('intval', explode(',', $ids)));
    if (empty($idsArray)) {
        echo json_encode(['ok' => false, 'error' => 'No hay vehículos en la cesta.']);
        exit();
    }

    try {
        $conexion->beginTransaction();
        $vehiculosComprados = [];
        $total = 0.0;

        foreach ($idsArray as $idV) {
            $s = $conexion->prepare("SELECT id_vehiculo, marca, modelo, precio FROM vehiculo WHERE id_vehiculo=:id AND estado='disponible' LIMIT 1");
            $s->execute([':id' => $idV]);
            $veh = $s->fetch(PDO::FETCH_ASSOC);
            if (!$veh) continue;

            $conexion->prepare("INSERT INTO compra_vehiculo (id_cliente, id_vehiculo, precio, metodo_pago, entrada, plazo_meses, estado) VALUES (?,?,?,?,?,?,'pendiente')")
                     ->execute([$idCliente, $veh['id_vehiculo'], $veh['precio'], $metodo_pago, $entrada, $plazo_meses]);

            $conexion->prepare("UPDATE vehiculo SET estado='reservado' WHERE id_vehiculo=?")
                     ->execute([$veh['id_vehiculo']]);

            $vehiculosComprados[] = ['marca' => $veh['marca'], 'modelo' => $veh['modelo'], 'precio' => $veh['precio']];
            $total += (float)$veh['precio'];
        }

        if (empty($vehiculosComprados)) {
            $conexion->rollBack();
            echo json_encode(['ok' => false, 'error' => 'Los vehículos ya no están disponibles.']);
            exit();
        }

        $conexion->commit();

        $numPedido = 'CD-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid()), 0, 6));

        $emailOk = false;
        if (!empty($_SESSION['email'])) {
            $emailOk = enviarEmailConfirmacion([
                'email'       => $_SESSION['email'],
                'nombre'      => $_SESSION['nombre'] ?? 'Cliente',
                'metodo_pago' => $metodo_pago,
                'num_pedido'  => $numPedido,
                'vehiculos'   => $vehiculosComprados,
                'total'       => $total,
                'entrada'     => $entrada,
                'plazo_meses' => $plazo_meses,
            ]);
        }

        echo json_encode(['ok' => true, 'num_pedido' => $numPedido, 'email_ok' => $emailOk, 'metodo' => $metodo_pago]);

    } catch (PDOException $e) {
        $conexion->rollBack();
        error_log("Error cesta: " . $e->getMessage());
        echo json_encode(['ok' => false, 'error' => 'Error del servidor.']);
    }
    exit();
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Mi Cesta | Calderon Drive</title>
    <link rel="icon" type="image/png" href="../../public/img/logoForma.webp" />
    <link rel="stylesheet" href="../../public/css/fontLocal.css">
    <link rel="stylesheet" href="../../public/css/base.css">
    <link rel="stylesheet" href="../../public/css/nav.css">
    <link rel="stylesheet" href="../../public/css/footer.css">
    <link rel="stylesheet" href="../../public/css/cesta.css">
</head>
<body>

<?php include __DIR__ . '/partials/header.php'; ?>
<div class="nav-espaciador"></div>

<main class="cesta-main">
    <div class="cesta-contenedor">

        <div class="cesta-cabecera">
            <div>
                <span class="cesta-etiqueta">Tu selección</span>
                <h1 class="cesta-titulo">Mi <em>Cesta</em></h1>
            </div>
            <a href="vehiculos.php" class="cesta-volver">
                <span class="material-symbols-outlined">arrow_back</span>
                Seguir viendo vehículos
            </a>
        </div>

        <div class="cesta-vacia" id="cestaVacia" style="display:none">
            <span class="material-symbols-outlined">shopping_cart</span>
            <h2>Tu cesta está vacía</h2>
            <p>Explora nuestro inventario y añade los vehículos que te interesen.</p>
            <a href="vehiculos.php" class="cesta-btn-primario">Ver vehículos</a>
        </div>

        <div class="cesta-confirmada" id="cestaConfirmada" style="display:none">
            <span class="material-symbols-outlined">check_circle</span>
            <h2>¡Solicitud enviada!</h2>
            <p id="cestaConfirmadaTexto"></p>
            <div class="cesta-pedido-num" id="cestaPedidoNum" style="display:none">
                <span class="material-symbols-outlined">receipt_long</span>
                <span id="cestaPedidoNumTexto"></span>
            </div>
            <p class="cesta-email-aviso" id="cestaEmailAviso" style="display:none">
                <span class="material-symbols-outlined">mail</span>
                Se ha enviado una confirmación a tu correo electrónico.
            </p>
            <a href="vehiculos.php" class="cesta-btn-primario">Ver más vehículos</a>
        </div>

        <div class="cesta-grid" id="cestaGrid">
            <div class="cesta-lista-col">
                <div class="cesta-lista" id="cestaLista"></div>
            </div>
            <div class="cesta-resumen-col">
                <div class="cesta-resumen-panel">
                    <div class="cesta-resumen-header">
                        <span class="cesta-etiqueta">Resumen</span>
                        <h2 class="cesta-resumen-titulo">Tu pedido</h2>
                        <div class="cesta-subrayado"></div>
                    </div>
                    <div class="cesta-totales" id="cestaTotales"></div>
                    <div class="cesta-metodo-wrap">
                        <label class="cesta-metodo-label">Método de pago</label>
                        <div class="cesta-metodos">
                            <label class="cesta-metodo-opcion">
                                <input type="radio" name="metodo_pago" value="financiacion" checked />
                                <span class="cesta-metodo-icono"><span class="material-symbols-outlined">payments</span></span>
                                <span class="cesta-metodo-texto"><strong>Financiación</strong><small>Cuotas personalizadas</small></span>
                            </label>
                            <label class="cesta-metodo-opcion">
                                <input type="radio" name="metodo_pago" value="transferencia" />
                                <span class="cesta-metodo-icono"><span class="material-symbols-outlined">account_balance</span></span>
                                <span class="cesta-metodo-texto"><strong>Transferencia</strong><small>Pago bancario directo</small></span>
                            </label>
                            <label class="cesta-metodo-opcion">
                                <input type="radio" name="metodo_pago" value="contado" />
                                <span class="cesta-metodo-icono"><span class="material-symbols-outlined">euro</span></span>
                                <span class="cesta-metodo-texto"><strong>Contado</strong><small>Pago en concesionario</small></span>
                            </label>
                        </div>
                    </div>
                    <div class="cesta-metodo-info" id="cestaMetodoInfo"></div>
                    <div class="cesta-financiacion-form" id="cestaFinanciacionForm" style="display:none">
                        <div class="cesta-fin-campo">
                            <label class="cesta-fin-label">Importe inicial (entrada)</label>
                            <div class="cesta-fin-input-wrap">
                                <input type="number" id="finEntrada" min="0" step="500" placeholder="0" class="cesta-fin-input" />
                                <span class="cesta-fin-unidad">€</span>
                            </div>
                        </div>
                        <div class="cesta-fin-campo">
                            <label class="cesta-fin-label">Número de cuotas</label>
                            <div class="cesta-fin-cuotas">
                                <?php foreach ([12, 24, 36, 48, 60, 72] as $m): ?>
                                <button type="button" class="cesta-fin-cuota-btn" data-meses="<?= $m ?>"><?= $m ?>m</button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="cesta-fin-resultado" id="finResultado" style="display:none">
                            <span class="cesta-fin-resultado-label">Cuota estimada</span>
                            <span class="cesta-fin-resultado-valor" id="finCuotaValor">—</span>
                            <span class="cesta-fin-resultado-nota">* Orientativo al 6,9% TAE. Sujeto a aprobación.</span>
                        </div>
                    </div>
                    <div class="cesta-login-aviso" id="cestaLoginAviso" style="display:none">
                        <span class="material-symbols-outlined">lock</span>
                        <div>
                            <p>Necesitas iniciar sesión para confirmar la compra.</p>
                            <a href="login.php?redirect=cesta.php" class="cesta-login-enlace">Iniciar sesión o crear cuenta →</a>
                        </div>
                    </div>
                    <div class="cesta-msg-error" id="cestaMsgError" style="display:none"></div>
                    <button class="cesta-btn-confirmar" id="btnConfirmar" type="button">
                        <span class="material-symbols-outlined">check_circle</span>
                        <span id="btnConfirmarTexto">Confirmar solicitud</span>
                    </button>
                    <p class="cesta-aviso-legal" id="cestaAvisoLegal">
                        Al confirmar, un asesor de Calderón Drive se pondrá en contacto contigo. No se realiza ningún cargo inmediato.
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>

<script>
    window.CALDERON = {
        logueado:  <?= isset($_SESSION['id_usuario']) ? 'true' : 'false' ?>,
        idCliente: <?= isset($_SESSION['id_cliente']) ? (int)$_SESSION['id_cliente'] : 'null' ?>,
        email:     <?= isset($_SESSION['email']) ? json_encode($_SESSION['email']) : 'null' ?>,
        ajaxUrl:   '<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>'
    };
</script>
<script src="../../public/js/nav.js"></script>
<script src="../../public/js/bocadilloUsuario.js"></script>
<script src="../../public/js/cesta.js"></script>
</body>
</html>
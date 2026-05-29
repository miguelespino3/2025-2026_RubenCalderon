<?php
session_start();
require_once __DIR__ . '/../../config/conexion.php';

if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

try {
    $totalVehiculos         = $conexion->query("SELECT COUNT(*) FROM vehiculo")->fetchColumn();
    $disponibles            = $conexion->query("SELECT COUNT(*) FROM vehiculo WHERE estado = 'disponible'")->fetchColumn();
    $reservados             = $conexion->query("SELECT COUNT(*) FROM vehiculo WHERE estado = 'reservado'")->fetchColumn();
    $vendidos               = $conexion->query("SELECT COUNT(*) FROM vehiculo WHERE estado = 'vendido'")->fetchColumn();
    $citasPendientes        = $conexion->query("SELECT COUNT(*) FROM cita WHERE estado_cita = 'pendiente'")->fetchColumn();
    $citasConfirmadas       = $conexion->query("SELECT COUNT(*) FROM cita WHERE estado_cita = 'confirmada'")->fetchColumn();
    $comprasPendientes      = $conexion->query("SELECT COUNT(*) FROM compra_vehiculo WHERE estado = 'pendiente'")->fetchColumn();
    $ingresosTotales        = $conexion->query("SELECT COALESCE(SUM(cv.precio),0) FROM compra_vehiculo cv JOIN vehiculo v ON cv.id_vehiculo = v.id_vehiculo WHERE cv.estado = 'completada'")->fetchColumn();
    $mensajesNoLeidos       = $conexion->query("SELECT COUNT(*) FROM contacto WHERE leido = 0")->fetchColumn();
    $totalResenasPendientes = $conexion->query("SELECT COUNT(*) FROM resena WHERE activa = 0")->fetchColumn();
    $comprasEsteMes         = $conexion->query("SELECT COUNT(*) FROM compra_vehiculo WHERE MONTH(fecha)=MONTH(NOW()) AND YEAR(fecha)=YEAR(NOW())")->fetchColumn();
    $citasEsteMes           = $conexion->query("SELECT COUNT(*) FROM cita WHERE MONTH(fecha)=MONTH(NOW()) AND YEAR(fecha)=YEAR(NOW())")->fetchColumn();
    $usuariosEsteMes        = $conexion->query("SELECT COUNT(*) FROM usuario WHERE MONTH(fecha_registro)=MONTH(NOW()) AND YEAR(fecha_registro)=YEAR(NOW())")->fetchColumn();
    $ocupacion              = $totalVehiculos > 0 ? round((($reservados + $vendidos) / $totalVehiculos) * 100) : 0;

    $stmtCompras = $conexion->query("
        SELECT cv.id_compra, cv.id_vehiculo, cv.id_cliente, cv.fecha, cv.precio,
               cv.metodo_pago, cv.entrada, cv.plazo_meses, cv.estado,
               v.marca, v.modelo, v.año, v.imagen,
               u.nombre AS cliente_nombre, u.email AS cliente_email
        FROM compra_vehiculo cv
        JOIN vehiculo v ON cv.id_vehiculo = v.id_vehiculo
        JOIN cliente c ON cv.id_cliente = c.id_cliente
        JOIN usuario u ON c.id_usuario = u.id_usuario
        ORDER BY cv.fecha DESC LIMIT 50
    ");
    $compras = $stmtCompras->fetchAll(PDO::FETCH_ASSOC);

    $stmtCitas = $conexion->query("
        SELECT ci.id_cita, ci.tipo_cita, ci.fecha, ci.hora, ci.estado_cita, ci.notas,
               u.nombre AS cliente_nombre, u.email AS cliente_email
        FROM cita ci
        JOIN cliente c ON ci.id_cliente = c.id_cliente
        JOIN usuario u ON c.id_usuario = u.id_usuario
        ORDER BY ci.fecha DESC, ci.hora DESC LIMIT 50
    ");
    $citas = $stmtCitas->fetchAll(PDO::FETCH_ASSOC);

    $mensajes  = $conexion->query("SELECT * FROM contacto ORDER BY fecha DESC LIMIT 50")->fetchAll(PDO::FETCH_ASSOC);
    $resenas   = $conexion->query("SELECT * FROM resena ORDER BY fecha DESC LIMIT 50")->fetchAll(PDO::FETCH_ASSOC);
    $vehiculos = $conexion->query("SELECT * FROM vehiculo ORDER BY id_vehiculo DESC")->fetchAll(PDO::FETCH_ASSOC);
    $usuarios  = $conexion->query("SELECT id_usuario, nombre, email, rol, fecha_registro, activo FROM usuario ORDER BY fecha_registro DESC")->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die('Error BD: ' . $e->getMessage());
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Panel Admin | Calderón Drive</title>
    <link rel="icon" type="image/png" href="../../../public/img/logoForma.webp" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="stylesheet" href="../../../public/css/fontLocal.css">
    <link rel="stylesheet" href="../../../public/css/admin.css">
</head>
<body>

<div class="admin-sidebar-overlay" id="sidebarOverlay"></div>

<header class="admin-topbar">
    <div style="display:flex;align-items:center;gap:1rem;">
        <button class="admin-menu-toggle" id="menuToggle" type="button">
            <span class="material-symbols-outlined">menu</span>
        </button>
        <a href="../inicio.php" class="admin-topbar-logo">
            <img src="../../../public/img/logoForma.webp" alt="Logo" />
            <span>Calderón Drive</span>
        </a>
        <span class="admin-topbar-badge">
            <span class="material-symbols-outlined" style="font-size:12px;">shield</span>
            Panel Admin
        </span>
    </div>
    <div class="admin-topbar-derecha">
        <div class="admin-topbar-usuario">Bienvenido, <strong><?= htmlspecialchars($_SESSION['nombre']) ?></strong></div>
        <a href="../../../app/controllers/logout.php" class="admin-btn-salir">
            <span class="material-symbols-outlined">logout</span>Salir
        </a>
    </div>
</header>

<div class="admin-layout">

    <aside class="admin-sidebar" id="adminSidebar">
        <div class="admin-sidebar-seccion">
            <span class="admin-sidebar-label">Principal</span>
            <button class="admin-nav-item activo" data-seccion="dashboard">
                <span class="material-symbols-outlined">dashboard</span><span>Dashboard</span>
            </button>
        </div>
        <div class="admin-sidebar-sep"></div>
        <div class="admin-sidebar-seccion">
            <span class="admin-sidebar-label">Gestión</span>
            <button class="admin-nav-item" data-seccion="compras">
                <span class="material-symbols-outlined">shopping_bag</span><span>Compras</span>
                <?php if ($comprasPendientes > 0): ?><span class="admin-nav-badge"><?= $comprasPendientes ?></span><?php endif; ?>
            </button>
            <button class="admin-nav-item" data-seccion="citas">
                <span class="material-symbols-outlined">calendar_month</span><span>Citas</span>
                <?php if ($citasPendientes > 0): ?><span class="admin-nav-badge"><?= $citasPendientes ?></span><?php endif; ?>
            </button>
            <button class="admin-nav-item" data-seccion="vehiculos">
                <span class="material-symbols-outlined">directions_car</span><span>Vehículos</span>
            </button>
            <button class="admin-nav-item" data-seccion="usuarios">
                <span class="material-symbols-outlined">group</span><span>Usuarios</span>
            </button>
        </div>
        <div class="admin-sidebar-sep"></div>
        <div class="admin-sidebar-seccion">
            <span class="admin-sidebar-label">Comunicación</span>
            <button class="admin-nav-item" data-seccion="mensajes">
                <span class="material-symbols-outlined">mail</span><span>Mensajes</span>
                <?php if ($mensajesNoLeidos > 0): ?><span class="admin-nav-badge"><?= $mensajesNoLeidos ?></span><?php endif; ?>
            </button>
            <button class="admin-nav-item" data-seccion="resenas">
                <span class="material-symbols-outlined">star</span><span>Reseñas</span>
                <?php if ($totalResenasPendientes > 0): ?><span class="admin-nav-badge"><?= $totalResenasPendientes ?></span><?php endif; ?>
            </button>
        </div>
        <div class="admin-sidebar-sep"></div>
        <div class="admin-sidebar-seccion">
            <a href="../inicio.php" class="admin-nav-item">
                <span class="material-symbols-outlined">open_in_new</span><span>Ver web</span>
            </a>
        </div>
    </aside>

    <main class="admin-contenido">

        <!-- ======================== DASHBOARD ======================== -->
        <section class="admin-seccion activa" id="sec-dashboard">
            <div class="admin-seccion-header">
                <div>
                    <h1 class="admin-seccion-titulo">Dashboard</h1>
                    <p class="admin-seccion-subtitulo">Resumen general · <?= date('d \d\e F \d\e Y') ?></p>
                </div>
            </div>

            <div class="dash-kpi-label">
                <span class="material-symbols-outlined">notifications_active</span>
                Requieren atención
            </div>
            <div class="admin-metricas dash-metricas-urgentes">
                <div class="admin-metrica <?= $comprasPendientes > 0 ? 'dash-kpi--alerta' : '' ?>">
                    <div class="admin-metrica-header">
                        <div class="admin-metrica-icono" style="background:rgba(251,191,36,0.12);color:#fbbf24;width:40px;height:40px;border-radius:0.65rem;display:flex;align-items:center;justify-content:center;">
                            <span class="material-symbols-outlined">shopping_bag</span>
                        </div>
                        <?php if ($comprasPendientes > 0): ?><span class="dash-kpi-urgente-dot"></span><?php endif; ?>
                    </div>
                    <div class="admin-metrica-valor"><?= $comprasPendientes ?></div>
                    <div class="admin-metrica-label">Compras pendientes</div>
                    <div class="dash-kpi-contexto"><?= $comprasEsteMes ?> solicitudes este mes</div>
                </div>
                <div class="admin-metrica <?= $citasPendientes > 0 ? 'dash-kpi--alerta' : '' ?>">
                    <div class="admin-metrica-header">
                        <div class="admin-metrica-icono admin-metrica-icono--azul">
                            <span class="material-symbols-outlined">calendar_month</span>
                        </div>
                        <?php if ($citasPendientes > 0): ?><span class="dash-kpi-urgente-dot"></span><?php endif; ?>
                    </div>
                    <div class="admin-metrica-valor"><?= $citasPendientes ?></div>
                    <div class="admin-metrica-label">Citas pendientes</div>
                    <div class="dash-kpi-contexto"><?= $citasEsteMes ?> citas este mes</div>
                </div>
                <div class="admin-metrica <?= $mensajesNoLeidos > 0 ? 'dash-kpi--alerta' : '' ?>">
                    <div class="admin-metrica-header">
                        <div class="admin-metrica-icono admin-metrica-icono--verde">
                            <span class="material-symbols-outlined">mail</span>
                        </div>
                        <?php if ($mensajesNoLeidos > 0): ?><span class="dash-kpi-urgente-dot"></span><?php endif; ?>
                    </div>
                    <div class="admin-metrica-valor"><?= $mensajesNoLeidos ?></div>
                    <div class="admin-metrica-label">Mensajes sin leer</div>
                    <div class="dash-kpi-contexto"><?= $mensajesNoLeidos > 0 ? 'Pendientes de respuesta' : 'Todo al día ✓' ?></div>
                </div>
                <div class="admin-metrica <?= $totalResenasPendientes > 0 ? 'dash-kpi--alerta' : '' ?>">
                    <div class="admin-metrica-header">
                        <div class="admin-metrica-icono admin-metrica-icono--dorado">
                            <span class="material-symbols-outlined">star</span>
                        </div>
                        <?php if ($totalResenasPendientes > 0): ?><span class="dash-kpi-urgente-dot"></span><?php endif; ?>
                    </div>
                    <div class="admin-metrica-valor"><?= $totalResenasPendientes ?></div>
                    <div class="admin-metrica-label">Reseñas por aprobar</div>
                    <div class="dash-kpi-contexto"><?= $totalResenasPendientes > 0 ? 'Pendientes de publicar' : 'Sin pendientes ✓' ?></div>
                </div>
            </div>

            <div class="dash-kpi-label" style="margin-top:0.5rem">
                <span class="material-symbols-outlined">insights</span>
                Estado del negocio
            </div>
            <div class="admin-metricas">
                <div class="admin-metrica">
                    <div class="admin-metrica-header">
                        <div class="admin-metrica-icono admin-metrica-icono--dorado">
                            <span class="material-symbols-outlined">directions_car</span>
                        </div>
                    </div>
                    <div class="admin-metrica-valor"><?= $disponibles ?></div>
                    <div class="admin-metrica-label">Vehículos disponibles</div>
                    <div class="dash-kpi-contexto"><?= $ocupacion ?>% del catálogo ocupado</div>
                    <div class="dash-barra-wrap"><div class="dash-barra-fill" style="width:<?= $ocupacion ?>%;background:var(--admin-dorado)"></div></div>
                </div>
                <div class="admin-metrica">
                    <div class="admin-metrica-icono admin-metrica-icono--verde" style="margin-bottom:0.5rem">
                        <span class="material-symbols-outlined">check_circle</span>
                    </div>
                    <div class="admin-metrica-valor"><?= $vendidos ?></div>
                    <div class="admin-metrica-label">Vehículos vendidos</div>
                    <div class="dash-kpi-contexto"><?= $totalVehiculos > 0 ? round(($vendidos / $totalVehiculos) * 100) : 0 ?>% del total</div>
                    <div class="dash-barra-wrap"><div class="dash-barra-fill" style="width:<?= $totalVehiculos > 0 ? round(($vendidos / $totalVehiculos) * 100) : 0 ?>%;background:var(--admin-verde)"></div></div>
                </div>
                <div class="admin-metrica">
                    <div class="admin-metrica-icono admin-metrica-icono--azul" style="margin-bottom:0.5rem">
                        <span class="material-symbols-outlined">people</span>
                    </div>
                    <div class="admin-metrica-valor"><?= count($usuarios) ?></div>
                    <div class="admin-metrica-label">Usuarios registrados</div>
                    <div class="dash-kpi-contexto">+<?= $usuariosEsteMes ?> este mes</div>
                </div>
                <div class="admin-metrica">
                    <div class="admin-metrica-icono admin-metrica-icono--verde" style="margin-bottom:0.5rem">
                        <span class="material-symbols-outlined">euro</span>
                    </div>
                    <div class="admin-metrica-valor" style="font-size:1.3rem"><?= number_format($ingresosTotales, 0, ',', '.') ?> €</div>
                    <div class="admin-metrica-label">Ingresos confirmados</div>
                    <div class="dash-kpi-contexto">Compras completadas</div>
                </div>
            </div>

            <?php
            $ultimasCompras = array_slice(array_filter($compras, fn($c) => $c['estado'] === 'pendiente'), 0, 5);
            $ultimasCitas   = array_slice(array_filter($citas,   fn($c) => $c['estado_cita'] === 'pendiente'), 0, 5);
            ?>
            <div class="dash-grid-inferior">
                <div class="dash-panel">
                    <div class="dash-panel-header">
                        <div class="dash-panel-titulo">
                            <span class="material-symbols-outlined">shopping_bag</span>
                            Compras pendientes
                            <?php if ($comprasPendientes > 0): ?><span class="admin-nav-badge" style="margin-left:0.35rem"><?= $comprasPendientes ?></span><?php endif; ?>
                        </div>
                        <button class="admin-btn admin-btn--secundario admin-btn--sm" onclick="document.querySelector('[data-seccion=compras]').click()">Ver todas</button>
                    </div>
                    <?php if (empty($ultimasCompras)): ?>
                    <div class="dash-vacio"><span class="material-symbols-outlined">check_circle</span><p>Sin compras pendientes</p></div>
                    <?php else: ?>
                    <div class="admin-tabla-wrapper" style="border:none;border-radius:0;background:transparent">
                        <table class="admin-tabla" style="min-width:0">
                            <thead><tr><th>Cliente</th><th>Vehículo</th><th>Importe</th><th>Método</th><th></th></tr></thead>
                            <tbody>
                            <?php foreach ($ultimasCompras as $c): ?>
                            <tr>
                                <td>
                                    <strong style="font-size:0.8rem"><?= htmlspecialchars($c['cliente_nombre']) ?></strong>
                                    <span style="display:block;font-size:0.68rem;color:var(--admin-texto-suave)"><?= date('d/m/Y', strtotime($c['fecha'])) ?></span>
                                </td>
                                <td style="font-size:0.78rem"><?= htmlspecialchars($c['marca'].' '.$c['modelo']) ?></td>
                                <td style="color:var(--admin-dorado);font-weight:700;font-size:0.78rem;white-space:nowrap"><?= number_format($c['precio'], 0, ',', '.') ?> €</td>
                                <td><span class="admin-badge admin-badge--<?= $c['metodo_pago'] ?>" style="font-size:0.58rem"><?= ucfirst($c['metodo_pago']) ?></span></td>
                                <td>
                                    <button class="admin-btn admin-btn--verde admin-btn--sm btn-confirmar-compra"
                                            data-id="<?= $c['id_compra'] ?>"
                                            data-vehiculo="<?= htmlspecialchars($c['marca'].' '.$c['modelo']) ?>"
                                            data-cliente="<?= htmlspecialchars($c['cliente_nombre']) ?>"
                                            data-email="<?= htmlspecialchars($c['cliente_email']) ?>"
                                            style="padding:0.2rem 0.5rem;min-height:0;font-size:0.62rem">
                                        <span class="material-symbols-outlined" style="font-size:13px">check</span>Confirmar
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="dash-panel">
                    <div class="dash-panel-header">
                        <div class="dash-panel-titulo">
                            <span class="material-symbols-outlined">calendar_month</span>
                            Citas pendientes
                            <?php if ($citasPendientes > 0): ?><span class="admin-nav-badge" style="margin-left:0.35rem"><?= $citasPendientes ?></span><?php endif; ?>
                        </div>
                        <button class="admin-btn admin-btn--secundario admin-btn--sm" onclick="document.querySelector('[data-seccion=citas]').click()">Ver todas</button>
                    </div>
                    <?php if (empty($ultimasCitas)): ?>
                    <div class="dash-vacio"><span class="material-symbols-outlined">check_circle</span><p>Sin citas pendientes</p></div>
                    <?php else: ?>
                    <div class="admin-tabla-wrapper" style="border:none;border-radius:0;background:transparent">
                        <table class="admin-tabla" style="min-width:0">
                            <thead><tr><th>Cliente</th><th>Servicio</th><th>Fecha</th><th>Hora</th><th></th></tr></thead>
                            <tbody>
                            <?php foreach ($ultimasCitas as $c): ?>
                            <tr>
                                <td>
                                    <strong style="font-size:0.8rem"><?= htmlspecialchars($c['cliente_nombre']) ?></strong>
                                    <span style="display:block;font-size:0.68rem;color:var(--admin-texto-suave)"><?= htmlspecialchars($c['cliente_email']) ?></span>
                                </td>
                                <td style="font-size:0.78rem"><?= htmlspecialchars($c['tipo_cita']) ?></td>
                                <td style="font-size:0.78rem;white-space:nowrap"><?= date('d/m/Y', strtotime($c['fecha'])) ?></td>
                                <td style="font-size:0.78rem"><?= substr($c['hora'], 0, 5) ?></td>
                                <td>
                                    <button class="admin-btn admin-btn--verde admin-btn--sm btn-confirmar-cita"
                                            data-id="<?= $c['id_cita'] ?>"
                                            data-cliente="<?= htmlspecialchars($c['cliente_nombre']) ?>"
                                            data-servicio="<?= htmlspecialchars($c['tipo_cita']) ?>"
                                            data-fecha="<?= date('d/m/Y', strtotime($c['fecha'])) ?>"
                                            data-hora="<?= substr($c['hora'], 0, 5) ?>"
                                            style="padding:0.2rem 0.5rem;min-height:0;font-size:0.62rem">
                                        <span class="material-symbols-outlined" style="font-size:13px">check</span>Confirmar
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <?php
            $actividad = [];
            foreach (array_slice($compras, 0, 6) as $c) {
                $actividad[] = ['tipo' => 'compra', 'texto' => $c['cliente_nombre'].' solicitó compra de '.$c['marca'].' '.$c['modelo'], 'estado' => $c['estado'], 'fecha' => $c['fecha'], 'icono' => 'shopping_bag'];
            }
            foreach (array_slice($citas, 0, 6) as $c) {
                $actividad[] = ['tipo' => 'cita', 'texto' => $c['cliente_nombre'].' · '.$c['tipo_cita'], 'estado' => $c['estado_cita'], 'fecha' => $c['fecha'].' '.$c['hora'], 'icono' => 'calendar_month'];
            }
            usort($actividad, fn($a, $b) => strtotime($b['fecha']) - strtotime($a['fecha']));
            $actividad = array_slice($actividad, 0, 8);
            ?>
            <div class="dash-kpi-label" style="margin-top:1.5rem">
                <span class="material-symbols-outlined">history</span>
                Actividad reciente
            </div>
            <div class="dash-panel">
                <?php if (empty($actividad)): ?>
                <div class="dash-vacio"><span class="material-symbols-outlined">history</span><p>Sin actividad reciente</p></div>
                <?php else: ?>
                <div class="dash-timeline">
                    <?php foreach ($actividad as $a):
                        $colorIcono  = $a['tipo'] === 'compra' ? 'var(--admin-amarillo)' : 'var(--admin-azul)';
                        $bgIcono     = $a['tipo'] === 'compra' ? 'rgba(251,191,36,0.12)' : 'rgba(96,165,250,0.12)';
                        $badgeClass  = match($a['estado']) {
                            'pendiente'               => 'admin-badge--pendiente',
                            'completada','confirmada' => 'admin-badge--confirmado',
                            'cancelada'               => 'admin-badge--cancelado',
                            default                   => 'admin-badge--pendiente',
                        };
                        $estadoLabel = match($a['estado']) {
                            'pendiente'  => 'Pendiente',
                            'completada' => 'Completada',
                            'confirmada' => 'Confirmada',
                            'cancelada'  => 'Cancelada',
                            default      => ucfirst($a['estado']),
                        };
                    ?>
                    <div class="dash-timeline-item">
                        <div class="dash-timeline-icono" style="background:<?= $bgIcono ?>;color:<?= $colorIcono ?>">
                            <span class="material-symbols-outlined"><?= $a['icono'] ?></span>
                        </div>
                        <div class="dash-timeline-contenido">
                            <span class="dash-timeline-texto"><?= htmlspecialchars($a['texto']) ?></span>
                            <span class="dash-timeline-fecha"><?= date('d/m/Y H:i', strtotime($a['fecha'])) ?></span>
                        </div>
                        <span class="admin-badge <?= $badgeClass ?>" style="font-size:0.58rem;flex-shrink:0"><?= $estadoLabel ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- ======================== COMPRAS ======================== -->
        <section class="admin-seccion" id="sec-compras">
            <div class="admin-seccion-header">
                <div>
                    <h1 class="admin-seccion-titulo">Gestión de Compras</h1>
                    <p class="admin-seccion-subtitulo">Confirma o cancela las solicitudes de compra</p>
                </div>
            </div>
            <div class="admin-filtros">
                <div class="admin-input-buscar">
                    <span class="material-symbols-outlined">search</span>
                    <input type="text" id="buscadorCompras" placeholder="Buscar por cliente o vehículo..." />
                </div>
                <select class="admin-select" id="filtroEstadoCompras">
                    <option value="">Todos los estados</option>
                    <option value="pendiente">Pendiente</option>
                    <option value="completada">Completada</option>
                    <option value="cancelada">Cancelada</option>
                </select>
                <select class="admin-select" id="filtroMetodoPago">
                    <option value="">Todos los métodos</option>
                    <option value="financiacion">Financiación</option>
                    <option value="transferencia">Transferencia</option>
                    <option value="contado">Contado</option>
                </select>
            </div>
            <div id="listaCompras">
            <?php if (empty($compras)): ?>
            <div class="admin-sin-datos"><span class="material-symbols-outlined">inbox</span><p>No hay compras registradas</p></div>
            <?php else: foreach ($compras as $c): ?>
            <div class="admin-compra-card"
                 data-cliente="<?= strtolower($c['cliente_nombre']) ?>"
                 data-vehiculo="<?= strtolower($c['marca'].' '.$c['modelo']) ?>"
                 data-estado="<?= $c['estado'] ?>"
                 data-metodo="<?= $c['metodo_pago'] ?>">
                <div class="admin-compra-header">
                    <div>
                        <strong style="font-size:0.85rem"><?= htmlspecialchars($c['cliente_nombre']) ?></strong>
                        <span style="font-size:0.72rem;color:var(--admin-texto-suave);margin-left:0.5rem"><?= htmlspecialchars($c['cliente_email']) ?></span>
                        <span style="font-size:0.68rem;color:var(--admin-texto-suave);display:block;margin-top:0.15rem"><?= date('d/m/Y H:i', strtotime($c['fecha'])) ?></span>
                    </div>
                    <div style="display:flex;gap:0.5rem;align-items:center;flex-wrap:wrap">
                        <span class="admin-badge admin-badge--<?= $c['metodo_pago'] ?>"><?= ucfirst($c['metodo_pago']) ?></span>
                        <span class="admin-badge admin-badge--<?= $c['estado'] ?>"><?= ucfirst($c['estado']) ?></span>
                    </div>
                </div>
                <div class="admin-compra-body">
                    <div class="admin-compra-img"><img src="<?= htmlspecialchars($c['imagen'] ?? '') ?>" alt="" /></div>
                    <div class="admin-compra-info">
                        <span class="admin-compra-vehiculo"><?= htmlspecialchars($c['marca'].' '.$c['modelo']) ?></span>
                        <span class="admin-compra-modelo"><?= $c['año'] ?></span>
                        <span class="admin-compra-precio"><?= number_format($c['precio'], 0, ',', '.') ?> €</span>
                        <?php if ($c['metodo_pago'] === 'financiacion'): ?>
                        <span style="font-size:0.72rem;color:var(--admin-texto-suave)">Entrada: <?= number_format($c['entrada'] ?? 0, 0, ',', '.') ?> € · Plazo: <?= $c['plazo_meses'] ?? 0 ?> meses</span>
                        <?php endif; ?>
                    </div>
                    <?php if ($c['estado'] === 'pendiente'): ?>
                    <div class="admin-compra-acciones">
                        <button class="admin-btn admin-btn--verde admin-btn--sm btn-confirmar-compra"
                                data-id="<?= $c['id_compra'] ?>"
                                data-vehiculo="<?= htmlspecialchars($c['marca'].' '.$c['modelo']) ?>"
                                data-cliente="<?= htmlspecialchars($c['cliente_nombre']) ?>"
                                data-email="<?= htmlspecialchars($c['cliente_email']) ?>">
                            <span class="material-symbols-outlined">check_circle</span>Confirmar
                        </button>
                        <button class="admin-btn admin-btn--rojo admin-btn--sm btn-cancelar-compra"
                                data-id="<?= $c['id_compra'] ?>"
                                data-vehiculo="<?= htmlspecialchars($c['marca'].' '.$c['modelo']) ?>">
                            <span class="material-symbols-outlined">cancel</span>Cancelar
                        </button>
                    </div>
                    <?php else: ?>
                    <div class="admin-compra-acciones">
                        <span style="font-size:0.72rem;color:var(--admin-texto-suave)"><?= $c['estado'] === 'completada' ? '✓ Completada' : '✗ Cancelada' ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; endif; ?>
            </div>
        </section>

        <!-- ======================== CITAS ======================== -->
        <section class="admin-seccion" id="sec-citas">
            <div class="admin-seccion-header">
                <div>
                    <h1 class="admin-seccion-titulo">Gestión de Citas</h1>
                    <p class="admin-seccion-subtitulo">Confirma o cancela las citas solicitadas</p>
                </div>
            </div>
            <div class="admin-filtros">
                <div class="admin-input-buscar">
                    <span class="material-symbols-outlined">search</span>
                    <input type="text" id="buscadorCitas" placeholder="Buscar por cliente o servicio..." />
                </div>
                <select class="admin-select" id="filtroEstadoCitas">
                    <option value="">Todos los estados</option>
                    <option value="pendiente">Pendiente</option>
                    <option value="confirmada">Confirmada</option>
                    <option value="cancelada">Cancelada</option>
                </select>
            </div>
            <div class="admin-tabla-wrapper">
                <table class="admin-tabla" id="tablaCitas">
                    <thead>
                        <tr><th>Cliente</th><th>Servicio</th><th>Fecha</th><th>Hora</th><th>Estado</th><th>Acciones</th></tr>
                    </thead>
                    <tbody>
                    <?php if (empty($citas)): ?>
                    <tr><td colspan="6" style="text-align:center;padding:3rem;color:var(--admin-texto-suave)">No hay citas registradas</td></tr>
                    <?php else: foreach ($citas as $c): ?>
                    <tr data-cliente="<?= strtolower($c['cliente_nombre']) ?>"
                        data-servicio="<?= strtolower($c['tipo_cita']) ?>"
                        data-estado="<?= $c['estado_cita'] ?>">
                        <td>
                            <strong><?= htmlspecialchars($c['cliente_nombre']) ?></strong>
                            <span style="display:block;font-size:0.72rem;color:var(--admin-texto-suave)"><?= htmlspecialchars($c['cliente_email']) ?></span>
                        </td>
                        <td><?= htmlspecialchars($c['tipo_cita']) ?></td>
                        <td><?= date('d/m/Y', strtotime($c['fecha'])) ?></td>
                        <td><?= substr($c['hora'], 0, 5) ?></td>
                        <td><span class="admin-badge admin-badge--<?= $c['estado_cita'] ?>"><?= ucfirst($c['estado_cita']) ?></span></td>
                        <td>
                            <?php if ($c['estado_cita'] === 'pendiente'): ?>
                            <div style="display:flex;gap:0.4rem">
                                <button class="admin-btn admin-btn--verde admin-btn--sm btn-confirmar-cita"
                                        data-id="<?= $c['id_cita'] ?>"
                                        data-cliente="<?= htmlspecialchars($c['cliente_nombre']) ?>"
                                        data-servicio="<?= htmlspecialchars($c['tipo_cita']) ?>"
                                        data-fecha="<?= date('d/m/Y', strtotime($c['fecha'])) ?>"
                                        data-hora="<?= substr($c['hora'], 0, 5) ?>">
                                    <span class="material-symbols-outlined">check</span>Confirmar
                                </button>
                                <button class="admin-btn admin-btn--rojo admin-btn--sm btn-cancelar-cita"
                                        data-id="<?= $c['id_cita'] ?>"
                                        data-cliente="<?= htmlspecialchars($c['cliente_nombre']) ?>"
                                        data-servicio="<?= htmlspecialchars($c['tipo_cita']) ?>"
                                        data-fecha="<?= date('d/m/Y', strtotime($c['fecha'])) ?>"
                                        data-hora="<?= substr($c['hora'], 0, 5) ?>">
                                    <span class="material-symbols-outlined">close</span>Cancelar
                                </button>
                            </div>
                            <?php else: ?>
                            <span style="font-size:0.72rem;color:var(--admin-texto-suave)">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- ======================== VEHÍCULOS ======================== -->
        <section class="admin-seccion" id="sec-vehiculos">
            <div class="admin-seccion-header">
                <div>
                    <h1 class="admin-seccion-titulo">Gestión de Vehículos</h1>
                    <p class="admin-seccion-subtitulo">Administra el catálogo</p>
                </div>
                <button class="admin-btn admin-btn--primario" id="btnNuevoVehiculo">
                    <span class="material-symbols-outlined">add</span>Añadir vehículo
                </button>
            </div>
            <div class="admin-filtros">
                <div class="admin-input-buscar">
                    <span class="material-symbols-outlined">search</span>
                    <input type="text" id="buscadorVehiculos" placeholder="Buscar por marca o modelo..." />
                </div>
                <select class="admin-select" id="filtroEstadoVehiculos">
                    <option value="">Todos los estados</option>
                    <option value="disponible">Disponible</option>
                    <option value="reservado">Reservado</option>
                    <option value="vendido">Vendido</option>
                </select>
            </div>
            <div class="admin-vehiculos-grid" id="gridVehiculos">
            <?php foreach ($vehiculos as $v): ?>
            <div class="admin-vehiculo-card"
                 data-marca="<?= strtolower($v['marca']) ?>"
                 data-modelo="<?= strtolower($v['modelo']) ?>"
                 data-estado="<?= $v['estado'] ?>">
                <div class="admin-vehiculo-img"><img src="<?= htmlspecialchars($v['imagen'] ?? '') ?>" alt="" /></div>
                <div class="admin-vehiculo-info">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:0.35rem">
                        <div>
                            <div class="admin-vehiculo-marca"><?= htmlspecialchars($v['marca']) ?></div>
                            <div class="admin-vehiculo-modelo"><?= htmlspecialchars($v['modelo']) ?> · <?= $v['año'] ?></div>
                        </div>
                        <span class="admin-badge admin-badge--<?= $v['estado'] ?>"><?= ucfirst($v['estado']) ?></span>
                    </div>
                    <div class="admin-vehiculo-precio"><?= number_format($v['precio'], 0, ',', '.') ?> €</div>
                </div>
                <div class="admin-vehiculo-acciones">
                    <button class="admin-btn admin-btn--secundario admin-btn--sm btn-editar-vehiculo"
                            data-id="<?= $v['id_vehiculo'] ?>"
                            data-marca="<?= htmlspecialchars($v['marca']) ?>"
                            data-modelo="<?= htmlspecialchars($v['modelo']) ?>"
                            data-año="<?= $v['año'] ?>"
                            data-precio="<?= $v['precio'] ?>"
                            data-combustible="<?= htmlspecialchars($v['combustible']) ?>"
                            data-tipo="<?= htmlspecialchars($v['tipo']) ?>"
                            data-km="<?= $v['km'] ?>"
                            data-estado="<?= $v['estado'] ?>"
                            data-transmision="<?= htmlspecialchars($v['transmision']) ?>"
                            data-imagen="<?= htmlspecialchars($v['imagen'] ?? '') ?>"
                            data-imagen2="<?= htmlspecialchars($v['imagen2'] ?? '') ?>"
                            data-imagen3="<?= htmlspecialchars($v['imagen3'] ?? '') ?>"
                            data-imagen4="<?= htmlspecialchars($v['imagen4'] ?? '') ?>"
                            data-descripcion="<?= htmlspecialchars($v['descripcion'] ?? '') ?>"
                            data-potencia="<?= $v['potencia_cv'] ?>"
                            data-puertas="<?= $v['puertas'] ?>"
                            data-plazas="<?= $v['plazas'] ?>"
                            data-color="<?= htmlspecialchars($v['color'] ?? '') ?>"
                            data-dgt="<?= htmlspecialchars($v['etiqueta_dgt'] ?? '') ?>"
                            data-garantia="<?= $v['garantia_meses'] ?>">
                        <span class="material-symbols-outlined">edit</span>Editar
                    </button>
                    <button class="admin-btn admin-btn--rojo admin-btn--sm btn-eliminar-vehiculo"
                            data-id="<?= $v['id_vehiculo'] ?>"
                            data-nombre="<?= htmlspecialchars($v['marca'].' '.$v['modelo']) ?>">
                        <span class="material-symbols-outlined">delete</span>Eliminar
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
            </div>
        </section>

        <!-- ======================== USUARIOS ======================== -->
        <section class="admin-seccion" id="sec-usuarios">
            <div class="admin-seccion-header">
                <div>
                    <h1 class="admin-seccion-titulo">Usuarios</h1>
                    <p class="admin-seccion-subtitulo">Clientes y administradores registrados</p>
                </div>
            </div>
            <div class="admin-filtros">
                <div class="admin-input-buscar">
                    <span class="material-symbols-outlined">search</span>
                    <input type="text" id="buscadorUsuarios" placeholder="Buscar por nombre o email..." />
                </div>
                <select class="admin-select" id="filtroRol">
                    <option value="">Todos los roles</option>
                    <option value="cliente">Clientes</option>
                    <option value="admin">Administradores</option>
                </select>
            </div>
            <div class="admin-tabla-wrapper">
                <table class="admin-tabla" id="tablaUsuarios">
                    <thead>
                        <tr><th>Nombre</th><th>Email</th><th>Rol</th><th>Registro</th><th>Estado</th><th></th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($usuarios as $u): ?>
                    <tr data-nombre="<?= strtolower($u['nombre']) ?>"
                        data-email="<?= strtolower($u['email']) ?>"
                        data-rol="<?= $u['rol'] ?>">
                        <td><strong><?= htmlspecialchars($u['nombre']) ?></strong></td>
                        <td style="color:var(--admin-texto-suave)"><?= htmlspecialchars($u['email']) ?></td>
                        <td>
                            <span class="admin-badge <?= $u['rol'] === 'admin' ? 'admin-badge--confirmado' : 'admin-badge--pendiente' ?>">
                                <?= ucfirst($u['rol']) ?>
                            </span>
                        </td>
                        <td style="color:var(--admin-texto-suave);font-size:0.78rem"><?= date('d/m/Y', strtotime($u['fecha_registro'])) ?></td>
                        <td>
                            <span class="admin-badge <?= $u['activo'] ? 'admin-badge--confirmado' : 'admin-badge--cancelado' ?>">
                                <?= $u['activo'] ? 'Activo' : 'Inactivo' ?>
                            </span>
                        </td>
                    <td>
                        <?php if ($u['id_usuario'] !== $_SESSION['id_usuario']): ?>
                            <button class="admin-btn admin-btn--rojo admin-btn--sm btn-eliminar-usuario"
                                    data-id="<?= $u['id_usuario'] ?>"
                                    data-nombre="<?= htmlspecialchars($u['nombre']) ?>"
                                    data-rol="<?= $u['rol'] ?>">
                                <span class="material-symbols-outlined">delete</span>Eliminar
                            </button>
                            <?php else: ?>
                            <span style="font-size:0.72rem;color:var(--admin-texto-suave)">Tú</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- ======================== MENSAJES ======================== -->
        <section class="admin-seccion" id="sec-mensajes">
            <div class="admin-seccion-header">
                <div>
                    <h1 class="admin-seccion-titulo">Mensajes de Contacto</h1>
                    <p class="admin-seccion-subtitulo">Mensajes recibidos desde el formulario</p>
                </div>
            </div>
            <?php if (empty($mensajes)): ?>
            <div class="admin-sin-datos"><span class="material-symbols-outlined">mail</span><p>No hay mensajes</p></div>
            <?php else: foreach ($mensajes as $m): ?>
            <div class="admin-mensaje-card <?= !$m['leido'] ? 'no-leido' : '' ?>"
                 style="cursor:pointer"
                 data-id="<?= $m['id_contacto'] ?>"
                 data-nombre="<?= htmlspecialchars($m['nombre']) ?>"
                 data-email="<?= htmlspecialchars($m['email']) ?>"
                 data-asunto="<?= htmlspecialchars($m['asunto']) ?>"
                 data-fecha="<?= date('d/m/Y H:i', strtotime($m['fecha'])) ?>"
                 data-leido="<?= $m['leido'] ? '1' : '0' ?>"
                 data-mensaje="<?= htmlspecialchars($m['mensaje']) ?>">
                <div class="admin-mensaje-header">
                    <div>
                        <div class="admin-mensaje-remitente"><?= htmlspecialchars($m['nombre']) ?></div>
                        <div class="admin-mensaje-email"><?= htmlspecialchars($m['email']) ?></div>
                    </div>
                    <div style="display:flex;align-items:center;gap:0.75rem">
                        <div class="admin-mensaje-fecha"><?= date('d/m/Y H:i', strtotime($m['fecha'])) ?></div>
                        <?php if (!$m['leido']): ?>
                        <span class="admin-badge admin-badge--pendiente">Nuevo</span>
                        <?php endif; ?>
                        <span class="material-symbols-outlined" style="font-size:18px;color:var(--admin-texto-suave)">chevron_right</span>
                    </div>
                </div>
                <div class="admin-mensaje-asunto"><?= htmlspecialchars($m['asunto']) ?></div>
                <div class="admin-mensaje-preview"><?= htmlspecialchars(mb_strimwidth($m['mensaje'], 0, 120, '...')) ?></div>
            </div>
            <?php endforeach; endif; ?>
        </section>

        <!-- ======================== RESEÑAS ======================== -->
        <section class="admin-seccion" id="sec-resenas">
            <div class="admin-seccion-header">
                <div>
                    <h1 class="admin-seccion-titulo">Reseñas</h1>
                    <p class="admin-seccion-subtitulo">Aprueba o elimina reseñas de clientes</p>
                </div>
            </div>
            <?php if (empty($resenas)): ?>
            <div class="admin-sin-datos"><span class="material-symbols-outlined">star</span><p>No hay reseñas</p></div>
            <?php else: foreach ($resenas as $r): ?>
            <div class="admin-resena-card">
                <div class="admin-resena-header">
                    <div>
                        <div class="admin-resena-autor"><?= htmlspecialchars($r['nombre']) ?></div>
                        <?php if ($r['cargo']): ?>
                        <div style="font-size:0.72rem;color:var(--admin-texto-suave)"><?= htmlspecialchars($r['cargo']) ?></div>
                        <?php endif; ?>
                        <div style="font-size:0.68rem;color:var(--admin-texto-suave)"><?= date('d/m/Y', strtotime($r['fecha'])) ?></div>
                    </div>
                    <div style="display:flex;align-items:center;gap:0.75rem">
                        <div class="admin-resena-estrellas"><?= str_repeat('★', $r['estrellas']) . str_repeat('☆', 5 - $r['estrellas']) ?></div>
                        <span class="admin-badge <?= $r['activa'] ? 'admin-badge--confirmado' : 'admin-badge--pendiente' ?>">
                            <?= $r['activa'] ? 'Publicada' : 'Pendiente' ?>
                        </span>
                    </div>
                </div>
                <div class="admin-resena-texto"><?= nl2br(htmlspecialchars($r['texto'])) ?></div>
                <div class="admin-resena-acciones">
                    <?php if (!$r['activa']): ?>
                    <button class="admin-btn admin-btn--verde admin-btn--sm btn-aprobar-resena"
                            data-id="<?= $r['id_resena'] ?>"
                            data-autor="<?= htmlspecialchars($r['nombre']) ?>">
                        <span class="material-symbols-outlined">check</span>Aprobar
                    </button>
                    <?php endif; ?>
                    <button class="admin-btn admin-btn--rojo admin-btn--sm btn-eliminar-resena"
                            data-id="<?= $r['id_resena'] ?>"
                            data-autor="<?= htmlspecialchars($r['nombre']) ?>">
                        <span class="material-symbols-outlined">delete</span>Eliminar
                    </button>
                </div>
            </div>
            <?php endforeach; endif; ?>
        </section>

    </main>
</div>

<!-- ======================== MODALES ======================== -->

<div class="admin-modal-overlay" id="modalConfirmarCompra" style="display:none">
    <div class="admin-modal">
        <h2 class="admin-modal-titulo">Confirmar compra</h2>
        <p class="admin-modal-texto" id="modalConfirmarTexto"></p>
        <div class="admin-msg-ok" id="modalMsgOk" style="display:none"></div>
        <div class="admin-msg-err" id="modalMsgErr" style="display:none"></div>
        <div class="admin-modal-botones">
            <button class="admin-btn admin-btn--secundario" id="modalCancelarCompra">Cancelar</button>
            <button class="admin-btn admin-btn--verde" id="modalConfirmarBtn">
                <span class="material-symbols-outlined">check_circle</span>Confirmar
            </button>
        </div>
    </div>
</div>

<div class="admin-modal-overlay" id="modalCancelarCompraOverlay" style="display:none">
    <div class="admin-modal">
        <h2 class="admin-modal-titulo">Cancelar compra</h2>
        <p class="admin-modal-texto" id="modalCancelarCompraTexto"></p>
        <div class="admin-msg-err" id="modalCancelarMsgErr" style="display:none"></div>
        <div class="admin-modal-botones">
            <button class="admin-btn admin-btn--secundario" id="modalNoCancelarCompra">No, volver</button>
            <button class="admin-btn admin-btn--rojo" id="modalSiCancelarCompra">
                <span class="material-symbols-outlined">cancel</span>Sí, cancelar
            </button>
        </div>
    </div>
</div>

<div class="admin-modal-overlay" id="modalConfirmarCita" style="display:none">
    <div class="admin-modal">
        <h2 class="admin-modal-titulo">Confirmar cita</h2>
        <p class="admin-modal-texto" id="modalConfirmarCitaTexto"></p>
        <div class="admin-msg-ok" id="modalConfirmarCitaMsgOk" style="display:none"></div>
        <div class="admin-msg-err" id="modalConfirmarCitaMsgErr" style="display:none"></div>
        <div class="admin-modal-botones">
            <button class="admin-btn admin-btn--secundario" id="modalCancelarCitaBtn">Cancelar</button>
            <button class="admin-btn admin-btn--verde" id="modalConfirmarCitaBtn">
                <span class="material-symbols-outlined">check</span>Confirmar cita
            </button>
        </div>
    </div>
</div>

<div class="admin-modal-overlay" id="modalCancelarCita" style="display:none">
    <div class="admin-modal">
        <h2 class="admin-modal-titulo">Cancelar cita</h2>
        <p class="admin-modal-texto" id="modalCancelarCitaTexto"></p>
        <div class="admin-msg-err" id="modalCancelarCitaMsgErr" style="display:none"></div>
        <div class="admin-modal-botones">
            <button class="admin-btn admin-btn--secundario" id="modalNoCancelarCita">No, volver</button>
            <button class="admin-btn admin-btn--rojo" id="modalSiCancelarCita">
                <span class="material-symbols-outlined">close</span>Sí, cancelar cita
            </button>
        </div>
    </div>
</div>

<div class="admin-modal-overlay" id="modalEliminarVehiculo" style="display:none">
    <div class="admin-modal">
        <h2 class="admin-modal-titulo">Eliminar vehículo</h2>
        <p class="admin-modal-texto" id="modalEliminarTexto"></p>
        <div class="admin-msg-err" id="modalEliminarMsgErr" style="display:none"></div>
        <div class="admin-modal-botones">
            <button class="admin-btn admin-btn--secundario" id="modalNoEliminar">Cancelar</button>
            <button class="admin-btn admin-btn--rojo" id="modalSiEliminar">
                <span class="material-symbols-outlined">delete</span>Eliminar
            </button>
        </div>
    </div>
</div>

<div class="admin-modal-overlay" id="modalAprobarResena" style="display:none">
    <div class="admin-modal">
        <h2 class="admin-modal-titulo">Aprobar reseña</h2>
        <p class="admin-modal-texto" id="modalAprobarResenaTexto"></p>
        <div class="admin-msg-err" id="modalAprobarResenaMsgErr" style="display:none"></div>
        <div class="admin-modal-botones">
            <button class="admin-btn admin-btn--secundario" id="modalNoAprobarResena">Cancelar</button>
            <button class="admin-btn admin-btn--verde" id="modalSiAprobarResena">
                <span class="material-symbols-outlined">check</span>Aprobar y publicar
            </button>
        </div>
    </div>
</div>

<div class="admin-modal-overlay" id="modalEliminarResena" style="display:none">
    <div class="admin-modal">
        <h2 class="admin-modal-titulo">Eliminar reseña</h2>
        <p class="admin-modal-texto" id="modalEliminarResenaTexto"></p>
        <div class="admin-msg-err" id="modalEliminarResenaMsgErr" style="display:none"></div>
        <div class="admin-modal-botones">
            <button class="admin-btn admin-btn--secundario" id="modalNoEliminarResena">Cancelar</button>
            <button class="admin-btn admin-btn--rojo" id="modalSiEliminarResena">
                <span class="material-symbols-outlined">delete</span>Eliminar reseña
            </button>
        </div>
    </div>
</div>

<div class="admin-modal-overlay" id="modalEliminarUsuario" style="display:none">
    <div class="admin-modal">
        <h2 class="admin-modal-titulo">Eliminar usuario</h2>
        <p class="admin-modal-texto" id="modalEliminarUsuarioTexto"></p>
        <div class="admin-msg-err" id="modalEliminarUsuarioMsgErr" style="display:none"></div>
        <div class="admin-modal-botones">
            <button class="admin-btn admin-btn--secundario" id="modalNoEliminarUsuario">Cancelar</button>
            <button class="admin-btn admin-btn--rojo" id="modalSiEliminarUsuario">
                <span class="material-symbols-outlined">delete</span>Eliminar
            </button>
        </div>
    </div>
</div>

<!-- ======================== MODAL LEER MENSAJE ======================== -->
<div class="admin-modal-overlay" id="modalLeerMensaje" style="display:none">
    <div class="admin-modal" style="max-width:560px;width:100%">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:1.5rem;gap:1rem">
            <div>
                <h2 class="admin-modal-titulo" style="margin:0 0 0.2rem" id="modalMensajeTitulo"></h2>
                <div style="font-size:0.75rem;color:var(--admin-texto-suave)" id="modalMensajeRemitente"></div>
            </div>
            <button id="cerrarModalMensaje" style="background:none;border:none;color:var(--admin-texto-suave);cursor:pointer;font-size:1.25rem;flex-shrink:0;padding:0.2rem">✕</button>
        </div>
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem;padding-bottom:1rem;border-bottom:1px solid var(--admin-borde)">
            <div style="display:flex;align-items:center;gap:0.5rem">
                <span class="material-symbols-outlined" style="font-size:15px;color:var(--admin-dorado)">mail</span>
                <span style="font-size:0.78rem;color:var(--admin-texto-suave)" id="modalMensajeEmail"></span>
            </div>
            <span style="font-size:0.72rem;color:var(--admin-texto-suave)" id="modalMensajeFecha"></span>
        </div>
        <div style="background:rgba(212,160,23,0.06);border:1px solid rgba(212,160,23,0.15);border-radius:0.65rem;padding:0.65rem 1rem;margin-bottom:1.25rem">
            <span style="font-size:0.65rem;font-weight:700;text-transform:uppercase;letter-spacing:0.1em;color:var(--admin-texto-suave)">Asunto</span>
            <p style="margin:0.2rem 0 0;font-size:0.85rem;color:var(--admin-dorado);font-weight:600" id="modalMensajeAsunto"></p>
        </div>
        <div style="background:var(--admin-superficie-2);border:1px solid var(--admin-borde);border-radius:0.65rem;padding:1.25rem;max-height:260px;overflow-y:auto;margin-bottom:1.5rem">
            <p style="font-size:0.85rem;color:var(--admin-texto);line-height:1.75;margin:0;white-space:pre-wrap" id="modalMensajeCuerpo"></p>
        </div>
        <div class="admin-modal-botones" style="justify-content:space-between">
            <button class="admin-btn admin-btn--secundario" id="cerrarModalMensajeBtn">Cerrar</button>
            <button class="admin-btn admin-btn--primario btn-marcar-leido-modal" id="btnMarcarLeidoModal" style="display:none">
                <span class="material-symbols-outlined">mark_email_read</span>
                Marcar como leído
            </button>
        </div>
    </div>
</div>

<!-- ======================== MODAL AÑADIR / EDITAR VEHÍCULO ======================== -->
<div class="admin-modal-overlay" id="modalNuevoVehiculo" style="display:none;overflow-y:auto;align-items:flex-start;padding:1rem">
    <div class="admin-modal" style="max-width:700px;width:100%;margin:2rem auto">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.25rem">
            <h2 class="admin-modal-titulo" style="margin:0">Añadir vehículo</h2>
            <button id="cerrarModalVehiculo" style="background:none;border:none;color:var(--admin-texto-suave);cursor:pointer;font-size:1.25rem">✕</button>
        </div>
        <form id="formNuevoVehiculo">
            <div class="admin-form-grid">
                <div class="admin-form-grupo">
                    <label class="admin-form-label">Marca *</label>
                    <input class="admin-form-input" type="text" name="marca" placeholder="Ej: BMW" required />
                </div>
                <div class="admin-form-grupo">
                    <label class="admin-form-label">Modelo *</label>
                    <input class="admin-form-input" type="text" name="modelo" placeholder="Ej: Serie 3 320d" required />
                </div>
            </div>
            <div class="admin-form-grid">
                <div class="admin-form-grupo">
                    <label class="admin-form-label">Año *</label>
                    <input class="admin-form-input" type="number" name="anio" min="1990" max="2030" placeholder="Ej: 2022" required />
                </div>
                <div class="admin-form-grupo">
                    <label class="admin-form-label">Precio (€) *</label>
                    <input class="admin-form-input" type="number" name="precio" min="0" step="0.01" placeholder="Ej: 45000" required />
                </div>
            </div>
            <div class="admin-form-grid">
                <div class="admin-form-grupo">
                    <label class="admin-form-label">Combustible *</label>
                    <select class="admin-form-select" name="combustible" required>
                        <option value="">Seleccionar...</option>
                        <option value="Gasolina">Gasolina</option>
                        <option value="Diésel">Diésel</option>
                        <option value="Híbrido">Híbrido</option>
                        <option value="Eléctrico">Eléctrico</option>
                    </select>
                </div>
                <div class="admin-form-grupo">
                    <label class="admin-form-label">Tipo *</label>
                    <select class="admin-form-select" name="tipo" required>
                        <option value="">Seleccionar...</option>
                        <option value="Sedán">Sedán</option>
                        <option value="SUV">SUV</option>
                        <option value="Coupé">Coupé</option>
                        <option value="Cabrio">Cabrio</option>
                        <option value="Deportivo">Deportivo</option>
                        <option value="Familiar">Familiar</option>
                    </select>
                </div>
            </div>
            <div class="admin-form-grid">
                <div class="admin-form-grupo">
                    <label class="admin-form-label">Kilómetros *</label>
                    <input class="admin-form-input" type="number" name="km" min="0" placeholder="Ej: 25000" required />
                </div>
                <div class="admin-form-grupo">
                    <label class="admin-form-label">Transmisión *</label>
                    <select class="admin-form-select" name="transmision" required>
                        <option value="Automático">Automático</option>
                        <option value="Manual">Manual</option>
                    </select>
                </div>
            </div>
            <div class="admin-form-grid" style="grid-template-columns:1fr 1fr 1fr">
                <div class="admin-form-grupo">
                    <label class="admin-form-label">Potencia (CV)</label>
                    <input class="admin-form-input" type="number" name="potencia_cv" min="0" placeholder="Ej: 190" />
                </div>
                <div class="admin-form-grupo">
                    <label class="admin-form-label">Puertas</label>
                    <input class="admin-form-input" type="number" name="puertas" min="2" max="5" placeholder="Ej: 4" />
                </div>
                <div class="admin-form-grupo">
                    <label class="admin-form-label">Plazas</label>
                    <input class="admin-form-input" type="number" name="plazas" min="2" max="9" placeholder="Ej: 5" />
                </div>
            </div>
            <div class="admin-form-grid" style="grid-template-columns:1fr 1fr 1fr">
                <div class="admin-form-grupo">
                    <label class="admin-form-label">Color</label>
                    <input class="admin-form-input" type="text" name="color" placeholder="Ej: Negro" />
                </div>
                <div class="admin-form-grupo">
                    <label class="admin-form-label">Etiqueta DGT</label>
                    <select class="admin-form-select" name="etiqueta_dgt">
                        <option value="">Sin etiqueta</option>
                        <option value="0">0 (Cero emisiones)</option>
                        <option value="ECO">ECO</option>
                        <option value="C">C</option>
                        <option value="B">B</option>
                    </select>
                </div>
                <div class="admin-form-grupo">
                    <label class="admin-form-label">Garantía (meses)</label>
                    <input class="admin-form-input" type="number" name="garantia_meses" min="0" placeholder="Ej: 24" />
                </div>
            </div>
            <div class="admin-form-grid">
                <div class="admin-form-grupo">
                    <label class="admin-form-label">Estado</label>
                    <select class="admin-form-select" name="estado">
                        <option value="disponible">Disponible</option>
                        <option value="reservado">Reservado</option>
                        <option value="vendido">Vendido</option>
                    </select>
                </div>
            </div>
            <div class="admin-form-grupo" style="margin-top:0.5rem">
                <label class="admin-form-label">Imagen principal (URL)</label>
                <input class="admin-form-input" type="text" name="imagen" placeholder="https://..." />
            </div>
            <div class="admin-form-grid">
                <div class="admin-form-grupo">
                    <label class="admin-form-label">Imagen 2 (URL)</label>
                    <input class="admin-form-input" type="text" name="imagen2" placeholder="https://..." />
                </div>
                <div class="admin-form-grupo">
                    <label class="admin-form-label">Imagen 3 (URL)</label>
                    <input class="admin-form-input" type="text" name="imagen3" placeholder="https://..." />
                </div>
            </div>
            <div class="admin-form-grupo">
                <label class="admin-form-label">Imagen 4 (URL)</label>
                <input class="admin-form-input" type="text" name="imagen4" placeholder="https://..." />
            </div>
            <div class="admin-form-grupo">
                <label class="admin-form-label">Descripción</label>
                <textarea class="admin-form-textarea" name="descripcion" placeholder="Describe el vehículo..."></textarea>
            </div>
            <!-- BOTONES + MENSAJE AL MISMO NIVEL -->
            <div style="display:flex;gap:0.75rem;justify-content:space-between;align-items:center;margin-top:1.5rem;flex-wrap:wrap;">
                <div id="msgVehiculoWrap" style="flex:1;min-width:0;">
                    <div class="admin-msg-ok" id="msgOkVehiculo" style="display:none;font-size:0.82rem;padding:0.5rem 0.85rem;"></div>
                    <div class="admin-msg-err" id="msgErrVehiculo" style="display:none;font-size:0.82rem;padding:0.5rem 0.85rem;"></div>
                </div>
                <div style="display:flex;gap:0.75rem;flex-shrink:0;">
                    <button type="button" class="admin-btn admin-btn--secundario" id="cancelarNuevoVehiculo">Cancelar</button>
                    <button type="submit" class="admin-btn admin-btn--primario" id="btnGuardarVehiculo">
                        <span class="material-symbols-outlined">add</span>Guardar vehículo
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="../../../public/js/admin.js"></script>
</body>
</html>
<?php
session_start();
require_once '../../app/config/conexion.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: /proyectoFinalGrado/calderonDrive/app/views/login.php");
    exit();
}

$idUsuario = $_SESSION['id_usuario'];
$idCliente = $_SESSION['id_cliente'] ?? null;

try {
    $stmtUsuario = $conexion->prepare("SELECT * FROM usuario WHERE id_usuario = :id LIMIT 1");
    $stmtUsuario->execute([':id' => $idUsuario]);
    $usuario = $stmtUsuario->fetch(PDO::FETCH_ASSOC);

    $citas = [];
    if ($idCliente) {
        $stmtCitas = $conexion->prepare("SELECT * FROM cita WHERE id_cliente = :id ORDER BY fecha DESC, hora DESC");
        $stmtCitas->execute([':id' => $idCliente]);
        $citas = $stmtCitas->fetchAll(PDO::FETCH_ASSOC);
    }

    $citasPendientes  = count(array_filter($citas, fn($c) => $c['estado_cita'] === 'pendiente'));
    $citasConfirmadas = count(array_filter($citas, fn($c) => $c['estado_cita'] === 'confirmada'));
    $totalCitas       = count($citas);

    $hoy = date('Y-m-d');
    $proximaCita = null;
    foreach (array_reverse($citas) as $c) {
        if ($c['fecha'] >= $hoy && !in_array($c['estado_cita'], ['cancelada', 'completada'])) {
            $proximaCita = $c;
            break;
        }
    }

    $compras = [];
    $totalGastado = 0;
    if ($idCliente) {
        $stmtCompras = $conexion->prepare("
            SELECT cv.*, v.marca, v.modelo, v.año, v.imagen, v.tipo
            FROM compra_vehiculo cv
            JOIN vehiculo v ON cv.id_vehiculo = v.id_vehiculo
            WHERE cv.id_cliente = :id
            ORDER BY cv.fecha DESC
        ");
        $stmtCompras->execute([':id' => $idCliente]);
        $compras = $stmtCompras->fetchAll(PDO::FETCH_ASSOC);
        $totalGastado = array_sum(array_column(
            array_filter($compras, fn($c) => $c['estado'] === 'completada'), 'precio'
        ));
    }

    $totalCompras       = count($compras);
    $comprasPendientes  = count(array_filter($compras, fn($c) => $c['estado'] === 'pendiente'));
    $comprasCompletadas = count(array_filter($compras, fn($c) => $c['estado'] === 'completada'));
    $comprasCanceladas  = count(array_filter($compras, fn($c) => $c['estado'] === 'cancelada'));

    // Datos gráficas
    $graficaDonut = ['pendiente' => $comprasPendientes, 'completada' => $comprasCompletadas, 'cancelada' => $comprasCanceladas];
    $mesesNombres = ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'];
    $graficaBarras = [];
    for ($i = 5; $i >= 0; $i--) {
        $ts  = strtotime("-$i months");
        $ay  = date('Y', $ts); $am = date('m', $ts);
        $cnt = 0;
        foreach ($compras as $c) {
            if (date('Y', strtotime($c['fecha'])) === $ay && date('m', strtotime($c['fecha'])) === $am) $cnt++;
        }
        $graficaBarras[] = ['label' => $mesesNombres[(int)$am - 1], 'valor' => $cnt];
    }

} catch (PDOException $e) {
    error_log("Error dashboard: " . $e->getMessage());
    $usuario = []; $citas = []; $compras = [];
    $citasPendientes = $citasConfirmadas = $totalCitas = $totalCompras = 0;
    $totalGastado = $comprasPendientes = $comprasCompletadas = $comprasCanceladas = 0;
    $proximaCita = null;
    $graficaDonut = ['pendiente'=>0,'completada'=>0,'cancelada'=>0];
    $graficaBarras = [];
}

function badgeEstado(string $estado, string $tipo = 'compra'): string {
    if ($tipo === 'cita') {
        $map = [
            'pendiente'  => ['c'=>'#fbbf24','bg'=>'rgba(251,191,36,0.1)', 'b'=>'rgba(251,191,36,0.25)', 'l'=>'Pendiente'],
            'confirmada' => ['c'=>'#4ade80','bg'=>'rgba(74,222,128,0.1)',  'b'=>'rgba(74,222,128,0.25)', 'l'=>'Confirmada'],
            'cancelada'  => ['c'=>'#f87171','bg'=>'rgba(248,113,113,0.1)','b'=>'rgba(248,113,113,0.25)','l'=>'Cancelada'],
            'completada' => ['c'=>'#60a5fa','bg'=>'rgba(96,165,250,0.1)', 'b'=>'rgba(96,165,250,0.25)', 'l'=>'Completada'],
        ];
    } else {
        $map = [
            'pendiente'  => ['c'=>'#fbbf24','bg'=>'rgba(251,191,36,0.1)', 'b'=>'rgba(251,191,36,0.25)', 'l'=>'Pendiente'],
            'completada' => ['c'=>'#4ade80','bg'=>'rgba(74,222,128,0.1)',  'b'=>'rgba(74,222,128,0.25)', 'l'=>'Completada'],
            'cancelada'  => ['c'=>'#f87171','bg'=>'rgba(248,113,113,0.1)','b'=>'rgba(248,113,113,0.25)','l'=>'Cancelada'],
        ];
    }
    $s = $map[$estado] ?? $map['pendiente'];
    return '<span class="dash-badge" style="color:'.$s['c'].';background:'.$s['bg'].';border-color:'.$s['b'].'">'.$s['l'].'</span>';
}

function badgeMetodo(string $metodo): string {
    $map = ['transferencia'=>['icon'=>'account_balance','l'=>'Transferencia'],'contado'=>['icon'=>'euro','l'=>'Contado'],'financiacion'=>['icon'=>'payments','l'=>'Financiación']];
    $m = $map[$metodo] ?? ['icon'=>'payments','l'=>ucfirst($metodo)];
    return '<span class="dash-metodo"><span class="material-symbols-outlined">'.$m['icon'].'</span>'.$m['l'].'</span>';
}

$diasEs  = ['domingo','lunes','martes','miércoles','jueves','viernes','sábado'];
$mesesEs = ['enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre'];
$diaSemana = $diasEs[date('w')];
$diaNum    = date('j');
$mes       = $mesesEs[date('n') - 1];
$anyo      = date('Y');
$fotoActual = htmlspecialchars($usuario['foto'] ?? '../../public/img/avatarLogin.jpg');
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Mi Panel | Calderón Drive</title>
    <link rel="icon" type="image/png" href="../../public/img/logoForma.webp" />
    <link rel="stylesheet" href="../../public/css/fontLocal.css">
    <link rel="stylesheet" href="../../public/css/base.css">
    <link rel="stylesheet" href="../../public/css/nav.css">
    <link rel="stylesheet" href="../../public/css/footer.css">
    <link rel="stylesheet" href="../../public/css/dashboard.css">
</head>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>

<div class="dashboard-wrapper">

    <!-- SIDEBAR -->
    <aside class="dashboard-sidebar">
        <div class="sidebar-perfil">
            <div class="sidebar-avatar" style="background-image:url('<?= $fotoActual ?>')">
                <div class="sidebar-avatar-status"></div>
            </div>
            <div class="sidebar-nombre">
                <?= htmlspecialchars($usuario['nombre'] ?? '') ?>
                <?php if (!empty($usuario['apellido1'])): ?><?= htmlspecialchars($usuario['apellido1']) ?><?php endif; ?>
            </div>
            <div class="sidebar-email"><?= htmlspecialchars($usuario['email'] ?? '') ?></div>
            <div class="sidebar-miembro">
                <span class="material-symbols-outlined">verified</span>
                Cliente verificado
            </div>
        </div>

        <nav class="sidebar-menu">
            <button class="sidebar-menu-item activo" data-seccion="resumen">
                <span class="material-symbols-outlined">dashboard</span>
                <span class="menu-texto">Dashboard</span>
            </button>
            <button class="sidebar-menu-item" data-seccion="mis-citas">
                <span class="material-symbols-outlined">calendar_month</span>
                <span class="menu-texto">Mis Citas</span>
                <?php if ($citasPendientes > 0): ?><span class="sidebar-badge"><?= $citasPendientes ?></span><?php endif; ?>
            </button>
            <button class="sidebar-menu-item" data-seccion="mis-compras">
                <span class="material-symbols-outlined">shopping_bag</span>
                <span class="menu-texto">Mis Compras</span>
                <?php if ($comprasPendientes > 0): ?><span class="sidebar-badge"><?= $comprasPendientes ?></span><?php endif; ?>
            </button>
            <button class="sidebar-menu-item" data-seccion="nueva-cita">
                <span class="material-symbols-outlined">add_circle</span>
                <span class="menu-texto">Nueva Cita</span>
            </button>
            <button class="sidebar-menu-item" data-seccion="mi-perfil">
                <span class="material-symbols-outlined">person</span>
                <span class="menu-texto">Mi Perfil</span>
            </button>
        </nav>

        <div class="sidebar-accesos">
            <a href="vehiculos.php" class="sidebar-acceso-link">
                <span class="material-symbols-outlined">directions_car</span>Ver catálogo
            </a>
            <a href="servicios.php" class="sidebar-acceso-link">
                <span class="material-symbols-outlined">build</span>Servicios
            </a>
            <a href="contacto.php" class="sidebar-acceso-link">
                <span class="material-symbols-outlined">mail</span>Contacto
            </a>
        </div>
    </aside>

    <main class="dashboard-contenido">

        <!-- ======================== RESUMEN ======================== -->
        <section class="dashboard-seccion activa" id="seccion-resumen">

            <div class="resumen-bienvenida">
                <div>
                    <p class="resumen-fecha"><?= ucfirst($diaSemana) ?>, <?= $diaNum ?> de <?= $mes ?> de <?= $anyo ?></p>
                    <h1 class="seccion-titulo">Bienvenido, <?= htmlspecialchars($usuario['nombre'] ?? '') ?></h1>
                    <p class="seccion-subtitulo">Este es tu panel personal de Calderón Drive</p>
                </div>
                <button class="btn-dorado" onclick="document.querySelector('[data-seccion=nueva-cita]').click()">
                    <span class="material-symbols-outlined">add_circle</span>Nueva cita
                </button>
            </div>

            <?php if ($proximaCita): ?>
            <div class="resumen-alerta-cita">
                <div style="display:flex;align-items:center;gap:0.75rem">
                    <div class="resumen-alerta-icono">
                        <span class="material-symbols-outlined">calendar_month</span>
                    </div>
                    <div>
                        <span class="resumen-alerta-label">Próxima cita</span>
                        <p class="resumen-alerta-texto">
                            <?= htmlspecialchars($proximaCita['tipo_cita']) ?> ·
                            <?= date('d/m/Y', strtotime($proximaCita['fecha'])) ?> a las <?= substr($proximaCita['hora'],0,5) ?>
                        </p>
                    </div>
                </div>
                <?= badgeEstado($proximaCita['estado_cita'], 'cita') ?>
            </div>
            <?php endif; ?>

            <!-- KPIs -->
            <div class="resumen-kpis">
                <div class="resumen-kpi">
                    <div class="resumen-kpi-icono"><span class="material-symbols-outlined">calendar_month</span></div>
                    <div class="resumen-kpi-datos">
                        <span class="resumen-kpi-valor"><?= $totalCitas ?></span>
                        <span class="resumen-kpi-label">Citas totales</span>
                    </div>
                    <div class="resumen-kpi-sub"><?= $citasPendientes ?> pendiente<?= $citasPendientes!==1?'s':'' ?> · <?= $citasConfirmadas ?> confirmada<?= $citasConfirmadas!==1?'s':'' ?></div>
                </div>

                <div class="resumen-kpi">
                    <div class="resumen-kpi-icono"><span class="material-symbols-outlined">shopping_bag</span></div>
                    <div class="resumen-kpi-datos">
                        <span class="resumen-kpi-valor"><?= $totalCompras ?></span>
                        <span class="resumen-kpi-label">Solicitudes</span>
                    </div>
                    <div class="resumen-kpi-sub">
                        <?php if ($comprasPendientes > 0): ?>
                        <span style="color:#fbbf24"><?= $comprasPendientes ?> pendiente<?= $comprasPendientes!==1?'s':'' ?></span>
                        <?php else: ?><?= $comprasCompletadas ?> completada<?= $comprasCompletadas!==1?'s':'' ?><?php endif; ?>
                    </div>
                </div>

                <?php if ($totalGastado > 0): ?>
                <div class="resumen-kpi">
                    <div class="resumen-kpi-icono"><span class="material-symbols-outlined">euro</span></div>
                    <div class="resumen-kpi-datos">
                        <span class="resumen-kpi-valor" style="font-size:1.1rem"><?= number_format($totalGastado,0,',','.') ?> €</span>
                        <span class="resumen-kpi-label">Inversión total</span>
                    </div>
                    <div class="resumen-kpi-sub">Compras completadas</div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Gráficas -->
            <?php if ($totalCompras > 0): ?>
            <div class="resumen-graficas">
                <div class="dash-card grafica-panel">
                    <div class="dash-card-header">
                        <span class="dash-card-titulo"><span class="material-symbols-outlined">donut_large</span>Estado de solicitudes</span>
                    </div>
                    <div class="grafica-donut-wrap">
                        <canvas id="graficaDonut" width="160" height="160"></canvas>
                        <div class="grafica-donut-centro">
                            <span class="grafica-donut-total"><?= $totalCompras ?></span>
                            <span class="grafica-donut-label">total</span>
                        </div>
                    </div>
                    <div class="grafica-leyenda">
                        <div class="grafica-leyenda-item"><span class="grafica-leyenda-dot" style="background:#fbbf24"></span><span>Pendiente</span><strong><?= $comprasPendientes ?></strong></div>
                        <div class="grafica-leyenda-item"><span class="grafica-leyenda-dot" style="background:#4ade80"></span><span>Completada</span><strong><?= $comprasCompletadas ?></strong></div>
                        <div class="grafica-leyenda-item"><span class="grafica-leyenda-dot" style="background:#f87171"></span><span>Cancelada</span><strong><?= $comprasCanceladas ?></strong></div>
                    </div>
                </div>
                <div class="dash-card grafica-panel">
                    <div class="dash-card-header">
                        <span class="dash-card-titulo"><span class="material-symbols-outlined">bar_chart</span>Actividad últimos 6 meses</span>
                    </div>
                    <div class="grafica-barras-wrap">
                        <canvas id="graficaBarras"></canvas>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Grid paneles -->
            <?php $citasRecientes = array_slice($citas, 0, 4); ?>
            <div class="resumen-grid-inferior">

                <div class="dash-card">
                    <div class="dash-card-header">
                        <span class="dash-card-titulo"><span class="material-symbols-outlined">calendar_month</span>Citas recientes</span>
                        <button class="dash-card-link" onclick="document.querySelector('[data-seccion=mis-citas]').click()">Ver todas</button>
                    </div>
                    <?php if (empty($citasRecientes)): ?>
                    <div class="dash-vacio">
                        <span class="material-symbols-outlined">calendar_month</span>
                        <p>Sin citas todavía</p>
                        <button class="btn-dorado-sm" onclick="document.querySelector('[data-seccion=nueva-cita]').click()">Solicitar cita</button>
                    </div>
                    <?php else: ?>
                    <div class="citas-cards-lista">
                        <?php foreach ($citasRecientes as $cita): ?>
                        <div class="cita-card-item">
                            <div class="cita-card-fecha">
                                <span class="cita-card-dia"><?= date('d', strtotime($cita['fecha'])) ?></span>
                                <span class="cita-card-mes"><?= strtoupper(date('M', strtotime($cita['fecha']))) ?></span>
                            </div>
                            <div class="cita-card-info">
                                <span class="cita-card-tipo"><?= htmlspecialchars($cita['tipo_cita']) ?></span>
                                <span class="cita-card-hora"><span class="material-symbols-outlined">schedule</span><?= substr($cita['hora'],0,5) ?></span>
                            </div>
                            <?= badgeEstado($cita['estado_cita'], 'cita') ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="dash-card">
                    <div class="dash-card-header">
                        <span class="dash-card-titulo"><span class="material-symbols-outlined">shopping_bag</span>Última solicitud</span>
                        <?php if ($totalCompras > 0): ?>
                        <button class="dash-card-link" onclick="document.querySelector('[data-seccion=mis-compras]').click()">Ver todas</button>
                        <?php endif; ?>
                    </div>
                    <?php if (empty($compras)): ?>
                    <div class="dash-vacio">
                        <span class="material-symbols-outlined">directions_car</span>
                        <p>Sin solicitudes todavía</p>
                        <a href="vehiculos.php" class="btn-dorado-sm">Explorar catálogo</a>
                    </div>
                    <?php else: $u = $compras[0]; ?>
                    <div class="uc-card">
                        <div class="uc-img">
                            <img src="<?= htmlspecialchars($u['imagen'] ?? '') ?>" alt="<?= htmlspecialchars($u['marca'].' '.$u['modelo']) ?>" />
                        </div>
                        <div class="uc-info">
                            <div class="uc-cabecera">
                                <div>
                                    <span class="uc-marca"><?= htmlspecialchars($u['marca']) ?></span>
                                    <span class="uc-modelo"><?= htmlspecialchars($u['modelo']) ?> · <?= $u['año'] ?></span>
                                </div>
                                <?= badgeEstado($u['estado']) ?>
                            </div>
                            <span class="uc-precio"><?= number_format($u['precio'],0,',','.') ?> €</span>
                            <div class="uc-meta">
                                <?= badgeMetodo($u['metodo_pago']) ?>
                                <span class="uc-fecha"><?= date('d/m/Y', strtotime($u['fecha'])) ?></span>
                            </div>
                            <?php if ($u['estado'] === 'pendiente'): ?>
                            <div class="dash-aviso">
                                <span class="material-symbols-outlined">info</span>
                                Tu solicitud está siendo procesada. Nuestro equipo contactará contigo pronto.
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

            </div>

            <!-- Accesos rápidos móvil -->
            <div class="resumen-accesos-rapidos">
                <a href="vehiculos.php" class="resumen-acceso"><span class="material-symbols-outlined">directions_car</span><span>Catálogo</span></a>
                <button class="resumen-acceso" onclick="document.querySelector('[data-seccion=nueva-cita]').click()"><span class="material-symbols-outlined">add_circle</span><span>Nueva cita</span></button>
                <a href="servicios.php" class="resumen-acceso"><span class="material-symbols-outlined">build</span><span>Servicios</span></a>
                <a href="contacto.php" class="resumen-acceso"><span class="material-symbols-outlined">mail</span><span>Contacto</span></a>
            </div>

        </section>

        <!-- ======================== MIS CITAS ======================== -->
        <section class="dashboard-seccion" id="seccion-mis-citas">
            <div class="seccion-header">
                <div>
                    <h2 class="seccion-titulo">Mis Citas</h2>
                    <p class="seccion-subtitulo"><?= $totalCitas ?> cita<?= $totalCitas!==1?'s':'' ?> registrada<?= $totalCitas!==1?'s':'' ?></p>
                </div>
                <button class="btn-dorado" onclick="document.querySelector('[data-seccion=nueva-cita]').click()">
                    <span class="material-symbols-outlined">add_circle</span>Nueva cita
                </button>
            </div>

            <div class="mensaje-ok" id="msg-ok-cita-lista">Cita cancelada correctamente.</div>
            <div class="mensaje-error" id="msg-err-cita-lista">Error al cancelar la cita.</div>

            <?php if (empty($citas)): ?>
            <div class="dash-vacio dash-vacio--grande">
                <span class="material-symbols-outlined">calendar_month</span>
                <p>No tienes citas todavía</p>
                <button class="btn-dorado" onclick="document.querySelector('[data-seccion=nueva-cita]').click()">Solicitar una cita</button>
            </div>
            <?php else: ?>
            <div class="citas-grid">
                <?php foreach ($citas as $cita): ?>
                <div class="cita-card">
                    <div class="cita-card-izq">
                        <div class="cita-card-fecha-grande">
                            <span class="cita-card-dia-grande"><?= date('d', strtotime($cita['fecha'])) ?></span>
                            <span class="cita-card-mes-grande"><?= strtoupper(date('M', strtotime($cita['fecha']))) ?></span>
                            <span class="cita-card-anyo"><?= date('Y', strtotime($cita['fecha'])) ?></span>
                        </div>
                    </div>
                    <div class="cita-card-cuerpo">
                        <div class="cita-card-top">
                            <span class="cita-card-servicio"><?= htmlspecialchars($cita['tipo_cita']) ?></span>
                            <div style="display:flex; align-items:center; gap:0.75rem;">
                                <?= badgeEstado($cita['estado_cita'], 'cita') ?>
                                <?php if (!in_array($cita['estado_cita'], ['cancelada','completada'])): ?>
                                <button class="btn-cancelar-cita" data-id="<?= $cita['id_cita'] ?>">
                                    <span class="material-symbols-outlined">close</span>
                                    Cancelar
                                </button>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="cita-card-detalles">
                            <span><span class="material-symbols-outlined">schedule</span><?= substr($cita['hora'],0,5) ?></span>
                            <span><span class="material-symbols-outlined">location_on</span>Calle de la Excelencia, 8</span>
                        </div>
                        <?php if (!empty($cita['notas'])): ?>
                        <p class="cita-card-notas"><?= htmlspecialchars($cita['notas']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </section>

        <!-- ======================== MIS COMPRAS ======================== -->
        <section class="dashboard-seccion" id="seccion-mis-compras">
            <div class="seccion-header">
                <div>
                    <h2 class="seccion-titulo">Mis Compras</h2>
                    <p class="seccion-subtitulo">Historial de solicitudes de vehículos</p>
                </div>
            </div>

            <?php if (empty($compras)): ?>
            <div class="dash-vacio dash-vacio--grande">
                <span class="material-symbols-outlined">shopping_bag</span>
                <p>Todavía no has solicitado ningún vehículo</p>
                <a href="vehiculos.php" class="btn-dorado">Ver vehículos</a>
            </div>
            <?php else: ?>

            <!-- Resumen bar -->
            <div class="compras-stats">
                <div class="compra-stat">
                    <span class="material-symbols-outlined">shopping_bag</span>
                    <div><strong><?= $totalCompras ?></strong><small>solicitud<?= $totalCompras>1?'es':'' ?></small></div>
                </div>
                <?php if ($totalGastado > 0): ?>
                <div class="compra-stat">
                    <span class="material-symbols-outlined">euro</span>
                    <div><strong><?= number_format($totalGastado,0,',','.') ?> €</strong><small>completado</small></div>
                </div>
                <?php endif; ?>
                <?php if ($comprasPendientes > 0): ?>
                <div class="compra-stat compra-stat--alerta">
                    <span class="material-symbols-outlined">pending</span>
                    <div><strong><?= $comprasPendientes ?></strong><small>pendiente<?= $comprasPendientes>1?'s':'' ?></small></div>
                </div>
                <?php endif; ?>
            </div>

            <div class="compras-lista">
                <?php foreach ($compras as $compra): ?>
                <div class="compra-card">
                    <div class="compra-card-img">
                        <img src="<?= htmlspecialchars($compra['imagen'] ?? '') ?>"
                             alt="<?= htmlspecialchars($compra['marca'].' '.$compra['modelo']) ?>" />
                    </div>
                    <div class="compra-card-info">
                        <div class="compra-card-top">
                            <div>
                                <span class="compra-card-marca"><?= htmlspecialchars($compra['marca']) ?></span>
                                <span class="compra-card-modelo"><?= htmlspecialchars($compra['modelo']) ?> · <?= $compra['año'] ?> · <?= htmlspecialchars($compra['tipo']) ?></span>
                            </div>
                            <span class="compra-card-precio"><?= number_format($compra['precio'],0,',','.') ?> €</span>
                        </div>
                        <div class="compra-card-meta">
                            <?= badgeEstado($compra['estado']) ?>
                            <?= badgeMetodo($compra['metodo_pago']) ?>
                            <span class="compra-card-fecha"><span class="material-symbols-outlined">schedule</span><?= date('d/m/Y', strtotime($compra['fecha'])) ?></span>
                        </div>
                        <?php if ($compra['estado'] === 'pendiente'): ?>
                        <div class="dash-aviso">
                            <?php if ($compra['metodo_pago'] === 'transferencia'): ?>
                            <span class="material-symbols-outlined">account_balance</span>Pendiente de confirmación. Revisa tu email con los datos bancarios.
                            <?php elseif ($compra['metodo_pago'] === 'contado'): ?>
                            <span class="material-symbols-outlined">store</span>Pasa por el concesionario para formalizar el pago.
                            <?php else: ?>
                            <span class="material-symbols-outlined">payments</span>Solicitud de financiación en proceso. Te contactaremos pronto.
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="compra-card-acciones">
                        <a href="vehiculo_detalle.php?id=<?= $compra['id_vehiculo'] ?>" class="btn-ver-vehiculo">
                            <span class="material-symbols-outlined">visibility</span>Ver vehículo
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </section>

        <!-- ======================== NUEVA CITA ======================== -->
        <section class="dashboard-seccion" id="seccion-nueva-cita">
            <div class="seccion-header">
                <div>
                    <h2 class="seccion-titulo">Nueva Cita</h2>
                    <p class="seccion-subtitulo">Agenda tu próxima visita con nosotros</p>
                </div>
            </div>

            <div class="mensaje-ok"    id="msg-ok-cita">Cita solicitada correctamente. Te confirmaremos por email.</div>
            <div class="mensaje-error" id="msg-err-cita">Error al solicitar la cita.</div>

            <div class="nueva-cita-layout">
                <form class="nueva-cita-form" id="form-nueva-cita">

                    <!-- Paso 1 -->
                    <div class="cita-paso">
                        <div class="cita-paso-num">1</div>
                        <div class="cita-paso-contenido">
                            <h3 class="cita-paso-titulo">Tipo de servicio</h3>
                            <div class="cita-servicios-grid">
                                <label class="cita-servicio-opcion">
                                    <input type="radio" name="tipo_cita" value="Prueba de conducción" required />
                                    <span class="material-symbols-outlined">directions_car</span>
                                    <span>Prueba de conducción</span>
                                </label>
                                <label class="cita-servicio-opcion">
                                    <input type="radio" name="tipo_cita" value="Consulta de compra" />
                                    <span class="material-symbols-outlined">handshake</span>
                                    <span>Consulta de compra</span>
                                </label>
                                <label class="cita-servicio-opcion">
                                    <input type="radio" name="tipo_cita" value="Mantenimiento y revisión" />
                                    <span class="material-symbols-outlined">build</span>
                                    <span>Mantenimiento y revisión</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Paso 2 -->
                    <div class="cita-paso">
                        <div class="cita-paso-num">2</div>
                        <div class="cita-paso-contenido">
                            <h3 class="cita-paso-titulo">Selecciona la fecha</h3>
                            <input type="date" name="fecha" id="fecha-dashboard" class="dash-input" required min="<?= date('Y-m-d') ?>" />
                        </div>
                    </div>

                    <!-- Paso 3 -->
                    <div class="cita-paso">
                        <div class="cita-paso-num">3</div>
                        <div class="cita-paso-contenido">
                            <h3 class="cita-paso-titulo">Elige la hora</h3>
                            <input type="hidden" name="hora" id="hora-dashboard">
                            <div id="horas-grid-dashboard" class="horas-grid">
                                <p class="horas-cargando">Selecciona una fecha para ver las horas disponibles.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Paso 4 -->
                    <div class="cita-paso">
                        <div class="cita-paso-num">4</div>
                        <div class="cita-paso-contenido">
                            <h3 class="cita-paso-titulo">Notas adicionales <span class="cita-paso-opcional">(opcional)</span></h3>
                            <textarea name="notas" class="dash-textarea" rows="3" placeholder="Modelo de interés, preferencias, preguntas..."></textarea>
                        </div>
                    </div>

                    <div class="cita-form-footer">
                        <div class="cita-form-info">
                            <span class="material-symbols-outlined">location_on</span>
                            Calle de la Excelencia, 8 · Fregenal de la Sierra
                        </div>
                        <button type="submit" class="btn-dorado btn-dorado--lg">
                            <span class="material-symbols-outlined">check_circle</span>
                            Solicitar cita
                        </button>
                    </div>

                </form>

                <!-- Info lateral -->
                <div class="nueva-cita-info">
                    <div class="dash-card">
                        <div class="dash-card-header">
                            <span class="dash-card-titulo"><span class="material-symbols-outlined">info</span>Información</span>
                        </div>
                        <div style="padding:1.25rem;display:flex;flex-direction:column;gap:1rem">
                            <div class="cita-info-item">
                                <span class="material-symbols-outlined">schedule</span>
                                <div>
                                    <strong>Horario</strong>
                                    <p>Lunes a viernes<br>09:00 – 19:00</p>
                                </div>
                            </div>
                            <div class="cita-info-item">
                                <span class="material-symbols-outlined">location_on</span>
                                <div>
                                    <strong>Dirección</strong>
                                    <p>Calle de la Excelencia, 8<br>Fregenal de la Sierra, Badajoz</p>
                                </div>
                            </div>
                            <div class="cita-info-item">
                                <span class="material-symbols-outlined">phone</span>
                                <div>
                                    <strong>Teléfono</strong>
                                    <p>+34 654 611 122</p>
                                </div>
                            </div>
                            <div class="cita-info-item">
                                <span class="material-symbols-outlined">mail</span>
                                <div>
                                    <strong>Email</strong>
                                    <p>calderondrive@info.es</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- ======================== MI PERFIL ======================== -->
        <section class="dashboard-seccion" id="seccion-mi-perfil">
            <div class="seccion-header">
                <div>
                    <h2 class="seccion-titulo">Mi Perfil</h2>
                    <p class="seccion-subtitulo">Gestiona tu cuenta y preferencias</p>
                </div>
            </div>

            <div class="perfil-layout">

                <!-- Foto de perfil -->
                <div class="perfil-foto-panel">
                    <div class="dash-card">
                        <div class="dash-card-header">
                            <span class="dash-card-titulo"><span class="material-symbols-outlined">account_circle</span>Foto de perfil</span>
                        </div>
                        <div class="perfil-foto-wrap">
                            <div class="perfil-avatar-preview" id="perfil-avatar-preview"
                                 style="background-image:url('<?= $fotoActual ?>')">
                            </div>
                            <p class="perfil-foto-nombre">
                                <?= htmlspecialchars($usuario['nombre'] ?? '') ?>
                                <?= htmlspecialchars($usuario['apellido1'] ?? '') ?>
                            </p>
                            <p class="perfil-foto-email"><?= htmlspecialchars($usuario['email'] ?? '') ?></p>
                            <label class="btn-cambiar-foto" for="input-foto">
                                <span class="material-symbols-outlined">upload</span>
                                Cambiar foto
                            </label>
                            <input type="file" id="input-foto" accept="image/jpeg,image/png,image/webp" style="display:none" />
                            <p class="perfil-foto-hint">JPG, PNG o WEBP · Máx. 2MB</p>
                        </div>
                    </div>
                </div>

                <!-- Formulario datos -->
                <div class="perfil-datos-panel">

                    <div class="mensaje-ok"    id="msg-ok-perfil">Perfil actualizado correctamente.</div>
                    <div class="mensaje-error" id="msg-err-perfil">Error al actualizar el perfil.</div>

                    <form id="form-perfil" enctype="multipart/form-data">
                        <input type="file" name="foto" id="foto-hidden" style="display:none" />

                        <!-- Datos personales -->
                        <div class="dash-card" style="margin-bottom:1rem">
                            <div class="dash-card-header">
                                <span class="dash-card-titulo"><span class="material-symbols-outlined">person</span>Datos personales</span>
                            </div>
                            <div class="perfil-form-body">
                                <div class="perfil-form-fila">
                                    <div class="perfil-form-grupo">
                                        <label class="dash-label">Nombre</label>
                                        <input type="text" name="nombre" class="dash-input" value="<?= htmlspecialchars($usuario['nombre'] ?? '') ?>" required />
                                    </div>
                                    <div class="perfil-form-grupo">
                                        <label class="dash-label">Apellido</label>
                                        <input type="text" name="apellido1" class="dash-input" value="<?= htmlspecialchars($usuario['apellido1'] ?? '') ?>" />
                                    </div>
                                </div>
                                <div class="perfil-form-grupo">
                                    <label class="dash-label">Email</label>
                                    <input type="email" name="email" class="dash-input" value="<?= htmlspecialchars($usuario['email'] ?? '') ?>" required />
                                </div>
                                <div class="perfil-form-fila">
                                    <div class="perfil-form-grupo">
                                        <label class="dash-label">DNI</label>
                                        <input type="text" name="dni" class="dash-input" value="<?= htmlspecialchars($usuario['dni'] ?? '') ?>" placeholder="12345678A" />
                                    </div>
                                    <div class="perfil-form-grupo">
                                        <label class="dash-label">Dirección</label>
                                        <input type="text" name="direccion" class="dash-input" value="<?= htmlspecialchars($usuario['direccion'] ?? '') ?>" placeholder="Calle, número, ciudad" />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Seguridad -->
                        <div class="dash-card" style="margin-bottom:1.5rem">
                            <div class="dash-card-header">
                                <span class="dash-card-titulo"><span class="material-symbols-outlined">lock</span>Seguridad</span>
                            </div>
                            <div class="perfil-form-body">
                                <div class="perfil-form-grupo">
                                    <label class="dash-label">Nueva contraseña <span style="opacity:0.4;font-size:0.8em;text-transform:none;letter-spacing:0">(dejar vacío para no cambiar)</span></label>
                                    <input type="password" name="password" class="dash-input" placeholder="Mínimo 6 caracteres" />
                                </div>
                            </div>
                        </div>

                        <div style="display:flex;justify-content:flex-end">
                            <button type="submit" class="btn-dorado btn-dorado--lg">
                                <span class="material-symbols-outlined">save</span>
                                Guardar cambios
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </section>

    </main>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>

<script>
const GRAFICA_DONUT  = <?= json_encode($graficaDonut) ?>;
const GRAFICA_BARRAS = <?= json_encode($graficaBarras) ?>;
</script>
<script src="../../public/js/nav.js"></script>
<script src="../../public/js/bocadilloUsuario.js"></script>
<script src="../../public/js/dashboard.js"></script>
<script src="../../public/js/horasSelector.js"></script>
</body>
</html>
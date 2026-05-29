<?php
session_start();
require_once __DIR__ . '/../../app/config/conexion.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header('Location: vehiculos.php'); exit(); }

try {
    $stmt = $conexion->prepare("SELECT * FROM vehiculo WHERE id_vehiculo = :id LIMIT 1");
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $v = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$v) { header('Location: vehiculos.php'); exit(); }

    $stmtSim = $conexion->prepare("
        SELECT id_vehiculo, marca, modelo, año, precio, km, combustible, transmision, tipo, imagen
        FROM vehiculo
        WHERE estado = 'disponible' AND id_vehiculo != :id AND (marca = :marca OR tipo = :tipo)
        ORDER BY RAND() LIMIT 3
    ");
    $stmtSim->execute([':id' => $id, ':marca' => $v['marca'], ':tipo' => $v['tipo']]);
    $similares = $stmtSim->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    header('Location: vehiculos.php'); exit();
}

$galeria = array_values(array_filter([
    $v['imagen']  ?? null,
    $v['imagen2'] ?? null,
    $v['imagen3'] ?? null,
    $v['imagen4'] ?? null,
]));

$svg_año        = '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/></svg>';
$svg_km         = '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M20.38 8.57l-1.23 1.85a8 8 0 0 1-.22 7.58H5.07A8 8 0 0 1 15.58 6.85l1.85-1.23A10 10 0 0 0 3.35 19a2 2 0 0 0 1.72 1h13.85a2 2 0 0 0 1.74-1 10 10 0 0 0-.27-10.44zm-9.79 6.84a2 2 0 0 0 2.83 0l5.66-8.49-8.49 5.66a2 2 0 0 0 0 2.83z"/></svg>';
$svg_combustible= '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M19.77 7.23l.01-.01-3.72-3.72L15 4.56l2.11 2.11c-.94.36-1.61 1.26-1.61 2.33 0 1.38 1.12 2.5 2.5 2.5.36 0 .69-.08 1-.21v7.21c0 .55-.45 1-1 1s-1-.45-1-1V14c0-1.1-.9-2-2-2h-1V5c0-1.1-.9-2-2-2H6c-1.1 0-2 .9-2 2v16h10v-7.5h1.5v5c0 1.38 1.12 2.5 2.5 2.5s2.5-1.12 2.5-2.5V9c0-.69-.28-1.32-.73-1.77zM18 10c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zM8 18v-4.5H6L10 7v5h2l-4 6z"/></svg>';
$svg_transmision= '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M17 7h-4v1.9l2 2V9h2v4.1l1.9 1.9H19V7zm-6 0H9c-1.1 0-2 .9-2 2v6c0 1.1.9 2 2 2h2c1.1 0 2-.9 2-2V9c0-1.1-.9-2-2-2zm0 8H9V9h2v6zM3 5v14h2V5zm16 0v2h2V5z"/></svg>';
$svg_cv         = '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M7 4v2h3v2H7l-2 2v3H3v-3H1v8h2v-3h2v3h3l2 2h8v-4h2v4h2V4h-2v4h-2V4H7zm10 11h-2v-2l-1-1H9v-1l1-1h5l2 2v3z"/></svg>';
$svg_puertas    = '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M19 19V4l-8-2v2H5v15H3v2h18v-2h-2zM11 7h2v2h-2V7zm0 4h2v2h-2v-2zm0 4h2v2h-2v-2zm-4-8h2v2H7V7zm0 4h2v2H7v-2zm0 4h2v2H7v-2zm8-8h2v2h-2V7zm0 4h2v2h-2v-2z"/></svg>';
$svg_color      = '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 3c-4.97 0-9 4.03-9 9s4.03 9 9 9c.83 0 1.5-.67 1.5-1.5 0-.39-.15-.74-.39-1.01-.23-.26-.38-.61-.38-.99 0-.83.67-1.5 1.5-1.5H16c2.76 0 5-2.24 5-5 0-4.42-4.03-8-9-8zm-5.5 9c-.83 0-1.5-.67-1.5-1.5S5.67 9 6.5 9 8 9.67 8 10.5 7.33 12 6.5 12zm3-4C8.67 8 8 7.33 8 6.5S8.67 5 9.5 5s1.5.67 1.5 1.5S10.33 8 9.5 8zm5 0c-.83 0-1.5-.67-1.5-1.5S13.67 5 14.5 5s1.5.67 1.5 1.5S15.33 8 14.5 8zm3 4c-.83 0-1.5-.67-1.5-1.5S16.67 9 17.5 9s1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/></svg>';
$svg_año2 = '<svg class="tv-spec-svg" viewBox="0 0 24 24" fill="currentColor"><path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/></svg>';
$svg_km2  = '<svg class="tv-spec-svg" viewBox="0 0 24 24" fill="currentColor"><path d="M20.38 8.57l-1.23 1.85a8 8 0 0 1-.22 7.58H5.07A8 8 0 0 1 15.58 6.85l1.85-1.23A10 10 0 0 0 3.35 19a2 2 0 0 0 1.72 1h13.85a2 2 0 0 0 1.74-1 10 10 0 0 0-.27-10.44zm-9.79 6.84a2 2 0 0 0 2.83 0l5.66-8.49-8.49 5.66a2 2 0 0 0 0 2.83z"/></svg>';
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($v['marca'] . ' ' . $v['modelo']) ?> Caracteristicas | Calderon Drive</title>
    <link rel="icon" type="image/png" href="../../public/img/logoForma.webp" />
    <link rel="stylesheet" href="../../public/css/fontLocal.css">
    <link rel="stylesheet" href="../../public/css/base.css">
    <link rel="stylesheet" href="../../public/css/nav.css">
    <link rel="stylesheet" href="../../public/css/footer.css">
    <link rel="stylesheet" href="../../public/css/vehiculo_detalle.css">
    <link rel="stylesheet" href="../../public/css/vehiculos.css">
</head>
<body>

<?php include __DIR__ . '/partials/header.php'; ?>

<main class="detalle-main">
    <div class="detalle-page-inner">

        <div class="detalle-card">

            <!-- Breadcrumb -->
            <nav class="detalle-breadcrumb">
                <a href="vehiculos.php" class="breadcrumb-link">
                    <span class="material-symbols-outlined">arrow_back</span>
                    Volver al inventario
                </a>
                <span class="breadcrumb-sep">/</span>
                <span class="breadcrumb-actual"><?= htmlspecialchars($v['marca'] . ' ' . $v['modelo']) ?></span>
            </nav>

            <!-- Grid galería + info -->
            <div class="detalle-grid">

                <!-- GALERÍA -->
                <div class="detalle-galeria-col">
                    <div class="detalle-imagen-principal-wrap">

                        <!-- Flechas galería -->
                        <?php if (count($galeria) > 1): ?>
                        <button class="galeria-flecha galeria-flecha--prev" id="galeriaAnterior" type="button">
                            <span class="material-symbols-outlined">arrow_back</span>
                        </button>
                        <button class="galeria-flecha galeria-flecha--next" id="galeriaSiguiente" type="button">
                            <span class="material-symbols-outlined">arrow_forward</span>
                        </button>
                        <?php endif; ?>

                        <?php if ($v['estado'] === 'vendido'): ?>
                        <div class="detalle-estado-badge detalle-estado-vendido">Vendido</div>
                        <?php elseif ($v['estado'] === 'reservado'): ?>
                        <div class="detalle-estado-badge detalle-estado-reservado">Reservado</div>
                        <?php endif; ?>
                        <?php if ($v['etiqueta_dgt']): ?>
                        <div class="detalle-dgt-badge detalle-dgt-<?= strtolower($v['etiqueta_dgt']) ?>"><?= htmlspecialchars($v['etiqueta_dgt']) ?></div>
                        <?php endif; ?>
                        <img src="<?= htmlspecialchars($galeria[0] ?? '') ?>"
                             alt="<?= htmlspecialchars($v['marca'] . ' ' . $v['modelo']) ?>"
                             class="detalle-imagen-principal" id="imagenPrincipal" />
                    </div>

                    <?php if (count($galeria) > 1): ?>
                    <div class="detalle-miniaturas">
                        <?php foreach ($galeria as $idx => $img): ?>
                        <button class="detalle-miniatura <?= $idx === 0 ? 'activa' : '' ?>"
                                data-src="<?= htmlspecialchars($img) ?>" type="button">
                            <img src="<?= htmlspecialchars($img) ?>" alt="Foto <?= $idx + 1 ?>" />
                        </button>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- INFO -->
                <div class="detalle-info-col">

                    <div class="detalle-cabecera">
                        <span class="detalle-etiqueta"><?= htmlspecialchars($v['tipo']) ?></span>
                        <h1 class="detalle-titulo">
                            <?= htmlspecialchars($v['marca']) ?>
                            <em><?= htmlspecialchars($v['modelo']) ?></em>
                        </h1>
                        <div class="detalle-precio-row">
                            <span class="detalle-precio"><?= number_format($v['precio'], 0, ',', '.') ?> €</span>
                            <?php if (!empty($v['garantia_meses']) && $v['garantia_meses'] > 0): ?>
                            <span class="detalle-garantia">
                                <span class="material-symbols-outlined">verified</span>
                                Garantía <?= $v['garantia_meses'] ?> meses
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="detalle-specs-grid">
                        <div class="detalle-spec-item">
                            <span class="detalle-spec-icono"><?= $svg_año ?></span>
                            <div><span class="detalle-spec-label">Año</span><span class="detalle-spec-valor"><?= $v['año'] ?></span></div>
                        </div>
                        <div class="detalle-spec-item">
                            <span class="detalle-spec-icono"><?= $svg_km ?></span>
                            <div><span class="detalle-spec-label">Kilómetros</span><span class="detalle-spec-valor"><?= number_format($v['km'], 0, ',', '.') ?> km</span></div>
                        </div>
                        <div class="detalle-spec-item">
                            <span class="detalle-spec-icono"><?= $svg_combustible ?></span>
                            <div><span class="detalle-spec-label">Combustible</span><span class="detalle-spec-valor"><?= htmlspecialchars($v['combustible']) ?></span></div>
                        </div>
                        <div class="detalle-spec-item">
                            <span class="detalle-spec-icono"><?= $svg_transmision ?></span>
                            <div><span class="detalle-spec-label">Transmisión</span><span class="detalle-spec-valor"><?= htmlspecialchars($v['transmision']) ?></span></div>
                        </div>
                        <?php if (!empty($v['potencia_cv'])): ?>
                        <div class="detalle-spec-item">
                            <span class="detalle-spec-icono"><?= $svg_cv ?></span>
                            <div><span class="detalle-spec-label">Potencia</span><span class="detalle-spec-valor"><?= $v['potencia_cv'] ?> CV</span></div>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($v['puertas'])): ?>
                        <div class="detalle-spec-item">
                            <span class="detalle-spec-icono"><?= $svg_puertas ?></span>
                            <div><span class="detalle-spec-label">Puertas / Plazas</span><span class="detalle-spec-valor"><?= $v['puertas'] ?> / <?= $v['plazas'] ?></span></div>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($v['color'])): ?>
                        <div class="detalle-spec-item">
                            <span class="detalle-spec-icono"><?= $svg_color ?></span>
                            <div><span class="detalle-spec-label">Color</span><span class="detalle-spec-valor"><?= htmlspecialchars($v['color']) ?></span></div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <?php if ($v['estado'] === 'disponible'): ?>
                    <div class="detalle-acciones">
                        <button class="detalle-btn detalle-btn--primario" id="btnCesta"
                            data-id="<?= $v['id_vehiculo'] ?>"
                            data-marca="<?= htmlspecialchars($v['marca']) ?>"
                            data-modelo="<?= htmlspecialchars($v['modelo']) ?>"
                            data-precio="<?= $v['precio'] ?>"
                            data-imagen="<?= htmlspecialchars($v['imagen'] ?? '') ?>">
                            <span class="material-symbols-outlined">shopping_cart</span>
                            <span>Añadir a la cesta</span>
                        </button>
                        <a href="servicios.php?vehiculo=<?= $v['id_vehiculo'] ?>" class="detalle-btn detalle-btn--secundario">
                            <span class="material-symbols-outlined">calendar_month</span>
                            <span>Solicitar cita</span>
                        </a>
                        <a href="contacto.php?asunto=Consulta+de+inventario&vehiculo=<?= urlencode($v['marca'].' '.$v['modelo']) ?>" class="detalle-btn detalle-btn--ghost">
                            <span class="material-symbols-outlined">mail</span>
                            <span>Preguntar</span>
                        </a>
                    </div>
                    <div class="detalle-cesta-msg" id="cestaMsgOk">
                        <span class="material-symbols-outlined">check_circle</span>
                        Vehículo añadido a la cesta
                    </div>
                    <div class="detalle-cesta-msg detalle-cesta-msg--ya" id="cestaMsgYa">
                        <span class="material-symbols-outlined">info</span>
                        Este vehículo ya está en tu cesta
                    </div>
                    <?php else: ?>
                    <div class="detalle-no-disponible">
                        <span class="material-symbols-outlined">block</span>
                        Este vehículo ya no está disponible.
                        <a href="vehiculos.php">Ver otros vehículos</a>
                    </div>
                    <?php endif; ?>

                </div>
            </div><!-- /detalle-grid -->

            <div class="detalle-separador"></div>

            <div class="detalle-inferior-grid">

                <div class="detalle-desc-col">
                    <span class="detalle-panel-etiqueta">Sobre este vehículo</span>
                    <h2 class="detalle-panel-titulo">Descripción <em>detallada</em></h2>
                    <div class="detalle-subrayado"></div>
                    <p class="detalle-descripcion-texto">
                        <?= nl2br(htmlspecialchars($v['descripcion'] ?? 'Sin descripción disponible.')) ?>
                    </p>
                    <div class="detalle-highlights">
                        <div class="detalle-highlight">
                            <span class="material-symbols-outlined">verified_user</span>
                            <span>Inspección técnica superada</span>
                        </div>
                        <div class="detalle-highlight">
                            <span class="material-symbols-outlined">history</span>
                            <span>Historial de mantenimiento</span>
                        </div>
                        <div class="detalle-highlight">
                            <span class="material-symbols-outlined">description</span>
                            <span>Tramitación en toda España</span>
                        </div>
                        <?php if (!empty($v['garantia_meses']) && $v['garantia_meses'] > 0): ?>
                        <div class="detalle-highlight">
                            <span class="material-symbols-outlined">shield</span>
                            <span>Garantía <?= $v['garantia_meses'] ?> meses</span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="detalle-fin-col">
                    <span class="detalle-panel-etiqueta">Financiación</span>
                    <h2 class="detalle-panel-titulo">Calcula tu <em>cuota</em></h2>
                    <div class="detalle-subrayado"></div>

                    <div class="financiacion-form">
                        <div class="financiacion-precio-base">
                            <span class="financiacion-precio-label">Precio del vehículo</span>
                            <span class="financiacion-precio-valor"><?= number_format($v['precio'], 0, ',', '.') ?> €</span>
                        </div>
                        <div class="financiacion-campo">
                            <label class="financiacion-label">Entrada<span class="financiacion-valor-actual" id="entradaValor">0 €</span></label>
                            <input type="range" id="entradaSlider" class="financiacion-slider"
                                   min="0" max="<?= round($v['precio'] * 0.5) ?>" step="500" value="0"
                                   data-precio="<?= $v['precio'] ?>" />
                            <div class="financiacion-slider-labels">
                                <span>0 €</span>
                                <span><?= number_format(round($v['precio'] * 0.5), 0, ',', '.') ?> €</span>
                            </div>
                        </div>
                        <div class="financiacion-campo">
                            <label class="financiacion-label">Plazo<span class="financiacion-valor-actual" id="plazoValor">48 meses</span></label>
                            <input type="range" id="plazoSlider" class="financiacion-slider" min="12" max="96" step="12" value="48" />
                            <div class="financiacion-slider-labels"><span>12 m</span><span>96 m</span></div>
                        </div>
                        <div class="financiacion-resultado">
                            <div class="financiacion-cuota-wrap">
                                <span class="financiacion-cuota-label">Cuota estimada</span>
                                <span class="financiacion-cuota" id="cuotaMensual">— €/mes</span>
                            </div>
                            <p class="financiacion-aviso">* Cálculo orientativo al 6,9% TAE. Sujeto a aprobación financiera.</p>
                        </div>
                        <a href="contacto.php?asunto=Solicitud+de+financiacion&vehiculo=<?= urlencode($v['marca'].' '.$v['modelo']) ?>" class="financiacion-cta">
                            Solicitar financiación real
                            <span class="material-symbols-outlined">arrow_forward</span>
                        </a>
                    </div>
                </div>

            </div><!-- /detalle-inferior-grid -->

        </div><!-- /detalle-card -->

        <!-- SIMILARES -->
        <?php if (!empty($similares)): ?>
        <div class="detalle-similares">
            <span class="detalle-panel-etiqueta">También te puede interesar</span>
            <h2 class="detalle-panel-titulo detalle-panel-titulo--light">Vehículos <em>similares</em></h2>
            <div class="detalle-subrayado"></div>
            <div class="detalle-similares-grid">
                <?php foreach ($similares as $s): ?>
                <div class="tv-pequena-wrap tarjeta-v-anim">
                    <div class="tv-imagen-wrap">
                        <img src="<?= htmlspecialchars($s['imagen'] ?? '') ?>"
                             alt="<?= htmlspecialchars($s['marca'].' '.$s['modelo']) ?>"
                             class="tv-imagen" />
                        <div class="tv-overlay"></div>
                        <span class="tv-tipo-badge"><?= htmlspecialchars($s['tipo']) ?></span>
                    </div>
                    <div class="tv-contenido">
                        <div class="tv-header">
                            <div>
                                <h3 class="tv-marca"><?= htmlspecialchars($s['marca']) ?></h3>
                                <p class="tv-modelo"><?= htmlspecialchars($s['modelo']) ?></p>
                            </div>
                            <p class="tv-precio"><?= number_format($s['precio'], 0, ',', '.') ?> €</p>
                        </div>
                        <div class="tv-specs">
                            <span class="tv-spec-item"><?= $svg_año2 ?><?= $s['año'] ?></span>
                            <span class="tv-spec-item"><?= $svg_km2 ?><?= number_format($s['km'], 0, ',', '.') ?> km</span>
                        </div>
                        <div class="tv-botones">
                            <a href="vehiculo_detalle.php?id=<?= $s['id_vehiculo'] ?>" class="tv-btn-ver">Ver detalles</a>
                            <button class="tv-btn-cesta"
                                data-id="<?= $s['id_vehiculo'] ?>"
                                data-marca="<?= htmlspecialchars($s['marca']) ?>"
                                data-modelo="<?= htmlspecialchars($s['modelo']) ?>"
                                data-precio="<?= $s['precio'] ?>"
                                data-imagen="<?= htmlspecialchars($s['imagen'] ?? '') ?>">
                                <span class="material-symbols-outlined">shopping_cart</span>
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

    </div><!-- /detalle-page-inner -->
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>
<script src="../../public/js/nav.js"></script>
<script src="../../public/js/bocadilloUsuario.js"></script>
<script src="../../public/js/vehiculo_detalle.js"></script>
</body>
</html>
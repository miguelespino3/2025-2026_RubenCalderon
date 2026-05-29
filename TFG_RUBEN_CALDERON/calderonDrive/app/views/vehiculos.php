<?php
session_start();
require_once __DIR__ . '/../../app/config/conexion.php';

$marca       = $_GET['marca']       ?? '';
$modelo      = $_GET['modelo']      ?? '';
$tipo        = $_GET['tipo']        ?? '';
$combustible = $_GET['combustible'] ?? '';
$año_min     = $_GET['año_min']     ?? '';
$año_max     = $_GET['año_max']     ?? '';
$km_max      = $_GET['km_max']      ?? '';
$precio_min  = $_GET['precio_min']  ?? '';
$precio_max  = $_GET['precio_max']  ?? '';
$por_pagina  = 8;

$where  = ["estado IN ('disponible','reservado','vendido')"];
$params = [];

if ($marca)       { $where[] = "marca = ?";       $params[] = $marca; }
if ($modelo)      { $where[] = "modelo = ?";      $params[] = $modelo; }
if ($tipo)        { $where[] = "tipo = ?";         $params[] = $tipo; }
if ($combustible) { $where[] = "combustible = ?"; $params[] = $combustible; }
if ($año_min)     { $where[] = "año >= ?";        $params[] = (int)$año_min; }
if ($año_max)     { $where[] = "año <= ?";        $params[] = (int)$año_max; }
if ($km_max)      { $where[] = "km <= ?";         $params[] = (int)$km_max; }
if ($precio_min)  { $where[] = "precio >= ?";     $params[] = (int)$precio_min; }
if ($precio_max)  { $where[] = "precio <= ?";     $params[] = $precio_max; }

$where_sql = implode(' AND ', $where);

$stmt_total = $conexion->prepare("SELECT COUNT(*) FROM vehiculo WHERE $where_sql");
$stmt_total->execute($params);
$total_coches = (int)$stmt_total->fetchColumn();
$hay_mas = $por_pagina < $total_coches;

$orden_personalizado = "FIELD(marca, 'Porsche', 'BMW', 'Audi', 'Mercedes-Benz', 'Lexus', 'Volvo')";
$sql = "SELECT * FROM vehiculo WHERE $where_sql ORDER BY estado ASC, $orden_personalizado, id_vehiculo ASC LIMIT " . (int)$por_pagina . " OFFSET 0";
$stmt = $conexion->prepare($sql);
$stmt->execute($params);
$vehiculos = $stmt->fetchAll(PDO::FETCH_ASSOC);

$marcas       = $conexion->query("SELECT DISTINCT marca FROM vehiculo ORDER BY marca")->fetchAll(PDO::FETCH_COLUMN);
$tipos        = $conexion->query("SELECT DISTINCT tipo FROM vehiculo ORDER BY tipo")->fetchAll(PDO::FETCH_COLUMN);
$combustibles = $conexion->query("SELECT DISTINCT combustible FROM vehiculo ORDER BY combustible")->fetchAll(PDO::FETCH_COLUMN);
$años         = range(2000, 2026);

$modelos = [];
if ($marca) {
    $stmtM = $conexion->prepare("SELECT DISTINCT modelo FROM vehiculo WHERE marca = ? ORDER BY modelo");
    $stmtM->execute([$marca]);
    $modelos = $stmtM->fetchAll(PDO::FETCH_COLUMN);
}

$hay_filtros = $marca || $modelo || $tipo || $combustible || $año_min || $año_max || $km_max || $precio_min || $precio_max;
$num_filtros = count(array_filter([$marca, $modelo, $tipo, $combustible, $año_min, $año_max, $km_max, $precio_min, $precio_max]));

$svg_año        = '<svg class="tv-spec-svg" viewBox="0 0 24 24" fill="currentColor"><path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/></svg>';
$svg_km         = '<svg class="tv-spec-svg" viewBox="0 0 24 24" fill="currentColor"><path d="M20.38 8.57l-1.23 1.85a8 8 0 0 1-.22 7.58H5.07A8 8 0 0 1 15.58 6.85l1.85-1.23A10 10 0 0 0 3.35 19a2 2 0 0 0 1.72 1h13.85a2 2 0 0 0 1.74-1 10 10 0 0 0-.27-10.44zm-9.79 6.84a2 2 0 0 0 2.83 0l5.66-8.49-8.49 5.66a2 2 0 0 0 0 2.83z"/></svg>';
$svg_combustible= '<svg class="tv-spec-svg" viewBox="0 0 24 24" fill="currentColor"><path d="M19.77 7.23l.01-.01-3.72-3.72L15 4.56l2.11 2.11c-.94.36-1.61 1.26-1.61 2.33 0 1.38 1.12 2.5 2.5 2.5.36 0 .69-.08 1-.21v7.21c0 .55-.45 1-1 1s-1-.45-1-1V14c0-1.1-.9-2-2-2h-1V5c0-1.1-.9-2-2-2H6c-1.1 0-2 .9-2 2v16h10v-7.5h1.5v5c0 1.38 1.12 2.5 2.5 2.5s2.5-1.12 2.5-2.5V9c0-.69-.28-1.32-.73-1.77zM18 10c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zM8 18v-4.5H6L10 7v5h2l-4 6z"/></svg>';
$svg_transmision= '<svg class="tv-spec-svg" viewBox="0 0 24 24" fill="currentColor"><path d="M17 7h-4v1.9l2 2V9h2v4.1l1.9 1.9H19V7zm-6 0H9c-1.1 0-2 .9-2 2v6c0 1.1.9 2 2 2h2c1.1 0 2-.9 2-2V9c0-1.1-.9-2-2-2zm0 8H9V9h2v6zM3 5v14h2V5zm16 0v2h2V5z"/></svg>';

function badgeEstado(string $estado): string {
    if ($estado === 'reservado') return '<span class="tv-estado-badge tv-estado-reservado">Reservado</span>';
    if ($estado === 'vendido')   return '<span class="tv-estado-badge tv-estado-vendido">Vendido</span>';
    return '';
}

function botonCesta(array $v): string {
    if ($v['estado'] === 'disponible') {
        return '<button class="tv-btn-cesta"
            data-id="'    . $v['id_vehiculo'] . '"
            data-marca="' . htmlspecialchars($v['marca'])  . '"
            data-modelo="'. htmlspecialchars($v['modelo']) . '"
            data-precio="'. $v['precio']                   . '"
            data-imagen="'. htmlspecialchars($v['imagen'] ?? '') . '">
            <span class="material-symbols-outlined">shopping_cart</span>
        </button>';
    }
    return '<span class="tv-btn-nodisponible">
        <span class="material-symbols-outlined">block</span>
    </span>';
}
?>
<!doctype html>
<html class="scroll-suave" lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Vehiculos | Calderon Drive</title>
    <link rel="icon" type="image/png" href="../../public/img/logoForma.webp" />
    <link rel="stylesheet" href="../../public/css/fontLocal.css">
    <link rel="stylesheet" href="../../public/css/base.css">
    <link rel="stylesheet" href="../../public/css/nav.css">
    <link rel="stylesheet" href="../../public/css/footer.css">
    <link rel="stylesheet" href="../../public/css/vehiculos.css">
    <link rel="stylesheet" href="../../public/css/chat_filtros.css">
</head>
<body>
    <?php include __DIR__ . '/partials/header.php'; ?>

    <main>

        <!-- HERO -->
        <section class="vehiculos-hero">
            <div class="vehiculos-hero-bg">
                <img src="../../public/img/hero_vehiculos.png" alt="" class="vehiculos-hero-img" />
                <div class="vehiculos-hero-overlay"></div>
                <div class="vehiculos-hero-sombra-pie"></div>
            </div>
            <div class="vehiculos-hero-contenido">
                <p class="vehiculos-hero-subtitulo">
                    Descubre cada vehículo de nuestra flota,<br>
                    seleccionados para quienes <em>exigen lo mejor.</em>
                </p>
            </div>

            <!-- CHAT FILTROS DESKTOP -->
            <div class="chat-filtros-wrap" id="chatFiltrosWrap">
                <div class="chat-filtros-caja" id="chatFiltrosCaja">

                    <!-- Cabecera — clic para abrir/cerrar -->
                    <div class="cf-header" id="cfHeaderToggle">
                        <div class="cf-header-izq">
                            <div class="cf-avatar">
                                <span class="material-symbols-outlined">directions_car</span>
                            </div>
                            <div class="cf-titulo-wrap">
                                <div class="cf-titulo-row">
                                    <div class="cf-titulo">Asistente <span>Calderón Drive</span></div>
                                    <div class="cf-estado-dot"></div>
                                </div>
                                <div class="cf-subtitulo">Busca. Elige. Conduce.</div>
                            </div>
                        </div>
                        <div class="cf-header-der">
                            <button class="cf-btn-reiniciar-icono" id="cfReiniciar" title="Nueva búsqueda" onclick="event.stopPropagation()">
                                <span class="material-symbols-outlined">restart_alt</span>
                            </button>
                            <span class="material-symbols-outlined cf-toggle-flecha">expand_more</span>
                        </div>
                    </div>

                    <!-- Cuerpo colapsable -->
                    <div class="cf-cuerpo" id="cfCuerpo">
                        <div class="cf-cuerpo-inner">
                            <div class="cf-pasos" id="cfPasos"></div>
                            <div class="cf-mensajes" id="cfMensajes"></div>
                            <hr class="cf-sep">
                            <div class="cf-chips-label" id="cfChipsLabel">Elige una opción</div>
                            <div class="cf-chips-row" id="cfChipsRow"></div>
                            <div class="cf-pie">
                                <div class="cf-seleccion-row" id="cfSeleccionRow"></div>
                                <div class="cf-resultados-hint" id="cfResultadosHint"></div>
                                <button class="cf-btn-buscar" id="cfBtnBuscar" disabled>
                                    <span class="material-symbols-outlined">search</span>
                                    Ver vehículos
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- CHAT FILTROS MÓVIL — desplegable -->
        <div class="cf-movil-wrap">
            <div class="cf-movil-toggle-wrap">
               <button class="cf-movil-toggle" id="cfMovilToggle" type="button">
                    <span class="cf-movil-toggle-izq">
                        <div class="cf-avatar">
                            <span class="material-symbols-outlined">directions_car</span>
                        </div>
                            <div class="cf-titulo-wrap">
                                <div class="cf-titulo-row">
                                    <div class="cf-titulo">Asistente <span>Calderón Drive</span></div>
                                </div>
                                <div class="cf-subtitulo">Busca. Elige. Conduce.</div>
                            </div>
                            </span>
                        <div class="cf-estado-dot"></div>
                    <span class="material-symbols-outlined cf-movil-flecha">expand_more</span>
                </button>
                <button class="cf-btn-reiniciar-icono" id="cfReiniciarMovil" title="Nueva búsqueda">
                    <span class="material-symbols-outlined">restart_alt</span>
                </button>
            </div>

            <div class="cf-movil-panel" id="cfMovilPanel">
                <div class="chat-filtros-caja-movil">
                    <div class="cf-pasos" id="cfPasosMovil"></div>
                    <div class="cf-mensajes" id="cfMensajesMovil"></div>
                    <hr class="cf-sep">
                    <div class="cf-chips-label" id="cfChipsLabelMovil">Elige una opción</div>
                    <div class="cf-chips-row" id="cfChipsRowMovil"></div>
                    <div class="cf-pie">
                        <div class="cf-seleccion-row" id="cfSeleccionRowMovil"></div>
                        <div class="cf-resultados-hint" id="cfResultadosHintMovil"></div>
                        <button class="cf-btn-buscar" id="cfBtnBuscarMovil" disabled>
                            <span class="material-symbols-outlined">search</span>
                            Ver vehículos
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- GRID VEHÍCULOS -->
        <section class="vehiculos-grid-seccion">
            <div class="vehiculos-grid-contenedor" id="vehiculosContenedor">

                <?php if (empty($vehiculos)): ?>
                <div class="vehiculos-vacio">
                    <span class="material-symbols-outlined">search_off</span>
                    <p>No se encontraron vehículos con los filtros seleccionados.</p>
                    <a href="vehiculos.php">Ver todos</a>
                </div>
                <?php else: ?>

                <?php
                $total = count($vehiculos);
                $i = 0; $bloque = 0;
                while ($i < $total):
                    $v_grande   = $vehiculos[$i] ?? null; $i++;
                    $v_pequenas = [];
                    for ($j = 0; $j < 3 && $i < $total; $j++, $i++) $v_pequenas[] = $vehiculos[$i];
                    $invertido = $bloque % 2 !== 0;
                ?>

                <?php if ($v_grande): ?>
                <div class="tv-grande-wrap tarjeta-v-anim <?= $invertido ? 'invertida' : '' ?> <?= $v_grande['estado'] !== 'disponible' ? 'tv-no-disponible' : '' ?>">
                    <div class="tv-grande-imagen">
                        <img src="<?= htmlspecialchars($v_grande['imagen'] ?? '') ?>" alt="<?= htmlspecialchars($v_grande['marca'].' '.$v_grande['modelo']) ?>" class="tv-grande-img" />
                        <div class="tv-grande-overlay"></div>
                        <span class="tv-tipo-badge"><?= htmlspecialchars($v_grande['tipo']) ?></span>
                        <?= badgeEstado($v_grande['estado']) ?>
                    </div>
                    <div class="tv-grande-contenido">
                        <div>
                            <h3 class="tv-marca"><?= htmlspecialchars($v_grande['marca']) ?></h3>
                            <p class="tv-modelo"><?= htmlspecialchars($v_grande['modelo']) ?></p>
                        </div>
                        <p class="tv-precio"><?= number_format($v_grande['precio'], 0, ',', '.') ?> €</p>
                        <div class="tv-specs">
                            <span class="tv-spec-item"><?= $svg_año ?><?= $v_grande['año'] ?></span>
                            <span class="tv-spec-item"><?= $svg_km ?><?= number_format($v_grande['km'], 0, ',', '.') ?> km</span>
                            <span class="tv-spec-item"><?= $svg_combustible ?><?= htmlspecialchars($v_grande['combustible']) ?></span>
                            <span class="tv-spec-item"><?= $svg_transmision ?><?= htmlspecialchars($v_grande['transmision'] ?? 'Automático') ?></span>
                        </div>
                        <div class="tv-botones">
                            <a href="vehiculo_detalle.php?id=<?= $v_grande['id_vehiculo'] ?>" class="tv-btn-ver">Ver detalles</a>
                            <?= botonCesta($v_grande) ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (!empty($v_pequenas)): ?>
                <div class="tv-pequenas-grid">
                    <?php foreach ($v_pequenas as $v): ?>
                    <div class="tv-pequena-wrap tarjeta-v-anim <?= $v['estado'] !== 'disponible' ? 'tv-no-disponible' : '' ?>">
                        <div class="tv-imagen-wrap">
                            <img src="<?= htmlspecialchars($v['imagen'] ?? '') ?>" alt="<?= htmlspecialchars($v['marca'].' '.$v['modelo']) ?>" class="tv-imagen" />
                            <div class="tv-overlay"></div>
                            <span class="tv-tipo-badge"><?= htmlspecialchars($v['tipo']) ?></span>
                            <?= badgeEstado($v['estado']) ?>
                        </div>
                        <div class="tv-contenido">
                            <div class="tv-header">
                                <div>
                                    <h3 class="tv-marca"><?= htmlspecialchars($v['marca']) ?></h3>
                                    <p class="tv-modelo"><?= htmlspecialchars($v['modelo']) ?></p>
                                </div>
                                <p class="tv-precio"><?= number_format($v['precio'], 0, ',', '.') ?> €</p>
                            </div>
                            <div class="tv-specs">
                                <span class="tv-spec-item"><?= $svg_año ?><?= $v['año'] ?></span>
                                <span class="tv-spec-item"><?= $svg_km ?><?= number_format($v['km'], 0, ',', '.') ?> km</span>
                                <span class="tv-spec-item"><?= $svg_combustible ?><?= htmlspecialchars($v['combustible']) ?></span>
                                <span class="tv-spec-item"><?= $svg_transmision ?><?= htmlspecialchars($v['transmision'] ?? 'Automático') ?></span>
                            </div>
                            <div class="tv-botones">
                                <a href="vehiculo_detalle.php?id=<?= $v['id_vehiculo'] ?>" class="tv-btn-ver">Ver detalles</a>
                                <?= botonCesta($v) ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <?php $bloque++; endwhile; ?>
                <?php endif; ?>
            </div>

            <?php if ($hay_mas): ?>
            <div class="vehiculos-ver-mas-wrap">
                <button class="vehiculos-ver-mas-btn" id="btnVerMas"
                    data-pagina="2"
                    data-marca="<?= htmlspecialchars($marca) ?>"
                    data-modelo="<?= htmlspecialchars($modelo) ?>"
                    data-tipo="<?= htmlspecialchars($tipo) ?>"
                    data-combustible="<?= htmlspecialchars($combustible) ?>"
                    data-año-min="<?= htmlspecialchars($año_min) ?>"
                    data-año-max="<?= htmlspecialchars($año_max) ?>"
                    data-km="<?= htmlspecialchars($km_max) ?>"
                    data-precio-min="<?= htmlspecialchars($precio_min) ?>"
                    data-precio="<?= htmlspecialchars($precio_max) ?>">
                    <span>Ver más vehículos</span>
                    <span class="material-symbols-outlined">expand_more</span>
                </button>
            </div>
            <?php endif; ?>
        </section>

        <section class="vehiculos-cta">
            <div class="vehiculos-cta-fondo">
                <img src="../../public/img/cta_vehiculos.webp" alt="" class="vehiculos-cta-fondo-img" />
                <div class="vehiculos-cta-overlay"></div>
            </div>
            <div class="vehiculos-cta-contenido">
                <span class="vehiculos-cta-etiqueta">¿Tienes dudas?</span>
                <h2 class="vehiculos-cta-titulo">¿No encuentras <em>lo que buscas</em>?</h2>
                <p class="vehiculos-cta-texto">Nuestro equipo de expertos está disponible para ayudarte a encontrar el vehículo perfecto.</p>
                <div class="vehiculos-cta-botones">
                    <a href="contacto.php" class="vehiculos-cta-btn vehiculos-cta-btn--primario">Contactar ahora</a>
                    <a href="servicios.php" class="vehiculos-cta-btn vehiculos-cta-btn--secundario">Ver servicios</a>
                </div>
            </div>
        </section>

    </main>

    <?php include __DIR__ . '/partials/footer.php'; ?>
    <script src="../../public/js/nav.js"></script>
    <script src="../../public/js/bocadilloUsuario.js"></script>
    <script src="../../public/js/vehiculos.js"></script>
    <script src="../../public/js/chat_filtros.js"></script>
</body>
</html>
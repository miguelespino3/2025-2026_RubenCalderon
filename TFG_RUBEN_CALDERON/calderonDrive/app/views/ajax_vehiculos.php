<?php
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
$pagina      = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 2;
$por_pagina  = 8;
$offset      = ($pagina - 1) * $por_pagina;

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
$total   = (int)$stmt_total->fetchColumn();
$hay_mas = ($offset + $por_pagina) < $total;

$orden_personalizado = "FIELD(marca, 'Porsche', 'BMW', 'Audi', 'Mercedes-Benz', 'Lexus', 'Volvo')";
$sql = "SELECT * FROM vehiculo WHERE $where_sql ORDER BY estado ASC, $orden_personalizado, id_vehiculo ASC LIMIT " . (int)$por_pagina . " OFFSET " . (int)$offset;
$stmt = $conexion->prepare($sql);
$stmt->execute($params);
$vehiculos = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
    return '<span class="tv-btn-nodisponible"><span class="material-symbols-outlined">block</span></span>';
}

$i = 0; $bloque = 0; $total_v = count($vehiculos); $html = '';

while ($i < $total_v):
    $v_grande   = $vehiculos[$i] ?? null; $i++;
    $v_pequenas = [];
    for ($j = 0; $j < 3 && $i < $total_v; $j++, $i++) $v_pequenas[] = $vehiculos[$i];
    $invertido = $bloque % 2 !== 0;

    if ($v_grande):
        $nodisp = $v_grande['estado'] !== 'disponible' ? 'tv-no-disponible' : '';
        $clase  = $invertido ? 'invertida' : '';
        $html .= '<div class="tv-grande-wrap tarjeta-v-anim ' . $clase . ' ' . $nodisp . '">';
        $html .= '<div class="tv-grande-imagen">';
        $html .= '<img src="' . htmlspecialchars($v_grande['imagen'] ?? '') . '" alt="' . htmlspecialchars($v_grande['marca'].' '.$v_grande['modelo']) . '" class="tv-grande-img" />';
        $html .= '<div class="tv-grande-overlay"></div>';
        $html .= '<span class="tv-tipo-badge">' . htmlspecialchars($v_grande['tipo']) . '</span>';
        $html .= badgeEstado($v_grande['estado']);
        $html .= '</div>';
        $html .= '<div class="tv-grande-contenido">';
        $html .= '<div><h3 class="tv-marca">' . htmlspecialchars($v_grande['marca']) . '</h3><p class="tv-modelo">' . htmlspecialchars($v_grande['modelo']) . '</p></div>';
        $html .= '<p class="tv-precio">' . number_format($v_grande['precio'], 0, ',', '.') . ' €</p>';
        $html .= '<div class="tv-specs">';
        $html .= '<span class="tv-spec-item">' . $svg_año . $v_grande['año'] . '</span>';
        $html .= '<span class="tv-spec-item">' . $svg_km . number_format($v_grande['km'], 0, ',', '.') . ' km</span>';
        $html .= '<span class="tv-spec-item">' . $svg_combustible . htmlspecialchars($v_grande['combustible']) . '</span>';
        $html .= '<span class="tv-spec-item">' . $svg_transmision . htmlspecialchars($v_grande['transmision'] ?? 'Automático') . '</span>';
        $html .= '</div>';
        $html .= '<div class="tv-botones">';
        $html .= '<a href="vehiculo_detalle.php?id=' . $v_grande['id_vehiculo'] . '" class="tv-btn-ver">Ver detalles</a>';
        $html .= botonCesta($v_grande);
        $html .= '</div></div></div>';
    endif;

    if (!empty($v_pequenas)):
        $html .= '<div class="tv-pequenas-grid">';
        foreach ($v_pequenas as $v):
            $nodisp = $v['estado'] !== 'disponible' ? 'tv-no-disponible' : '';
            $html .= '<div class="tv-pequena-wrap tarjeta-v-anim ' . $nodisp . '">';
            $html .= '<div class="tv-imagen-wrap">';
            $html .= '<img src="' . htmlspecialchars($v['imagen'] ?? '') . '" alt="' . htmlspecialchars($v['marca'].' '.$v['modelo']) . '" class="tv-imagen" />';
            $html .= '<div class="tv-overlay"></div>';
            $html .= '<span class="tv-tipo-badge">' . htmlspecialchars($v['tipo']) . '</span>';
            $html .= badgeEstado($v['estado']);
            $html .= '</div>';
            $html .= '<div class="tv-contenido"><div class="tv-header"><div>';
            $html .= '<h3 class="tv-marca">' . htmlspecialchars($v['marca']) . '</h3>';
            $html .= '<p class="tv-modelo">' . htmlspecialchars($v['modelo']) . '</p></div>';
            $html .= '<p class="tv-precio">' . number_format($v['precio'], 0, ',', '.') . ' €</p></div>';
            $html .= '<div class="tv-specs">';
            $html .= '<span class="tv-spec-item">' . $svg_año . $v['año'] . '</span>';
            $html .= '<span class="tv-spec-item">' . $svg_km . number_format($v['km'], 0, ',', '.') . ' km</span>';
            $html .= '<span class="tv-spec-item">' . $svg_combustible . htmlspecialchars($v['combustible']) . '</span>';
            $html .= '<span class="tv-spec-item">' . $svg_transmision . htmlspecialchars($v['transmision'] ?? 'Automático') . '</span>';
            $html .= '</div>';
            $html .= '<div class="tv-botones">';
            $html .= '<a href="vehiculo_detalle.php?id=' . $v['id_vehiculo'] . '" class="tv-btn-ver">Ver detalles</a>';
            $html .= botonCesta($v);
            $html .= '</div></div></div>';
        endforeach;
        $html .= '</div>';
    endif;
    $bloque++;
endwhile;

header('Content-Type: application/json');
echo json_encode(['html' => $html, 'hay_mas' => $hay_mas, 'siguiente_pagina' => $pagina + 1]);
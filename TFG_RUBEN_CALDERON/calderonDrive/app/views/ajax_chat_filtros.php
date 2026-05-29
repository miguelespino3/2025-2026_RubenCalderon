<?php
/**
 * ajax_chat_filtros.php
 * Endpoint para el chat de búsqueda de vehículos Calderón Drive.
 * 
 * Acciones:
 *   ?accion=opciones_marca              → lista de marcas disponibles
 *   ?accion=opciones_modelo&marca=X     → modelos de esa marca
 *   ?accion=opciones_tipo               → tipos disponibles en BD
 *   ?accion=opciones_combustible        → combustibles disponibles en BD
 *   ?accion=opciones_presupuesto        → rangos de precio calculados
 *   ?accion=buscar&marca=X&modelo=X...  → devuelve HTML de tarjetas + total
 */

require_once __DIR__ . '/../../app/config/conexion.php';
header('Content-Type: application/json; charset=utf-8');

$accion = $_GET['accion'] ?? '';

// ─── SVGs reutilizados ────────────────────────────────────────────────────────
$svg_año         = '<svg class="tv-spec-svg" viewBox="0 0 24 24" fill="currentColor"><path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/></svg>';
$svg_km          = '<svg class="tv-spec-svg" viewBox="0 0 24 24" fill="currentColor"><path d="M20.38 8.57l-1.23 1.85a8 8 0 0 1-.22 7.58H5.07A8 8 0 0 1 15.58 6.85l1.85-1.23A10 10 0 0 0 3.35 19a2 2 0 0 0 1.72 1h13.85a2 2 0 0 0 1.74-1 10 10 0 0 0-.27-10.44zm-9.79 6.84a2 2 0 0 0 2.83 0l5.66-8.49-8.49 5.66a2 2 0 0 0 0 2.83z"/></svg>';
$svg_combustible = '<svg class="tv-spec-svg" viewBox="0 0 24 24" fill="currentColor"><path d="M19.77 7.23l.01-.01-3.72-3.72L15 4.56l2.11 2.11c-.94.36-1.61 1.26-1.61 2.33 0 1.38 1.12 2.5 2.5 2.5.36 0 .69-.08 1-.21v7.21c0 .55-.45 1-1 1s-1-.45-1-1V14c0-1.1-.9-2-2-2h-1V5c0-1.1-.9-2-2-2H6c-1.1 0-2 .9-2 2v16h10v-7.5h1.5v5c0 1.38 1.12 2.5 2.5 2.5s2.5-1.12 2.5-2.5V9c0-.69-.28-1.32-.73-1.77zM18 10c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zM8 18v-4.5H6L10 7v5h2l-4 6z"/></svg>';
$svg_transmision = '<svg class="tv-spec-svg" viewBox="0 0 24 24" fill="currentColor"><path d="M17 7h-4v1.9l2 2V9h2v4.1l1.9 1.9H19V7zm-6 0H9c-1.1 0-2 .9-2 2v6c0 1.1.9 2 2 2h2c1.1 0 2-.9 2-2V9c0-1.1-.9-2-2-2zm0 8H9V9h2v6zM3 5v14h2V5zm16 0v2h2V5z"/></svg>';

// ─── Helpers ──────────────────────────────────────────────────────────────────
function badgeEstado(string $estado): string {
    if ($estado === 'reservado') return '<span class="tv-estado-badge tv-estado-reservado">Reservado</span>';
    if ($estado === 'vendido')   return '<span class="tv-estado-badge tv-estado-vendido">Vendido</span>';
    return '';
}

function botonCesta(array $v): string {
    if ($v['estado'] === 'disponible') {
        return '<button class="tv-btn-cesta"
            data-id="'     . $v['id_vehiculo']                    . '"
            data-marca="'  . htmlspecialchars($v['marca'])         . '"
            data-modelo="' . htmlspecialchars($v['modelo'])        . '"
            data-precio="' . $v['precio']                          . '"
            data-imagen="' . htmlspecialchars($v['imagen'] ?? '')   . '">
            <span class="material-symbols-outlined">shopping_cart</span>
        </button>';
    }
    return '<span class="tv-btn-nodisponible"><span class="material-symbols-outlined">block</span></span>';
}

// ─── Acciones ─────────────────────────────────────────────────────────────────

try {

    // -- MARCAS ----------------------------------------------------------------
    if ($accion === 'opciones_marca') {
        $rows = $conexion
            ->query("SELECT DISTINCT marca FROM vehiculo WHERE estado IN ('disponible','reservado','vendido') ORDER BY marca")
            ->fetchAll(PDO::FETCH_COLUMN);
        echo json_encode(['opciones' => $rows]);
        exit;
    }

    // -- MODELOS ---------------------------------------------------------------
    if ($accion === 'opciones_modelo') {
        $marca = $_GET['marca'] ?? '';
        if (!$marca) { echo json_encode(['opciones' => []]); exit; }
        $stmt = $conexion->prepare(
            "SELECT DISTINCT modelo FROM vehiculo
             WHERE marca = ? AND estado IN ('disponible','reservado','vendido')
             ORDER BY modelo"
        );
        $stmt->execute([$marca]);
        $rows = $stmt->fetchAll(PDO::FETCH_COLUMN);
        // Añadimos opción "Todos los modelos" al inicio
        array_unshift($rows, 'Todos los modelos');
        echo json_encode(['opciones' => $rows]);
        exit;
    }

    // -- TIPOS -----------------------------------------------------------------
    if ($accion === 'opciones_tipo') {
        $rows = $conexion
            ->query("SELECT DISTINCT tipo FROM vehiculo WHERE estado IN ('disponible','reservado','vendido') ORDER BY tipo")
            ->fetchAll(PDO::FETCH_COLUMN);
        array_unshift($rows, 'Cualquier tipo');
        echo json_encode(['opciones' => $rows]);
        exit;
    }

    // -- COMBUSTIBLES ----------------------------------------------------------
    if ($accion === 'opciones_combustible') {
        $rows = $conexion
            ->query("SELECT DISTINCT combustible FROM vehiculo WHERE estado IN ('disponible','reservado','vendido') ORDER BY combustible")
            ->fetchAll(PDO::FETCH_COLUMN);
        array_unshift($rows, 'Cualquiera');
        echo json_encode(['opciones' => $rows]);
        exit;
    }

    // -- PRESUPUESTO (rangos calculados sobre precios reales) ------------------
    if ($accion === 'opciones_presupuesto') {
        $min = (int)$conexion->query("SELECT MIN(precio) FROM vehiculo WHERE estado IN ('disponible','reservado','vendido')")->fetchColumn();
        $max = (int)$conexion->query("SELECT MAX(precio) FROM vehiculo WHERE estado IN ('disponible','reservado','vendido')")->fetchColumn();

        // Generamos 4 rangos dinámicos + opción sin límite
        $paso = ($max - $min) / 4;
        $rangos = [];
        for ($i = 0; $i < 4; $i++) {
            $desde = (int)round($min + $paso * $i);
            $hasta = (int)round($min + $paso * ($i + 1));
            $rangos[] = [
                'label'      => number_format($desde, 0, ',', '.') . ' € – ' . number_format($hasta, 0, ',', '.') . ' €',
                'precio_min' => $desde,
                'precio_max' => $hasta,
            ];
        }
        $rangos[] = ['label' => 'Sin límite de presupuesto', 'precio_min' => '', 'precio_max' => ''];
        echo json_encode(['rangos' => $rangos]);
        exit;
    }

    // -- BÚSQUEDA FINAL --------------------------------------------------------
    if ($accion === 'buscar') {
        $marca       = $_GET['marca']       ?? '';
        $modelo      = $_GET['modelo']      ?? '';
        $tipo        = $_GET['tipo']        ?? '';
        $combustible = $_GET['combustible'] ?? '';
        $precio_min  = $_GET['precio_min']  ?? '';
        $precio_max  = $_GET['precio_max']  ?? '';
        $por_pagina  = 8;

        $where  = ["estado IN ('disponible','reservado','vendido')"];
        $params = [];

        if ($marca && $marca !== 'Cualquier marca')       { $where[] = "marca = ?";        $params[] = $marca; }
        if ($modelo && $modelo !== 'Todos los modelos')   { $where[] = "modelo = ?";       $params[] = $modelo; }
        if ($tipo && $tipo !== 'Cualquier tipo')           { $where[] = "tipo = ?";          $params[] = $tipo; }
        if ($combustible && $combustible !== 'Cualquiera'){ $where[] = "combustible = ?";  $params[] = $combustible; }
        if ($precio_min !== '')                            { $where[] = "precio >= ?";       $params[] = (int)$precio_min; }
        if ($precio_max !== '')                            { $where[] = "precio <= ?";       $params[] = (int)$precio_max; }

        $where_sql = implode(' AND ', $where);

        $total = (int)$conexion->prepare("SELECT COUNT(*) FROM vehiculo WHERE $where_sql")
                               ->execute($params) ? 0 : 0;
        $stmt_total = $conexion->prepare("SELECT COUNT(*) FROM vehiculo WHERE $where_sql");
        $stmt_total->execute($params);
        $total = (int)$stmt_total->fetchColumn();

        $sql  = "SELECT * FROM vehiculo WHERE $where_sql ORDER BY estado ASC, id_vehiculo DESC LIMIT " . $por_pagina;
        $stmt = $conexion->prepare($sql);
        $stmt->execute($params);
        $vehiculos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $hay_mas = $total > $por_pagina;

        // Construir los parámetros para el botón "Ver más" (compatibles con ajax_vehiculos.php)
        $params_vermás = http_build_query([
            'marca'       => $marca === 'Cualquier marca'   ? '' : $marca,
            'modelo'      => $modelo === 'Todos los modelos' ? '' : $modelo,
            'tipo'        => $tipo === 'Cualquier tipo'     ? '' : $tipo,
            'combustible' => $combustible === 'Cualquiera'  ? '' : $combustible,
            'precio_min'  => $precio_min,
            'precio_max'  => $precio_max,
        ]);

        // ── HTML tarjetas ─────────────────────────────────────────────────────
        global $svg_año, $svg_km, $svg_combustible, $svg_transmision;

        $html = '';
        $i = 0; $bloque = 0; $total_v = count($vehiculos);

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
                $html .= '<img src="' . htmlspecialchars($v_grande['imagen'] ?? '') . '" alt="' . htmlspecialchars($v_grande['marca'] . ' ' . $v_grande['modelo']) . '" class="tv-grande-img" />';
                $html .= '<div class="tv-grande-overlay"></div>';
                $html .= '<span class="tv-tipo-badge">' . htmlspecialchars($v_grande['tipo']) . '</span>';
                $html .= badgeEstado($v_grande['estado']);
                $html .= '</div>';
                $html .= '<div class="tv-grande-contenido"><div>';
                $html .= '<h3 class="tv-marca">' . htmlspecialchars($v_grande['marca']) . '</h3>';
                $html .= '<p class="tv-modelo">' . htmlspecialchars($v_grande['modelo']) . '</p></div>';
                $html .= '<p class="tv-precio">' . number_format($v_grande['precio'], 0, ',', '.') . ' €</p>';
                $html .= '<div class="tv-specs">';
                $html .= '<span class="tv-spec-item">' . $svg_año . $v_grande['año'] . '</span>';
                $html .= '<span class="tv-spec-item">' . $svg_km . number_format($v_grande['km'], 0, ',', '.') . ' km</span>';
                $html .= '<span class="tv-spec-item">' . $svg_combustible . htmlspecialchars($v_grande['combustible']) . '</span>';
                $html .= '<span class="tv-spec-item">' . $svg_transmision . htmlspecialchars($v_grande['transmision'] ?? 'Automático') . '</span>';
                $html .= '</div><div class="tv-botones">';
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
                    $html .= '<img src="' . htmlspecialchars($v['imagen'] ?? '') . '" alt="' . htmlspecialchars($v['marca'] . ' ' . $v['modelo']) . '" class="tv-imagen" />';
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
                    $html .= '</div><div class="tv-botones">';
                    $html .= '<a href="vehiculo_detalle.php?id=' . $v['id_vehiculo'] . '" class="tv-btn-ver">Ver detalles</a>';
                    $html .= botonCesta($v);
                    $html .= '</div></div></div>';
                endforeach;
                $html .= '</div>';
            endif;

            $bloque++;
        endwhile;

        echo json_encode([
            'html'         => $html,
            'total'        => $total,
            'hay_mas'      => $hay_mas,
            'params_vermas'=> $params_vermás,
        ]);
        exit;
    }

    // Acción desconocida
    http_response_code(400);
    echo json_encode(['error' => 'Acción no válida']);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error de base de datos']);
}
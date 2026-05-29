<?php
session_start();
require_once __DIR__ . '/../../config/conexion.php';

header('Content-Type: application/json');

if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'admin') {
    echo json_encode(['ok' => false, 'error' => 'Acceso denegado']);
    exit();
}

// Campos obligatorios
$campos = ['marca', 'modelo', 'anio', 'precio', 'combustible', 'tipo', 'km', 'transmision'];
foreach ($campos as $campo) {
    if (empty($_POST[$campo])) {
        echo json_encode(['ok' => false, 'error' => "El campo '$campo' es obligatorio"]);
        exit();
    }
}

$marca          = trim($_POST['marca']);
$modelo         = trim($_POST['modelo']);
$año            = (int)$_POST['anio'];
$precio         = (float)$_POST['precio'];
$combustible    = $_POST['combustible'];
$tipo           = $_POST['tipo'];
$km             = (int)$_POST['km'];
$estado         = $_POST['estado']       ?? 'disponible';
$transmision    = $_POST['transmision'];
$imagen         = trim($_POST['imagen']  ?? '');
$imagen2        = trim($_POST['imagen2'] ?? '');
$imagen3        = trim($_POST['imagen3'] ?? '');
$imagen4        = trim($_POST['imagen4'] ?? '');
$descripcion    = trim($_POST['descripcion']    ?? '');
$potencia_cv    = !empty($_POST['potencia_cv'])    ? (int)$_POST['potencia_cv']    : null;
$puertas        = !empty($_POST['puertas'])        ? (int)$_POST['puertas']        : null;
$plazas         = !empty($_POST['plazas'])         ? (int)$_POST['plazas']         : null;
$color          = trim($_POST['color']             ?? '');
$etiqueta_dgt   = !empty($_POST['etiqueta_dgt'])   ? $_POST['etiqueta_dgt']        : null;
$garantia_meses = !empty($_POST['garantia_meses']) ? (int)$_POST['garantia_meses'] : null;

try {
    $stmt = $conexion->prepare("
        INSERT INTO vehiculo
            (marca, modelo, año, precio, combustible, tipo, km, estado, transmision,
             imagen, imagen2, imagen3, imagen4, descripcion, potencia_cv, puertas,
             plazas, color, etiqueta_dgt, garantia_meses)
        VALUES
            (:marca, :modelo, :anio, :precio, :combustible, :tipo, :km, :estado, :transmision,
             :imagen, :imagen2, :imagen3, :imagen4, :descripcion, :potencia_cv, :puertas,
             :plazas, :color, :etiqueta_dgt, :garantia_meses)
    ");

    $stmt->execute([
        ':marca'          => $marca,
        ':modelo'         => $modelo,
        ':anio'            => $año,
        ':precio'         => $precio,
        ':combustible'    => $combustible,
        ':tipo'           => $tipo,
        ':km'             => $km,
        ':estado'         => $estado,
        ':transmision'    => $transmision,
        ':imagen'         => $imagen  ?: null,
        ':imagen2'        => $imagen2 ?: null,
        ':imagen3'        => $imagen3 ?: null,
        ':imagen4'        => $imagen4 ?: null,
        ':descripcion'    => $descripcion    ?: null,
        ':potencia_cv'    => $potencia_cv,
        ':puertas'        => $puertas,
        ':plazas'         => $plazas,
        ':color'          => $color          ?: null,
        ':etiqueta_dgt'   => $etiqueta_dgt,
        ':garantia_meses' => $garantia_meses,
    ]);

    echo json_encode([
        'ok'      => true,
        'mensaje' => 'Vehículo añadido correctamente.',
        'id'      => $conexion->lastInsertId()
    ]);

} catch (PDOException $e) {
    echo json_encode(['ok' => false, 'error' => 'Error en la base de datos: ' . $e->getMessage()]);
}
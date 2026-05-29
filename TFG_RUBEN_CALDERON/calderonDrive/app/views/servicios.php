<?php
session_start();
require_once __DIR__ . '/../../app/config/conexion.php';

$pagina_actual = basename($_SERVER['SCRIPT_NAME']);

$id_vehiculo_get = isset($_GET['vehiculo']) ? (int)$_GET['vehiculo'] : 0;
$vehiculo_info   = null;
$desde_detalle   = false;

if ($id_vehiculo_get > 0) {
    try {
        $stmtV = $conexion->prepare("SELECT id_vehiculo, marca, modelo FROM vehiculo WHERE id_vehiculo = :id AND estado = 'disponible' LIMIT 1");
        $stmtV->execute([':id' => $id_vehiculo_get]);
        $vehiculo_info = $stmtV->fetch(PDO::FETCH_ASSOC);
        if ($vehiculo_info) $desde_detalle = true;
    } catch (PDOException $e) { /* silencioso */ }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Servicios | Calderon Drive</title>
    <link rel="icon" type="image/png" href="../../public/img/logoForma.webp" />
    <link rel="stylesheet" href="../../public/css/fontLocal.css">
    <link rel="stylesheet" href="../../public/css/base.css">
    <link rel="stylesheet" href="../../public/css/nav.css">
    <link rel="stylesheet" href="../../public/css/footer.css">
    <link rel="stylesheet" href="../../public/css/servicios.css">
</head>
<body>

    <?php include __DIR__ . '/partials/header.php'; ?>

    <!-- HERO -->
    <section class="servicios-hero">
        <div class="servicios-hero-logo-bg">
            <img src="../../public/img/logoForma.webp" alt="" class="servicios-hero-logo-watermark hero-anim-img" />
        </div>
        <div class="servicios-hero-contenido">
            <div class="servicios-hero-texto">
                <p class="servicios-hero-subtitulo hero-anim-texto">
                    Selecciona un servicio para solicitar tu <em>cita exclusiva.</em>
                </p>
            </div>
        </div>
    </section>

    <!-- SECCIÓN SERVICIOS -->
    <section class="servicios-seccion">
        <div class="servicios-contenedor">

            <?php if ($desde_detalle): ?>
            <div class="servicios-vehiculo-banner">
                <span class="material-symbols-outlined">directions_car</span>
                <div>
                    <span class="servicios-vehiculo-etiqueta">Solicitando cita para</span>
                    <strong class="servicios-vehiculo-nombre">
                        <?= htmlspecialchars($vehiculo_info['marca'] . ' ' . $vehiculo_info['modelo']) ?>
                    </strong>
                </div>
                <a href="vehiculo_detalle.php?id=<?= $id_vehiculo_get ?>" class="servicios-vehiculo-volver">
                    <span class="material-symbols-outlined">close</span>
                </a>
            </div>
            <?php endif; ?>

            <div class="servicios-grid">

                <button class="servicio-tarjeta servicio-tarjeta--grande"
                        data-servicio="Prueba de conducción" type="button">
                    <img src="../../public/img/prueba_conduccion.jpeg" alt="Prueba de conducción" class="servicio-tarjeta-img" />
                    <div class="servicio-tarjeta-overlay"></div>
                    <div class="servicio-tarjeta-contenido">
                        <h3 class="servicio-tarjeta-titulo">Prueba de Conducción</h3>
                        <p class="servicio-tarjeta-texto">Experimenta el poder y la precisión de nuestros vehículos en una experiencia única al volante.</p>
                    </div>
                </button>

                <button class="servicio-tarjeta servicio-tarjeta--mediana activo"
                        data-servicio="Consulta de compra" type="button">
                    <img src="../../public/img/consulta_compra.jpeg" alt="Consulta de compra" class="servicio-tarjeta-img" />
                    <div class="servicio-tarjeta-overlay"></div>
                    <div class="servicio-tarjeta-contenido">
                        <h3 class="servicio-tarjeta-titulo">Consulta de Compra</h3>
                        <p class="servicio-tarjeta-texto">Asesoramiento personalizado para encontrar el vehículo perfecto según tus necesidades.</p>
                    </div>
                </button>

                <?php if (!$desde_detalle): ?>
                <button class="servicio-tarjeta servicio-tarjeta--pequeña"
                        data-servicio="Mantenimiento y revisión" type="button">
                    <img src="../../public/img/mantenimiento_revision2.jpg" alt="Mantenimiento y revisión" class="servicio-tarjeta-img" />
                    <div class="servicio-tarjeta-overlay"></div>
                    <div class="servicio-tarjeta-contenido">
                        <h4 class="servicio-tarjeta-titulo">Mantenimiento y Revisión</h4>
                        <p class="servicio-tarjeta-texto">Diagnóstico y mantenimiento de precisión para mantener tu vehículo en estado óptimo.</p>
                    </div>
                </button>
                <?php endif; ?>

            </div>
        </div>
    </section>

    <!-- FORMULARIO CITA -->
    <section class="cita-seccion">

        <div class="cita-fondo">
            <img src="../../public/img/interiorPorshce.jpg" alt="Interior de lujo" class="cita-fondo-img" />
            <div class="cita-fondo-overlay"></div>
        </div>

        <div class="cita-contenedor">
            <div class="cita-panel anim-entrada">

                <div class="cita-encabezado">
                    <h1 class="cita-titulo">Solicitar Cita</h1>
                    <p class="cita-subtitulo">Agenda tu experiencia exclusiva</p>
                </div>

                <div class="cita-servicio-seleccionado">
                    <span class="material-symbols-outlined">check_circle</span>
                    <span id="texto-servicio-seleccionado">Consulta de compra</span>
                </div>

                <?php if ($desde_detalle): ?>
                <div class="cita-vehiculo-info">
                    <span class="material-symbols-outlined">directions_car</span>
                    <span><?= htmlspecialchars($vehiculo_info['marca'] . ' ' . $vehiculo_info['modelo']) ?></span>
                </div>
                <?php endif; ?>

                <div class="cita-mensaje-ok" id="msg-ok-servicios">
                    Cita solicitada correctamente. Nos pondremos en contacto contigo pronto.
                </div>
                <div class="cita-mensaje-error" id="msg-err-servicios"></div>

                <?php if (!isset($_SESSION['id_usuario'])): ?>
                <div class="cita-login-aviso">
                    <span class="material-symbols-outlined">lock</span>
                    <div>
                        <p class="cita-login-texto">Necesitas iniciar sesión para solicitar una cita.</p>
                        <a href="login.php?redirect=servicios.php<?= $id_vehiculo_get ? '%3Fvehiculo%3D'.$id_vehiculo_get : '' ?>" class="cita-login-enlace">
                            Iniciar sesión o crear cuenta →
                        </a>
                    </div>
                </div>
                <?php else: ?>
                <form class="cita-form" id="form-servicios">
                    <input type="hidden" name="tipo_cita"   id="input-tipo-cita"   value="Consulta de compra">
                    <input type="hidden" name="id_vehiculo" id="input-id-vehiculo" value="<?= $id_vehiculo_get ?: '' ?>">

                    <div class="cita-form-grid">
                        <div class="cita-campo">
                            <label class="cita-label">Fecha</label>
                            <input type="date" name="fecha" id="fecha-servicios" class="cita-input"
                                   min="<?= date('Y-m-d') ?>" required>
                        </div>
                    </div>

                    <div class="cita-campo">
                        <label class="cita-label">Hora</label>
                        <input type="hidden" name="hora" id="hora-servicios">
                        <div id="horas-grid-servicios" class="horas-grid">
                            <p class="horas-cargando">Selecciona una fecha para ver las horas disponibles.</p>
                        </div>
                    </div>

                    <div class="cita-campo">
                        <label class="cita-label">Notas adicionales</label>
                        <textarea name="notas" class="cita-input cita-textarea" rows="3"
                            placeholder="<?= $vehiculo_info ? 'Cita para ' . htmlspecialchars($vehiculo_info['marca'].' '.$vehiculo_info['modelo']) . '. Añade cualquier consulta adicional...' : 'Modelo de interés, preferencias especiales...' ?>"></textarea>
                    </div>

                    <div class="cita-form-footer">
                        <p class="cita-usuario-info">
                            <span class="material-symbols-outlined">person</span>
                            Solicitando como <strong><?= htmlspecialchars($_SESSION['nombre']) ?></strong>
                        </p>
                        <button type="submit" class="cita-boton">
                            Confirmar Cita
                            <span class="material-symbols-outlined">arrow_forward</span>
                        </button>
                    </div>
                </form>
                <?php endif; ?>

            </div>
        </div>
    </section>

    <?php include __DIR__ . '/partials/footer.php'; ?>

    <script src="../../public/js/nav.js"></script>
    <script src="../../public/js/bocadilloUsuario.js"></script>
    <script src="../../public/js/servicios.js"></script>
    <script src="../../public/js/horasSelector.js"></script>
    <script>
    // Animaciones entrada contenedores
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) entry.target.classList.add('visible');
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.anim-entrada').forEach(function(el) {
        observer.observe(el);
    });
    </script>
</body>
</html>
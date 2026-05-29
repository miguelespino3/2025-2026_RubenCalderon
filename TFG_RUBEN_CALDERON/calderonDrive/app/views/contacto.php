<?php
session_start();
$pagina_actual = basename($_SERVER['SCRIPT_NAME']);

$asunto_get   = isset($_GET['asunto'])   ? htmlspecialchars(urldecode($_GET['asunto']))   : '';
$vehiculo_get = isset($_GET['vehiculo']) ? htmlspecialchars(urldecode($_GET['vehiculo'])) : '';

$mensaje_pre = '';
if ($vehiculo_get) {
    if (strpos($asunto_get, 'financiaci') !== false) {
        $mensaje_pre = "Estoy interesado/a en solicitar financiación para el vehículo {$vehiculo_get}. Me gustaría recibir información sobre las opciones disponibles y condiciones.";
    } elseif (strpos($asunto_get, 'inventario') !== false || strpos($asunto_get, 'visita') !== false) {
        $mensaje_pre = "Me gustaría obtener más información sobre el vehículo {$vehiculo_get}. ¿Podría contactarme para concertar una visita?";
    } else {
        $mensaje_pre = "Consulta sobre el vehículo: {$vehiculo_get}.";
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contacto | Calderon Drive</title>
    <link rel="icon" type="image/png" href="../../public/img/logoForma.webp" />
    <link rel="stylesheet" href="../../public/css/fontLocal.css">
    <link rel="stylesheet" href="../../public/css/base.css">
    <link rel="stylesheet" href="../../public/css/nav.css">
    <link rel="stylesheet" href="../../public/css/footer.css">
    <link rel="stylesheet" href="../../public/css/contacto.css">
</head>
<body>

    <?php include __DIR__ . '/partials/header.php'; ?>

    <!-- HERO -->
    <section class="contacto-hero">
        <div class="contacto-hero-logo-bg">
            <img src="../../public/img/hero_contacto.png" alt=""
                 class="contacto-hero-logo-watermark contacto-hero-asiento-1" />
            <img src="../../public/img/hero_contacto.png" alt=""
                 class="contacto-hero-logo-watermark contacto-hero-asiento-2" />
        </div>
        <div class="contacto-hero-contenido">
            <p class="contacto-hero-subtitulo">
                Experimente una consulta personalizada con <em>nuestros expertos.</em>
            </p>
        </div>
    </section>

    <!-- CONTENIDO PRINCIPAL -->
    <section class="contacto-seccion">
        <div class="contacto-grid">

            <!-- Formulario -->
            <div class="contacto-formulario-panel">

                <div class="contacto-panel-encabezado">
                    <span class="contacto-etiqueta">Formulario de Contacto</span>
                    <?php if ($vehiculo_get): ?>
                    <div class="contacto-vehiculo-badge">
                        <span class="material-symbols-outlined">directions_car</span>
                        <?= htmlspecialchars($vehiculo_get) ?>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="contacto-mensaje-ok" id="msg-ok-contacto">
                    Mensaje enviado correctamente. Nos pondremos en contacto pronto.
                </div>
                <div class="contacto-mensaje-error" id="msg-err-contacto"></div>

                <form class="contacto-form" id="form-contacto">

                    <?php if ($vehiculo_get): ?>
                    <input type="hidden" name="vehiculo_ref" value="<?= htmlspecialchars($vehiculo_get) ?>">
                    <?php endif; ?>

                    <div class="contacto-campo">
                        <div class="contacto-campo-inner">
                            <label class="contacto-label">Nombre completo</label>
                            <input type="text" name="nombre" class="contacto-input"
                                   value="<?= isset($_SESSION['nombre']) ? htmlspecialchars($_SESSION['nombre'] . ' ' . ($_SESSION['apellido1'] ?? '')) : '' ?>"
                                   placeholder="Alejandro Valdés" required />
                        </div>
                    </div>

                    <div class="contacto-campo">
                        <div class="contacto-campo-inner">
                            <label class="contacto-label">Correo electrónico</label>
                            <input type="email" name="email" class="contacto-input"
                                   value="<?= isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : '' ?>"
                                   placeholder="contacto@ejemplo.com" required />
                        </div>
                    </div>

                    <div class="contacto-campo">
                        <div class="contacto-campo-inner">
                            <label class="contacto-label">Asunto</label>
                            <select name="asunto" class="contacto-input contacto-select" required>
                                <option value="" disabled <?= !$asunto_get ? 'selected' : '' ?>>Selecciona un asunto</option>
                                <option value="Consulta de inventario"      <?= $asunto_get === 'Consulta de inventario'      ? 'selected' : '' ?>>Consulta de inventario</option>
                                <option value="Solicitud de visita privada" <?= $asunto_get === 'Solicitud de visita privada' ? 'selected' : '' ?>>Solicitud de visita privada</option>
                                <option value="Solicitud de financiación"   <?= strpos($asunto_get, 'financiaci') !== false   ? 'selected' : '' ?>>Solicitud de financiación</option>
                                <option value="Servicio y mantenimiento"    <?= $asunto_get === 'Servicio y mantenimiento'    ? 'selected' : '' ?>>Servicio y mantenimiento</option>
                                <option value="Tasación de vehículo"        <?= $asunto_get === 'Tasación de vehículo'        ? 'selected' : '' ?>>Tasación de vehículo</option>
                                <option value="Otro"                        <?= $asunto_get === 'Otro'                        ? 'selected' : '' ?>>Otro</option>
                            </select>
                        </div>
                    </div>

                    <div class="contacto-separador">
                        <div class="contacto-separador-linea"></div>
                        <div class="contacto-separador-punto"></div>
                        <div class="contacto-separador-linea"></div>
                    </div>

                    <div class="contacto-campo">
                        <div class="contacto-campo-inner">
                            <label class="contacto-label">Mensaje</label>
                            <textarea name="mensaje" class="contacto-input contacto-textarea"
                                      rows="4"
                                      placeholder="¿En qué podemos ayudarle?" required><?= $mensaje_pre ?></textarea>
                        </div>
                    </div>

                    <div class="contacto-form-footer">
                        <div class="contacto-seguridad">
                            <div class="contacto-seguridad-dot"></div>
                            Comunicación segura y confidencial
                        </div>
                        <button type="submit" class="contacto-boton">
                            Enviar Mensaje
                            <span class="material-symbols-outlined">arrow_forward</span>
                        </button>
                    </div>

                </form>
            </div>

            <!-- Info + Mapa -->
            <div class="contacto-info-columna">
                <div class="contacto-info-panel">
                    <div class="contacto-panel-encabezado">
                        <span class="contacto-etiqueta">El Concesionario</span>
                        <h2 class="contacto-panel-titulo">Fregenal de <em>la Sierra</em></h2>
                    </div>
                    <div class="contacto-info-lista">
                        <div class="contacto-info-item">
                            <span class="material-symbols-outlined contacto-info-icono">location_on</span>
                            <div>
                                <p class="contacto-info-label">Dirección</p>
                                <p class="contacto-info-texto">Calle de la Excelencia, 8<br>06340 Fregenal de la Sierra, Badajoz</p>
                            </div>
                        </div>
                        <div class="contacto-info-item">
                            <span class="material-symbols-outlined contacto-info-icono">call</span>
                            <div>
                                <p class="contacto-info-label">Teléfono</p>
                                <p class="contacto-info-texto">+34 654 611 122</p>
                            </div>
                        </div>
                        <div class="contacto-info-item">
                            <span class="material-symbols-outlined contacto-info-icono">mail</span>
                            <div>
                                <p class="contacto-info-label">Email</p>
                                <p class="contacto-info-texto">calderondrive@info.es</p>
                            </div>
                        </div>
                        <div class="contacto-info-item">
                            <span class="material-symbols-outlined contacto-info-icono">schedule</span>
                            <div>
                                <p class="contacto-info-label">Horario</p>
                                <div class="contacto-horario">
                                    <div class="contacto-horario-fila">
                                        <span>Lun — Vie</span>
                                        <span>09:00 — 20:00</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="contacto-mapa">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d12547.066827479444!2d-6.65023842360727!3d38.16886107469452!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e1!3m2!1ses!2ses!4v1776078253335!5m2!1ses!2ses"
                        width="100%" height="100%" style="border:0;"
                        allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>

        </div>
    </section>

    <?php include __DIR__ . '/partials/footer.php'; ?>

    <script src="../../public/js/nav.js"></script>
    <script src="../../public/js/bocadilloUsuario.js"></script>
    <script src="../../public/js/contacto.js"></script>
</body>
</html>
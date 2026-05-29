<?php
session_start();
require_once __DIR__ . '/../../app/config/conexion.php';

// Reseñas
$resenas = [];
try {
    $stmt = $conexion->query("SELECT nombre, cargo, texto, estrellas FROM resena WHERE activa = 1 ORDER BY fecha DESC LIMIT 4");
    $resenas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) { $resenas = []; }

// Vehículos destacados — 6 disponibles más recientes
$vehiculos_home = [];
try {
    $stmtV = $conexion->query("SELECT id_vehiculo, marca, modelo, año, precio, km, combustible, transmision, tipo, imagen FROM vehiculo WHERE estado = 'disponible' AND id_vehiculo NOT IN (30, 23, 16) ORDER BY id_vehiculo DESC LIMIT 6");
    $vehiculos_home = $stmtV->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) { $vehiculos_home = []; }
?>
<!doctype html>
<html class="scroll-suave" lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Calderon Drive</title>
    <link rel="icon" type="image/png" href="../../public/img/logoForma.webp" />
    <link rel="stylesheet" href="../../public/css/fontLocal.css">
    <link rel="stylesheet" href="../../public/css/base.css">
    <link rel="stylesheet" href="../../public/css/nav.css">
    <link rel="stylesheet" href="../../public/css/footer.css">
    <link rel="stylesheet" href="../../public/css/inicio.css">
</head>
<body>

    <!-- ===================== SPLASH SCREEN ===================== -->
    <div id="splash" role="status" aria-label="Cargando Calderón Drive">
        <div id="splash-halo"></div>
        <img id="splash-logo" src="../../public/img/logoForma.webp" alt="Calderón Drive" />
    </div>

    <?php include __DIR__ . '/partials/header.php'; ?>

    <main>

        <!-- HERO -->
        <section class="seccion-hero">
            <div class="contenedor-imagen-hero">
                <video id="video-hero" class="video-hero" src="../../public/video/portada.mp4" muted loop playsinline></video>
                <div class="superposicion-hero"></div>
                <div class="gradiente-hero"></div>
            </div>
            <div class="contenido-hero">
                <h2 class="titulo-hero">Calderon Drive</h2>
                <div class="botones-hero">
                    <a class="boton-explorar" href="#vehiculos">
                        <span>Explorar Colección</span>
                    </a>
                </div>
            </div>
        </section>

       <!-- ESTADÍSTICAS -->
        <section class="seccion-stats">
            <div class="stats-card">
                <img class="stats-card-bg" src="../../public/img/estadisticas.jpg" alt="" aria-hidden="true" />
                <div class="stats-encabezado">
                    <span class="subtitulo-seccion">Nuestra Trayectoria</span>
                    <h2 class="titulo-seccion">Números que <em>Hablan</em></h2>
                    <div class="subrayado-titulo"></div>
                </div>
                <div class="stats-numeros">
                    <div class="stat-item" data-target="150" data-suffix="+">
                        <div class="stat-numero">0<span class="stat-sufijo">+</span></div>
                        <div class="stat-etiqueta">Vehículos vendidos</div>
                    </div>
                    <div class="stat-item" data-target="200" data-suffix="+">
                        <div class="stat-numero">0<span class="stat-sufijo">+</span></div>
                        <div class="stat-etiqueta">Clientes satisfechos</div>
                    </div>
                    <div class="stat-item" data-target="8" data-suffix="">
                        <div class="stat-numero">0<span class="stat-sufijo"></span></div>
                        <div class="stat-etiqueta">Años de experiencia</div>
                    </div>
                    <div class="stat-item" data-target="49" data-decimal="true" data-suffix="★">
                        <div class="stat-numero">0.0<span class="stat-sufijo">★</span></div>
                        <div class="stat-etiqueta">Valoración media</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- VEHÍCULOS DESTACADOS -->
        <section class="seccion-vehiculos" id="vehiculos">
            <div class="fondo-brillo"></div>
            <div class="esfera-brillo esfera-brillo-1"></div>
            <div class="esfera-brillo esfera-brillo-2"></div>
            <div class="contenedor-vehiculos">

                <div class="encabezado-seccion">
                    <div class="encabezado-izquierda">
                        <span class="subtitulo-seccion">Nuestra Colección</span>
                        <h2 class="titulo-seccion">Vehículos <em>Destacados</em></h2>
                        <div class="subrayado-titulo"></div>
                    </div>
                    <a class="enlace-ver-todo" href="vehiculos.php">
                        Ver Inventario Completo
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </a>
                </div>

                <div class="vh-carrusel-wrap">
                    <div class="vh-carrusel-outer">
                        <div class="vh-carrusel" id="vhCarrusel">
                            <?php foreach ($vehiculos_home as $v): ?>
                            <div class="vh-slide">
                                <div class="vh-tarjeta">
                                    <div class="vh-imagen-wrap">
                                        <img
                                            src="<?= htmlspecialchars($v['imagen'] ?? '') ?>"
                                            alt="<?= htmlspecialchars($v['marca'].' '.$v['modelo']) ?>"
                                            class="vh-imagen"
                                        />
                                        <div class="vh-imagen-overlay"></div>
                                        <span class="vh-tipo-badge"><?= htmlspecialchars($v['tipo']) ?></span>
                                    </div>
                                    <div class="vh-contenido">
                                        <div class="vh-cabecera">
                                            <div>
                                                <h3 class="vh-marca"><?= htmlspecialchars($v['marca']) ?></h3>
                                                <p class="vh-modelo"><?= htmlspecialchars($v['modelo']) ?></p>
                                            </div>
                                            <p class="vh-precio"><?= number_format($v['precio'], 0, ',', '.') ?> €</p>
                                        </div>
                                        <div class="vh-specs">
                                            <span class="vh-spec">
                                                <span class="material-symbols-outlined">calendar_month</span>
                                                <?= $v['año'] ?>
                                            </span>
                                            <span class="vh-spec">
                                                <span class="material-symbols-outlined">speed</span>
                                                <?= number_format($v['km'], 0, ',', '.') ?> km
                                            </span>
                                            <span class="vh-spec">
                                                <span class="material-symbols-outlined">local_gas_station</span>
                                                <?= htmlspecialchars($v['combustible']) ?>
                                            </span>
                                            <span class="vh-spec">
                                                <span class="material-symbols-outlined">settings</span>
                                                <?= htmlspecialchars($v['transmision']) ?>
                                            </span>
                                        </div>
                                        <a href="vehiculo_detalle.php?id=<?= $v['id_vehiculo'] ?>" class="vh-btn-ver">
                                            Ver detalles
                                            <span class="material-symbols-outlined">arrow_forward</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <button class="vh-nav-btn vh-nav-prev" id="vhPrev" aria-label="Anterior">
                        <span class="material-symbols-outlined">arrow_back</span>
                    </button>
                    <button class="vh-nav-btn vh-nav-next" id="vhNext" aria-label="Siguiente">
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>

                    <div class="vh-puntos" id="vhPuntos"></div>

                </div>

            </div>
        </section>

        <!-- BLOG -->
        <section class="seccion-blog" id="blog">
            <div class="blog-contenedor">
                <div class="blog-carrusel-columna">
                    <div class="blog-encabezado">
                        <span class="blog-etiqueta">Noticias & Tendencias</span>
                        <h2 class="blog-titulo">El Mundo del <em>Automovilismo</em></h2>
                        <div class="subrayado-titulo"></div>
                    </div>
                    <div class="blog-carrusel" id="blogCarrusel">
                        <article class="blog-tarjeta activa">
                            <span class="blog-categoria">Novedades</span>
                            <h3 class="blog-tarjeta-titulo">El nuevo BMW M5 2025 redefine el sedán deportivo de lujo</h3>
                            <p class="blog-tarjeta-texto">BMW presenta la nueva generación del M5 con sistema híbrido enchufable de 727 CV. Más potencia, más eficiencia y toda la esencia M en su estado más puro.</p>
                            <div class="blog-tarjeta-footer"><span class="blog-fecha">12 Abril 2026</span></div>
                        </article>
                        <article class="blog-tarjeta">
                            <span class="blog-categoria">Mercado</span>
                            <h3 class="blog-tarjeta-titulo">Los híbridos de lujo lideran las ventas premium en España en 2025</h3>
                            <p class="blog-tarjeta-texto">Mercedes, BMW y Volvo encabezan el ranking de ventas de vehículos premium híbridos. El comprador español apuesta por la eficiencia sin renunciar al confort.</p>
                            <div class="blog-tarjeta-footer"><span class="blog-fecha">8 Abril 2026</span></div>
                        </article>
                        <article class="blog-tarjeta">
                            <span class="blog-categoria">Tecnología</span>
                            <h3 class="blog-tarjeta-titulo">Porsche Taycan: el eléctrico que convenció a los puristas</h3>
                            <p class="blog-tarjeta-texto">Tres años después de su lanzamiento, el Taycan ha logrado lo impensable: convertirse en el vehículo favorito de quienes nunca habrían comprado un eléctrico.</p>
                            <div class="blog-tarjeta-footer"><span class="blog-fecha">2 Abril 2026</span></div>
                        </article>
                        <article class="blog-tarjeta">
                            <span class="blog-categoria">Eventos</span>
                            <h3 class="blog-tarjeta-titulo">Salón del Automóvil de Ginebra 2026: las novedades más esperadas</h3>
                            <p class="blog-tarjeta-texto">El salón de Ginebra vuelve con fuerza con debuts mundiales de Audi, Mercedes y Volvo. Te contamos todo lo que no debes perderte de la cita automovilística del año.</p>
                            <div class="blog-tarjeta-footer"><span class="blog-fecha">28 Marzo 2026</span></div>
                        </article>
                    </div>
                    <div class="blog-navegacion">
                        <button class="blog-nav-btn" id="blogPrev" aria-label="Anterior">
                            <span class="material-symbols-outlined">arrow_back</span>
                        </button>
                        <div class="blog-puntos" id="blogPuntos"></div>
                        <button class="blog-nav-btn" id="blogNext" aria-label="Siguiente">
                            <span class="material-symbols-outlined">arrow_forward</span>
                        </button>
                    </div>
                </div>
                <div class="blog-imagen-columna">
                    <img src="../../public/img/hojasAmarillas.jpg" alt="" class="blog-imagen-derecha" />
                </div>
            </div>
        </section>

        <!-- SERVICIOS -->
        <section class="seccion-servicios-inicio" id="servicios-inicio">
            <div class="servicios-inicio-contenedor">
                <div class="servicios-inicio-encabezado">
                    <span class="servicios-inicio-etiqueta">Lo que ofrecemos</span>
                    <h2 class="servicios-inicio-titulo">Nuestros <em>Servicios</em></h2>
                    <div class="subrayado-titulo"></div>
                </div>
                <div class="servicios-inicio-lista">
                    <div class="servicio-inicio-item">
                        <span class="servicio-numero">01</span>
                        <div class="servicio-icono-wrap">
                            <span class="material-symbols-outlined servicio-icono">directions_car</span>
                        </div>
                        <div class="servicio-contenido">
                            <h3 class="servicio-titulo">Prueba de Conducción</h3>
                            <p class="servicio-descripcion">Vive la experiencia de conducir el vehículo de tus sueños antes de tomar cualquier decisión. Te acompañamos en cada kilómetro.</p>
                        </div>
                    </div>
                    <div class="servicio-separador"></div>
                    <div class="servicio-inicio-item">
                        <span class="servicio-numero">02</span>
                        <div class="servicio-icono-wrap">
                            <span class="material-symbols-outlined servicio-icono">handshake</span>
                        </div>
                        <div class="servicio-contenido">
                            <h3 class="servicio-titulo">Consulta de Compra</h3>
                            <p class="servicio-descripcion">Nuestros expertos te asesoran de forma personalizada para encontrar el vehículo perfecto según tus necesidades y presupuesto.</p>
                        </div>
                    </div>
                    <div class="servicio-separador"></div>
                    <div class="servicio-inicio-item">
                        <span class="servicio-numero">03</span>
                        <div class="servicio-icono-wrap">
                            <span class="material-symbols-outlined servicio-icono">build</span>
                        </div>
                        <div class="servicio-contenido">
                            <h3 class="servicio-titulo">Mantenimiento & Revisión</h3>
                            <p class="servicio-descripcion">Cuidamos tu vehículo con la misma pasión con la que lo elegiste. Servicio técnico especializado en vehículos de alta gama.</p>
                        </div>
                    </div>
                </div>
                <div class="servicios-inicio-cta">
                    <a href="servicios.php" class="boton-servicios">
                        <span>Ver todos los servicios</span>
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- RESEÑAS -->
        <section class="seccion-resenas" id="resenas">
            <div class="resenas-contenedor">
                <div class="resenas-encabezado">
                    <span class="resenas-etiqueta">Lo que dicen nuestros clientes</span>
                    <h2 class="resenas-titulo">Experiencias <em>Reales</em></h2>
                    <div class="subrayado-titulo"></div>
                </div>
                <?php if (!empty($resenas)): ?>
                <div class="resenas-grid">
                    <?php foreach ($resenas as $resena): ?>
                    <div class="resena-tarjeta">
                        <div class="resena-estrellas">
                            <?php for ($i = 0; $i < $resena['estrellas']; $i++): ?>
                                <span class="resena-estrella">★</span>
                            <?php endfor; ?>
                        </div>
                        <p class="resena-texto">"<?= htmlspecialchars($resena['texto']) ?>"</p>
                        <div class="resena-autor">
                            <div class="resena-avatar">
                                <?= strtoupper(substr($resena['nombre'], 0, 1)) ?>
                            </div>
                            <div class="resena-info">
                                <span class="resena-nombre"><?= htmlspecialchars($resena['nombre']) ?></span>
                                <?php if ($resena['cargo']): ?>
                                <span class="resena-cargo"><?= htmlspecialchars($resena['cargo']) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </section>

    </main>

    <?php include __DIR__ . '/partials/footer.php'; ?>

    <script src="../../public/js/nav.js"></script>
    <script src="../../public/js/bocadilloUsuario.js"></script>
    <script src="../../public/js/inicio.js"></script>

    <!-- ===================== SPLASH LOGIC ===================== -->
    <script>
    (function () {
        var splash  = document.getElementById('splash');
        var video   = document.getElementById('video-hero');
        var CLAVE   = 'calderon_splash_shown';

        function arrancarVideo() {
            if (!video) return;
            video.play().catch(function () {
                video.muted = true;
                video.play();
            });
        }

        var referrer          = document.referrer;
        var mismoOrigen       = referrer && referrer.indexOf(window.location.hostname) !== -1;
        var yaMostrado        = sessionStorage.getItem(CLAVE);
        var debeMostrarSplash = !mismoOrigen && !yaMostrado;

        if (!splash) { arrancarVideo(); return; }

        if (!debeMostrarSplash) {
            splash.style.display = 'none';
            arrancarVideo();
            return;
        }

        sessionStorage.setItem(CLAVE, '1');
        document.body.classList.add('splash--activo');
        setTimeout(function () { arrancarVideo(); }, 1800);

        setTimeout(function () {
            splash.classList.add('splash--oculto');
            setTimeout(function () {
                document.body.classList.remove('splash--activo');
                var heroEls = document.querySelectorAll('.titulo-hero, .descripcion-hero, .botones-hero');
                heroEls.forEach(function (el) {
                    el.style.animation = 'none';
                    void el.offsetHeight;
                    el.style.animation = '';
                });
            }, 420);
            setTimeout(function () {
                splash.style.display = 'none';
            }, 720);
        }, 3300);
    })();
    </script>
</body>
</html>
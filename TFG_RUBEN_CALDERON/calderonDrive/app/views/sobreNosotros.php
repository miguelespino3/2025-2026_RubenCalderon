<?php
session_start();
$pagina_actual = basename($_SERVER['SCRIPT_NAME']);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sobre Nosotros | Calderon Drive</title>
    <link rel="icon" type="image/png" href="../../public/img/logoForma.webp" />
    <link rel="stylesheet" href="../../public/css/fontLocal.css">
    <link rel="stylesheet" href="../../public/css/base.css">
    <link rel="stylesheet" href="../../public/css/nav.css">
    <link rel="stylesheet" href="../../public/css/footer.css">
    <link rel="stylesheet" href="../../public/css/sobreNosotros.css">
</head>
<body>

    <?php include __DIR__ . '/partials/header.php'; ?>

    <!-- HERO -->
    <header class="sn-hero">
        <div class="sn-hero-fondo">
            <div class="sn-hero-overlay"></div>
            <div class="sn-hero-logo-bg">
                <img src="../../public/img/hero_sobreNosotros.png"
                     alt=""
                     class="sn-hero-logo-watermark" />
            </div>
        </div>
        <div class="sn-hero-contenido">
            <p class="sn-hero-subtitulo">
                Conozca el legado detrás de la cúspide <em>del automovilismo.</em>
            </p>
        </div>
    </header>

    <!-- NUESTRA VISIÓN -->
    <section class="sn-vision">
        <div class="sn-vision-contenedor">
            <div class="sn-vision-texto">
                <span class="sn-etiqueta">Nuestra Visión</span>
                <h2 class="sn-vision-titulo">Calderon Drive</h2>
                <div class="sn-vision-parrafos">
                    <p>Nacimos con una misión clara: acercar la excelencia del automovilismo de lujo a quienes aprecian la perfección en cada detalle. Desde nuestra sede en Fregenal de la Sierra, seleccionamos cada vehículo con criterios que van más allá del rendimiento.</p>
                    <p>Nuestro equipo de expertos combina décadas de experiencia con una pasión genuina por la mecánica de precisión, ofreciendo un servicio personalizado que convierte cada visita en una experiencia única e irrepetible.</p>
                </div>
                <div class="sn-valores">
                    <div class="sn-valor">
                        <span class="material-symbols-outlined sn-valor-icono">architecture</span>
                        <h4 class="sn-valor-label">Precisión</h4>
                    </div>
                    <div class="sn-valor">
                        <span class="material-symbols-outlined sn-valor-icono">diamond</span>
                        <h4 class="sn-valor-label">Elegancia</h4>
                    </div>
                    <div class="sn-valor">
                        <span class="material-symbols-outlined sn-valor-icono">bolt</span>
                        <h4 class="sn-valor-label">Innovación</h4>
                    </div>
                </div>
            </div>
            <div class="sn-vision-imagen">
                <img src="../../public/img/tarjeta_sobreNosotros.jpeg"
                     alt="Calderon Drive"
                     class="sn-vision-foto" />
                <div class="sn-vision-badge">
                    <span class="sn-vision-badge-titulo">Est. 2018</span>
                    <p class="sn-vision-badge-texto">Décadas de Perfeccionamiento Mecánico</p>
                </div>
            </div>
        </div>
    </section>

    <!-- NUESTRAS INSTALACIONES — video -->
    <section class="sn-instalaciones anim-entrada">
        <div class="sn-instalaciones-cabecera">
            <span class="sn-etiqueta-exterior">Nuestras Instalaciones</span>
            <h2 class="sn-instalaciones-titulo-exterior">Showroom <em>Tour</em></h2>
            <div class="sn-instalaciones-linea"></div>
        </div>
        <div class="sn-instalaciones-video-wrap">
            <video
                class="sn-instalaciones-video"
                src="../../public/video/instalaciones.mp4"
                autoplay
                muted
                loop
                playsinline
                poster="../../public/img/instalaciones.jpeg">
            </video>
            <div class="sn-instalaciones-overlay"></div>
            <div class="sn-instalaciones-contenido">
                <p class="sn-instalaciones-texto">Visítenos y descubra un showroom donde cada detalle ha sido cuidado para ofrecerle la mejor experiencia.</p>
            </div>
        </div>
    </section>

    <!-- NUESTRO EQUIPO -->
    <section class="sn-equipo">
        <div class="sn-equipo-contenedor anim-entrada">
            <h2 class="sn-equipo-titulo">Nuestro <em>Equipo</em></h2>
             <div class="sn-equipo-linea"></div>
            <div class="sn-equipo-grid">
                <div class="sn-miembro">
                    <div class="sn-miembro-foto-wrap">
                        <img src="../../public/img/ceo.png" alt="Rubén Calderón" class="sn-miembro-foto" />
                    </div>
                    <h4 class="sn-miembro-nombre">Rubén Calderón</h4>
                    <span class="sn-miembro-cargo">CEO</span>
                </div>
                <div class="sn-miembro">
                    <div class="sn-miembro-foto-wrap">
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400&q=80" alt="Elena Fischer" class="sn-miembro-foto" />
                    </div>
                    <h4 class="sn-miembro-nombre">Elena Fischer</h4>
                    <span class="sn-miembro-cargo">Directora Comercial</span>
                </div>
                <div class="sn-miembro">
                    <div class="sn-miembro-foto-wrap">
                        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&q=80" alt="Julian Vance" class="sn-miembro-foto" />
                    </div>
                    <h4 class="sn-miembro-nombre">Julian Vance</h4>
                    <span class="sn-miembro-cargo">Asesor de Ventas</span>
                </div>
                <div class="sn-miembro">
                    <div class="sn-miembro-foto-wrap">
                        <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?w=400&q=80" alt="Sofia Rossi" class="sn-miembro-foto" />
                    </div>
                    <h4 class="sn-miembro-nombre">Sofia Rossi</h4>
                    <span class="sn-miembro-cargo">Atención al Cliente</span>
                </div>
                <div class="sn-miembro">
                    <div class="sn-miembro-foto-wrap">
                        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&q=80" alt="Liam O'Conner" class="sn-miembro-foto" />
                    </div>
                    <h4 class="sn-miembro-nombre">Liam O'Conner</h4>
                    <span class="sn-miembro-cargo">Jefe de Taller</span>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="sn-cta">
        <div class="sn-cta-fondo">
            <img src="../../public/img/prueba_conduccion.jpeg" alt="Velocidad" class="sn-cta-img" />
            <div class="sn-cta-overlay"></div>
        </div>
        <div class="sn-cta-contenido">
            <h2 class="sn-cta-titulo">Experimente la <em>excelencia</em> hoy mismo</h2>
            <div class="sn-cta-botones">
                <a href="vehiculos.php" class="sn-cta-boton sn-cta-boton--primario">Ver Inventario</a>
                <a href="contacto.php" class="sn-cta-boton sn-cta-boton--secundario">Contactar</a>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/partials/footer.php'; ?>

    <script src="../../public/js/nav.js"></script>
    <script src="../../public/js/bocadilloUsuario.js"></script>
    <script src="../../public/js/sobreNosotros.js"></script>
</body>
</html>
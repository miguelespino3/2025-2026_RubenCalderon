<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pagina_actual = basename($_SERVER['SCRIPT_NAME']);
?>

<header class="encabezado">
    <nav class="contenedor-navegacion">

        <!-- LOGO -->
        <a href="inicio.php" class="contenedor-logo">
            <div class="logo-brillo"></div>
            <div class="logo-circulo">
                <img src="../../public/img/logoForma.webp" alt="Logo Web" />
            </div>
            <div class="texto-logo">
                <span class="logo-principal">Excellence</span>
                <span class="logo-secundario">In Motion</span>
            </div>
        </a>

        <!-- ENLACES DESKTOP — centrados -->
        <div class="enlaces-navegacion">
            <a class="enlace-nav <?= $pagina_actual == 'vehiculos.php'     ? 'activo' : '' ?>" href="vehiculos.php">Vehículos</a>
            <a class="enlace-nav <?= $pagina_actual == 'servicios.php'     ? 'activo' : '' ?>" href="servicios.php">Servicios</a>
            <a class="enlace-nav <?= $pagina_actual == 'sobreNosotros.php' ? 'activo' : '' ?>" href="sobreNosotros.php">Sobre Nosotros</a>
            <a class="enlace-nav <?= $pagina_actual == 'contacto.php'      ? 'activo' : '' ?>" href="contacto.php">Contacto</a>
        </div>

        <!-- DERECHA: iconos + hamburguesa -->
        <div class="navegacion-derecha">
            <div class="iconos-navegacion">

                <?php if (isset($_SESSION['id_usuario'])): ?>
                <div class="usuario-wrapper">
                    <div class="usuario-bocadillo-logeado">
                        <span class="usuario-sesion" id="avatar-usuario">
                            <span class="nombre-bocadillo">Hola, <?= htmlspecialchars($_SESSION['nombre']) ?></span>
                            <span class="material-symbols-outlined">person</span>
                        </span>
                    </div>
                    <div class="usuario-popover" id="popover-usuario">
                        <div class="arrow"></div>
                        <div class="foto-usuario"
                             style="background-image: url('<?= htmlspecialchars($_SESSION['foto'] ?? '../../public/img/avatarLogin.jpg') ?>');">
                        </div>
                        <?php if (isset($_SESSION['email'])): ?>
                        <div class="email-usuario"><?= htmlspecialchars($_SESSION['email']) ?></div>
                        <?php endif; ?>

                        <?php if ($_SESSION['rol'] === 'admin'): ?>
                            <a href="admin/panel.php" class="btn-usuario">Panel Admin</a>
                        <?php else: ?>
                            <a href="dashboard.php" class="btn-usuario">Ver Perfil</a>
                        <?php endif; ?>

                        <a href="../../app/controllers/logout.php" class="btn-usuario btn-usuario--salir">Cerrar Sesión</a>
                    </div>
                </div>
                <?php else: ?>
                <a href="login.php" class="boton-icono <?= $pagina_actual == 'login.php' ? 'activo' : '' ?>">
                    <span class="material-symbols-outlined">person</span>
                </a>
                <?php endif; ?>

                <!-- CARRITO -->
                <a href="cesta.php" class="boton-icono <?= $pagina_actual == 'cesta.php' ? 'activo' : '' ?>" style="position:relative">
                    <span class="material-symbols-outlined">shopping_cart</span>
                </a>

            </div>

            <!-- HAMBURGUESA -->
            <button class="boton-menu" type="button">
                <span class="material-symbols-outlined">menu</span>
            </button>
        </div>

    </nav>

    <!-- MENÚ MÓVIL -->
    <div class="menu-movil" id="menuMovil">
        <a href="vehiculos.php"     class="enlace-nav-movil <?= $pagina_actual == 'vehiculos.php'     ? 'activo' : '' ?>">Vehículos</a>
        <a href="servicios.php"     class="enlace-nav-movil <?= $pagina_actual == 'servicios.php'     ? 'activo' : '' ?>">Servicios</a>
        <a href="sobreNosotros.php" class="enlace-nav-movil <?= $pagina_actual == 'sobreNosotros.php' ? 'activo' : '' ?>">Sobre Nosotros</a>
        <a href="contacto.php"      class="enlace-nav-movil <?= $pagina_actual == 'contacto.php'      ? 'activo' : '' ?>">Contacto</a>
        <?php if (isset($_SESSION['id_usuario']) && $_SESSION['rol'] === 'admin'): ?>
        <a href="admin/panel.php" class="enlace-nav-movil" style="color:var(--dorado)">Panel Admin</a>
        <?php endif; ?>
    </div>

</header>
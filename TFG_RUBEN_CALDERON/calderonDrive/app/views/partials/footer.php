<footer class="pie-pagina">
  <div class="contenedor-pie">

    <!-- Columna 1: Logo + lema -->
    <div class="columna-pie columna-logo">
      <div class="logo-pie">
        <a href="inicio.php">
          <img src="../../public/img/logoForma.webp" alt="Calderón Drive" />
        </a>
      </div>
    </div>

    <!-- Columna 2: Navegación -->
    <div class="columna-pie columna-nav">
      <h4 class="titulo-pie">Navegación</h4>
      <nav class="pie-nav-lista">
        <a href="vehiculos.php"    class="pie-nav-enlace">Vehículos</a>
        <a href="servicios.php"    class="pie-nav-enlace">Servicios</a>
        <a href="sobreNosotros.php" class="pie-nav-enlace">Sobre Nosotros</a>
        <a href="contacto.php"     class="pie-nav-enlace">Contacto</a>
        <?php if (!isset($_SESSION['id_usuario'])): ?>
        <a href="login.php"        class="pie-nav-enlace">Iniciar sesión</a>
        <?php else: ?>
        <a href="dashboard.php"    class="pie-nav-enlace">Mi Panel</a>
        <?php endif; ?>
      </nav>
    </div>

    <!-- Columna 3: Contacto -->
    <div class="columna-pie columna-contacto">
      <h4 class="titulo-pie">Contacto</h4>
      <div class="lista-contacto">
        <div class="elemento-contacto">
          <div class="envoltorio-icono-contacto">
            <span class="material-symbols-outlined icono-contacto">phone_in_talk</span>
          </div>
          <span class="texto-contacto">+34 654 611 122</span>
        </div>
        <div class="elemento-contacto">
          <div class="envoltorio-icono-contacto">
            <span class="material-symbols-outlined icono-contacto">mail</span>
          </div>
          <span class="texto-contacto">calderondrive@info.es</span>
        </div>
        <div class="elemento-contacto">
          <div class="envoltorio-icono-contacto">
            <span class="material-symbols-outlined icono-contacto">location_on</span>
          </div>
          <span class="texto-contacto">Calle de la Excelencia, 8<br />06340 Fregenal, Badajoz</span>
        </div>
      </div>
    </div>

    <!-- Columna 4: Redes -->
    <div class="columna-pie columna-redes">
      <h4 class="titulo-pie">Síguenos</h4>
      <div class="enlaces-redes">
        <a class="enlace-red" href="#" aria-label="Facebook">
          <svg class="icono-red" viewBox="0 0 24 24">
            <path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"></path>
          </svg>
        </a>
        <a class="enlace-red" href="#" aria-label="Instagram">
          <svg class="icono-red" viewBox="0 0 24 24">
            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.981 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"></path>
          </svg>
        </a>
      </div>
    </div>
  </div>

  <!-- Copyright -->
  <div class="pie-copyright">
    <div class="pie-copyright-inner">
      <p class="lema-derechos">Excellence in Motion</p>
      <p class="texto-derechos">© 2026 Calderón Drive · Todos los derechos reservados</p>
    </div>
  </div>

</footer>
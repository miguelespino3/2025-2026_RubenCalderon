// ==========================================
// BADGE CESTA — función global disponible
// en todas las páginas para actualizar el
// número sobre el icono del carrito
// ==========================================
window.actualizarBadgeCesta = function (cantidad) {
  let badge = document.querySelector('.cesta-badge');
  if (!badge) {
    let carritoLink = null;
    document.querySelectorAll('a.boton-icono').forEach(function (btn) {
      const icon = btn.querySelector('.material-symbols-outlined');
      if (icon && icon.textContent.trim() === 'shopping_cart') {
        carritoLink = btn;
      }
    });
    if (carritoLink) {
      badge = document.createElement('span');
      badge.className = 'cesta-badge';
      carritoLink.style.position = 'relative';
      carritoLink.appendChild(badge);
    }
  }
  if (badge) {
    badge.textContent = cantidad;
    badge.style.cssText = `
      position: absolute;
      top: -6px;
      right: -6px;
      width: 18px;
      height: 18px;
      background: var(--dorado);
      color: #121212;
      font-size: 10px;
      font-weight: 900;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      pointer-events: none;
    `;
  }
};

document.addEventListener('DOMContentLoaded', () => {
  // Mostrar badge al cargar cualquier página
  try {
    const cesta = JSON.parse(sessionStorage.getItem('cesta') || '[]');
    if (cesta.length > 0) window.actualizarBadgeCesta(cesta.length);
  } catch (e) {}

  // ==========================================
  // EFECTO SCROLL DEL ENCABEZADO
  // ==========================================
  let estaDesplazando = false;
  const encabezado = document.querySelector('.encabezado');

  if (encabezado) {
    window.addEventListener(
      'scroll',
      () => {
        if (!estaDesplazando) {
          window.requestAnimationFrame(() => {
            if (window.scrollY > 80) {
              encabezado.classList.add('desplazado');
            } else {
              encabezado.classList.remove('desplazado');
            }
            estaDesplazando = false;
          });
          estaDesplazando = true;
        }
      },
      { passive: true },
    );
  }

  // ==========================================
  // MENÚ HAMBURGUESA
  // ==========================================
  const botonMenu = document.querySelector('.boton-menu');
  const menuMovil = document.getElementById('menuMovil');

  if (botonMenu && menuMovil) {
    botonMenu.addEventListener('click', () => {
      menuMovil.classList.toggle('abierto');
      const icono = botonMenu.querySelector('.material-symbols-outlined');
      if (icono) {
        icono.textContent = menuMovil.classList.contains('abierto')
          ? 'close'
          : 'menu';
      }
    });

    menuMovil.querySelectorAll('.enlace-nav-movil').forEach((enlace) => {
      enlace.addEventListener('click', () => {
        menuMovil.classList.remove('abierto');
        const icono = botonMenu.querySelector('.material-symbols-outlined');
        if (icono) icono.textContent = 'menu';
      });
    });

    document.addEventListener('click', (e) => {
      if (!botonMenu.contains(e.target) && !menuMovil.contains(e.target)) {
        menuMovil.classList.remove('abierto');
        const icono = botonMenu.querySelector('.material-symbols-outlined');
        if (icono) icono.textContent = 'menu';
      }
    });
  }

  // ==========================================
  // ICONO PERSONA → REDIRIGE A LOGIN
  // ==========================================
  const botonesIcono = document.querySelectorAll('.boton-icono');
  botonesIcono.forEach((boton) => {
    const icono = boton.querySelector('.material-symbols-outlined');
    if (icono && icono.textContent.trim() === 'person') {
      boton.addEventListener('click', () => {
        window.location.href = 'login.php';
      });
    }
  });
});

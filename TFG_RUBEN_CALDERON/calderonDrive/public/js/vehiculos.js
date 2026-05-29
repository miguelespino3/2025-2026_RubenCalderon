// ==========================================
// CESTA — funciones globales
// (fuera de DOMContentLoaded para que
//  chat_filtros.js pueda llamarlas)
// ==========================================
function marcarBtnEnCesta(btn) {
  btn.style.background = 'rgba(212,160,23,0.15)';
  btn.style.borderColor = 'var(--dorado)';
  btn.style.color = 'var(--dorado)';
  btn.disabled = true;
  btn.title = 'Ya está en tu cesta';
  const icon = btn.querySelector('.material-symbols-outlined');
  if (icon) icon.textContent = 'check_circle';
}

function getCesta() {
  try {
    return JSON.parse(sessionStorage.getItem('cesta') || '[]');
  } catch (e) {
    return [];
  }
}

function initBotonesCesta(contenedor) {
  const cestaActual = getCesta();

  contenedor.querySelectorAll('.tv-btn-cesta').forEach((btn) => {
    const id = btn.dataset.id || '';

    if (cestaActual.some((item) => item.id === id)) {
      marcarBtnEnCesta(btn);
    }

    btn.addEventListener('click', () => {
      if (btn.disabled) return;

      const marca = btn.dataset.marca || '';
      const modelo = btn.dataset.modelo || '';
      const precio = btn.dataset.precio || '';
      const imagen = btn.dataset.imagen || '';

      let cesta = getCesta();

      if (!cesta.some((item) => item.id === id)) {
        cesta.push({ id, marca, modelo, precio, imagen });
        sessionStorage.setItem('cesta', JSON.stringify(cesta));
        if (typeof window.actualizarBadgeCesta === 'function') {
          window.actualizarBadgeCesta(cesta.length);
        }
      }

      marcarBtnEnCesta(btn);
    });
  });
}

// ==========================================
// RESTO DEL CÓDIGO — igual que antes
// ==========================================
document.addEventListener('DOMContentLoaded', () => {
  // ==========================================
  // ANIMACIÓN SCROLL
  // ==========================================
  const observador = new IntersectionObserver(
    (entradas) => {
      entradas.forEach((entrada, idx) => {
        if (entrada.isIntersecting) {
          setTimeout(() => entrada.target.classList.add('visible'), idx * 120);
          observador.unobserve(entrada.target);
        }
      });
    },
    { threshold: 0.08, rootMargin: '0px 0px -50px 0px' },
  );

  document
    .querySelectorAll('.tarjeta-v-anim')
    .forEach((el) => observador.observe(el));

  // ==========================================
  // TOGGLE FILTROS MÓVIL
  // ==========================================
  const toggleBtn = document.getElementById('filtrosToggle');
  const panel = document.getElementById('filtrosPanel');

  if (toggleBtn && panel) {
    toggleBtn.addEventListener('click', () => {
      const abierto = panel.classList.toggle('abierto');
      toggleBtn.classList.toggle('abierto', abierto);
    });
  }

  // ==========================================
  // MODELO DINÁMICO — desktop
  // ==========================================
  const filtroMarca = document.getElementById('filtroMarca');
  const filtroModelo = document.getElementById('filtroModelo');

  if (filtroMarca && filtroModelo) {
    filtroMarca.addEventListener('change', () => {
      const marca = filtroMarca.value;
      filtroModelo.innerHTML = '<option value="">Todos</option>';
      filtroModelo.disabled = true;
      if (!marca) return;
      fetch(`ajax_modelos.php?marca=${encodeURIComponent(marca)}`)
        .then((r) => r.json())
        .then((modelos) => {
          modelos.forEach((m) => {
            const opt = document.createElement('option');
            opt.value = m;
            opt.textContent = m;
            filtroModelo.appendChild(opt);
          });
          filtroModelo.disabled = modelos.length === 0;
        })
        .catch(() => {
          filtroModelo.disabled = false;
        });
    });
    if (filtroMarca.value) filtroModelo.disabled = false;
  }

  // ==========================================
  // MODELO DINÁMICO — móvil
  // ==========================================
  const filtroMarcaMovil = document.getElementById('filtroMarcaMovil');
  const filtroModeloMovil = document.getElementById('filtroModeloMovil');

  if (filtroMarcaMovil && filtroModeloMovil) {
    filtroMarcaMovil.addEventListener('change', () => {
      const marca = filtroMarcaMovil.value;
      filtroModeloMovil.innerHTML = '<option value="">Todos</option>';
      filtroModeloMovil.disabled = true;
      if (!marca) return;
      fetch(`ajax_modelos.php?marca=${encodeURIComponent(marca)}`)
        .then((r) => r.json())
        .then((modelos) => {
          modelos.forEach((m) => {
            const opt = document.createElement('option');
            opt.value = m;
            opt.textContent = m;
            filtroModeloMovil.appendChild(opt);
          });
          filtroModeloMovil.disabled = modelos.length === 0;
        })
        .catch(() => {
          filtroModeloMovil.disabled = false;
        });
    });
    if (filtroMarcaMovil.value) filtroModeloMovil.disabled = false;
  }

  // ==========================================
  // INICIALIZAR CESTA al cargar
  // ==========================================
  initBotonesCesta(document);

  // ==========================================
  // VER MÁS
  // ==========================================
  const btnVerMas = document.getElementById('btnVerMas');

  if (btnVerMas) {
    btnVerMas.addEventListener('click', () => {
      const pagina = btnVerMas.dataset.pagina;
      const marca = btnVerMas.dataset.marca || '';
      const modelo = btnVerMas.dataset.modelo || '';
      const tipo = btnVerMas.dataset.tipo || '';
      const combustible = btnVerMas.dataset.combustible || '';
      const añoMin = btnVerMas.dataset.añoMin || '';
      const añoMax = btnVerMas.dataset.añoMax || '';
      const km = btnVerMas.dataset.km || '';
      const precioMin = btnVerMas.dataset.precioMin || '';
      const precio = btnVerMas.dataset.precio || '';

      btnVerMas.classList.add('cargando');
      btnVerMas.querySelector('span').textContent = 'Cargando...';

      const url =
        `ajax_vehiculos.php?pagina=${pagina}` +
        `&marca=${encodeURIComponent(marca)}` +
        `&modelo=${encodeURIComponent(modelo)}` +
        `&tipo=${encodeURIComponent(tipo)}` +
        `&combustible=${encodeURIComponent(combustible)}` +
        `&año_min=${encodeURIComponent(añoMin)}` +
        `&año_max=${encodeURIComponent(añoMax)}` +
        `&km_max=${encodeURIComponent(km)}` +
        `&precio_min=${encodeURIComponent(precioMin)}` +
        `&precio_max=${encodeURIComponent(precio)}`;

      fetch(url)
        .then((r) => r.json())
        .then((data) => {
          const contenedor = document.getElementById('vehiculosContenedor');
          const div = document.createElement('div');
          div.innerHTML = data.html;
          while (div.firstChild) contenedor.appendChild(div.firstChild);

          contenedor
            .querySelectorAll('.tarjeta-v-anim:not(.visible)')
            .forEach((el) => {
              setTimeout(() => observador.observe(el), 50);
            });

          initBotonesCesta(contenedor);

          if (data.hay_mas) {
            btnVerMas.dataset.pagina = data.siguiente_pagina;
            btnVerMas.classList.remove('cargando');
            btnVerMas.querySelector('span').textContent = 'Ver más vehículos';
          } else {
            document.querySelector('.vehiculos-ver-mas-wrap')?.remove();
          }
        });
    });
  }
});

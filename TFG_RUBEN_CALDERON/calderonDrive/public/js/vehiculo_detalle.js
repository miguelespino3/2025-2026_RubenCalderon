document.addEventListener('DOMContentLoaded', function () {
  // ==========================================
  // GALERÍA — cambio de imagen + flechas
  // ==========================================
  const imagenPrincipal = document.getElementById('imagenPrincipal');
  const miniaturas = Array.from(
    document.querySelectorAll('.detalle-miniatura'),
  );
  let indiceActual = 0;

  function irAFoto(idx) {
    if (miniaturas.length === 0) return;
    indiceActual = (idx + miniaturas.length) % miniaturas.length;
    const src = miniaturas[indiceActual].dataset.src;
    imagenPrincipal.style.opacity = '0';
    setTimeout(function () {
      imagenPrincipal.src = src;
      imagenPrincipal.style.opacity = '1';
    }, 200);
    miniaturas.forEach(function (b) {
      b.classList.remove('activa');
    });
    miniaturas[indiceActual].classList.add('activa');
  }

  miniaturas.forEach(function (btn, i) {
    btn.addEventListener('click', function () {
      irAFoto(i);
    });
  });

  // Flechas
  const btnFlechaAnterior = document.getElementById('galeriaAnterior');
  const btnFlechaSiguiente = document.getElementById('galeriaSiguiente');

  if (btnFlechaAnterior)
    btnFlechaAnterior.addEventListener('click', function () {
      irAFoto(indiceActual - 1);
    });
  if (btnFlechaSiguiente)
    btnFlechaSiguiente.addEventListener('click', function () {
      irAFoto(indiceActual + 1);
    });

  // Swipe táctil en la imagen principal
  let touchStartX = 0;
  const imgWrap = document.querySelector('.detalle-imagen-principal-wrap');
  if (imgWrap) {
    imgWrap.addEventListener(
      'touchstart',
      function (e) {
        touchStartX = e.touches[0].clientX;
      },
      { passive: true },
    );
    imgWrap.addEventListener(
      'touchend',
      function (e) {
        const diff = touchStartX - e.changedTouches[0].clientX;
        if (Math.abs(diff) > 50) {
          if (diff > 0) irAFoto(indiceActual + 1);
          else irAFoto(indiceActual - 1);
        }
      },
      { passive: true },
    );
  }

  // ==========================================
  // CESTA — botón principal
  // ==========================================
  const btnCesta = document.getElementById('btnCesta');
  const msgOk = document.getElementById('cestaMsgOk');
  const msgYa = document.getElementById('cestaMsgYa');

  function marcarEnCesta(btn) {
    btn.disabled = true;
    btn.classList.remove('detalle-btn--primario');
    btn.classList.add('detalle-btn--en-cesta');
    const icon = btn.querySelector('.material-symbols-outlined');
    const txt = btn.querySelector('span:last-child');
    if (icon) icon.textContent = 'check_circle';
    if (txt) txt.textContent = 'Ya está en tu cesta';
  }

  if (btnCesta) {
    let cestaActual = [];
    try {
      cestaActual = JSON.parse(sessionStorage.getItem('cesta') || '[]');
    } catch (e) {}
    if (
      cestaActual.some(function (i) {
        return i.id === btnCesta.dataset.id;
      })
    ) {
      marcarEnCesta(btnCesta);
    }

    btnCesta.addEventListener('click', function () {
      if (this.disabled) return;
      const id = this.dataset.id;
      const marca = this.dataset.marca;
      const modelo = this.dataset.modelo;
      const precio = this.dataset.precio;
      const imagen = this.dataset.imagen;

      let cesta = [];
      try {
        cesta = JSON.parse(sessionStorage.getItem('cesta') || '[]');
      } catch (e) {}

      if (
        cesta.some(function (item) {
          return item.id === id;
        })
      ) {
        mostrarMsg(msgYa);
      } else {
        cesta.push({ id, marca, modelo, precio, imagen });
        sessionStorage.setItem('cesta', JSON.stringify(cesta));
        marcarEnCesta(this);
        mostrarMsg(msgOk);
        if (typeof window.actualizarBadgeCesta === 'function')
          window.actualizarBadgeCesta(cesta.length);
      }
    });
  }

  function mostrarMsg(el) {
    if (!el) return;
    el.style.display = 'flex';
    setTimeout(function () {
      el.style.display = 'none';
    }, 3000);
  }

  // ==========================================
  // CESTA — botones vehículos similares
  // ==========================================
  function marcarBtnSimilarEnCesta(btn) {
    const icon = btn.querySelector('.material-symbols-outlined');
    if (icon) icon.textContent = 'check_circle';
    btn.style.background = 'rgba(212,160,23,0.15)';
    btn.style.borderColor = 'var(--dorado)';
    btn.style.color = 'var(--dorado)';
    btn.disabled = true;
  }

  document.querySelectorAll('.tv-btn-cesta').forEach(function (btn) {
    // Marcar si ya está en cesta al cargar
    let cestaInicial = [];
    try {
      cestaInicial = JSON.parse(sessionStorage.getItem('cesta') || '[]');
    } catch (e) {}
    if (
      cestaInicial.some(function (i) {
        return i.id === btn.dataset.id;
      })
    ) {
      marcarBtnSimilarEnCesta(btn);
    }

    btn.addEventListener('click', function () {
      if (this.disabled) return;
      const id = this.dataset.id || '';
      const marca = this.dataset.marca || '';
      const modelo = this.dataset.modelo || '';
      const precio = this.dataset.precio || '';
      const imagen = this.dataset.imagen || '';

      let cesta = [];
      try {
        cesta = JSON.parse(sessionStorage.getItem('cesta') || '[]');
      } catch (e) {}

      if (
        !cesta.some(function (i) {
          return i.id === id;
        })
      ) {
        cesta.push({ id, marca, modelo, precio, imagen });
        sessionStorage.setItem('cesta', JSON.stringify(cesta));
        if (typeof window.actualizarBadgeCesta === 'function')
          window.actualizarBadgeCesta(cesta.length);
      }

      marcarBtnSimilarEnCesta(this);
    });
  });

  // ==========================================
  // CALCULADORA DE FINANCIACIÓN
  // ==========================================
  const entradaSlider = document.getElementById('entradaSlider');
  const plazoSlider = document.getElementById('plazoSlider');
  const entradaValor = document.getElementById('entradaValor');
  const plazoValor = document.getElementById('plazoValor');
  const cuotaMensual = document.getElementById('cuotaMensual');

  if (entradaSlider && plazoSlider) {
    const precioBase = parseFloat(entradaSlider.dataset.precio) || 0;
    const TAE = 0.069;

    function calcularCuota() {
      const entrada = parseFloat(entradaSlider.value);
      const meses = parseInt(plazoSlider.value);
      const capital = precioBase - entrada;
      const intMes = TAE / 12;
      let cuota;

      if (capital <= 0) {
        cuota = 0;
      } else if (intMes === 0) {
        cuota = capital / meses;
      } else {
        cuota =
          (capital * (intMes * Math.pow(1 + intMes, meses))) /
          (Math.pow(1 + intMes, meses) - 1);
      }

      entradaValor.textContent =
        new Intl.NumberFormat('es-ES').format(Math.round(entrada)) + ' €';
      plazoValor.textContent = meses + ' meses';
      cuotaMensual.textContent =
        cuota > 0
          ? new Intl.NumberFormat('es-ES', {
              minimumFractionDigits: 0,
              maximumFractionDigits: 0,
            }).format(Math.round(cuota)) + ' €/mes'
          : '— €/mes';

      actualizarTrack(entradaSlider);
      actualizarTrack(plazoSlider);
    }

    function actualizarTrack(slider) {
      const min = parseFloat(slider.min);
      const max = parseFloat(slider.max);
      const val = parseFloat(slider.value);
      const pct = ((val - min) / (max - min)) * 100;
      slider.style.background = `linear-gradient(to right, var(--dorado) ${pct}%, rgba(255,255,255,0.1) ${pct}%)`;
    }

    entradaSlider.addEventListener('input', calcularCuota);
    plazoSlider.addEventListener('input', calcularCuota);
    calcularCuota();
  }

  // ==========================================
  // ANIMACIÓN SCROLL — similares
  // ==========================================
  const observer = new IntersectionObserver(
    function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.1 },
  );

  document
    .querySelectorAll(
      '.detalle-similares .detalle-panel-etiqueta, .detalle-similares .detalle-panel-titulo--light, .detalle-similares .detalle-subrayado, .tarjeta-v-anim',
    )
    .forEach(function (el) {
      observer.observe(el);
    });
});

document.addEventListener('DOMContentLoaded', () => {
  // ==========================================
  // SCROLL SUAVE
  // ==========================================
  document.querySelectorAll('a[href^="#"]').forEach((enlace) => {
    enlace.addEventListener('click', function (e) {
      e.preventDefault();
      const destino = document.querySelector(this.getAttribute('href'));
      if (destino)
        destino.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  // ==========================================
  // ANIMACIÓN AL HACER SCROLL — elementos generales
  // ==========================================
  const opcionesObservador = {
    threshold: 0.1,
    rootMargin: '0px 0px -80px 0px',
  };

  const observador = new IntersectionObserver((entradas) => {
    entradas.forEach((entrada) => {
      if (entrada.isIntersecting) {
        entrada.target.style.opacity = '1';
        entrada.target.style.transform = 'translateY(0)';
        observador.unobserve(entrada.target);
      }
    });
  }, opcionesObservador);

  // Tarjetas vehículos (cuadrícula legado)
  document.querySelectorAll('.tarjeta-vehiculo').forEach((el) => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(50px)';
    el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    observador.observe(el);
  });

  // Secciones generales
  document
    .querySelectorAll(
      '.blog-contenedor, .seccion-resenas, .seccion-servicios-inicio, .vh-carrusel-wrap',
    )
    .forEach((el) => {
      el.style.opacity = '0';
      el.style.transform = 'translateY(40px)';
      el.style.transition = 'opacity 0.7s ease, transform 0.7s ease';
      observador.observe(el);
    });

  // ==========================================
  // ANIMACIÓN ENCABEZADO SECCIÓN VEHÍCULOS
  // Izquierda entra desde la izquierda, derecha desde la derecha
  // ==========================================
  const encabezado = document.querySelector('.encabezado-seccion');

  if (encabezado) {
    const izquierda = encabezado.querySelector('.encabezado-izquierda');
    const derecha = encabezado.querySelector('.enlace-ver-todo');

    if (izquierda) {
      izquierda.style.opacity = '0';
      izquierda.style.transform = 'translateX(-60px)';
      izquierda.style.transition =
        'opacity 2s cubic-bezier(0.22, 1, 0.36, 1) 0.2s, transform 2s cubic-bezier(0.22, 1, 0.36, 1) 0.2s';
    }

    if (derecha) {
      derecha.style.opacity = '0';
      derecha.style.transform = 'translateX(60px)';
      derecha.style.transition =
        'opacity 2s cubic-bezier(0.22, 1, 0.36, 1) 0.6s, transform 2s cubic-bezier(0.22, 1, 0.36, 1) 0.6s';
    }

    const encabezadoObserver = new IntersectionObserver(
      (entries) => {
        if (!entries[0].isIntersecting) return;
        if (izquierda) {
          izquierda.style.opacity = '1';
          izquierda.style.transform = 'translateX(0)';
        }
        if (derecha) {
          derecha.style.opacity = '1';
          derecha.style.transform = 'translateX(0)';
        }
        encabezadoObserver.disconnect();
      },
      { threshold: 0.3 },
    );

    encabezadoObserver.observe(encabezado);
  }

  // ==========================================
  // CARRUSEL BLOG
  // ==========================================
  const blogTarjetas = document.querySelectorAll('.blog-tarjeta');
  const blogPuntosCont = document.getElementById('blogPuntos');
  const blogBtnPrev = document.getElementById('blogPrev');
  const blogBtnNext = document.getElementById('blogNext');

  if (blogTarjetas.length && blogPuntosCont && blogBtnPrev && blogBtnNext) {
    let actualBlog = 0;
    let autoplayBlog;

    blogTarjetas.forEach((_, i) => {
      const btn = document.createElement('button');
      btn.classList.add('blog-punto');
      if (i === 0) btn.classList.add('activo');
      btn.setAttribute('aria-label', `Noticia ${i + 1}`);
      btn.addEventListener('click', () => {
        irABlog(i);
        reiniciarAutoplayBlog();
      });
      blogPuntosCont.appendChild(btn);
    });

    function irABlog(idx) {
      blogTarjetas[actualBlog].classList.remove('activa');
      blogPuntosCont.children[actualBlog].classList.remove('activo');
      actualBlog = (idx + blogTarjetas.length) % blogTarjetas.length;
      blogTarjetas[actualBlog].classList.add('activa');
      blogPuntosCont.children[actualBlog].classList.add('activo');
    }

    function reiniciarAutoplayBlog() {
      clearInterval(autoplayBlog);
      autoplayBlog = setInterval(() => irABlog(actualBlog + 1), 5000);
    }

    blogBtnPrev.addEventListener('click', () => {
      irABlog(actualBlog - 1);
      reiniciarAutoplayBlog();
    });
    blogBtnNext.addEventListener('click', () => {
      irABlog(actualBlog + 1);
      reiniciarAutoplayBlog();
    });
    autoplayBlog = setInterval(() => irABlog(actualBlog + 1), 5000);
  }

  // ==========================================
  // CARRUSEL VEHÍCULOS HOME — infinito real
  // ==========================================
  (function () {
    const outer = document.querySelector('.vh-carrusel-outer');
    const wrap = document.getElementById('vhCarrusel');
    const puntosCont = document.getElementById('vhPuntos');
    const btnPrev = document.getElementById('vhPrev');
    const btnNext = document.getElementById('vhNext');
    if (!wrap || !outer) return;

    const slidesOriginales = Array.from(wrap.querySelectorAll('.vh-slide'));
    const totalReal = slidesOriginales.length;
    if (totalReal === 0) return;

    function calcularVisibles() {
      if (window.innerWidth < 640) return 1;
      if (window.innerWidth < 1024) return 2;
      return 3;
    }

    let visibles = calcularVisibles();
    let actual = visibles;
    let autoTimer = null;
    let transitando = false;
    let carruselVisible = false;

    function getSlideWidth() {
      return outer.offsetWidth / visibles;
    }

    function construirCarrusel() {
      visibles = calcularVisibles();
      wrap.innerHTML = '';

      for (let i = totalReal - visibles; i < totalReal; i++) {
        const clon = slidesOriginales[i].cloneNode(true);
        clon.setAttribute('aria-hidden', 'true');
        wrap.appendChild(clon);
      }

      slidesOriginales.forEach(function (s) {
        wrap.appendChild(s.cloneNode(true));
      });

      for (let i = 0; i < visibles; i++) {
        const clon = slidesOriginales[i].cloneNode(true);
        clon.setAttribute('aria-hidden', 'true');
        wrap.appendChild(clon);
      }

      const anchoPx = getSlideWidth();
      Array.from(wrap.querySelectorAll('.vh-slide')).forEach(function (s) {
        s.style.minWidth = anchoPx + 'px';
        s.style.width = anchoPx + 'px';
      });

      actual = visibles;
      moverSinAnimacion(actual);
    }

    function mover(idx) {
      wrap.style.transition = 'transform 0.55s cubic-bezier(0.4, 0, 0.2, 1)';
      wrap.style.transform = 'translateX(-' + idx * getSlideWidth() + 'px)';
    }

    function moverSinAnimacion(idx) {
      wrap.style.transition = 'none';
      wrap.style.transform = 'translateX(-' + idx * getSlideWidth() + 'px)';
    }

    function siguiente() {
      if (transitando) return;
      transitando = true;
      actual++;
      mover(actual);
    }

    function anterior() {
      if (transitando) return;
      transitando = true;
      actual--;
      mover(actual);
    }

    wrap.addEventListener('transitionend', function () {
      if (actual >= totalReal + visibles) {
        actual = visibles;
        moverSinAnimacion(actual);
      }
      if (actual < visibles) {
        actual = totalReal + visibles - 1;
        moverSinAnimacion(actual);
      }
      actualizarPuntos();
      transitando = false;
    });

    function crearPuntos() {
      puntosCont.innerHTML = '';
      for (let i = 0; i < totalReal; i++) {
        const btn = document.createElement('button');
        btn.className = 'vh-punto' + (i === 0 ? ' activo' : '');
        btn.setAttribute('aria-label', 'Ir a ' + (i + 1));
        (function (idx) {
          btn.addEventListener('click', function () {
            pararAuto();
            actual = idx + visibles;
            mover(actual);
            if (carruselVisible) iniciarAuto();
          });
        })(i);
        puntosCont.appendChild(btn);
      }
    }

    function actualizarPuntos() {
      const idx = (((actual - visibles) % totalReal) + totalReal) % totalReal;
      const puntoBtns = puntosCont.querySelectorAll('.vh-punto');
      puntoBtns.forEach(function (b, i) {
        b.classList.toggle('activo', i === idx);
      });
    }

    function iniciarAuto() {
      clearInterval(autoTimer);
      autoTimer = setInterval(siguiente, 4000);
    }

    function pararAuto() {
      clearInterval(autoTimer);
      autoTimer = null;
    }

    const visibilityObserver = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          carruselVisible = entry.isIntersecting;
          if (entry.isIntersecting) iniciarAuto();
          else pararAuto();
        });
      },
      { threshold: 0.2 },
    );

    const wrapEl = document.querySelector('.vh-carrusel-wrap');
    if (wrapEl) visibilityObserver.observe(wrapEl);

    if (btnPrev)
      btnPrev.addEventListener('click', function () {
        pararAuto();
        anterior();
        if (carruselVisible) iniciarAuto();
      });
    if (btnNext)
      btnNext.addEventListener('click', function () {
        pararAuto();
        siguiente();
        if (carruselVisible) iniciarAuto();
      });

    if (outer) {
      outer.addEventListener('mouseenter', pararAuto);
      outer.addEventListener('mouseleave', function () {
        if (carruselVisible) iniciarAuto();
      });
    }

    let touchStartX = 0;
    wrap.addEventListener(
      'touchstart',
      function (e) {
        touchStartX = e.touches[0].clientX;
        pararAuto();
      },
      { passive: true },
    );

    wrap.addEventListener(
      'touchend',
      function (e) {
        const diff = touchStartX - e.changedTouches[0].clientX;
        if (Math.abs(diff) > 50) {
          if (diff > 0) siguiente();
          else anterior();
        }
        if (carruselVisible) iniciarAuto();
      },
      { passive: true },
    );

    window.addEventListener('resize', function () {
      pararAuto();
      construirCarrusel();
      crearPuntos();
      if (carruselVisible) iniciarAuto();
    });

    construirCarrusel();
    crearPuntos();
  })();

  // ==========================================
  // ESTADÍSTICAS ANIMADAS
  // ==========================================
  const statsCard = document.querySelector('.stats-card');

  if (statsCard) {
    let contado = false;

    const statsObserver = new IntersectionObserver(
      (entries) => {
        if (!entries[0].isIntersecting || contado) return;

        statsCard.classList.add('visible');

        setTimeout(() => {
          contado = true;

          document.querySelectorAll('.stat-item').forEach((item, index) => {
            setTimeout(() => {
              item.classList.add('visible');
            }, index * 180);

            const target = parseFloat(item.dataset.target);
            const suffix = item.dataset.suffix ?? '';
            const decimal = item.dataset.decimal === 'true';
            const numEl = item.querySelector('.stat-numero');
            const sufijoEl = item.querySelector('.stat-sufijo');
            const duration = 2400;
            const delay = 300 + index * 200;
            const valorFinal = decimal ? target / 10 : target;

            setTimeout(() => {
              const start = performance.now();
              const animar = (now) => {
                const elapsed = now - start;
                const progress = Math.min(elapsed / duration, 1);
                const eased =
                  progress < 0.5
                    ? 4 * progress * progress * progress
                    : 1 - Math.pow(-2 * progress + 2, 3) / 2;
                const current = eased * valorFinal;

                numEl.firstChild.textContent = decimal
                  ? current.toFixed(1)
                  : Math.round(current);

                if (sufijoEl) sufijoEl.textContent = suffix;
                if (progress < 1) requestAnimationFrame(animar);
              };
              requestAnimationFrame(animar);
            }, delay);
          });
        }, 700);

        statsObserver.disconnect();
      },
      { threshold: 0.25 },
    );

    statsObserver.observe(statsCard);
  }
});

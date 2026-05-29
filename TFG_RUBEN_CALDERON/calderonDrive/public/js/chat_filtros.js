(function () {
  'use strict';

  // El chat funciona en AMBOS paneles simultáneamente
  // Desktop usa IDs sin sufijo, móvil usa IDs con sufijo 'Movil'
  // El estado es compartido entre ambos

  if (
    !document.getElementById('cfMensajes') &&
    !document.getElementById('cfMensajesMovil')
  )
    return;

  const vehiculosContenedor = document.getElementById('vehiculosContenedor');
  const verMasWrap = document.querySelector('.vehiculos-ver-mas-wrap');

  const estado = {
    marca: '',
    modelo: '',
    tipo: '',
    combustible: '',
    precio_min: '',
    precio_max: '',
    _presupuesto_label: '',
  };

  const PASOS = ['marca', 'modelo', 'tipo', 'combustible', 'presupuesto'];
  const PASO_LABELS = {
    marca: 'Marca',
    modelo: 'Modelo',
    tipo: 'Tipo',
    combustible: 'Propulsión',
    presupuesto: 'Presupuesto',
  };

  let pasoActual = 0;
  let bloqueado = false;
  let flujoCompleto = false;

  const PREGUNTAS = {
    marca: '¿Qué marca te interesa?',
    modelo: '¿Tienes algún modelo en mente?',
    tipo: '¿Qué tipo de carrocería prefieres?',
    combustible: '¿Qué propulsión buscas?',
    presupuesto: '¿Cuál es tu presupuesto?',
  };

  const LABELS = {
    marca: 'Marca',
    modelo: 'Modelo',
    tipo: 'Tipo',
    combustible: 'Propulsión',
    presupuesto: 'Presupuesto',
  };

  // Obtiene elementos de AMBOS paneles (desktop y móvil)
  function getElsPorSufijo(sufijo) {
    return {
      cfMensajes: document.getElementById('cfMensajes' + sufijo),
      cfChipsRow: document.getElementById('cfChipsRow' + sufijo),
      cfChipsLabel: document.getElementById('cfChipsLabel' + sufijo),
      cfSeleccionRow: document.getElementById('cfSeleccionRow' + sufijo),
      cfResultadosHint: document.getElementById('cfResultadosHint' + sufijo),
      cfBtnBuscar: document.getElementById('cfBtnBuscar' + sufijo),
      cfPasos: document.getElementById('cfPasos' + sufijo),
    };
  }

  function getDesktop() {
    return getElsPorSufijo('');
  }
  function getMovil() {
    return getElsPorSufijo('Movil');
  }

  // Ejecuta una función en ambos paneles
  function enAmbos(fn) {
    fn(getDesktop());
    fn(getMovil());
  }

  // ── Contador de pasos ─────────────────────────────────────────────────────
  function renderPasosEn(el, actual) {
    if (!el) return;
    el.innerHTML = '';
    PASOS.forEach((paso, i) => {
      const dot = document.createElement('div');
      dot.className = 'cf-paso-dot';
      if (i < actual) dot.classList.add('completado');
      if (i === actual && !flujoCompleto) dot.classList.add('activo');
      if (flujoCompleto) dot.classList.add('completado');
      el.appendChild(dot);
      if (i < PASOS.length - 1) {
        const linea = document.createElement('div');
        linea.className = 'cf-paso-linea';
        if (i < actual || flujoCompleto) linea.classList.add('completada');
        el.appendChild(linea);
      }
    });
    const label = document.createElement('span');
    label.className = 'cf-paso-label' + (flujoCompleto ? '' : ' activo');
    label.textContent = flujoCompleto
      ? '✓ Listo'
      : PASO_LABELS[PASOS[actual]] || '';
    el.appendChild(label);
  }

  function renderPasos(actual) {
    renderPasosEn(getDesktop().cfPasos, actual);
    renderPasosEn(getMovil().cfPasos, actual);
  }

  // ── Helpers DOM ───────────────────────────────────────────────────────────
  function scrollMensajesEn(el) {
    if (!el) return;
    setTimeout(() => {
      el.scrollTop = el.scrollHeight;
    }, 50);
  }

  function addMsgIAEn(el, texto) {
    if (!el) return;
    const wrap = document.createElement('div');
    wrap.className = 'cf-msg-ia';
    wrap.innerHTML = `
      <div class="cf-msg-ia-av"><span class="material-symbols-outlined">directions_car</span></div>
      <div class="cf-burbuja-ia">${texto}</div>`;
    el.appendChild(wrap);
    scrollMensajesEn(el);
  }

  function addMsgIA(texto) {
    addMsgIAEn(getDesktop().cfMensajes, texto);
    addMsgIAEn(getMovil().cfMensajes, texto);
  }

  function addMsgUserEn(el, texto) {
    if (!el) return;
    const wrap = document.createElement('div');
    wrap.className = 'cf-msg-user';
    wrap.innerHTML = `<div class="cf-burbuja-user">${texto}</div>`;
    el.appendChild(wrap);
    scrollMensajesEn(el);
  }

  function addMsgUser(texto) {
    addMsgUserEn(getDesktop().cfMensajes, texto);
    addMsgUserEn(getMovil().cfMensajes, texto);
  }

  function addTypingEn(el, id) {
    if (!el) return;
    const wrap = document.createElement('div');
    wrap.className = 'cf-msg-ia';
    wrap.id = id;
    wrap.innerHTML = `
      <div class="cf-msg-ia-av"><span class="material-symbols-outlined">directions_car</span></div>
      <div class="cf-burbuja-ia"><div class="cf-typing"><span></span><span></span><span></span></div></div>`;
    el.appendChild(wrap);
    scrollMensajesEn(el);
  }

  function addTyping() {
    addTypingEn(getDesktop().cfMensajes, 'cfTyping');
    addTypingEn(getMovil().cfMensajes, 'cfTypingMovil');
  }

  function removeTyping() {
    const t1 = document.getElementById('cfTyping');
    const t2 = document.getElementById('cfTypingMovil');
    if (t1) t1.remove();
    if (t2) t2.remove();
  }

  function limpiarChips() {
    enAmbos(({ cfChipsRow, cfChipsLabel }) => {
      if (cfChipsRow) cfChipsRow.innerHTML = '';
      if (cfChipsLabel) cfChipsLabel.textContent = '';
    });
  }

  // ── Pastillas ─────────────────────────────────────────────────────────────
  function renderSeleccionEn(cfSeleccionRow) {
    if (!cfSeleccionRow) return;
    cfSeleccionRow.innerHTML = '';
    const claves = ['marca', 'modelo', 'tipo', 'combustible', 'presupuesto'];
    claves.forEach((clave) => {
      let valor =
        clave === 'presupuesto'
          ? estado._presupuesto_label || ''
          : estado[clave];
      if (
        !valor ||
        [
          'Cualquier marca',
          'Todos los modelos',
          'Cualquier tipo',
          'Cualquiera',
          'Sin límite de presupuesto',
        ].includes(valor)
      )
        return;
      const pill = document.createElement('div');
      pill.className = 'cf-sel-pill';
      pill.innerHTML = `
        <span>${LABELS[clave]}: <strong>${valor}</strong></span>
        <button class="cf-sel-pill-remove" data-clave="${clave}" title="Quitar">✕</button>`;
      cfSeleccionRow.appendChild(pill);
    });
    cfSeleccionRow.querySelectorAll('.cf-sel-pill-remove').forEach((btn) => {
      btn.addEventListener('click', () => {
        const clave = btn.dataset.clave;
        if (clave === 'presupuesto') {
          estado.precio_min = '';
          estado.precio_max = '';
          estado._presupuesto_label = '';
        } else {
          estado[clave] = '';
        }
        renderSeleccion();
        actualizarBotonBuscar();
      });
    });
  }

  function renderSeleccion() {
    renderSeleccionEn(getDesktop().cfSeleccionRow);
    renderSeleccionEn(getMovil().cfSeleccionRow);
  }

  function actualizarBotonBuscar() {
    enAmbos(({ cfBtnBuscar }) => {
      if (cfBtnBuscar) cfBtnBuscar.disabled = !flujoCompleto;
    });
  }

  // ── Fetch ─────────────────────────────────────────────────────────────────
  function fetchOpciones(accion, extra) {
    const url = new URL('ajax_chat_filtros.php', window.location.href);
    url.searchParams.set('accion', accion);
    if (extra)
      Object.entries(extra).forEach(([k, v]) => url.searchParams.set(k, v));
    return fetch(url).then((r) => r.json());
  }

  // ── Chips ─────────────────────────────────────────────────────────────────
  function renderChipsEn(cfChipsRow, cfChipsLabel, opciones, paso) {
    if (!cfChipsRow || !cfChipsLabel) return;
    cfChipsRow.innerHTML = '';
    cfChipsLabel.textContent = 'Elige una opción';
    opciones.forEach((op) => {
      const label = typeof op === 'object' ? op.label : op;
      const chip = document.createElement('button');
      chip.className = 'cf-chip';
      chip.textContent = label;
      chip.addEventListener('click', () => elegirOpcion(op, paso));
      cfChipsRow.appendChild(chip);
    });
  }

  function renderChips(opciones, paso) {
    const d = getDesktop();
    const m = getMovil();
    renderChipsEn(d.cfChipsRow, d.cfChipsLabel, opciones, paso);
    renderChipsEn(m.cfChipsRow, m.cfChipsLabel, opciones, paso);
  }

  // ── Elegir opción ─────────────────────────────────────────────────────────
  function elegirOpcion(opcion, paso) {
    if (bloqueado) return;
    bloqueado = true;

    const label = typeof opcion === 'object' ? opcion.label : opcion;

    // Marcar chip seleccionado en ambos paneles
    enAmbos(({ cfChipsRow }) => {
      if (!cfChipsRow) return;
      cfChipsRow.querySelectorAll('.cf-chip').forEach((c) => {
        c.classList.toggle('seleccionado', c.textContent === label);
      });
    });

    if (paso === 'marca') estado.marca = label;
    if (paso === 'modelo') estado.modelo = label;
    if (paso === 'tipo') estado.tipo = label;
    if (paso === 'combustible') estado.combustible = label;
    if (paso === 'presupuesto') {
      estado.precio_min = opcion.precio_min ?? '';
      estado.precio_max = opcion.precio_max ?? '';
      estado._presupuesto_label = label;
    }

    addMsgUser(label);
    renderSeleccion();

    pasoActual++;
    renderPasos(pasoActual);

    if (pasoActual < PASOS.length) {
      setTimeout(() => cargarPaso(PASOS[pasoActual]), 300);
    } else {
      flujoCompleto = true;
      actualizarBotonBuscar();
      renderPasos(pasoActual);
      setTimeout(() => {
        removeTyping();
        addMsgIA(
          '¡Perfecto! Pulsa <strong>Ver vehículos</strong> para ver los resultados, o ajusta cualquier filtro.',
        );
        limpiarChips();
        bloqueado = false;
      }, 400);
    }
  }

  // ── Cargar paso ───────────────────────────────────────────────────────────
  async function cargarPaso(paso) {
    bloqueado = true;
    addTyping();

    try {
      let opciones = [];
      if (paso === 'marca') {
        const data = await fetchOpciones('opciones_marca');
        opciones = ['Cualquier marca', ...data.opciones];
      } else if (paso === 'modelo') {
        const data = await fetchOpciones('opciones_modelo', {
          marca: estado.marca,
        });
        opciones = data.opciones;
      } else if (paso === 'tipo') {
        const data = await fetchOpciones('opciones_tipo');
        opciones = data.opciones;
      } else if (paso === 'combustible') {
        const data = await fetchOpciones('opciones_combustible');
        opciones = data.opciones;
      } else if (paso === 'presupuesto') {
        const data = await fetchOpciones('opciones_presupuesto');
        opciones = data.rangos;
      }
      removeTyping();
      addMsgIA(PREGUNTAS[paso]);
      renderChips(opciones, paso);
    } catch (e) {
      removeTyping();
      addMsgIA(
        'Ha ocurrido un error cargando las opciones. Recarga la página.',
      );
    }

    bloqueado = false;
  }

  // ── Abrir chat y subir ────────────────────────────────────────────────────
  function abrirChatYSubir() {
    const caja = document.getElementById('chatFiltrosCaja');
    if (caja && !caja.classList.contains('abierto'))
      caja.classList.add('abierto');
    const hero = document.querySelector('.vehiculos-hero');
    if (hero) hero.scrollIntoView({ behavior: 'smooth', block: 'start' });
    reiniciar();
  }

  // ── Buscar vehículos ──────────────────────────────────────────────────────
  async function buscarVehiculos() {
    enAmbos(({ cfBtnBuscar }) => {
      if (cfBtnBuscar) {
        cfBtnBuscar.disabled = true;
        cfBtnBuscar.innerHTML =
          '<span class="material-symbols-outlined">hourglass_top</span> Buscando…';
      }
    });

    const params = new URLSearchParams({
      accion: 'buscar',
      marca: estado.marca === 'Cualquier marca' ? '' : estado.marca,
      modelo: estado.modelo === 'Todos los modelos' ? '' : estado.modelo,
      tipo: estado.tipo === 'Cualquier tipo' ? '' : estado.tipo,
      combustible:
        estado.combustible === 'Cualquiera' ? '' : estado.combustible,
      precio_min: estado.precio_min,
      precio_max: estado.precio_max,
    });

    try {
      const res = await fetch('ajax_chat_filtros.php?' + params.toString());
      const data = await res.json();

      vehiculosContenedor.innerHTML = data.html;

      setTimeout(() => {
        document
          .querySelector('.vehiculos-grid-seccion')
          ?.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }, 100);

      enAmbos(({ cfResultadosHint }) => {
        if (cfResultadosHint) {
          cfResultadosHint.innerHTML =
            data.total > 0
              ? `<strong>${data.total}</strong> vehículo${data.total !== 1 ? 's' : ''} encontrado${data.total !== 1 ? 's' : ''}`
              : 'Sin resultados para estos filtros';
        }
      });

      if (typeof IntersectionObserver !== 'undefined') {
        const obs = new IntersectionObserver(
          (entries) => {
            entries.forEach((e, idx) => {
              if (e.isIntersecting) {
                setTimeout(() => e.target.classList.add('visible'), idx * 120);
                obs.unobserve(e.target);
              }
            });
          },
          { threshold: 0.08 },
        );
        vehiculosContenedor
          .querySelectorAll('.tarjeta-v-anim')
          .forEach((el) => obs.observe(el));
      }

      if (typeof initBotonesCesta === 'function')
        initBotonesCesta(vehiculosContenedor);

      if (data.hay_mas) {
        const btnVerMas = document.getElementById('btnVerMas');
        if (btnVerMas) {
          const p = new URLSearchParams(data.params_vermas);
          btnVerMas.dataset.pagina = 2;
          btnVerMas.dataset.marca = p.get('marca') || '';
          btnVerMas.dataset.modelo = p.get('modelo') || '';
          btnVerMas.dataset.tipo = p.get('tipo') || '';
          btnVerMas.dataset.combustible = p.get('combustible') || '';
          btnVerMas.dataset.añoMin = p.get('año_min') || '';
          btnVerMas.dataset.añoMax = p.get('año_max') || '';
          btnVerMas.dataset.km = p.get('km_max') || '';
          btnVerMas.dataset.precioMin = p.get('precio_min') || '';
          btnVerMas.dataset.precio = p.get('precio_max') || '';
          btnVerMas.classList.remove('cargando');
          const btnSpan = btnVerMas.querySelector('span:first-child');
          if (btnSpan) btnSpan.textContent = 'Ver más vehículos';
        }
        verMasWrap && (verMasWrap.style.display = '');
      } else {
        verMasWrap && (verMasWrap.style.display = 'none');
      }

      if (data.total === 0) {
        vehiculosContenedor.innerHTML = `
          <div class="vehiculos-vacio">
            <span class="material-symbols-outlined">search_off</span>
            <p>No se encontraron vehículos con los filtros seleccionados.</p>
            <button id="btnCambiarFiltros" style="background:none;border:none;color:var(--dorado);font-size:0.78rem;text-transform:uppercase;letter-spacing:.2em;font-weight:700;cursor:pointer;">
              Cambiar filtros
            </button>
          </div>`;
        document
          .getElementById('btnCambiarFiltros')
          ?.addEventListener('click', abrirChatYSubir);
      }
    } catch (e) {
      enAmbos(({ cfResultadosHint }) => {
        if (cfResultadosHint)
          cfResultadosHint.textContent = 'Error al cargar. Inténtalo de nuevo.';
      });
    }

    enAmbos(({ cfBtnBuscar }) => {
      if (cfBtnBuscar) {
        cfBtnBuscar.disabled = false;
        cfBtnBuscar.innerHTML =
          '<span class="material-symbols-outlined">search</span> Ver vehículos';
      }
    });
  }

  // ── Reiniciar ─────────────────────────────────────────────────────────────
  function reiniciar() {
    Object.keys(estado).forEach((k) => {
      estado[k] = '';
    });
    pasoActual = 0;
    bloqueado = false;
    flujoCompleto = false;

    enAmbos(
      ({
        cfMensajes,
        cfChipsRow,
        cfSeleccionRow,
        cfResultadosHint,
        cfBtnBuscar,
      }) => {
        if (cfMensajes) cfMensajes.innerHTML = '';
        if (cfChipsRow) cfChipsRow.innerHTML = '';
        if (cfSeleccionRow) cfSeleccionRow.innerHTML = '';
        if (cfResultadosHint) cfResultadosHint.innerHTML = '';
        if (cfBtnBuscar) cfBtnBuscar.disabled = true;
      },
    );

    renderPasos(0);
    addMsgIA(
      'Hola, soy el asistente de <strong>Calderón Drive</strong>. Voy a ayudarte a encontrar tu vehículo ideal.',
    );
    cargarPaso('marca');
  }

  // ── Eventos ───────────────────────────────────────────────────────────────
  const btnBuscarDesk = document.getElementById('cfBtnBuscar');
  const btnReiniciarDesk = document.getElementById('cfReiniciar');
  if (btnBuscarDesk) btnBuscarDesk.addEventListener('click', buscarVehiculos);
  if (btnReiniciarDesk) btnReiniciarDesk.addEventListener('click', reiniciar);

  const btnBuscarMovil = document.getElementById('cfBtnBuscarMovil');
  const btnReiniciarMovil = document.getElementById('cfReiniciarMovil');
  if (btnBuscarMovil) btnBuscarMovil.addEventListener('click', buscarVehiculos);
  if (btnReiniciarMovil) btnReiniciarMovil.addEventListener('click', reiniciar);

  const cfHeaderToggle = document.getElementById('cfHeaderToggle');
  const chatFiltrosCaja = document.getElementById('chatFiltrosCaja');
  if (cfHeaderToggle && chatFiltrosCaja) {
    cfHeaderToggle.addEventListener('click', () => {
      chatFiltrosCaja.classList.toggle('abierto');
    });
  }

  const cfToggle = document.getElementById('cfMovilToggle');
  const cfPanel = document.getElementById('cfMovilPanel');
  if (cfToggle && cfPanel) {
    cfToggle.addEventListener('click', () => {
      const abierto = cfPanel.classList.toggle('abierto');
      cfToggle.classList.toggle('abierto', abierto);
    });
  }

  reiniciar();
})();

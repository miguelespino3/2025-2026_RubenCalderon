document.addEventListener('DOMContentLoaded', function () {
  // ==========================================
  // NAVEGACIÓN ENTRE SECCIONES
  // ==========================================
  const navItems = document.querySelectorAll('.admin-nav-item[data-seccion]');
  const secciones = document.querySelectorAll('.admin-seccion');

  function irASeccion(id, filtro) {
    navItems.forEach((b) => b.classList.remove('activo'));
    secciones.forEach((s) => s.classList.remove('activa'));

    const navBtn = document.querySelector('[data-seccion="' + id + '"]');
    if (navBtn) navBtn.classList.add('activo');

    const target = document.getElementById('sec-' + id);
    if (target) target.classList.add('activa');

    if (filtro) {
      const select = document.getElementById(filtro.id);
      if (select) {
        select.value = filtro.val;
        select.dispatchEvent(new Event('change'));
      }
    }

    window.scrollTo({ top: 0, behavior: 'smooth' });
    cerrarSidebar();
  }

  navItems.forEach(function (btn) {
    btn.addEventListener('click', function () {
      irASeccion(this.dataset.seccion);
    });
  });

  // ==========================================
  // KPIs CLICABLES
  // ==========================================
  document.querySelectorAll('.admin-metrica').forEach(function (card) {
    const label = card.querySelector('.admin-metrica-label');
    if (!label) return;

    const texto = label.textContent.toLowerCase();
    let seccion = null;
    let filtro = null;

    if (texto.includes('disponible')) {
      seccion = 'vehiculos';
      filtro = { id: 'filtroEstadoVehiculos', val: 'disponible' };
    } else if (texto.includes('vendido')) {
      seccion = 'vehiculos';
      filtro = { id: 'filtroEstadoVehiculos', val: 'vendido' };
    } else if (texto.includes('reservado')) {
      seccion = 'vehiculos';
      filtro = { id: 'filtroEstadoVehiculos', val: 'reservado' };
    } else if (texto.includes('compra')) {
      seccion = 'compras';
      if (texto.includes('pendiente'))
        filtro = { id: 'filtroEstadoCompras', val: 'pendiente' };
    } else if (texto.includes('cita')) {
      seccion = 'citas';
      if (texto.includes('pendiente'))
        filtro = { id: 'filtroEstadoCitas', val: 'pendiente' };
    } else if (texto.includes('mensaje')) {
      seccion = 'mensajes';
    } else if (texto.includes('usuario')) {
      seccion = 'usuarios';
    } else if (texto.includes('ingreso')) {
      seccion = 'compras';
      filtro = { id: 'filtroEstadoCompras', val: 'completada' };
    }

    if (seccion) {
      card.style.cursor = 'pointer';
      card.addEventListener('mouseenter', function () {
        this.style.transform = 'translateY(-2px)';
        this.style.borderColor = 'rgba(212,160,23,0.4)';
      });
      card.addEventListener('mouseleave', function () {
        this.style.transform = '';
        this.style.borderColor = '';
      });
      card.addEventListener('click', function () {
        irASeccion(seccion, filtro);
      });
    }
  });

  // ==========================================
  // SIDEBAR MÓVIL
  // ==========================================
  const menuToggle = document.getElementById('menuToggle');
  const sidebar = document.getElementById('adminSidebar');
  const sidebarOverlay = document.getElementById('sidebarOverlay');

  function abrirSidebar() {
    sidebar.classList.add('abierto');
    sidebarOverlay.classList.add('activo');
  }
  function cerrarSidebar() {
    sidebar.classList.remove('abierto');
    sidebarOverlay.classList.remove('activo');
  }

  if (menuToggle) menuToggle.addEventListener('click', abrirSidebar);
  if (sidebarOverlay) sidebarOverlay.addEventListener('click', cerrarSidebar);

  const seccionGuardada = sessionStorage.getItem('adminSeccion');
  if (seccionGuardada) {
    irASeccion(seccionGuardada);
    sessionStorage.removeItem('adminSeccion');
  }

  // ==========================================
  // CERRAR MODALES AL CLICK EN EL OVERLAY
  // ==========================================
  document.querySelectorAll('.admin-modal-overlay').forEach(function (overlay) {
    overlay.addEventListener('click', function (e) {
      if (e.target === overlay) overlay.style.display = 'none';
    });
  });

  // ==========================================
  // FILTROS — COMPRAS
  // ==========================================
  const buscadorCompras = document.getElementById('buscadorCompras');
  const filtroEstadoCompras = document.getElementById('filtroEstadoCompras');
  const filtroMetodoPago = document.getElementById('filtroMetodoPago');

  function filtrarCompras() {
    const texto = buscadorCompras ? buscadorCompras.value.toLowerCase() : '';
    const estado = filtroEstadoCompras ? filtroEstadoCompras.value : '';
    const metodo = filtroMetodoPago ? filtroMetodoPago.value : '';

    document
      .querySelectorAll('#listaCompras .admin-compra-card')
      .forEach(function (card) {
        const cliente = card.dataset.cliente || '';
        const vehiculo = card.dataset.vehiculo || '';
        const est = card.dataset.estado || '';
        const met = card.dataset.metodo || '';

        const okTexto =
          !texto || cliente.includes(texto) || vehiculo.includes(texto);
        const okEstado = !estado || est === estado;
        const okMetodo = !metodo || met === metodo;

        card.style.display = okTexto && okEstado && okMetodo ? '' : 'none';
      });
  }

  if (buscadorCompras)
    buscadorCompras.addEventListener('input', filtrarCompras);
  if (filtroEstadoCompras)
    filtroEstadoCompras.addEventListener('change', filtrarCompras);
  if (filtroMetodoPago)
    filtroMetodoPago.addEventListener('change', filtrarCompras);

  // ==========================================
  // FILTROS — CITAS
  // ==========================================
  const buscadorCitas = document.getElementById('buscadorCitas');
  const filtroEstadoCitas = document.getElementById('filtroEstadoCitas');

  function filtrarCitas() {
    const texto = buscadorCitas ? buscadorCitas.value.toLowerCase() : '';
    const estado = filtroEstadoCitas ? filtroEstadoCitas.value : '';

    document.querySelectorAll('#tablaCitas tbody tr').forEach(function (fila) {
      const cliente = fila.dataset.cliente || '';
      const servicio = fila.dataset.servicio || '';
      const est = fila.dataset.estado || '';

      const okTexto =
        !texto || cliente.includes(texto) || servicio.includes(texto);
      const okEstado = !estado || est === estado;

      fila.style.display = okTexto && okEstado ? '' : 'none';
    });
  }

  if (buscadorCitas) buscadorCitas.addEventListener('input', filtrarCitas);
  if (filtroEstadoCitas)
    filtroEstadoCitas.addEventListener('change', filtrarCitas);

  // ==========================================
  // FILTROS — VEHÍCULOS
  // ==========================================
  const buscadorVehiculos = document.getElementById('buscadorVehiculos');
  const filtroEstadoVehiculos = document.getElementById(
    'filtroEstadoVehiculos',
  );

  function filtrarVehiculos() {
    const texto = buscadorVehiculos
      ? buscadorVehiculos.value.toLowerCase()
      : '';
    const estado = filtroEstadoVehiculos ? filtroEstadoVehiculos.value : '';

    document
      .querySelectorAll('#gridVehiculos .admin-vehiculo-card')
      .forEach(function (card) {
        const marca = card.dataset.marca || '';
        const modelo = card.dataset.modelo || '';
        const est = card.dataset.estado || '';

        const okTexto =
          !texto || marca.includes(texto) || modelo.includes(texto);
        const okEstado = !estado || est === estado;

        card.style.display = okTexto && okEstado ? '' : 'none';
      });
  }

  if (buscadorVehiculos)
    buscadorVehiculos.addEventListener('input', filtrarVehiculos);
  if (filtroEstadoVehiculos)
    filtroEstadoVehiculos.addEventListener('change', filtrarVehiculos);

  // ==========================================
  // FILTROS — USUARIOS
  // ==========================================
  const buscadorUsuarios = document.getElementById('buscadorUsuarios');
  const filtroRol = document.getElementById('filtroRol');

  function filtrarUsuarios() {
    const texto = buscadorUsuarios ? buscadorUsuarios.value.toLowerCase() : '';
    const rol = filtroRol ? filtroRol.value : '';

    document
      .querySelectorAll('#tablaUsuarios tbody tr')
      .forEach(function (fila) {
        const nombre = fila.dataset.nombre || '';
        const email = fila.dataset.email || '';
        const r = fila.dataset.rol || '';

        const okTexto =
          !texto || nombre.includes(texto) || email.includes(texto);
        const okRol = !rol || r === rol;

        fila.style.display = okTexto && okRol ? '' : 'none';
      });
  }

  if (buscadorUsuarios)
    buscadorUsuarios.addEventListener('input', filtrarUsuarios);
  if (filtroRol) filtroRol.addEventListener('change', filtrarUsuarios);

  // ==========================================
  // CONFIRMAR COMPRA — MODAL
  // ==========================================
  const modalConfirmarCompra = document.getElementById('modalConfirmarCompra');
  const modalConfirmarTexto = document.getElementById('modalConfirmarTexto');
  const modalConfirmarBtn = document.getElementById('modalConfirmarBtn');
  const modalCancelarCompraBtn = document.getElementById('modalCancelarCompra');
  const modalMsgOk = document.getElementById('modalMsgOk');
  const modalMsgErr = document.getElementById('modalMsgErr');
  let idCompraActual = null;

  document.addEventListener('click', function (e) {
    const btn = e.target.closest('.btn-confirmar-compra');
    if (!btn) return;

    idCompraActual = btn.dataset.id;
    const vehiculo = btn.dataset.vehiculo;
    const cliente = btn.dataset.cliente;

    modalConfirmarTexto.innerHTML = `¿Confirmas la compra de <strong>${vehiculo}</strong> por <strong>${cliente}</strong>?<br><span style="font-size:0.8rem;color:var(--admin-texto-suave)">El vehículo pasará a vendido y se enviará un email al cliente.</span>`;
    modalMsgOk.style.display = 'none';
    modalMsgErr.style.display = 'none';
    modalConfirmarCompra.style.display = 'flex';
  });

  if (modalCancelarCompraBtn) {
    modalCancelarCompraBtn.addEventListener('click', function () {
      modalConfirmarCompra.style.display = 'none';
      idCompraActual = null;
    });
  }

  if (modalConfirmarBtn) {
    modalConfirmarBtn.addEventListener('click', function () {
      if (!idCompraActual) return;

      modalConfirmarBtn.disabled = true;
      modalConfirmarBtn.innerHTML =
        '<span class="material-symbols-outlined">hourglass_empty</span> Procesando...';

      fetch('../../../app/controllers/admin/confirmarCompra.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id_compra=' + idCompraActual,
      })
        .then((r) => r.json())
        .then(function (data) {
          if (data.ok) {
            modalMsgOk.style.display = 'block';
            modalMsgOk.textContent =
              data.mensaje || 'Compra confirmada correctamente.';
            setTimeout(function () {
              modalConfirmarCompra.style.display = 'none';
              location.reload();
            }, 1500);
          } else {
            modalMsgErr.style.display = 'block';
            modalMsgErr.textContent =
              data.error || 'Error al confirmar la compra.';
            modalConfirmarBtn.disabled = false;
            modalConfirmarBtn.innerHTML =
              '<span class="material-symbols-outlined">check_circle</span> Confirmar';
          }
        })
        .catch(function () {
          modalMsgErr.style.display = 'block';
          modalMsgErr.textContent = 'Error de conexión. Inténtalo de nuevo.';
          modalConfirmarBtn.disabled = false;
          modalConfirmarBtn.innerHTML =
            '<span class="material-symbols-outlined">check_circle</span> Confirmar';
        });
    });
  }

  // ==========================================
  // CANCELAR COMPRA — MODAL
  // ==========================================
  const modalCancelarCompraOverlay = document.getElementById(
    'modalCancelarCompraOverlay',
  );
  const modalCancelarCompraTexto = document.getElementById(
    'modalCancelarCompraTexto',
  );
  const modalNoCancelarCompra = document.getElementById(
    'modalNoCancelarCompra',
  );
  const modalSiCancelarCompra = document.getElementById(
    'modalSiCancelarCompra',
  );
  const modalCancelarMsgErr = document.getElementById('modalCancelarMsgErr');
  let idCompraCancelar = null;

  document.addEventListener('click', function (e) {
    const btn = e.target.closest('.btn-cancelar-compra');
    if (!btn) return;
    idCompraCancelar = btn.dataset.id;
    const vehiculo = btn.dataset.vehiculo || 'este vehículo';
    modalCancelarCompraTexto.innerHTML = `¿Seguro que quieres cancelar la compra de <strong>${vehiculo}</strong>?<br><span style="font-size:0.8rem;color:var(--admin-texto-suave)">El vehículo volverá a estar disponible y se notificará al cliente.</span>`;
    if (modalCancelarMsgErr) modalCancelarMsgErr.style.display = 'none';
    if (modalCancelarCompraOverlay)
      modalCancelarCompraOverlay.style.display = 'flex';
  });

  if (modalNoCancelarCompra) {
    modalNoCancelarCompra.addEventListener('click', function () {
      modalCancelarCompraOverlay.style.display = 'none';
      idCompraCancelar = null;
    });
  }

  if (modalSiCancelarCompra) {
    modalSiCancelarCompra.addEventListener('click', function () {
      if (!idCompraCancelar) return;

      modalSiCancelarCompra.disabled = true;
      modalSiCancelarCompra.innerHTML =
        '<span class="material-symbols-outlined">hourglass_empty</span> Procesando...';

      fetch('../../../app/controllers/admin/cancelarCompra.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id_compra=' + idCompraCancelar,
      })
        .then((r) => r.json())
        .then(function (data) {
          if (data.ok) {
            modalCancelarCompraOverlay.style.display = 'none';
            location.reload();
          } else {
            if (modalCancelarMsgErr) {
              modalCancelarMsgErr.style.display = 'block';
              modalCancelarMsgErr.textContent =
                data.error || 'Error al cancelar la compra.';
            }
            modalSiCancelarCompra.disabled = false;
            modalSiCancelarCompra.innerHTML =
              '<span class="material-symbols-outlined">cancel</span> Sí, cancelar';
          }
        })
        .catch(function () {
          if (modalCancelarMsgErr) {
            modalCancelarMsgErr.style.display = 'block';
            modalCancelarMsgErr.textContent =
              'Error de conexión. Inténtalo de nuevo.';
          }
          modalSiCancelarCompra.disabled = false;
          modalSiCancelarCompra.innerHTML =
            '<span class="material-symbols-outlined">cancel</span> Sí, cancelar';
        });
    });
  }

  // ==========================================
  // CONFIRMAR CITA — MODAL
  // ==========================================
  const modalConfirmarCita = document.getElementById('modalConfirmarCita');
  const modalConfirmarCitaTexto = document.getElementById(
    'modalConfirmarCitaTexto',
  );
  const modalConfirmarCitaBtn = document.getElementById(
    'modalConfirmarCitaBtn',
  );
  const modalCancelarCitaBtn = document.getElementById('modalCancelarCitaBtn');
  const modalConfirmarCitaMsgOk = document.getElementById(
    'modalConfirmarCitaMsgOk',
  );
  const modalConfirmarCitaMsgErr = document.getElementById(
    'modalConfirmarCitaMsgErr',
  );
  let idCitaConfirmar = null;

  document.addEventListener('click', function (e) {
    const btn = e.target.closest('.btn-confirmar-cita');
    if (!btn) return;

    idCitaConfirmar = btn.dataset.id;
    const cliente = btn.dataset.cliente || '';
    const servicio = btn.dataset.servicio || '';
    const fecha = btn.dataset.fecha || '';
    const hora = btn.dataset.hora || '';

    modalConfirmarCitaTexto.innerHTML = `¿Confirmas la cita de <strong>${cliente}</strong>?<br><span style="font-size:0.8rem;color:var(--admin-texto-suave)">${servicio} · ${fecha} a las ${hora}</span><br><span style="font-size:0.8rem;color:var(--admin-texto-suave)">Se enviará un email de confirmación al cliente.</span>`;
    modalConfirmarCitaMsgOk.style.display = 'none';
    modalConfirmarCitaMsgErr.style.display = 'none';
    modalConfirmarCita.style.display = 'flex';
  });

  if (modalCancelarCitaBtn) {
    modalCancelarCitaBtn.addEventListener('click', function () {
      modalConfirmarCita.style.display = 'none';
      idCitaConfirmar = null;
    });
  }

  if (modalConfirmarCitaBtn) {
    modalConfirmarCitaBtn.addEventListener('click', function () {
      if (!idCitaConfirmar) return;

      modalConfirmarCitaBtn.disabled = true;
      modalConfirmarCitaBtn.innerHTML =
        '<span class="material-symbols-outlined">hourglass_empty</span> Procesando...';

      fetch('../../../app/controllers/admin/confirmarCita.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id_cita=' + idCitaConfirmar,
      })
        .then((r) => r.json())
        .then(function (data) {
          if (data.ok) {
            modalConfirmarCitaMsgOk.style.display = 'block';
            modalConfirmarCitaMsgOk.textContent =
              data.mensaje || 'Cita confirmada. Email enviado al cliente.';
            setTimeout(function () {
              modalConfirmarCita.style.display = 'none';
              location.reload();
            }, 1500);
          } else {
            modalConfirmarCitaMsgErr.style.display = 'block';
            modalConfirmarCitaMsgErr.textContent =
              data.error || 'Error al confirmar la cita.';
            modalConfirmarCitaBtn.disabled = false;
            modalConfirmarCitaBtn.innerHTML =
              '<span class="material-symbols-outlined">check</span> Confirmar cita';
          }
        })
        .catch(function () {
          modalConfirmarCitaMsgErr.style.display = 'block';
          modalConfirmarCitaMsgErr.textContent =
            'Error de conexión. Inténtalo de nuevo.';
          modalConfirmarCitaBtn.disabled = false;
          modalConfirmarCitaBtn.innerHTML =
            '<span class="material-symbols-outlined">check</span> Confirmar cita';
        });
    });
  }

  // ==========================================
  // CANCELAR CITA — MODAL
  // ==========================================
  const modalCancelarCita = document.getElementById('modalCancelarCita');
  const modalCancelarCitaTexto = document.getElementById(
    'modalCancelarCitaTexto',
  );
  const modalNoCancelarCita = document.getElementById('modalNoCancelarCita');
  const modalSiCancelarCita = document.getElementById('modalSiCancelarCita');
  const modalCancelarCitaMsgErr = document.getElementById(
    'modalCancelarCitaMsgErr',
  );
  let idCitaCancelar = null;

  document.addEventListener('click', function (e) {
    const btn = e.target.closest('.btn-cancelar-cita');
    if (!btn) return;

    idCitaCancelar = btn.dataset.id;
    const cliente = btn.dataset.cliente || '';
    const servicio = btn.dataset.servicio || '';
    const fecha = btn.dataset.fecha || '';
    const hora = btn.dataset.hora || '';

    modalCancelarCitaTexto.innerHTML = `¿Seguro que quieres cancelar la cita de <strong>${cliente}</strong>?<br><span style="font-size:0.8rem;color:var(--admin-texto-suave)">${servicio} · ${fecha} a las ${hora}</span><br><span style="font-size:0.8rem;color:var(--admin-texto-suave)">Se enviará un email de cancelación al cliente.</span>`;
    modalCancelarCitaMsgErr.style.display = 'none';
    modalCancelarCita.style.display = 'flex';
  });

  if (modalNoCancelarCita) {
    modalNoCancelarCita.addEventListener('click', function () {
      modalCancelarCita.style.display = 'none';
      idCitaCancelar = null;
    });
  }

  if (modalSiCancelarCita) {
    modalSiCancelarCita.addEventListener('click', function () {
      if (!idCitaCancelar) return;

      modalSiCancelarCita.disabled = true;
      modalSiCancelarCita.innerHTML =
        '<span class="material-symbols-outlined">hourglass_empty</span> Procesando...';

      fetch('../../../app/controllers/admin/cancelarCita.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id_cita=' + idCitaCancelar,
      })
        .then((r) => r.json())
        .then(function (data) {
          if (data.ok) {
            modalCancelarCita.style.display = 'none';
            location.reload();
          } else {
            modalCancelarCitaMsgErr.style.display = 'block';
            modalCancelarCitaMsgErr.textContent =
              data.error || 'Error al cancelar la cita.';
            modalSiCancelarCita.disabled = false;
            modalSiCancelarCita.innerHTML =
              '<span class="material-symbols-outlined">close</span> Sí, cancelar cita';
          }
        })
        .catch(function () {
          modalCancelarCitaMsgErr.style.display = 'block';
          modalCancelarCitaMsgErr.textContent =
            'Error de conexión. Inténtalo de nuevo.';
          modalSiCancelarCita.disabled = false;
          modalSiCancelarCita.innerHTML =
            '<span class="material-symbols-outlined">close</span> Sí, cancelar cita';
        });
    });
  }

  // ==========================================
  // ELIMINAR VEHÍCULO — MODAL
  // ==========================================
  const modalEliminarVehiculo = document.getElementById(
    'modalEliminarVehiculo',
  );
  const modalEliminarTexto = document.getElementById('modalEliminarTexto');
  const modalNoEliminar = document.getElementById('modalNoEliminar');
  const modalSiEliminar = document.getElementById('modalSiEliminar');
  const modalEliminarMsgErr = document.getElementById('modalEliminarMsgErr');
  let idVehiculoEliminar = null;

  document.addEventListener('click', function (e) {
    const btn = e.target.closest('.btn-eliminar-vehiculo');
    if (!btn) return;
    idVehiculoEliminar = btn.dataset.id;
    modalEliminarTexto.innerHTML = `¿Seguro que quieres eliminar <strong>${btn.dataset.nombre}</strong>?<br><span style="font-size:0.8rem;color:var(--admin-texto-suave)">Esta acción no se puede deshacer.</span>`;
    if (modalEliminarMsgErr) modalEliminarMsgErr.style.display = 'none';
    modalEliminarVehiculo.style.display = 'flex';
  });

  if (modalNoEliminar) {
    modalNoEliminar.addEventListener('click', function () {
      modalEliminarVehiculo.style.display = 'none';
      idVehiculoEliminar = null;
    });
  }

  if (modalSiEliminar) {
    modalSiEliminar.addEventListener('click', function () {
      if (!idVehiculoEliminar) return;

      modalSiEliminar.disabled = true;
      modalSiEliminar.innerHTML =
        '<span class="material-symbols-outlined">hourglass_empty</span> Eliminando...';

      fetch('../../../app/controllers/admin/eliminarVehiculo.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id_vehiculo=' + idVehiculoEliminar,
      })
        .then((r) => r.json())
        .then(function (data) {
          if (data.ok) {
            modalEliminarVehiculo.style.display = 'none';
            sessionStorage.setItem('adminSeccion', 'vehiculos');
            location.reload();
          } else {
            if (modalEliminarMsgErr) {
              modalEliminarMsgErr.style.display = 'block';
              modalEliminarMsgErr.textContent =
                data.error || 'Error al eliminar el vehículo.';
            }
            modalSiEliminar.disabled = false;
            modalSiEliminar.innerHTML =
              '<span class="material-symbols-outlined">delete</span> Eliminar';
          }
        })
        .catch(function () {
          if (modalEliminarMsgErr) {
            modalEliminarMsgErr.style.display = 'block';
            modalEliminarMsgErr.textContent =
              'Error de conexión. Inténtalo de nuevo.';
          }
          modalSiEliminar.disabled = false;
          modalSiEliminar.innerHTML =
            '<span class="material-symbols-outlined">delete</span> Eliminar';
        });
    });
  }

  // ==========================================
  // MARCAR MENSAJE COMO LEÍDO
  // ==========================================
  document.addEventListener('click', function (e) {
    const btn = e.target.closest('.btn-marcar-leido');
    if (!btn) return;

    btn.disabled = true;
    btn.innerHTML =
      '<span class="material-symbols-outlined">hourglass_empty</span> Marcando...';

    fetch('../../../app/controllers/admin/marcarMensajeLeido.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'id_contacto=' + btn.dataset.id,
    })
      .then((r) => r.json())
      .then(function (data) {
        if (data.ok) {
          const card = btn.closest('.admin-mensaje-card');
          if (card) {
            card.classList.remove('no-leido');
            btn.parentElement.remove();
            const badge = card.querySelector('.admin-badge--pendiente');
            if (badge) badge.remove();
          }
        } else {
          btn.disabled = false;
          btn.innerHTML =
            '<span class="material-symbols-outlined">mark_email_read</span> Marcar como leído';
        }
      })
      .catch(function () {
        btn.disabled = false;
        btn.innerHTML =
          '<span class="material-symbols-outlined">mark_email_read</span> Marcar como leído';
      });
  });

  // ==========================================
  // APROBAR RESEÑA — MODAL
  // ==========================================
  const modalAprobarResena = document.getElementById('modalAprobarResena');
  const modalAprobarResenaTexto = document.getElementById(
    'modalAprobarResenaTexto',
  );
  const modalNoAprobarResena = document.getElementById('modalNoAprobarResena');
  const modalSiAprobarResena = document.getElementById('modalSiAprobarResena');
  const modalAprobarResenaMsgErr = document.getElementById(
    'modalAprobarResenaMsgErr',
  );
  let idResenaAprobar = null;

  document.addEventListener('click', function (e) {
    const btn = e.target.closest('.btn-aprobar-resena');
    if (!btn) return;
    idResenaAprobar = btn.dataset.id;
    const autor = btn.dataset.autor || 'este cliente';
    modalAprobarResenaTexto.innerHTML = `¿Publicar la reseña de <strong>${autor}</strong>?<br><span style="font-size:0.8rem;color:var(--admin-texto-suave)">Será visible en la web desde ese momento.</span>`;
    if (modalAprobarResenaMsgErr)
      modalAprobarResenaMsgErr.style.display = 'none';
    modalAprobarResena.style.display = 'flex';
  });

  if (modalNoAprobarResena) {
    modalNoAprobarResena.addEventListener('click', function () {
      modalAprobarResena.style.display = 'none';
      idResenaAprobar = null;
    });
  }

  if (modalSiAprobarResena) {
    modalSiAprobarResena.addEventListener('click', function () {
      if (!idResenaAprobar) return;

      modalSiAprobarResena.disabled = true;
      modalSiAprobarResena.innerHTML =
        '<span class="material-symbols-outlined">hourglass_empty</span> Publicando...';

      fetch('../../../app/controllers/admin/aprobarResena.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id_resena=' + idResenaAprobar,
      })
        .then((r) => r.json())
        .then(function (data) {
          if (data.ok) {
            modalAprobarResena.style.display = 'none';
            location.reload();
          } else {
            if (modalAprobarResenaMsgErr) {
              modalAprobarResenaMsgErr.style.display = 'block';
              modalAprobarResenaMsgErr.textContent =
                data.error || 'Error al aprobar la reseña.';
            }
            modalSiAprobarResena.disabled = false;
            modalSiAprobarResena.innerHTML =
              '<span class="material-symbols-outlined">check</span> Aprobar y publicar';
          }
        })
        .catch(function () {
          if (modalAprobarResenaMsgErr) {
            modalAprobarResenaMsgErr.style.display = 'block';
            modalAprobarResenaMsgErr.textContent =
              'Error de conexión. Inténtalo de nuevo.';
          }
          modalSiAprobarResena.disabled = false;
          modalSiAprobarResena.innerHTML =
            '<span class="material-symbols-outlined">check</span> Aprobar y publicar';
        });
    });
  }

  // ==========================================
  // ELIMINAR RESEÑA — MODAL
  // ==========================================
  const modalEliminarResena = document.getElementById('modalEliminarResena');
  const modalEliminarResenaTexto = document.getElementById(
    'modalEliminarResenaTexto',
  );
  const modalNoEliminarResena = document.getElementById(
    'modalNoEliminarResena',
  );
  const modalSiEliminarResena = document.getElementById(
    'modalSiEliminarResena',
  );
  const modalEliminarResenaMsgErr = document.getElementById(
    'modalEliminarResenaMsgErr',
  );
  let idResenaEliminar = null;

  document.addEventListener('click', function (e) {
    const btn = e.target.closest('.btn-eliminar-resena');
    if (!btn) return;
    idResenaEliminar = btn.dataset.id;
    const autor = btn.dataset.autor || 'este cliente';
    modalEliminarResenaTexto.innerHTML = `¿Eliminar la reseña de <strong>${autor}</strong>?<br><span style="font-size:0.8rem;color:var(--admin-texto-suave)">Esta acción no se puede deshacer.</span>`;
    if (modalEliminarResenaMsgErr)
      modalEliminarResenaMsgErr.style.display = 'none';
    modalEliminarResena.style.display = 'flex';
  });

  if (modalNoEliminarResena) {
    modalNoEliminarResena.addEventListener('click', function () {
      modalEliminarResena.style.display = 'none';
      idResenaEliminar = null;
    });
  }

  if (modalSiEliminarResena) {
    modalSiEliminarResena.addEventListener('click', function () {
      if (!idResenaEliminar) return;

      modalSiEliminarResena.disabled = true;
      modalSiEliminarResena.innerHTML =
        '<span class="material-symbols-outlined">hourglass_empty</span> Eliminando...';

      fetch('../../../app/controllers/admin/eliminarResena.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id_resena=' + idResenaEliminar,
      })
        .then((r) => r.json())
        .then(function (data) {
          if (data.ok) {
            modalEliminarResena.style.display = 'none';
            const card = document
              .querySelector(
                `.btn-eliminar-resena[data-id="${idResenaEliminar}"]`,
              )
              ?.closest('.admin-resena-card');
            if (card) card.remove();
            idResenaEliminar = null;
          } else {
            if (modalEliminarResenaMsgErr) {
              modalEliminarResenaMsgErr.style.display = 'block';
              modalEliminarResenaMsgErr.textContent =
                data.error || 'Error al eliminar la reseña.';
            }
            modalSiEliminarResena.disabled = false;
            modalSiEliminarResena.innerHTML =
              '<span class="material-symbols-outlined">delete</span> Eliminar reseña';
          }
        })
        .catch(function () {
          if (modalEliminarResenaMsgErr) {
            modalEliminarResenaMsgErr.style.display = 'block';
            modalEliminarResenaMsgErr.textContent =
              'Error de conexión. Inténtalo de nuevo.';
          }
          modalSiEliminarResena.disabled = false;
          modalSiEliminarResena.innerHTML =
            '<span class="material-symbols-outlined">delete</span> Eliminar reseña';
        });
    });
  }

  // ==========================================
  // VEHÍCULO — MODAL (AÑADIR Y EDITAR)
  // ==========================================
  const modalNuevoVehiculo = document.getElementById('modalNuevoVehiculo');
  const btnNuevoVehiculo = document.getElementById('btnNuevoVehiculo');
  const cerrarModalVehiculo = document.getElementById('cerrarModalVehiculo');
  const cancelarNuevoVeh = document.getElementById('cancelarNuevoVehiculo');
  const formNuevoVehiculo = document.getElementById('formNuevoVehiculo');
  const msgOkVehiculo = document.getElementById('msgOkVehiculo');
  const msgErrVehiculo = document.getElementById('msgErrVehiculo');

  let modoEdicion = false;
  let idVehiculoEditar = null;

  function scrollMsgOk() {
    if (!msgOkVehiculo) return;
    const overlay = document.getElementById('modalNuevoVehiculo');
    if (overlay) overlay.scrollTop = overlay.scrollHeight;
  }

  function abrirModalVehiculo() {
    if (modalNuevoVehiculo) {
      modoEdicion = false;
      idVehiculoEditar = null;
      const titulo = modalNuevoVehiculo.querySelector('.admin-modal-titulo');
      if (titulo) titulo.textContent = 'Añadir vehículo';
      const btnGuardar = document.getElementById('btnGuardarVehiculo');
      if (btnGuardar)
        btnGuardar.innerHTML =
          '<span class="material-symbols-outlined">add</span> Guardar vehículo';
      msgOkVehiculo.style.display = 'none';
      msgErrVehiculo.style.display = 'none';
      formNuevoVehiculo.reset();
      modalNuevoVehiculo.style.display = 'flex';
    }
  }

  function cerrarModalVeh() {
    if (modalNuevoVehiculo) modalNuevoVehiculo.style.display = 'none';
    modoEdicion = false;
    idVehiculoEditar = null;
    const titulo = modalNuevoVehiculo.querySelector('.admin-modal-titulo');
    if (titulo) titulo.textContent = 'Añadir vehículo';
    const btnGuardar = document.getElementById('btnGuardarVehiculo');
    if (btnGuardar)
      btnGuardar.innerHTML =
        '<span class="material-symbols-outlined">add</span> Guardar vehículo';
  }

  if (btnNuevoVehiculo)
    btnNuevoVehiculo.addEventListener('click', abrirModalVehiculo);
  if (cerrarModalVehiculo)
    cerrarModalVehiculo.addEventListener('click', cerrarModalVeh);
  if (cancelarNuevoVeh)
    cancelarNuevoVeh.addEventListener('click', cerrarModalVeh);

  // Editar vehículo — abrir modal con datos
  document.addEventListener('click', function (e) {
    const btn = e.target.closest('.btn-editar-vehiculo');
    if (!btn) return;

    modoEdicion = true;
    idVehiculoEditar = btn.dataset.id;

    const titulo = modalNuevoVehiculo.querySelector('.admin-modal-titulo');
    if (titulo) titulo.textContent = 'Editar vehículo';
    const btnGuardar = document.getElementById('btnGuardarVehiculo');
    if (btnGuardar)
      btnGuardar.innerHTML =
        '<span class="material-symbols-outlined">save</span> Guardar cambios';

    msgOkVehiculo.style.display = 'none';
    msgErrVehiculo.style.display = 'none';

    const f = formNuevoVehiculo;
    f.querySelector('[name="marca"]').value = btn.dataset.marca || '';
    f.querySelector('[name="modelo"]').value = btn.dataset.modelo || '';
    f.querySelector('[name="anio"]').value = btn.dataset.año || '';
    f.querySelector('[name="precio"]').value = btn.dataset.precio || '';
    f.querySelector('[name="combustible"]').value =
      btn.dataset.combustible || '';
    f.querySelector('[name="tipo"]').value = btn.dataset.tipo || '';
    f.querySelector('[name="km"]').value = btn.dataset.km || '';
    f.querySelector('[name="estado"]').value =
      btn.dataset.estado || 'disponible';
    f.querySelector('[name="transmision"]').value =
      btn.dataset.transmision || '';
    f.querySelector('[name="imagen"]').value = btn.dataset.imagen || '';
    f.querySelector('[name="imagen2"]').value = btn.dataset.imagen2 || '';
    f.querySelector('[name="imagen3"]').value = btn.dataset.imagen3 || '';
    f.querySelector('[name="imagen4"]').value = btn.dataset.imagen4 || '';
    f.querySelector('[name="descripcion"]').value =
      btn.dataset.descripcion || '';
    f.querySelector('[name="potencia_cv"]').value = btn.dataset.potencia || '';
    f.querySelector('[name="puertas"]').value = btn.dataset.puertas || '';
    f.querySelector('[name="plazas"]').value = btn.dataset.plazas || '';
    f.querySelector('[name="color"]').value = btn.dataset.color || '';
    f.querySelector('[name="etiqueta_dgt"]').value = btn.dataset.dgt || '';
    f.querySelector('[name="garantia_meses"]').value =
      btn.dataset.garantia || '';

    modalNuevoVehiculo.style.display = 'flex';
    modalNuevoVehiculo.scrollTop = 0;
  });

  // Submit unificado — añadir y editar
  if (formNuevoVehiculo) {
    formNuevoVehiculo.onsubmit = function (e) {
      e.preventDefault();

      const btn = document.getElementById('btnGuardarVehiculo');
      btn.disabled = true;
      btn.innerHTML =
        '<span class="material-symbols-outlined">hourglass_empty</span> Guardando...';

      msgOkVehiculo.style.display = 'none';
      msgErrVehiculo.style.display = 'none';

      const datos = new FormData(formNuevoVehiculo);
      let url = '../../../app/controllers/admin/guardarVehiculo.php';

      if (modoEdicion && idVehiculoEditar) {
        url = '../../../app/controllers/admin/editarVehiculo.php';
        datos.append('id_vehiculo', idVehiculoEditar);
      }

      fetch(url, { method: 'POST', body: datos })
        .then((r) => r.json())
        .then(function (data) {
          if (data.ok) {
            msgOkVehiculo.style.display = 'block';
            msgOkVehiculo.textContent = modoEdicion
              ? '✓ Vehículo actualizado correctamente.'
              : '✓ Vehículo añadido correctamente.';

            setTimeout(function () {
              modalNuevoVehiculo.scrollTop = modalNuevoVehiculo.scrollHeight;
            }, 50);

            if (modoEdicion && idVehiculoEditar) {
              const card = document
                .querySelector(
                  `.btn-editar-vehiculo[data-id="${idVehiculoEditar}"]`,
                )
                ?.closest('.admin-vehiculo-card');

              if (card) {
                const marca = datos.get('marca');
                const modelo = datos.get('modelo');
                const anio = datos.get('anio');
                const precio = parseFloat(datos.get('precio'));
                const estado = datos.get('estado');
                const imagen = datos.get('imagen');

                const img = card.querySelector('.admin-vehiculo-img img');
                if (img && imagen) img.src = imagen;

                const marcaEl = card.querySelector('.admin-vehiculo-marca');
                if (marcaEl) marcaEl.textContent = marca;

                const modeloEl = card.querySelector('.admin-vehiculo-modelo');
                if (modeloEl) modeloEl.textContent = modelo + ' · ' + anio;

                const precioEl = card.querySelector('.admin-vehiculo-precio');
                if (precioEl)
                  precioEl.textContent =
                    precio.toLocaleString('es-ES', {
                      maximumFractionDigits: 0,
                    }) + ' €';

                const badge = card.querySelector('.admin-badge');
                if (badge) {
                  badge.className = 'admin-badge admin-badge--' + estado;
                  badge.textContent =
                    estado.charAt(0).toUpperCase() + estado.slice(1);
                }

                const btnEditar = card.querySelector('.btn-editar-vehiculo');
                if (btnEditar) {
                  btnEditar.dataset.marca = datos.get('marca') || '';
                  btnEditar.dataset.modelo = datos.get('modelo') || '';
                  btnEditar.dataset.año = datos.get('anio') || '';
                  btnEditar.dataset.precio = datos.get('precio') || '';
                  btnEditar.dataset.combustible =
                    datos.get('combustible') || '';
                  btnEditar.dataset.tipo = datos.get('tipo') || '';
                  btnEditar.dataset.km = datos.get('km') || '';
                  btnEditar.dataset.estado = datos.get('estado') || '';
                  btnEditar.dataset.transmision =
                    datos.get('transmision') || '';
                  btnEditar.dataset.imagen = datos.get('imagen') || '';
                  btnEditar.dataset.imagen2 = datos.get('imagen2') || '';
                  btnEditar.dataset.imagen3 = datos.get('imagen3') || '';
                  btnEditar.dataset.imagen4 = datos.get('imagen4') || '';
                  btnEditar.dataset.descripcion =
                    datos.get('descripcion') || '';
                  btnEditar.dataset.potencia = datos.get('potencia_cv') || '';
                  btnEditar.dataset.puertas = datos.get('puertas') || '';
                  btnEditar.dataset.plazas = datos.get('plazas') || '';
                  btnEditar.dataset.color = datos.get('color') || '';
                  btnEditar.dataset.dgt = datos.get('etiqueta_dgt') || '';
                  btnEditar.dataset.garantia =
                    datos.get('garantia_meses') || '';
                }

                card.dataset.estado = estado;
              }

              setTimeout(function () {
                cerrarModalVeh();
                irASeccion('vehiculos');
                const btnGuardar =
                  document.getElementById('btnGuardarVehiculo');
                if (btnGuardar) {
                  btnGuardar.disabled = false;
                  btnGuardar.innerHTML =
                    '<span class="material-symbols-outlined">save</span> Guardar cambios';
                }
              }, 1500);
            } else {
              // AÑADIR — se queda en vehículos
              setTimeout(function () {
                cerrarModalVeh();
                sessionStorage.setItem('adminSeccion', 'vehiculos');
                location.reload();
              }, 1500);
            }
          } else {
            msgErrVehiculo.style.display = 'block';
            msgErrVehiculo.textContent = data.error || 'Error al guardar.';
            setTimeout(function () {
              modalNuevoVehiculo.scrollTop = modalNuevoVehiculo.scrollHeight;
            }, 50);
            btn.disabled = false;
            btn.innerHTML = modoEdicion
              ? '<span class="material-symbols-outlined">save</span> Guardar cambios'
              : '<span class="material-symbols-outlined">add</span> Guardar vehículo';
          }
        })
        .catch(function () {
          msgErrVehiculo.style.display = 'block';
          msgErrVehiculo.textContent = 'Error de conexión. Inténtalo de nuevo.';
          setTimeout(function () {
            modalNuevoVehiculo.scrollTop = modalNuevoVehiculo.scrollHeight;
          }, 50);
          btn.disabled = false;
          btn.innerHTML = modoEdicion
            ? '<span class="material-symbols-outlined">save</span> Guardar cambios'
            : '<span class="material-symbols-outlined">add</span> Guardar vehículo';
        });
    };
  }

  // ==========================================
  // ELIMINAR USUARIO — MODAL
  // ==========================================
  const modalEliminarUsuario = document.getElementById('modalEliminarUsuario');
  const modalEliminarUsuarioTexto = document.getElementById(
    'modalEliminarUsuarioTexto',
  );
  const modalNoEliminarUsuario = document.getElementById(
    'modalNoEliminarUsuario',
  );
  const modalSiEliminarUsuario = document.getElementById(
    'modalSiEliminarUsuario',
  );
  const modalEliminarUsuarioMsgErr = document.getElementById(
    'modalEliminarUsuarioMsgErr',
  );
  let idUsuarioEliminar = null;

  document.addEventListener('click', function (e) {
    const btn = e.target.closest('.btn-eliminar-usuario');
    if (!btn) return;
    idUsuarioEliminar = btn.dataset.id;
    const esAdmin = btn.dataset.rol === 'admin';
    modalEliminarUsuarioTexto.innerHTML = `¿Seguro que quieres eliminar al usuario <strong>${btn.dataset.nombre}</strong>?<br>
    ${esAdmin ? '<span style="font-size:0.8rem;color:#fbbf24;font-weight:700;">⚠️ Este usuario es administrador. Asegúrate antes de eliminarlo.</span><br>' : ''}
    <span style="font-size:0.8rem;color:var(--admin-texto-suave)">Esta acción no se puede deshacer y eliminará todos sus datos.</span>`;
    if (modalEliminarUsuarioMsgErr)
      modalEliminarUsuarioMsgErr.style.display = 'none';
    modalEliminarUsuario.style.display = 'flex';
  });

  if (modalNoEliminarUsuario) {
    modalNoEliminarUsuario.addEventListener('click', function () {
      modalEliminarUsuario.style.display = 'none';
      idUsuarioEliminar = null;
    });
  }

  if (modalSiEliminarUsuario) {
    modalSiEliminarUsuario.addEventListener('click', function () {
      if (!idUsuarioEliminar) return;

      modalSiEliminarUsuario.disabled = true;
      modalSiEliminarUsuario.innerHTML =
        '<span class="material-symbols-outlined">hourglass_empty</span> Eliminando...';

      fetch('../../../app/controllers/admin/eliminarUsuario.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id_usuario=' + idUsuarioEliminar,
      })
        .then((r) => r.json())
        .then(function (data) {
          if (data.ok) {
            modalEliminarUsuario.style.display = 'none';
            const fila = document
              .querySelector(
                `.btn-eliminar-usuario[data-id="${idUsuarioEliminar}"]`,
              )
              ?.closest('tr');
            if (fila) fila.remove();
            idUsuarioEliminar = null;
            modalSiEliminarUsuario.disabled = false;
            modalSiEliminarUsuario.innerHTML =
              '<span class="material-symbols-outlined">delete</span> Eliminar';
          } else {
            if (modalEliminarUsuarioMsgErr) {
              modalEliminarUsuarioMsgErr.style.display = 'block';
              modalEliminarUsuarioMsgErr.textContent =
                data.error || 'Error al eliminar el usuario.';
            }
            modalSiEliminarUsuario.disabled = false;
            modalSiEliminarUsuario.innerHTML =
              '<span class="material-symbols-outlined">delete</span> Eliminar';
          }
        })
        .catch(function () {
          if (modalEliminarUsuarioMsgErr) {
            modalEliminarUsuarioMsgErr.style.display = 'block';
            modalEliminarUsuarioMsgErr.textContent =
              'Error de conexión. Inténtalo de nuevo.';
          }
          modalSiEliminarUsuario.disabled = false;
          modalSiEliminarUsuario.innerHTML =
            '<span class="material-symbols-outlined">delete</span> Eliminar';
        });
    });
  }

  // ==========================================
  // LEER MENSAJE — MODAL
  // ==========================================
  const modalLeerMensaje = document.getElementById('modalLeerMensaje');
  const modalMensajeTitulo = document.getElementById('modalMensajeTitulo');
  const modalMensajeRemitente = document.getElementById(
    'modalMensajeRemitente',
  );
  const modalMensajeEmail = document.getElementById('modalMensajeEmail');
  const modalMensajeFecha = document.getElementById('modalMensajeFecha');
  const modalMensajeAsunto = document.getElementById('modalMensajeAsunto');
  const modalMensajeCuerpo = document.getElementById('modalMensajeCuerpo');
  const btnMarcarLeidoModal = document.getElementById('btnMarcarLeidoModal');
  const cerrarMensajeBtn = document.getElementById('cerrarModalMensajeBtn');
  const cerrarMensajeX = document.getElementById('cerrarModalMensaje');

  let cardMensajeActual = null;

  function marcarLeidoFetch(idContacto, card) {
    fetch('../../../app/controllers/admin/marcarMensajeLeido.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'id_contacto=' + idContacto,
    })
      .then((r) => r.json())
      .then(function (data) {
        if (data.ok && card) {
          card.dataset.leido = '1';
          card.classList.remove('no-leido');
          const badge = card.querySelector('.admin-badge--pendiente');
          if (badge) badge.remove();
          const sidebarBadge = document.querySelector(
            '[data-seccion="mensajes"] .admin-nav-badge',
          );
          if (sidebarBadge) {
            const val = parseInt(sidebarBadge.textContent) - 1;
            if (val <= 0) sidebarBadge.remove();
            else sidebarBadge.textContent = val;
          }
        }
      });
  }

  document.addEventListener('click', function (e) {
    const card = e.target.closest('.admin-mensaje-card');
    if (!card) return;
    if (e.target.closest('button')) return;

    cardMensajeActual = card;

    if (modalMensajeTitulo)
      modalMensajeTitulo.textContent = card.dataset.nombre || '';
    if (modalMensajeRemitente)
      modalMensajeRemitente.textContent = card.dataset.email || '';
    if (modalMensajeEmail)
      modalMensajeEmail.textContent = card.dataset.email || '';
    if (modalMensajeFecha)
      modalMensajeFecha.textContent = card.dataset.fecha || '';
    if (modalMensajeAsunto)
      modalMensajeAsunto.textContent = card.dataset.asunto || '';
    if (modalMensajeCuerpo)
      modalMensajeCuerpo.textContent = card.dataset.mensaje || '';

    if (btnMarcarLeidoModal) {
      if (card.dataset.leido === '0') {
        btnMarcarLeidoModal.style.display = 'inline-flex';
        btnMarcarLeidoModal.disabled = false;
        btnMarcarLeidoModal.innerHTML =
          '<span class="material-symbols-outlined">mark_email_read</span> Marcar como leído';
      } else {
        btnMarcarLeidoModal.style.display = 'none';
      }
    }

    if (modalLeerMensaje) modalLeerMensaje.style.display = 'flex';

    if (card.dataset.leido === '0') {
      marcarLeidoFetch(card.dataset.id, card);
      if (btnMarcarLeidoModal) btnMarcarLeidoModal.style.display = 'none';
    }
  });

  if (btnMarcarLeidoModal) {
    btnMarcarLeidoModal.addEventListener('click', function () {
      if (!cardMensajeActual) return;
      btnMarcarLeidoModal.disabled = true;
      btnMarcarLeidoModal.innerHTML =
        '<span class="material-symbols-outlined">hourglass_empty</span> Marcando...';
      marcarLeidoFetch(cardMensajeActual.dataset.id, cardMensajeActual);
      setTimeout(function () {
        if (btnMarcarLeidoModal) btnMarcarLeidoModal.style.display = 'none';
      }, 600);
    });
  }

  function cerrarModalMensaje() {
    if (modalLeerMensaje) modalLeerMensaje.style.display = 'none';
    cardMensajeActual = null;
  }

  if (cerrarMensajeBtn)
    cerrarMensajeBtn.addEventListener('click', cerrarModalMensaje);
  if (cerrarMensajeX)
    cerrarMensajeX.addEventListener('click', cerrarModalMensaje);
});

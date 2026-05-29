document.addEventListener('DOMContentLoaded', () => {
  // ==========================================
  // NAVEGACIÓN ENTRE SECCIONES
  // ==========================================
  const menuItems = document.querySelectorAll('.sidebar-menu-item');
  const secciones = document.querySelectorAll('.dashboard-seccion');

  function irASeccion(nombre) {
    menuItems.forEach((i) => i.classList.remove('activo'));
    secciones.forEach((s) => s.classList.remove('activa'));
    const item = document.querySelector('[data-seccion="' + nombre + '"]');
    if (item) item.classList.add('activo');
    const sec = document.getElementById('seccion-' + nombre);
    if (sec) sec.classList.add('activa');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  menuItems.forEach((item) => {
    item.addEventListener('click', () => irASeccion(item.dataset.seccion));
  });

  // ==========================================
  // KPIs CLICABLES
  // ==========================================
  document.querySelectorAll('.resumen-kpi').forEach((kpi) => {
    const label = kpi.querySelector('.resumen-kpi-label');
    if (!label) return;

    const texto = label.textContent.trim().toLowerCase();
    let destino = null;

    if (texto.includes('cita')) destino = 'mis-citas';
    else if (texto.includes('solic') || texto.includes('compra'))
      destino = 'mis-compras';
    else if (texto.includes('inver') || texto.includes('total'))
      destino = 'mis-compras';

    if (!destino) return;

    kpi.addEventListener('click', () => irASeccion(destino));
  });

  // ==========================================
  // GRÁFICA DONUT
  // ==========================================
  function dibujarDonut() {
    const canvas = document.getElementById('graficaDonut');
    if (!canvas || typeof GRAFICA_DONUT === 'undefined') return;

    const ctx = canvas.getContext('2d');
    const datos = GRAFICA_DONUT;
    const total = datos.pendiente + datos.completada + datos.cancelada;
    if (total === 0) return;

    const cx = canvas.width / 2,
      cy = canvas.height / 2;
    const radio = Math.min(cx, cy) - 10;
    const grosor = 24;

    ctx.clearRect(0, 0, canvas.width, canvas.height);

    // Fondo
    ctx.beginPath();
    ctx.arc(cx, cy, radio, 0, Math.PI * 2);
    ctx.strokeStyle = 'rgba(255,255,255,0.05)';
    ctx.lineWidth = grosor;
    ctx.stroke();

    const colores = {
      completada: '#4ade80',
      pendiente: '#fbbf24',
      cancelada: '#f87171',
    };
    let anguloInicio = -Math.PI / 2;

    ['completada', 'pendiente', 'cancelada'].forEach((key) => {
      const valor = datos[key];
      if (valor === 0) return;
      const angulo = (valor / total) * Math.PI * 2;
      ctx.beginPath();
      ctx.arc(cx, cy, radio, anguloInicio, anguloInicio + angulo);
      ctx.strokeStyle = colores[key];
      ctx.lineWidth = grosor;
      ctx.lineCap = 'round';
      ctx.stroke();
      anguloInicio += angulo + 0.04;
    });
  }

  // ==========================================
  // GRÁFICA BARRAS
  // ==========================================
  function dibujarBarras() {
    const canvas = document.getElementById('graficaBarras');
    if (!canvas || typeof GRAFICA_BARRAS === 'undefined') return;

    const wrap = canvas.parentElement;
    canvas.width = wrap.clientWidth || 400;
    canvas.height = wrap.clientHeight > 50 ? wrap.clientHeight : 190;

    const ctx = canvas.getContext('2d');
    const datos = GRAFICA_BARRAS;
    const maxVal = Math.max(...datos.map((d) => d.valor), 1);

    const padL = 16,
      padR = 16,
      padT = 20,
      padB = 34;
    const w = canvas.width - padL - padR;
    const h = canvas.height - padT - padB;
    const n = datos.length;
    const gap = 10;
    const barW = (w - gap * (n - 1)) / n;

    ctx.clearRect(0, 0, canvas.width, canvas.height);

    // Líneas guía
    for (let i = 0; i <= 4; i++) {
      const y = padT + (h / 4) * i;
      ctx.beginPath();
      ctx.moveTo(padL, y);
      ctx.lineTo(padL + w, y);
      ctx.strokeStyle = 'rgba(255,255,255,0.04)';
      ctx.lineWidth = 1;
      ctx.stroke();
    }

    datos.forEach((d, i) => {
      const x = padL + i * (barW + gap);
      const barH = (d.valor / maxVal) * h;
      const y = padT + h - barH;
      const r = 4;

      if (barH > 0) {
        ctx.beginPath();
        ctx.moveTo(x + r, y);
        ctx.lineTo(x + barW - r, y);
        ctx.quadraticCurveTo(x + barW, y, x + barW, y + r);
        ctx.lineTo(x + barW, padT + h);
        ctx.lineTo(x, padT + h);
        ctx.lineTo(x, y + r);
        ctx.quadraticCurveTo(x, y, x + r, y);
        ctx.closePath();

        const grad = ctx.createLinearGradient(0, y, 0, padT + h);
        grad.addColorStop(0, 'rgba(212,160,23,0.9)');
        grad.addColorStop(1, 'rgba(212,160,23,0.2)');
        ctx.fillStyle = grad;
        ctx.fill();

        // Valor encima
        ctx.fillStyle = 'rgba(255,255,255,0.65)';
        ctx.font = 'bold 10px Inter, sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText(d.valor, x + barW / 2, y - 5);
      }

      // Etiqueta mes
      ctx.fillStyle = 'rgba(255,255,255,0.3)';
      ctx.font = '10px Inter, sans-serif';
      ctx.textAlign = 'center';
      ctx.fillText(d.label, x + barW / 2, padT + h + 18);
    });
  }

  dibujarDonut();
  requestAnimationFrame(() => requestAnimationFrame(() => dibujarBarras()));
  window.addEventListener('resize', dibujarBarras);

  // ==========================================
  // CANCELAR CITA — con modal
  // ==========================================
  function mostrarModal(mensaje, onConfirmar) {
    const overlay = document.createElement('div');
    overlay.className = 'modal-overlay';
    overlay.innerHTML = `
      <div class="modal">
        <p class="modal-titulo">¿Estás seguro?</p>
        <p class="modal-texto">${mensaje}</p>
        <div class="modal-botones">
          <button class="modal-btn-cancelar">No, volver</button>
          <button class="modal-btn-confirmar">Sí, cancelar cita</button>
        </div>
      </div>`;
    document.body.appendChild(overlay);
    overlay
      .querySelector('.modal-btn-cancelar')
      .addEventListener('click', () => overlay.remove());
    overlay
      .querySelector('.modal-btn-confirmar')
      .addEventListener('click', () => {
        overlay.remove();
        onConfirmar();
      });
  }

  document.querySelectorAll('.btn-cancelar-cita').forEach((btn) => {
    btn.addEventListener('click', () => {
      mostrarModal(
        'Esta acción cancelará tu cita y no se puede deshacer.',
        async () => {
          const formData = new FormData();
          formData.append('id_cita', btn.dataset.id);

          try {
            const res = await fetch('../../app/controllers/cancelarCita.php', {
              method: 'POST',
              body: formData,
            });
            const data = await res.json();

            if (data.ok) {
              sessionStorage.setItem('dashboard-seccion', 'mis-citas');
              window.location.reload();
            } else {
              const msgErr = document.getElementById('msg-err-cita-lista');
              if (msgErr) {
                msgErr.textContent = data.mensaje ?? 'No se pudo cancelar.';
                msgErr.style.display = 'block';
              }
            }
          } catch {
            const msgErr = document.getElementById('msg-err-cita-lista');
            if (msgErr) {
              msgErr.textContent = 'Error de conexión.';
              msgErr.style.display = 'block';
            }
          }
        },
      );
    });
  });

  // ==========================================
  // NUEVA CITA
  // ==========================================
  const formNuevaCita = document.getElementById('form-nueva-cita');
  const msgOkCita = document.getElementById('msg-ok-cita');
  const msgErrCita = document.getElementById('msg-err-cita');

  if (formNuevaCita) {
    formNuevaCita.addEventListener('submit', async (e) => {
      e.preventDefault();
      ocultarMensajes(msgOkCita, msgErrCita);

      const boton = formNuevaCita.querySelector('button[type="submit"]');
      const textoBtn = boton.innerHTML;

      const horaSeleccionada = document.getElementById('hora-dashboard')?.value;
      if (!horaSeleccionada) {
        msgErrCita.textContent = 'Por favor selecciona una hora.';
        msgErrCita.style.display = 'block';
        return;
      }

      boton.disabled = true;
      boton.innerHTML =
        '<span class="material-symbols-outlined">hourglass_empty</span> Enviando...';

      try {
        const res = await fetch('../../app/controllers/guardarCita.php', {
          method: 'POST',
          body: new FormData(formNuevaCita),
        });
        const data = await res.json();

        if (data.ok) {
          msgOkCita.style.display = 'block';
          formNuevaCita.reset();
          const grid = document.getElementById('horas-grid-dashboard');
          if (grid)
            grid.innerHTML =
              '<p class="horas-cargando">Selecciona una fecha para ver las horas disponibles.</p>';
          // Deseleccionar servicio
          document
            .querySelectorAll('.cita-servicio-opcion input')
            .forEach((i) => (i.checked = false));
          setTimeout(() => {
            sessionStorage.setItem('dashboard-seccion', 'mis-citas');
            window.location.reload();
          }, 1800);
        } else {
          msgErrCita.textContent =
            data.mensaje ?? 'Error al solicitar la cita.';
          msgErrCita.style.display = 'block';
        }
      } catch {
        msgErrCita.textContent = 'Error de conexión.';
        msgErrCita.style.display = 'block';
      } finally {
        boton.disabled = false;
        boton.innerHTML = textoBtn;
      }
    });
  }

  // ==========================================
  // PERFIL — foto preview
  // ==========================================
  const inputFoto = document.getElementById('input-foto');
  const fotoHidden = document.getElementById('foto-hidden');
  const avatarPreview = document.getElementById('perfil-avatar-preview');
  const sidebarAvatar = document.querySelector('.sidebar-avatar');

  if (inputFoto) {
    inputFoto.addEventListener('change', () => {
      const file = inputFoto.files[0];
      if (!file) return;

      // Ocultar mensaje de error previo
      if (msgErrPerfil) msgErrPerfil.style.display = 'none';

      // Validación cliente
      const tiposOk = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
      if (!tiposOk.includes(file.type)) {
        if (msgErrPerfil) {
          msgErrPerfil.textContent = 'Formato no permitido. Usa JPG, PNG o WEBP.';
          msgErrPerfil.style.display = 'block';
        }
        inputFoto.value = '';
        return;
      }
      if (file.size > 2 * 1024 * 1024) {
        if (msgErrPerfil) {
          msgErrPerfil.textContent = 'La imagen no puede superar 2 MB.';
          msgErrPerfil.style.display = 'block';
        }
        inputFoto.value = '';
        return;
      }

      // Preview instantáneo
      const reader = new FileReader();
      reader.onload = (e) => {
        const url = e.target.result;
        if (avatarPreview)
          avatarPreview.style.backgroundImage = `url('${url}')`;
        if (sidebarAvatar)
          sidebarAvatar.style.backgroundImage = `url('${url}')`;
      };
      reader.readAsDataURL(file);

      // Pasar al input oculto del form
      const dt = new DataTransfer();
      dt.items.add(file);
      if (fotoHidden) fotoHidden.files = dt.files;
    });
  }

  // ==========================================
  // PERFIL — guardar datos
  // ==========================================
  const formPerfil = document.getElementById('form-perfil');
  const msgOkPerfil = document.getElementById('msg-ok-perfil');
  const msgErrPerfil = document.getElementById('msg-err-perfil');

  if (formPerfil) {
    formPerfil.addEventListener('submit', async (e) => {
      e.preventDefault();
      ocultarMensajes(msgOkPerfil, msgErrPerfil);

      const boton = formPerfil.querySelector('button[type="submit"]');
      const textoBtn = boton.innerHTML;
      boton.disabled = true;
      boton.innerHTML =
        '<span class="material-symbols-outlined">hourglass_empty</span> Guardando...';

      try {
        const res = await fetch('../../app/controllers/actualizarPerfil.php', {
          method: 'POST',
          body: new FormData(formPerfil),
        });
        const data = await res.json();

        if (data.ok) {
          msgOkPerfil.style.display = 'block';
          // Si devuelve nueva URL de foto, actualizar sidebar también
          if (data.foto && sidebarAvatar) {
            sidebarAvatar.style.backgroundImage = `url('${data.foto}')`;
          }
        } else {
          msgErrPerfil.textContent =
            data.mensaje ?? 'Error al actualizar el perfil.';
          msgErrPerfil.style.display = 'block';
        }
      } catch {
        msgErrPerfil.textContent = 'Error de conexión.';
        msgErrPerfil.style.display = 'block';
      } finally {
        boton.disabled = false;
        boton.innerHTML = textoBtn;
      }
    });
  }

  // ==========================================
  // UTILIDADES
  // ==========================================
  function ocultarMensajes(...msgs) {
    msgs.forEach((m) => {
      if (m) m.style.display = 'none';
    });
  }

  // ==========================================
  // RESTAURAR SECCIÓN TRAS RECARGA
  // ==========================================
  const seccionGuardada = sessionStorage.getItem('dashboard-seccion');
  if (seccionGuardada) {
    irASeccion(seccionGuardada);
    sessionStorage.removeItem('dashboard-seccion');
  }
});

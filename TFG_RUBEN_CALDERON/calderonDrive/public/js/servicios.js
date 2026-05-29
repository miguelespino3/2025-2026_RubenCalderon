document.addEventListener('DOMContentLoaded', () => {
  const tarjetas = document.querySelectorAll('.servicio-tarjeta');
  const inputTipoCita = document.getElementById('input-tipo-cita');
  const textoSeleccionado = document.getElementById(
    'texto-servicio-seleccionado',
  );

  // ==========================================
  // SELECCIÓN DE SERVICIO
  // ==========================================
  tarjetas.forEach((tarjeta) => {
    tarjeta.addEventListener('click', () => {
      tarjetas.forEach((t) => t.classList.remove('activo'));
      tarjeta.classList.add('activo');

      const servicio = tarjeta.dataset.servicio;
      if (inputTipoCita) inputTipoCita.value = servicio;
      if (textoSeleccionado) textoSeleccionado.textContent = servicio;

      document.querySelector('.cita-seccion')?.scrollIntoView({
        behavior: 'smooth',
        block: 'start',
      });
    });
  });

  // ==========================================
  // ENVÍO DEL FORMULARIO
  // ==========================================
  const form = document.getElementById('form-servicios');
  const msgOk = document.getElementById('msg-ok-servicios');
  const msgErr = document.getElementById('msg-err-servicios');

  if (form) {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      ocultarMensajes();

      const boton = form.querySelector('button[type="submit"]');
      const textoBtn = boton.innerHTML;

      // Validar hora seleccionada
      const horaSeleccionada = document.getElementById('hora-servicios')?.value;
      if (!horaSeleccionada) {
        msgErr.textContent = 'Por favor selecciona una hora.';
        msgErr.style.display = 'block';
        scrollAlMensaje(msgErr);
        return;
      }

      boton.disabled = true;
      boton.innerHTML =
        'Enviando... <span class="material-symbols-outlined">hourglass_empty</span>';

      const formData = new FormData(form);

      try {
        const res = await fetch('../../app/controllers/guardarCita.php', {
          method: 'POST',
          body: formData,
        });
        const data = await res.json();

        if (data.ok) {
          msgOk.style.display = 'block';
          form.reset();
          const grid = document.getElementById('horas-grid-servicios');
          if (grid)
            grid.innerHTML =
              '<p class="horas-cargando">Selecciona una fecha para ver las horas disponibles.</p>';
          scrollAlMensaje(msgOk);
          setTimeout(() => {
            sessionStorage.setItem('dashboard-seccion', 'mis-citas');
            window.location.href = 'dashboard.php';
          }, 2000);
        } else {
          msgErr.textContent = data.mensaje ?? 'Error al solicitar la cita.';
          msgErr.style.display = 'block';
          scrollAlMensaje(msgErr);
        }
      } catch (err) {
        msgErr.textContent = 'Error de conexión. Inténtalo de nuevo.';
        msgErr.style.display = 'block';
        scrollAlMensaje(msgErr);
      } finally {
        boton.disabled = false;
        boton.innerHTML = textoBtn;
      }
    });
  }

  // ==========================================
  // UTILIDAD — scroll al mensaje
  // ==========================================
  function scrollAlMensaje(elemento) {
    if (!elemento) return;
    const top = elemento.getBoundingClientRect().top + window.scrollY - 120;
    window.scrollTo({ top, behavior: 'smooth' });
  }

  function ocultarMensajes() {
    if (msgOk) msgOk.style.display = 'none';
    if (msgErr) msgErr.style.display = 'none';
  }
});

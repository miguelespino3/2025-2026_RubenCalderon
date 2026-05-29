document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('form-contacto');
  const msgOk = document.getElementById('msg-ok-contacto');
  const msgErr = document.getElementById('msg-err-contacto');

  if (form) {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      ocultarMensajes();

      const boton = form.querySelector('button[type="submit"]');
      const textoBtn = boton.innerHTML;

      // Validación básica
      const nombre = form.querySelector('input[name="nombre"]').value.trim();
      const email = form.querySelector('input[name="email"]').value.trim();
      const asunto = form.querySelector('select[name="asunto"]').value;
      const mensaje = form
        .querySelector('textarea[name="mensaje"]')
        .value.trim();

      if (!nombre || !email || !asunto || !mensaje) {
        msgErr.textContent = 'Por favor rellena todos los campos.';
        msgErr.style.display = 'block';
        scrollAlMensaje(msgErr);
        return;
      }

      if (!validarEmail(email)) {
        msgErr.textContent = 'El formato del email no es válido.';
        msgErr.style.display = 'block';
        scrollAlMensaje(msgErr);
        return;
      }

      boton.disabled = true;
      boton.innerHTML =
        'Enviando... <span class="material-symbols-outlined">hourglass_empty</span>';

      const formData = new FormData(form);

      try {
        const res = await fetch('../../app/controllers/enviarContacto.php', {
          method: 'POST',
          body: formData,
        });
        const data = await res.json();

        if (data.ok) {
          msgOk.style.display = 'block';
          form.reset();
          scrollAlMensaje(msgOk);
        } else {
          msgErr.textContent = data.mensaje ?? 'Error al enviar el mensaje.';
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
  // UTILIDADES
  // ==========================================
  function validarEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
  }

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

// ==========================================
// FORMULARIOS DINAMICOS
// ==========================================
const observer = new IntersectionObserver(
  function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) entry.target.classList.add('visible');
    });
  },
  { threshold: 0.1 },
);

document.querySelectorAll('.anim-entrada').forEach(function (el) {
  observer.observe(el);
});

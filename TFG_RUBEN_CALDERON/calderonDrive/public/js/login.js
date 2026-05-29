document.addEventListener('DOMContentLoaded', () => {
  const switchButtons = document.querySelectorAll('.alta-usuario-switch-btn');
  const loginForm = document.getElementById('login-form');
  const registerForm = document.getElementById('register-form');
  const estadoLogin = document.getElementById('estadoLogin');
  const estadoRecuperar = document.getElementById('estadoRecuperar');
  const estadoRestablecer = document.getElementById('estadoRestablecer');
  const msg1 = document.getElementById('recuperarMsg1');
  const msg2 = document.getElementById('recuperarMsg2');
  const inputEmail = document.getElementById('recuperarEmail');
  const inputCodigo = document.getElementById('recuperarCodigo');
  const inputPassword = document.getElementById('recuperarPassword');
  const inputPassword2 = document.getElementById('recuperarPassword2');
  const btnOlvide = document.getElementById('btnOlvideContrasena');
  const btnEnviar = document.getElementById('btnEnviarCodigo');
  const btnRestablecer = document.getElementById('btnRestablecerPassword');
  const btnVolver = document.getElementById('btnVolverLogin');
  const campoCodigo = document.getElementById('campoCodigo');
  const campoPass1 = document.getElementById('campoPass1');
  const campoPass2 = document.getElementById('campoPass2');

  const errores = {
    campos_vacios: 'Por favor rellena todos los campos obligatorios.',
    email_invalido: 'El formato del email no es válido.',
    credenciales: 'Email o contraseña incorrectos.',
    email_existe: 'Este correo ya está registrado.',
    password_corta: 'La contraseña debe tener mínimo 6 caracteres.',
    passwords_no_coinciden: 'Las contraseñas no coinciden.',
    dni_invalido: 'El DNI no tiene un formato válido (ej: 12345678A).',
    telefono_invalido: 'El teléfono debe tener 9 dígitos.',
    servidor: 'Error del servidor, inténtalo más tarde.',
    cuenta_bloqueada:
      'Cuenta bloqueada temporalmente por demasiados intentos fallidos.',
    codigo_invalido: 'El código introducido no es válido.',
    codigo_expirado: 'El código ha expirado. Solicita uno nuevo.',
  };

  // ==========================================
  // PLACEHOLDERS
  // ==========================================
  const loginEmail = document.getElementById('loginEmail');
  const loginPassword = document.getElementById('loginPassword');
  if (loginEmail) loginEmail.placeholder = 'ejemplo@correo.com';
  if (loginPassword) loginPassword.placeholder = 'Mínimo 6 caracteres';

  const registerNombre = document.getElementById('registerNombre');
  const registerApellido = document.getElementById('registerApellido');
  const registerEmailInput = document.getElementById('registerEmail');
  const registerTelefono = document.getElementById('registerTelefono');
  const registerDni = document.getElementById('registerDni');
  const registerPassword = document.getElementById('registerPassword');
  const registerPassword2 = document.getElementById('registerPassword2');

  if (registerNombre) registerNombre.placeholder = 'Tu nombre *';
  if (registerApellido) registerApellido.placeholder = 'Tus apellidos';
  if (registerEmailInput)
    registerEmailInput.placeholder = 'ejemplo@correo.com *';
  if (registerTelefono) registerTelefono.placeholder = '612 345 678';
  if (registerDni) registerDni.placeholder = '12345678A';
  if (registerPassword) registerPassword.placeholder = 'Mínimo 6 caracteres *';
  if (registerPassword2) registerPassword2.placeholder = 'Repite la contraseña';
  if (loginEmail) loginEmail.placeholder = 'ejemplo@correo.com';
  if (loginPassword) loginPassword.placeholder = 'Mínimo 6 caracteres';

  // ==========================================
  // OJO — VER / OCULTAR CONTRASEÑA
  // ==========================================
  function addTogglePassword(inputId) {
    const input = document.getElementById(inputId);
    if (!input) return;
    const wrap = input.closest('.alta-usuario-campo');
    if (!wrap) return;
    wrap.style.position = 'relative';
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'login-ojo-btn';
    btn.innerHTML = '<span class="material-symbols-outlined">visibility</span>';
    btn.style.cssText =
      'position:absolute;right:0.85rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:rgba(255,255,255,0.3);padding:0;display:flex;align-items:center;';
    btn.addEventListener('click', () => {
      const isPass = input.type === 'password';
      input.type = isPass ? 'text' : 'password';
      btn.querySelector('.material-symbols-outlined').textContent = isPass
        ? 'visibility_off'
        : 'visibility';
      btn.style.color = isPass ? 'var(--dorado)' : 'rgba(255,255,255,0.3)';
    });
    wrap.appendChild(btn);
    input.style.paddingRight = '2.5rem';
  }

  addTogglePassword('loginPassword');
  addTogglePassword('registerPassword');
  addTogglePassword('registerPassword2');

  // ==========================================
  // VALIDACIONES
  // ==========================================
  function validarEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
  }

  function validarDni(dni) {
    if (!dni) return true; // opcional
    return /^[0-9]{8}[A-Za-z]$/.test(dni.trim());
  }

  function validarTelefono(tel) {
    if (!tel) return true; // opcional
    return /^[6-9][0-9]{8}$/.test(tel.replace(/\s/g, ''));
  }

  // ==========================================
  // ESTADOS
  // ==========================================
  function mostrarEstado(estado) {
    estadoLogin.style.display = 'none';
    estadoRecuperar.style.display = 'none';
    estadoRestablecer.style.display = 'none';
    estado.style.display = 'block';
    limpiarErroresGlobales();
    if (msg1) msg1.innerHTML = '';
    if (msg2) msg2.innerHTML = '';
    if (estado === estadoLogin) {
      if (campoCodigo) {
        campoCodigo.style.display = '';
        inputCodigo.value = '';
      }
      if (campoPass1) {
        campoPass1.style.display = '';
        inputPassword.value = '';
      }
      if (campoPass2) {
        campoPass2.style.display = '';
        inputPassword2.value = '';
      }
      if (btnRestablecer) btnRestablecer.style.display = '';
    }
    if (estado === estadoRecuperar) {
      if (inputEmail) inputEmail.value = '';
    }
  }

  // ==========================================
  // SWITCH LOGIN / REGISTRO
  // ==========================================
  switchButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
      switchButtons.forEach((b) => b.classList.remove('active'));
      btn.classList.add('active');
      if (btn.dataset.form === 'login') {
        loginForm.style.display = 'block';
        registerForm.style.display = 'none';
      } else {
        loginForm.style.display = 'none';
        registerForm.style.display = 'block';
      }
      limpiarErroresGlobales();
    });
  });

  // ==========================================
  // MENSAJES
  // ==========================================
  function limpiarErroresGlobales() {
    document.querySelectorAll('.login-error').forEach((el) => el.remove());
  }

  function mostrarErrorGlobal(texto) {
    limpiarErroresGlobales();
    const div = document.createElement('div');
    div.className = 'login-error';
    div.textContent = texto;
    const form = loginForm.style.display !== 'none' ? loginForm : registerForm;
    form.parentNode.insertBefore(div, form);
  }

  function mostrarMsg(contenedorMsg, texto, tipo) {
    if (!contenedorMsg) return;
    contenedorMsg.innerHTML = '';
    const div = document.createElement('div');
    div.className = tipo === 'ok' ? 'recuperar-msg-ok' : 'recuperar-msg-error';
    div.textContent = texto;
    contenedorMsg.appendChild(div);
  }

  // ==========================================
  // BOTÓN CARGANDO
  // ==========================================
  function setFormCargando(form, cargando) {
    const btn = form.querySelector('button[type="submit"]');
    if (!btn) return;
    if (cargando) {
      btn.disabled = true;
      btn.dataset.orig = btn.textContent;
      btn.textContent = 'Cargando...';
    } else {
      btn.disabled = false;
      btn.textContent = btn.dataset.orig;
    }
  }

  function setBtnCargando(btn, cargando) {
    if (cargando) {
      btn.disabled = true;
      btn.dataset.orig = btn.innerHTML;
      btn.innerHTML = 'Enviando...';
    } else {
      btn.disabled = false;
      btn.innerHTML = btn.dataset.orig;
    }
  }

  // ==========================================
  // ENVÍO FORMULARIOS
  // ==========================================
  async function enviarFormulario(form) {
    try {
      const res = await fetch(form.getAttribute('action'), {
        method: 'POST',
        body: new FormData(form),
      });
      const data = await res.json();
      if (data.ok) {
        window.location.href = data.redirect;
      } else {
        let msg = errores[data.error] ?? 'Error inesperado.';
        if (data.error === 'credenciales' && data.restantes !== undefined) {
          msg = `Email o contraseña incorrectos. Te quedan ${data.restantes} intento${data.restantes !== 1 ? 's' : ''}.`;
        }
        if (data.error === 'cuenta_bloqueada' && data.minutos !== undefined) {
          msg = `Cuenta bloqueada. Inténtalo de nuevo en ${data.minutos} minuto${data.minutos !== 1 ? 's' : ''}.`;
        }
        mostrarErrorGlobal(msg);
      }
    } catch {
      mostrarErrorGlobal('No se pudo conectar con el servidor.');
    } finally {
      setFormCargando(form, false);
    }
  }

  // ==========================================
  // SUBMIT LOGIN
  // ==========================================
  loginForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const email = loginForm.querySelector('input[name="email"]').value.trim();
    const password = loginForm
      .querySelector('input[name="password"]')
      .value.trim();
    if (!email || !password) {
      mostrarErrorGlobal(errores.campos_vacios);
      return;
    }
    if (!validarEmail(email)) {
      mostrarErrorGlobal(errores.email_invalido);
      return;
    }
    setFormCargando(loginForm, true);
    await enviarFormulario(loginForm);
  });

  // ==========================================
  // SUBMIT REGISTRO
  // ==========================================
  registerForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const nombre = registerForm
      .querySelector('input[name="nombre"]')
      .value.trim();
    const email = registerForm
      .querySelector('input[name="email"]')
      .value.trim();
    const password = registerForm
      .querySelector('input[name="password"]')
      .value.trim();
    const password2El = registerForm.querySelector('input[name="password2"]');
    const password2 = password2El ? password2El.value.trim() : '';
    const telefono =
      registerForm.querySelector('input[name="telefono"]')?.value.trim() || '';
    const dni =
      registerForm.querySelector('input[name="dni"]')?.value.trim() || '';

    if (!nombre || !email || !password) {
      mostrarErrorGlobal(errores.campos_vacios);
      return;
    }
    if (!validarEmail(email)) {
      mostrarErrorGlobal(errores.email_invalido);
      return;
    }
    if (password.length < 6) {
      mostrarErrorGlobal(errores.password_corta);
      return;
    }
    if (password2El && password !== password2) {
      mostrarErrorGlobal(errores.passwords_no_coinciden);
      return;
    }
    if (telefono && !validarTelefono(telefono)) {
      mostrarErrorGlobal(errores.telefono_invalido);
      return;
    }
    if (dni && !validarDni(dni)) {
      mostrarErrorGlobal(errores.dni_invalido);
      return;
    }

    setFormCargando(registerForm, true);
    await enviarFormulario(registerForm);
  });

  // ==========================================
  // RECUPERAR CONTRASEÑA
  // ==========================================
  if (btnOlvide)
    btnOlvide.addEventListener('click', () => mostrarEstado(estadoRecuperar));
  if (btnVolver)
    btnVolver.addEventListener('click', () => mostrarEstado(estadoLogin));

  if (btnEnviar) {
    btnEnviar.addEventListener('click', async () => {
      const email = inputEmail ? inputEmail.value.trim() : '';
      if (!email) {
        mostrarMsg(msg1, errores.campos_vacios, 'error');
        return;
      }
      if (!validarEmail(email)) {
        mostrarMsg(msg1, errores.email_invalido, 'error');
        return;
      }
      setBtnCargando(btnEnviar, true);
      try {
        const fd = new FormData();
        fd.append('accion', 'solicitar');
        fd.append('email', email);
        const res = await fetch(
          '../../app/controllers/ajax_recuperar_contrasena.php',
          { method: 'POST', body: fd },
        );
        const data = await res.json();
        if (data.ok) {
          mostrarEstado(estadoRestablecer);
          mostrarMsg(
            msg2,
            'Te hemos enviado un código de 6 dígitos. Introdúcelo junto a tu nueva contraseña.',
            'ok',
          );
        } else {
          mostrarMsg(msg1, errores[data.error] ?? 'Error inesperado.', 'error');
        }
      } catch {
        mostrarMsg(msg1, 'No se pudo conectar con el servidor.', 'error');
      } finally {
        setBtnCargando(btnEnviar, false);
      }
    });
  }

  if (btnRestablecer) {
    btnRestablecer.addEventListener('click', async () => {
      const codigo = inputCodigo ? inputCodigo.value.trim() : '';
      const password = inputPassword ? inputPassword.value.trim() : '';
      const password2 = inputPassword2 ? inputPassword2.value.trim() : '';
      if (!codigo || !password || !password2) {
        mostrarMsg(msg2, errores.campos_vacios, 'error');
        return;
      }
      if (codigo.length !== 6) {
        mostrarMsg(msg2, 'El código debe tener 6 dígitos.', 'error');
        return;
      }
      if (password !== password2) {
        mostrarMsg(msg2, errores.passwords_no_coinciden, 'error');
        return;
      }
      if (password.length < 6) {
        mostrarMsg(msg2, errores.password_corta, 'error');
        return;
      }
      setBtnCargando(btnRestablecer, true);
      try {
        const fd = new FormData();
        fd.append('accion', 'restablecer');
        fd.append('codigo', codigo);
        fd.append('password', password);
        fd.append('password2', password2);
        const res = await fetch(
          '../../app/controllers/ajax_recuperar_contrasena.php',
          { method: 'POST', body: fd },
        );
        const data = await res.json();
        if (data.ok) {
          if (campoCodigo) campoCodigo.style.display = 'none';
          if (campoPass1) campoPass1.style.display = 'none';
          if (campoPass2) campoPass2.style.display = 'none';
          if (btnRestablecer) btnRestablecer.style.display = 'none';
          mostrarMsg(
            msg2,
            '✓ Contraseña actualizada correctamente. Ya puedes iniciar sesión.',
            'ok',
          );
          setTimeout(() => mostrarEstado(estadoLogin), 2500);
        } else {
          mostrarMsg(msg2, errores[data.error] ?? 'Error inesperado.', 'error');
        }
      } catch {
        mostrarMsg(msg2, 'No se pudo conectar con el servidor.', 'error');
      } finally {
        setBtnCargando(btnRestablecer, false);
      }
    });
  }
});

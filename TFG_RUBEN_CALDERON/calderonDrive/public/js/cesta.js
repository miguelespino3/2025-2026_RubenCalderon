document.addEventListener('DOMContentLoaded', function () {
  const cestaVacia = document.getElementById('cestaVacia');
  const cestaGrid = document.getElementById('cestaGrid');
  const cestaLista = document.getElementById('cestaLista');
  const cestaTotales = document.getElementById('cestaTotales');
  const cestaConfirmada = document.getElementById('cestaConfirmada');
  const btnConfirmar = document.getElementById('btnConfirmar');
  const btnConfirmarTxt = document.getElementById('btnConfirmarTexto');
  const cestaLoginAviso = document.getElementById('cestaLoginAviso');
  const cestaMsgError = document.getElementById('cestaMsgError');
  const cestaMetodoInfo = document.getElementById('cestaMetodoInfo');
  const cestaAvisoLegal = document.getElementById('cestaAvisoLegal');
  const finForm = document.getElementById('cestaFinanciacionForm');
  const finEntrada = document.getElementById('finEntrada');
  const finResultado = document.getElementById('finResultado');
  const finCuotaValor = document.getElementById('finCuotaValor');

  let cesta = [];
  let plazoSeleccionado = 0;

  try {
    cesta = JSON.parse(sessionStorage.getItem('cesta') || '[]');
  } catch (e) {}

  function formatPrecio(n) {
    return new Intl.NumberFormat('es-ES').format(Math.round(n));
  }

  function calcularTotal() {
    return cesta.reduce(function (s, i) {
      return s + (parseFloat(i.precio) || 0);
    }, 0);
  }

  function calcularCuota(total, entrada, plazo) {
    const financiado = total - (parseFloat(entrada) || 0);
    if (financiado <= 0 || plazo <= 0) return 0;
    const tm = 0.069 / 12;
    return (
      (financiado * (tm * Math.pow(1 + tm, plazo))) /
      (Math.pow(1 + tm, plazo) - 1)
    );
  }

  // ==========================================
  // INFO POR MÉTODO
  // ==========================================
  const infoMetodos = {
    financiacion: {
      icon: 'payments',
      titulo: 'Financiación a plazos',
      texto:
        'Indica tu entrada y el número de cuotas. El vehículo quedará reservado y un asesor confirmará las condiciones definitivas en 24–48 horas.',
      btnTxt: 'Solicitar financiación',
      aviso: '',
    },
    transferencia: {
      icon: 'account_balance',
      titulo: 'Transferencia bancaria',
      texto:
        'Recibirás un email con el IBAN y el número de pedido. El vehículo queda reservado hasta confirmar el ingreso (1–2 días hábiles).',
      btnTxt: 'Confirmar y recibir datos bancarios',
      aviso:
        'No se realiza ningún cargo inmediato. El vehículo queda reservado a tu nombre.',
    },
    contado: {
      icon: 'store',
      titulo: 'Pago en concesionario',
      texto:
        'El vehículo quedará reservado a tu nombre. Pasa por nuestras instalaciones en Fregenal de la Sierra para formalizar el pago y recogerlo.',
      btnTxt: 'Reservar y pasar a recoger',
      aviso:
        'Te recomendamos llamarnos antes al +34 654 611 122 para tener el vehículo preparado.',
    },
  };

  // ==========================================
  // BOTONES DE CUOTAS
  // ==========================================
  document.querySelectorAll('.cesta-fin-cuota-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      document.querySelectorAll('.cesta-fin-cuota-btn').forEach(function (b) {
        b.classList.remove('activo');
      });
      btn.classList.add('activo');
      plazoSeleccionado = parseInt(btn.dataset.meses);
      actualizarCuota();
    });
  });

  if (finEntrada) {
    finEntrada.addEventListener('input', actualizarCuota);
  }

  function actualizarCuota() {
    if (!finResultado || !finCuotaValor) return;
    if (plazoSeleccionado <= 0) {
      finResultado.style.display = 'none';
      return;
    }
    const total = calcularTotal();
    const entrada = parseFloat(finEntrada ? finEntrada.value : 0) || 0;
    if (entrada >= total) {
      finCuotaValor.textContent = '—';
      finResultado.style.display = 'flex';
      return;
    }
    const cuota = calcularCuota(total, entrada, plazoSeleccionado);
    finCuotaValor.textContent = formatPrecio(cuota) + ' €/mes';
    finResultado.style.display = 'flex';
  }

  // ==========================================
  // RENDERIZAR LISTA Y TOTALES
  // ==========================================
  function renderCesta() {
    if (cesta.length === 0) {
      cestaVacia.style.display = 'flex';
      cestaGrid.style.display = 'none';
      return;
    }
    cestaVacia.style.display = 'none';
    cestaGrid.style.display = 'grid';

    cestaLista.innerHTML = '';
    cesta.forEach(function (item, idx) {
      const precio = parseFloat(item.precio) || 0;
      const div = document.createElement('div');
      div.className = 'cesta-item';
      div.innerHTML =
        '<div class="cesta-item-imagen"><img src="' +
        (item.imagen || '') +
        '" alt="' +
        item.marca +
        ' ' +
        item.modelo +
        '" /></div>' +
        '<div class="cesta-item-info">' +
        '<span class="cesta-item-marca">' +
        item.marca +
        '</span>' +
        '<span class="cesta-item-modelo">' +
        item.modelo +
        '</span>' +
        '<span class="cesta-item-precio">' +
        formatPrecio(precio) +
        ' €</span>' +
        '</div>' +
        '<button class="cesta-item-eliminar" data-idx="' +
        idx +
        '" title="Eliminar">' +
        '<span class="material-symbols-outlined">close</span>' +
        '</button>';
      cestaLista.appendChild(div);
    });

    const total = calcularTotal();
    cestaTotales.innerHTML =
      '<div class="cesta-total-fila"><span>' +
      cesta.length +
      ' vehículo' +
      (cesta.length > 1 ? 's' : '') +
      '</span><span>' +
      formatPrecio(total) +
      ' €</span></div>' +
      '<div class="cesta-total-final"><span>Total</span><span class="cesta-total-precio">' +
      formatPrecio(total) +
      ' €</span></div>';

    document.querySelectorAll('.cesta-item-eliminar').forEach(function (btn) {
      btn.addEventListener('click', function () {
        cesta.splice(parseInt(this.dataset.idx), 1);
        sessionStorage.setItem('cesta', JSON.stringify(cesta));
        if (typeof window.actualizarBadgeCesta === 'function')
          window.actualizarBadgeCesta(cesta.length);
        renderCesta();
      });
    });

    actualizarUI();
  }

  // ==========================================
  // ACTUALIZAR UI SEGÚN MÉTODO
  // ==========================================
  function actualizarUI() {
    const metodoInput = document.querySelector(
      'input[name="metodo_pago"]:checked',
    );
    const metodo = metodoInput ? metodoInput.value : 'financiacion';
    const info = infoMetodos[metodo] || infoMetodos.financiacion;

    if (cestaMetodoInfo) {
      cestaMetodoInfo.innerHTML =
        '<div class="cesta-info-metodo">' +
        '<span class="material-symbols-outlined">' +
        info.icon +
        '</span>' +
        '<div><strong>' +
        info.titulo +
        '</strong><p>' +
        info.texto +
        '</p>' +
        (info.aviso
          ? '<p class="cesta-info-aviso">' + info.aviso + '</p>'
          : '') +
        '</div></div>';
    }

    // Mostrar/ocultar formulario financiación
    if (finForm)
      finForm.style.display = metodo === 'financiacion' ? 'block' : 'none';

    if (btnConfirmarTxt) btnConfirmarTxt.textContent = info.btnTxt;
    if (cestaAvisoLegal) cestaAvisoLegal.style.display = 'block';

    const necesitaLogin = !window.CALDERON.logueado;
    if (cestaLoginAviso)
      cestaLoginAviso.style.display = necesitaLogin ? 'flex' : 'none';
    if (btnConfirmar) {
      btnConfirmar.disabled = necesitaLogin;
      btnConfirmar.style.opacity = necesitaLogin ? '0.45' : '1';
    }
  }

  document.querySelectorAll('input[name="metodo_pago"]').forEach(function (r) {
    r.addEventListener('change', actualizarUI);
  });

  // ==========================================
  // CONFIRMAR COMPRA
  // ==========================================
  if (btnConfirmar) {
    btnConfirmar.addEventListener('click', function () {
      if (cesta.length === 0) return;

      const metodo =
        (document.querySelector('input[name="metodo_pago"]:checked') || {})
          .value || 'financiacion';

      if (!window.CALDERON.logueado) {
        if (cestaLoginAviso) cestaLoginAviso.style.display = 'flex';
        return;
      }

      // Validar financiación
      if (metodo === 'financiacion' && plazoSeleccionado <= 0) {
        if (cestaMsgError) {
          cestaMsgError.textContent =
            'Por favor selecciona el número de cuotas.';
          cestaMsgError.style.display = 'block';
        }
        return;
      }

      const ids = cesta
        .map(function (i) {
          return i.id;
        })
        .join(',');
      const entrada =
        metodo === 'financiacion'
          ? parseFloat(finEntrada ? finEntrada.value : 0) || 0
          : 0;
      const plazo = metodo === 'financiacion' ? plazoSeleccionado : 0;

      btnConfirmar.disabled = true;
      if (btnConfirmarTxt) btnConfirmarTxt.textContent = 'Procesando...';
      if (cestaMsgError) cestaMsgError.style.display = 'none';

      fetch(window.CALDERON.ajaxUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body:
          'ids=' +
          encodeURIComponent(ids) +
          '&metodo_pago=' +
          encodeURIComponent(metodo) +
          '&entrada=' +
          encodeURIComponent(entrada) +
          '&plazo_meses=' +
          encodeURIComponent(plazo),
      })
        .then(function (r) {
          return r.json();
        })
        .then(function (data) {
          if (data.ok) {
            sessionStorage.removeItem('cesta');
            if (typeof window.actualizarBadgeCesta === 'function')
              window.actualizarBadgeCesta(0);

            cestaGrid.style.display = 'none';
            cestaVacia.style.display = 'none';
            cestaConfirmada.style.display = 'flex';

            var txtEl = document.getElementById('cestaConfirmadaTexto');
            if (txtEl) {
              if (data.metodo === 'financiacion') {
                txtEl.textContent =
                  'Tu vehículo está reservado. Un asesor se pondrá en contacto contigo en 24–48 horas para confirmar las condiciones de financiación.';
              } else if (data.metodo === 'transferencia') {
                txtEl.textContent =
                  'Tu vehículo está reservado. Revisa tu correo: te hemos enviado el IBAN y los datos para completar la transferencia.';
              } else {
                txtEl.textContent =
                  'Tu vehículo está reservado. Pasa por nuestro concesionario en Fregenal de la Sierra para formalizar el pago y recogerlo.';
              }
            }

            if (data.num_pedido) {
              var numEl = document.getElementById('cestaPedidoNum');
              var numTxt = document.getElementById('cestaPedidoNumTexto');
              if (numEl && numTxt) {
                numTxt.textContent = 'Nº de pedido: ' + data.num_pedido;
                numEl.style.display = 'flex';
              }
            }

            if (data.email_ok) {
              var emailEl = document.getElementById('cestaEmailAviso');
              if (emailEl) emailEl.style.display = 'flex';
            }
          } else {
            if (cestaMsgError) {
              cestaMsgError.textContent =
                data.error || 'Ha ocurrido un error. Inténtalo de nuevo.';
              cestaMsgError.style.display = 'block';
            }
            btnConfirmar.disabled = false;
            if (btnConfirmarTxt)
              btnConfirmarTxt.textContent = infoMetodos[metodo]
                ? infoMetodos[metodo].btnTxt
                : 'Confirmar';
          }
        })
        .catch(function () {
          if (cestaMsgError) {
            cestaMsgError.textContent =
              'Error de conexión. Inténtalo de nuevo.';
            cestaMsgError.style.display = 'block';
          }
          btnConfirmar.disabled = false;
          if (btnConfirmarTxt)
            btnConfirmarTxt.textContent = infoMetodos[metodo]
              ? infoMetodos[metodo].btnTxt
              : 'Confirmar';
        });
    });
  }

  renderCesta();
});

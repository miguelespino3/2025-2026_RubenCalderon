// ==========================================
// SELECTOR DE HORAS DISPONIBLES
// ==========================================

const HORAS = [
  '09:00',
  '09:30',
  '10:00',
  '10:30',
  '11:00',
  '11:30',
  '12:00',
  '12:30',
  '13:00',
  '13:30',
  '14:00',
  '14:30',
  '15:00',
  '15:30',
  '16:00',
  '16:30',
  '17:00',
  '17:30',
  '18:00',
  '18:30',
  '19:00',
];

async function cargarHoras(fecha, gridId, inputHoraId) {
  const grid = document.getElementById(gridId);
  const inputHora = document.getElementById(inputHoraId);

  if (!grid || !inputHora) return;

  inputHora.value = '';
  grid.innerHTML =
    '<p class="horas-cargando">Cargando horas disponibles...</p>';

  try {
    const res = await fetch(
      `../../app/controllers/horasOcupadas.php?fecha=${fecha}`,
    );
    const data = await res.json();

    const horasOcupadas = data.horas ?? [];

    const hoy = new Date().toISOString().split('T')[0];
    const esHoy = fecha === hoy;
    const ahoraHoras = new Date().getHours();
    const ahoraMin = new Date().getMinutes();

    grid.innerHTML = '';

    HORAS.forEach((hora) => {
      const [h, m] = hora.split(':').map(Number);
      const ocupada = horasOcupadas.includes(hora);
      const pasada =
        esHoy && (h < ahoraHoras || (h === ahoraHoras && m <= ahoraMin));

      const btn = document.createElement('button');
      btn.type = 'button';
      btn.textContent = hora;

      if (ocupada || pasada) {
        // Hora no disponible — clase en lugar de disabled
        btn.className = 'hora-btn hora-ocupada';
      } else {
        btn.className = 'hora-btn';
        btn.addEventListener('click', () => {
          grid
            .querySelectorAll('.hora-btn')
            .forEach((b) => b.classList.remove('seleccionada'));
          btn.classList.add('seleccionada');
          inputHora.value = hora;
        });
      }

      grid.appendChild(btn);
    });
  } catch (err) {
    grid.innerHTML =
      '<p class="horas-cargando">Error al cargar horas. Recarga la página.</p>';
  }
}

// ==========================================
// INICIALIZAR EN SERVICIOS
// ==========================================
const fechaServicios = document.getElementById('fecha-servicios');
if (fechaServicios) {
  fechaServicios.addEventListener('change', (e) => {
    cargarHoras(e.target.value, 'horas-grid-servicios', 'hora-servicios');
  });
}

// ==========================================
// INICIALIZAR EN DASHBOARD
// ==========================================
const fechaDashboard = document.getElementById('fecha-dashboard');
if (fechaDashboard) {
  fechaDashboard.addEventListener('change', (e) => {
    cargarHoras(e.target.value, 'horas-grid-dashboard', 'hora-dashboard');
  });
}

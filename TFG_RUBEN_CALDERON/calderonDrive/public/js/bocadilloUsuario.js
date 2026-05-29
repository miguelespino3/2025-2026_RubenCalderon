document.addEventListener('DOMContentLoaded', () => {
  // Buscamos los elementos
  const avatar = document.getElementById('avatar-usuario');
  const popover = document.getElementById('popover-usuario');

  // Si no existen (usuario no logueado), no hacemos nada
  if (!avatar || !popover) return;

  // Mostrar / ocultar popover al hacer clic en el avatar
  avatar.addEventListener('click', (e) => {
    e.stopPropagation(); // Evita que se cierre inmediatamente
    popover.style.display =
      popover.style.display === 'block' ? 'none' : 'block';
  });

  // Cerrar popover al hacer clic fuera
  document.addEventListener('click', (e) => {
    if (!popover.contains(e.target) && !avatar.contains(e.target)) {
      popover.style.display = 'none';
    }
  });
});

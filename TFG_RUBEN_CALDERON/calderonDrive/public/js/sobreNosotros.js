(function () {
  'use strict';

  // ── IntersectionObserver — fade in secciones ──────────────────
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

  // ── Video instalaciones — velocidad reducida ──────────────────
  const video = document.querySelector('.sn-instalaciones-video');
  if (video) {
    // 0.7 = 70% velocidad (~8.5s por loop sobre un video de 6s)
    // Ajusta a 0.6 si quieres aún más lento (~10s)
    video.playbackRate = 0.7;
  }
})();

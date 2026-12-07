/* ════════════════════════════════════════════════════════════
   SCROLL-TELLING — Produit épinglé (style Apple)
   Chapitre 1 : photo plein écran (coques.png) + texte en haut
   Chapitres 2-3 : ambiance sombre, produits flottants
   Timeline GSAP pilotée par le scroll (sans plugin ScrollTrigger)
   + Tilt 3D à la souris
   ════════════════════════════════════════════════════════════ */
(function () {
  'use strict';

  if (typeof gsap === 'undefined') return;

  /* Respect de la préférence "réduire les animations" */
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  var wrap  = document.getElementById('btsc-wrap');
  var stage = wrap ? wrap.querySelector('.btsc-stage') : null;
  var phone = document.getElementById('btsc-phone');
  var bg    = document.getElementById('btsc-bg');
  if (!wrap || !stage || !phone || !bg) return;

  var bgImg    = bg.querySelector('img');
  var imgs     = wrap.querySelectorAll('.btsc-img');
  var chapters = wrap.querySelectorAll('.btsc-chapter');
  var finalEl  = wrap.querySelector('.btsc-final');
  var dots     = wrap.querySelectorAll('.btsc-dot');
  var glow     = wrap.querySelector('.btsc-glow');
  var logo     = wrap.querySelector('.btsc-logo');
  if (imgs.length < 2 || chapters.length < 3 || !bgImg) return;

  stage.classList.add('btsc-ready');

  var tl = null;
  var isMobile = false;

  /* ── Construction de la timeline (durée virtuelle : 10) ── */
  function build() {
    isMobile = window.matchMedia('(max-width: 900px)').matches;

    if (tl) { tl.kill(); tl = null; }
    gsap.set([imgs, chapters, finalEl, glow, logo, bg, bgImg], { clearProps: 'all' });

    /* États initiaux */
    gsap.set(imgs, { opacity: 0, rotationY: 0, scale: 1 });
    gsap.set(bg, { opacity: 1 });
    gsap.set(glow, { opacity: 0 });
    gsap.set(logo, { opacity: 0 });

    chapters.forEach(function (ch) {
      var props = { opacity: 0, visibility: 'hidden', y: 40 };
      if (ch.classList.contains('btsc-top')) {
        props.xPercent = -50;                 /* toujours centré en haut */
      } else if (isMobile) {
        props.xPercent = -50;                 /* centré en bas (mobile) */
      } else {
        props.yPercent = -50;                 /* centré verticalement (desktop) */
      }
      gsap.set(ch, props);
    });

    gsap.set(finalEl, { opacity: 0, visibility: 'hidden', xPercent: -50, y: 30 });

    tl = gsap.timeline({ paused: true, defaults: { ease: 'power2.inOut' } });

    /* ═══ Chapitre 1 : Coque — photo plein écran ═══ */

    /* Ken Burns léger sur la photo */
    tl.fromTo(bgImg, { scale: 1.08 }, { scale: 1, ease: 'none', duration: 2.8 }, 0);

    /* Texte en haut : entre puis sort */
    tl.to(chapters[0], { opacity: 1, visibility: 'visible', y: 0, duration: 0.6 }, 0.15);
    tl.to(chapters[0], { opacity: 0, y: -40, duration: 0.6 }, 2.0);

    /* La photo s'efface → ambiance sombre */
    tl.to(bg, { opacity: 0, duration: 0.8 }, 2.4);

    /* ═══ Transition vers l'univers sombre ═══ */

    /* Halo : apparition + respiration liée au scroll */
    tl.to(glow, { opacity: 1, duration: 0.8 }, 2.7);
    tl.fromTo(glow, { scale: 0.9 }, { scale: 1.15, ease: 'none', duration: 7.3 }, 2.7);

    /* Logo filigrane : apparition + parallaxe lente */
    if (logo) {
      tl.to(logo, { opacity: 0.055, duration: 0.9 }, 2.7);
      tl.fromTo(logo,
        { scale: 1.08, rotation: -4 },
        { scale: 0.96, rotation: 4, ease: 'none', duration: 7.3 }, 2.7);
    }

    /* Produit 1 (silicone) entre en scène */
    tl.fromTo(imgs[0],
      { opacity: 0, rotationY: -80, scale: 0.85 },
      { opacity: 1, rotationY: 0, scale: 1, duration: 0.8 }, 2.9);

    /* ═══ Chapitre 2 : MagSafe ═══ */
    tl.to(chapters[1], { opacity: 1, visibility: 'visible', y: 0, duration: 0.7 }, 3.7);
    tl.to(chapters[1], { opacity: 0, y: -40, duration: 0.6 }, 5.9);

    /* — Transition produit 1 → 2 — */
    tl.to(imgs[0], { opacity: 0, rotationY: 80, scale: 0.85, duration: 0.8 }, 6.0);
    tl.fromTo(imgs[1],
      { opacity: 0, rotationY: -80, scale: 0.85 },
      { opacity: 1, rotationY: 0, scale: 1, duration: 0.8 }, 6.4);

    /* ═══ Chapitre 3 : Porte-cartes ═══ */
    tl.to(chapters[2], { opacity: 1, visibility: 'visible', y: 0, duration: 0.7 }, 7.2);
    tl.to(chapters[2], { opacity: 0, y: -40, duration: 0.6 }, 8.6);

    /* ═══ Final : produit recule, CTA apparaît ═══ */
    tl.to(phone, { scale: 0.86, y: isMobile ? '-18vh' : '-6vh', duration: 1 }, 8.8);
    tl.to(finalEl, { opacity: 1, visibility: 'visible', y: 0, duration: 0.8 }, 9.1);
  }

  build();

  /* ── Progression du scroll → timeline (avec lissage) ── */
  var current = 0;
  var target  = 0;

  function measure() {
    var rect = wrap.getBoundingClientRect();
    var top  = rect.top + window.scrollY;
    var dist = wrap.offsetHeight - window.innerHeight;
    return { top: top, dist: Math.max(dist, 1) };
  }

  var m = measure();

  function onScroll() {
    target = (window.scrollY - m.top) / m.dist;
    target = Math.max(0, Math.min(1, target));
  }

  function raf() {
    /* Lissage : on approche la cible en douceur */
    current += (target - current) * 0.12;
    if (Math.abs(target - current) < 0.0004) current = target;
    if (tl) tl.progress(current);

    /* Points de progression */
    var step = current < 0.28 ? 0 : current < 0.62 ? 1 : current < 0.87 ? 2 : 3;
    dots.forEach(function (d, i) {
      d.classList.toggle('active', i === step);
    });

    requestAnimationFrame(raf);
  }

  window.addEventListener('scroll', onScroll, { passive: true });

  var resizeTimer;
  window.addEventListener('resize', function () {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(function () {
      m = measure();
      build();
      onScroll();
    }, 200);
  });

  onScroll();
  requestAnimationFrame(raf);

  /* ── Clic sur un point → scroll vers l'étape ── */
  var stepTargets = [0.06, 0.45, 0.75, 0.97];
  dots.forEach(function (d, i) {
    d.style.cursor = 'pointer';
    d.addEventListener('click', function () {
      window.scrollTo({ top: m.top + stepTargets[i] * m.dist, behavior: 'smooth' });
    });
  });

  /* ── Tilt 3D à la souris (desktop, pointeur précis uniquement) ── */
  if (window.matchMedia('(pointer: fine)').matches) {
    var tiltX = gsap.quickTo(phone, 'rotationX', { duration: 0.5, ease: 'power2.out' });
    var tiltY = gsap.quickTo(phone, 'rotationY', { duration: 0.5, ease: 'power2.out' });

    stage.addEventListener('mousemove', function (e) {
      var r  = stage.getBoundingClientRect();
      var nx = (e.clientX - r.left) / r.width  - 0.5;  /* -0.5 → 0.5 */
      var ny = (e.clientY - r.top)  / r.height - 0.5;
      tiltX(ny * -10);  /* incline haut/bas */
      tiltY(nx *  12);  /* incline gauche/droite */
    });

    stage.addEventListener('mouseleave', function () {
      tiltX(0);
      tiltY(0);
    });
  }
})();

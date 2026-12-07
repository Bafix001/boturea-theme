(function () {
  'use strict';

  /* Fallback si GSAP ou données manquants */
  if (typeof gsap === 'undefined' || typeof btsData === 'undefined') {
    var cover = document.querySelector('.bts-cover');
    if (cover) cover.style.display = 'none';
    return;
  }

  /* Sécurité : retirer le cover après 4s si GSAP plante */
  setTimeout(function() {
    var c = document.querySelector('.bts-cover');
    if (c && c.style.display !== 'none') { c.style.display = 'none'; }
  }, 4000);

  var data = btsData;
  if (!data || !data.length) return;

  var section   = document.getElementById('bts-section');
  if (!section) return;

  /* ── Générer les cartes + contenus ── */
  var cards = data.map(function(item, i) {
    return '<div class="bts-card" id="bts-card' + i + '" style="background-image:url(' + item.image + ')"></div>';
  }).join('');

  var slideNumbers = data.map(function(_, i) {
    return '<div class="bts-item" id="bts-slide-item-' + i + '">' + (i + 1) + '</div>';
  }).join('');

  document.getElementById('bts-demo').innerHTML = cards;
  document.getElementById('bts-slide-numbers').innerHTML = slideNumbers;

  /* ── Helpers ── */
  var get     = function(id) { return document.getElementById(id); };
  var card    = function(i) { return '#bts-card' + i; };
  var content = function(i) { return '#bts-card-content-' + i; };
  var slide   = function(i) { return '#bts-slide-item-' + i; };

  function animate(target, duration, props) {
    return new Promise(function(resolve) {
      gsap.to(target, Object.assign({}, props, { duration: duration, onComplete: resolve }));
    });
  }

  var order       = data.map(function(_, i) { return i; });
  var detailsEven = true;

  var offsetTop  = 200;
  var offsetLeft = 700;
  var cardWidth  = 48;
  var cardHeight = 68;
  var gap        = 8;
  var numberSize = 48;
  var ease       = 'sine.inOut';

  /* ── Init ── */
  function init() {
    var active     = order[0];
    var rest       = order.slice(1);
    var dActive    = detailsEven ? '#bts-details-even' : '#bts-details-odd';
    var dInactive  = detailsEven ? '#bts-details-odd'  : '#bts-details-even';

    /* Utiliser la vraie largeur visible de la section */
    var rect = section.getBoundingClientRect();
    var sw   = Math.round(rect.width)  || window.innerWidth;
    var sh   = Math.round(rect.height) || window.innerHeight;

    offsetTop  = sh - 100;
    offsetLeft = sw - 160;

    gsap.set('#bts-pagination', { top: offsetTop + 300, left: offsetLeft, y: 200, opacity: 0, zIndex: 60 });
    gsap.set(card(active), { x: 0, y: 0, width: sw, height: sh });
    gsap.set(content(active), { x: 0, y: 0, opacity: 0 });
    gsap.set(dActive,   { opacity: 0, zIndex: 22, x: -200 });
    gsap.set(dInactive, { opacity: 0, zIndex: 12 });
    gsap.set(dInactive + ' .bts-text',    { y: 100 });
    gsap.set(dInactive + ' .bts-title-1', { y: 100 });
    gsap.set(dInactive + ' .bts-title-2', { y: 100 });
    gsap.set(dInactive + ' .bts-desc',    { y: 50 });
    gsap.set(dInactive + ' .bts-cta',     { y: 60 });

    /* Mettre le contenu du premier slide */
    updateDetails(dActive, active);
    gsap.set('.bts-progress-sub-foreground', { width: 300 * (1 / order.length) * (active + 1) });

    rest.forEach(function(i, idx) {
      gsap.set(card(i),    { x: offsetLeft + 400 + idx*(cardWidth+gap), y: offsetTop, width: cardWidth, height: cardHeight, zIndex: 30, borderRadius: 10 });
      gsap.set(content(i), { x: offsetLeft + 400 + idx*(cardWidth+gap), zIndex: 40, y: offsetTop + cardHeight - 90 });
      gsap.set(slide(i),   { x: (idx + 1) * numberSize });
    });

    gsap.set('.bts-indicator', { x: -sw });

    var delay = 0.6;
    gsap.to('.bts-cover', { x: sw + 400, delay: 0.5, ease: ease, onComplete: function() {
      setTimeout(loop, 500);
    }});

    rest.forEach(function(i, idx) {
      gsap.to(card(i),    { x: offsetLeft + idx*(cardWidth+gap), zIndex: 30, ease: ease, delay: delay });
      gsap.to(content(i), { x: offsetLeft + idx*(cardWidth+gap), zIndex: 40, ease: ease, delay: delay });
    });

    gsap.to('#bts-pagination', { y: 0, opacity: 1, ease: ease, delay: delay });
    gsap.to(dActive, { opacity: 1, x: 0, ease: ease, delay: delay });
  }

  /* ── Mettre à jour le texte des détails ── */
  function updateDetails(selector, index) {
    var el   = document.querySelector(selector);
    var item = data[index];
    if (!el || !item) return;

    el.querySelector('.bts-text').textContent    = item.place;
    el.querySelector('.bts-title-1').textContent = item.title;
    el.querySelector('.bts-title-2').textContent = item.title2;
    el.querySelector('.bts-desc').textContent    = item.description;
    el.querySelector('.bts-discover').textContent = item.btn + ' →';
    el.querySelector('.bts-discover').href        = item.url;
  }

  /* ── Step : passer au slide suivant ── */
  var clicks = 0;

  function step() {
    return new Promise(function(resolve) {
      order.push(order.shift());
      detailsEven = !detailsEven;

      var dActive   = detailsEven ? '#bts-details-even' : '#bts-details-odd';
      var dInactive = detailsEven ? '#bts-details-odd'  : '#bts-details-even';
      var active    = order[0];
      var rest      = order.slice(1);
      var prv       = rest[rest.length - 1];

      updateDetails(dActive, active);

      var rect2 = section.getBoundingClientRect();
      var sw = Math.round(rect2.width)  || window.innerWidth;
      var sh = Math.round(rect2.height) || window.innerHeight;

      gsap.set(dActive, { zIndex: 22 });
      gsap.to(dActive,                   { opacity: 1, delay: 0.4, ease: ease });
      gsap.to(dActive + ' .bts-text',    { y: 0, delay: 0.1, duration: 0.7, ease: ease });
      gsap.to(dActive + ' .bts-title-1', { y: 0, delay: 0.15, duration: 0.7, ease: ease });
      gsap.to(dActive + ' .bts-title-2', { y: 0, delay: 0.15, duration: 0.7, ease: ease });
      gsap.to(dActive + ' .bts-desc',    { y: 0, delay: 0.3, duration: 0.4, ease: ease });
      gsap.to(dActive + ' .bts-cta',     { y: 0, delay: 0.35, duration: 0.4, onComplete: resolve, ease: ease });
      gsap.set(dInactive, { zIndex: 12 });

      gsap.set(card(prv),    { zIndex: 10 });
      gsap.set(card(active), { zIndex: 20 });
      gsap.to(card(prv), { scale: 1.5, ease: ease });

      gsap.to(content(active), { y: offsetTop + cardHeight - 10, opacity: 0, duration: 0.3, ease: ease });
      gsap.to(slide(active), { x: 0, ease: ease });
      gsap.to(slide(prv),    { x: -numberSize, ease: ease });
      gsap.to('.bts-progress-sub-foreground', { width: 300 * (1 / order.length) * (active + 1), ease: ease });

      gsap.to(card(active), {
        x: 0, y: 0, ease: ease,
        width: sw, height: sh, borderRadius: 0,
        onComplete: function() {
          var xNew = offsetLeft + (rest.length - 1) * (cardWidth + gap);
          gsap.set(card(prv), { x: xNew, y: offsetTop, width: cardWidth, height: cardHeight, zIndex: 30, borderRadius: 10, scale: 1 });
          gsap.set(content(prv), { x: xNew, y: offsetTop + cardHeight - 90, opacity: 1, zIndex: 40 });
          gsap.set(slide(prv), { x: rest.length * numberSize });
          gsap.set(dInactive, { opacity: 0 });
          gsap.set(dInactive + ' .bts-text',    { y: 100 });
          gsap.set(dInactive + ' .bts-title-1', { y: 100 });
          gsap.set(dInactive + ' .bts-title-2', { y: 100 });
          gsap.set(dInactive + ' .bts-desc',    { y: 50 });
          gsap.set(dInactive + ' .bts-cta',     { y: 60 });
          clicks -= 1;
          if (clicks > 0) step();
        }
      });

      rest.forEach(function(i, idx) {
        if (i !== prv) {
          var xNew = offsetLeft + idx * (cardWidth + gap);
          gsap.set(card(i), { zIndex: 30 });
          gsap.to(card(i),    { x: xNew, y: offsetTop, width: cardWidth, height: cardHeight, ease: ease, delay: 0.1*(idx+1) });
          gsap.to(content(i), { x: xNew, y: offsetTop + cardHeight - 90, opacity: 1, zIndex: 40, ease: ease, delay: 0.1*(idx+1) });
          gsap.to(slide(i), { x: (idx+1)*numberSize, ease: ease });
        }
      });
    });
  }

  /* ── Boucle automatique ── */
  async function loop() {
    await animate('.bts-indicator', 2, { x: 0 });
    await animate('.bts-indicator', 0.8, { x: window.innerWidth, delay: 0.3 });
    gsap.set('.bts-indicator', { x: -(window.innerWidth) });
    await step();
    loop();
  }

  /* ── Flèches manuelles ── */
  var arrowRight = document.getElementById('bts-arrow-right');
  var arrowLeft  = document.getElementById('bts-arrow-left');

  if (arrowRight) arrowRight.addEventListener('click', function() {
    clicks += 1;
    if (clicks === 1) step();
  });

  if (arrowLeft) arrowLeft.addEventListener('click', function() {
    /* Aller en arrière = pousser le dernier au début */
    order.unshift(order.pop());
    order.unshift(order.pop());
    clicks += 1;
    if (clicks === 1) step();
  });

  /* ── Précharger les images puis démarrer ── */
  function loadImage(src) {
    return new Promise(function(res, rej) {
      var img = new Image();
      img.onload  = function() { res(img); };
      img.onerror = rej;
      img.src = src;
    });
  }

  Promise.all(data.map(function(d) { return loadImage(d.image); }))
    .then(init)
    .catch(function() { init(); }); /* Démarrer même si une image fail */

})();

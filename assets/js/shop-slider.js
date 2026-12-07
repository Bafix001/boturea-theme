(function () {
  'use strict';

  var INTERVAL = 900; // ms entre chaque image au survol

  function initCard(card) {
    var wrap = card.querySelector('[data-gallery]');
    if (!wrap) return;

    var gallery;
    try {
      gallery = JSON.parse(wrap.getAttribute('data-gallery'));
    } catch (e) { return; }

    if (!gallery || gallery.length < 2) return;

    var img = wrap.querySelector('img');
    if (!img) return;

    // Préchargement silencieux de toutes les images de galerie
    gallery.forEach(function (url) { (new Image()).src = url; });

    // Barres de progression (une par image)
    var bars = document.createElement('div');
    bars.className = 'bts-gallery-bars';
    gallery.forEach(function (_, i) {
      var bar = document.createElement('span');
      bar.className = 'bts-gallery-bar' + (i === 0 ? ' active' : '');
      bars.appendChild(bar);
    });
    card.appendChild(bars);

    var currentIndex = 0;
    var timer = null;

    function goTo(index) {
      currentIndex = ((index % gallery.length) + gallery.length) % gallery.length;

      // Mise à jour des barres
      bars.querySelectorAll('.bts-gallery-bar').forEach(function (b, i) {
        b.classList.toggle('active', i === currentIndex);
      });

      // Crossfade
      img.classList.add('bts-img-out');
      setTimeout(function () {
        img.src = gallery[currentIndex];
        img.classList.remove('bts-img-out');
      }, 180);
    }

    wrap.addEventListener('mouseenter', function () {
      goTo(1);
      timer = setInterval(function () { goTo(currentIndex + 1); }, INTERVAL);
    });

    wrap.addEventListener('mouseleave', function () {
      clearInterval(timer);
      timer = null;
      // Retour immédiat à l'image principale sans crossfade
      currentIndex = 0;
      img.classList.remove('bts-img-out');
      img.src = gallery[0];
      bars.querySelectorAll('.bts-gallery-bar').forEach(function (b, i) {
        b.classList.toggle('active', i === 0);
      });
    });
  }

  function init() {
    document.querySelectorAll('ul.products li.product').forEach(initCard);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();

(function () {
  'use strict';

  /* ── Carrousel image (pastilles couleur + compteur "X / N") — tout
     partage la même image et le même index, sans jamais quitter la
     page catégorie.
     Une seule vraie balise <img> (chargement paresseux natif
     intact) : les flèches/pastilles changent juste son "src" parmi
     la liste d'URLs en data-gallery — même mécanisme que
     shop-slider.js, plutôt que d'empiler plusieurs <img> cachées qui
     entraient en conflit avec le lazy-load de LiteSpeed (images qui
     ne s'affichaient jamais). */
  function initCard(card) {
    var imgWrap = card.querySelector('.bpl-card__img');
    if (!imgWrap) return;
    var galleryAttr = imgWrap.getAttribute('data-gallery');

    var gallery = [];
    if (galleryAttr) {
      try { gallery = JSON.parse(galleryAttr) || []; } catch (e) { gallery = []; }
    }

    var img = imgWrap.querySelector('img');
    var counter = imgWrap.querySelector('.bpl-card__counter-current');
    var swatches = card.querySelectorAll('.bpl-card__swatch[data-gallery-index]');
    if (!img || gallery.length < 2) return;

    var index = 0;

    function show(i) {
      index = ((i % gallery.length) + gallery.length) % gallery.length;
      img.src = gallery[index];
      if (counter) counter.textContent = index + 1;
      swatches.forEach(function (sw) {
        sw.classList.toggle('active', parseInt(sw.getAttribute('data-gallery-index'), 10) === index);
      });
    }

    swatches.forEach(function (sw) {
      sw.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        show(parseInt(sw.getAttribute('data-gallery-index'), 10));
      });
    });
  }

  /* ── Panneau "Filtres" (couleur) — le bouton n'avait aucun JS pour
     l'ouvrir : le panneau restait "hidden" en permanence, le clic ne
     faisait donc rien. */
  function initFiltersPanel() {
    var toggle = document.getElementById('bpl-filters-toggle');
    var panel = document.getElementById('bpl-filters-panel');
    if (!toggle || !panel) return;

    function close() {
      panel.hidden = true;
      toggle.setAttribute('aria-expanded', 'false');
    }
    function open() {
      panel.hidden = false;
      toggle.setAttribute('aria-expanded', 'true');
    }

    toggle.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      if (panel.hidden) open(); else close();
    });

    // Fermer au clic en dehors, ou avec Échap.
    document.addEventListener('click', function (e) {
      if (!panel.hidden && !panel.contains(e.target) && e.target !== toggle) close();
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !panel.hidden) close();
    });
    // Les clics à l'intérieur du panneau (cases à cocher, bouton
    // Appliquer) ne doivent pas remonter jusqu'au listener document
    // ci-dessus et se refermer avant que le clic n'ait eu d'effet.
    panel.addEventListener('click', function (e) { e.stopPropagation(); });
  }

  function init() {
    document.querySelectorAll('.bpl-card').forEach(initCard);
    initFiltersPanel();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();

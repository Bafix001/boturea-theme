/* ============================================================
   BOTUREA — home-scripts.js (Reveal + Showcase Slider)
   ============================================================ */

(function() {
  'use strict';

  // 1. Reveal Animation
  function initReveal() {
    var els = document.querySelectorAll('.reveal');
    if (!els.length) return;

    var observer = new IntersectionObserver(function(entries) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -20px 0px' });

    els.forEach(function(el) { observer.observe(el); });
  }

  // 2. Showcase Slider (Style Rhinoshield)
  function initShowcase() {
    var track = document.getElementById('btr-showcase-track');
    var thumbs = document.querySelectorAll('.btr-showcase__thumb');
    if (!track || !thumbs.length) return;

    // Défiler au clic sur une miniature
    thumbs.forEach(function(thumb) {
      thumb.addEventListener('click', function() {
        var index = parseInt(this.getAttribute('data-target'));
        var slideWidth = track.offsetWidth;
        track.scrollTo({ left: index * slideWidth, behavior: 'smooth' });
      });
    });

    // Mettre à jour la miniature active lors du défilement/swipe
    track.addEventListener('scroll', function() {
      var scrollPos = track.scrollLeft;
      var slideWidth = track.offsetWidth;
      // On calcule sur quelle slide on se trouve
      var activeIndex = Math.round(scrollPos / slideWidth);

      thumbs.forEach(function(t, i) {
        if (i === activeIndex) {
          t.classList.add('active');
        } else {
          t.classList.remove('active');
        }
      });
    });
  }

  // Initialisation globale
  function init() {
    initReveal();
    initShowcase();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
(function () {
  'use strict';

  // ── 1. Slider image au hover ──────────────────────────────
  function initSlider(wrap) {
    var gallery = [];
    try { gallery = JSON.parse(wrap.getAttribute('data-gallery') || '[]'); } catch(e) { return; }
    if (gallery.length < 2) return;

    var img = wrap.querySelector('img');
    if (!img) return;

    var originalSrc = img.src;
    var currentIdx = 0;
    var interval = null;
    var isSwatchActive = false;

    var dots = wrap.querySelectorAll('.bts-slider-dot');

    function showImg(src, idx) {
      img.style.transition = 'opacity .2s ease';
      img.style.opacity = '0';
      setTimeout(function () {
        img.src = src;
        img.srcset = '';
        img.style.opacity = '1';
        if (typeof idx !== 'undefined' && dots.length) {
          dots.forEach(function(d, i) { d.classList.toggle('active', i === idx); });
        }
      }, 180);
    }

    wrap.addEventListener('mouseenter', function () {
      if (isSwatchActive) return;
      currentIdx = 0;
      interval = setInterval(function () {
        currentIdx = (currentIdx + 1) % gallery.length;
        showImg(gallery[currentIdx], currentIdx);
      }, 1000);
    });

    wrap.addEventListener('mouseleave', function () {
      clearInterval(interval); interval = null;
      if (!isSwatchActive) {
        showImg(originalSrc, 0);
        currentIdx = 0;
      }
    });

    // Exposer pour les swatches
    wrap._showImg = showImg;
    wrap._originalSrc = originalSrc;
    wrap._setSwatchActive = function(active) { isSwatchActive = active; };
  }

  // ── 2. Swatches dynamiques ────────────────────────────────
  function initSwatches(card) {
    var swatches = card.querySelectorAll('.bts-swatch');
    if (!swatches.length) return;

    var wrap = card.querySelector('.astra-shop-thumbnail-wrap');
    var img = wrap ? wrap.querySelector('img') : null;

    swatches.forEach(function(swatch) {
      // Tooltip
      swatch.addEventListener('mouseenter', function() {
        var title = swatch.getAttribute('title');
        if (!title || swatch.querySelector('.bts-tip')) return;
        var tip = document.createElement('span');
        tip.className = 'bts-tip';
        tip.textContent = title;
        tip.style.cssText = [
          'position:absolute', 'bottom:calc(100% + 5px)', 'left:50%',
          'transform:translateX(-50%)', 'background:#1d1d1f', 'color:#fff',
          'font-family:Inter,sans-serif', 'font-size:10px', 'padding:3px 7px',
          'border-radius:4px', 'white-space:nowrap', 'pointer-events:none',
          'z-index:20', 'line-height:1.4'
        ].join(';');
        swatch.style.position = 'relative';
        swatch.appendChild(tip);
      });
      swatch.addEventListener('mouseleave', function() {
        var tip = swatch.querySelector('.bts-tip');
        if (tip) tip.remove();
      });

      // Clic → changer image si data-image présent
      swatch.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();

        var newSrc = swatch.getAttribute('data-image');

        // Marquer actif
        swatches.forEach(function(s) { s.classList.remove('active'); });
        swatch.classList.add('active');

        if (newSrc && img && wrap) {
          // Bloquer le slider auto
          if (wrap._setSwatchActive) wrap._setSwatchActive(true);

          img.style.transition = 'opacity .2s ease';
          img.style.opacity = '0';
          setTimeout(function() {
            img.src = newSrc;
            img.srcset = '';
            img.style.opacity = '1';
          }, 180);
        }
      });
    });

    // Clic sur une zone hors swatches → réinitialiser
    if (wrap) {
      wrap.addEventListener('click', function(e) {
        if (!e.target.classList.contains('bts-swatch')) {
          swatches.forEach(function(s) { s.classList.remove('active'); });
          if (wrap._setSwatchActive) wrap._setSwatchActive(false);
        }
      });
    }
  }

  // ── 3. Init ───────────────────────────────────────────────
  function init() {
    document.querySelectorAll('.astra-shop-thumbnail-wrap[data-gallery]').forEach(initSlider);
    document.querySelectorAll('ul.products li.product').forEach(initSwatches);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

})();
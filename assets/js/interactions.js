/* ════════════════════════════════════════════════════════════
   BOTUREA - Interactions & Animations
   ════════════════════════════════════════════════════════════ */

(function () {
  'use strict';

  // ── Reveal Animation ─────────────────────────────────────────
  function initReveal() {
    var els = document.querySelectorAll('.reveal');
    if (!els.length) return;

    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -20px 0px' });

    els.forEach(function (el) { observer.observe(el); });
  }

  // ── Showcase Slider avec bordure SVG animée ──────────────────
  function initShowcase() {
    var track  = document.getElementById('btr-showcase-track');
    var thumbs = document.querySelectorAll('.btr-showcase__thumb');
    if (!track || !thumbs.length) return;

    var DURATION    = 5000; // ms par slide
    var current     = 0;
    var autoTimer   = null;
    var isScrolling = false;

    // ── Dessine la bordure SVG autour de la miniature ──
    function drawBorder(thumb) {
      // Nettoyer l'ancienne
      var old = thumb.querySelector('.bts-progress-svg');
      if (old) old.remove();

      var w = thumb.offsetWidth;
      var h = thumb.offsetHeight;
      var r = 8;
      var pad = 3;
      var W = w + pad * 2;
      var H = h + pad * 2;

      // Périmètre approximatif du rect arrondi
      var perimeter = 2 * (w + h) - (8 - 2 * Math.PI) * r;

      var NS = 'http://www.w3.org/2000/svg';

      var svg = document.createElementNS(NS, 'svg');
      svg.setAttribute('class', 'bts-progress-svg');
      svg.setAttribute('width',  W);
      svg.setAttribute('height', H);
      svg.style.cssText = [
        'position:absolute',
        'top:-' + pad + 'px',
        'left:-' + pad + 'px',
        'pointer-events:none',
        'z-index:10',
        'overflow:visible',
      ].join(';');

      var rect = document.createElementNS(NS, 'rect');
      rect.setAttribute('x',      pad);
      rect.setAttribute('y',      pad);
      rect.setAttribute('width',  w);
      rect.setAttribute('height', h);
      rect.setAttribute('rx',     r);
      rect.setAttribute('ry',     r);
      rect.setAttribute('fill',   'none');
      rect.setAttribute('stroke', '#E8A020');   // var(--gold)
      rect.setAttribute('stroke-width', '3');
      rect.setAttribute('stroke-linecap', 'round');
      rect.setAttribute('stroke-dasharray',  perimeter);
      rect.setAttribute('stroke-dashoffset', perimeter);

      // Démarrer à midi (haut centre) en sens horaire
      var cx = pad + w / 2;
      var cy = pad + h / 2;
      rect.setAttribute('transform', 'rotate(-90 ' + cx + ' ' + cy + ')');

      svg.appendChild(rect);
      thumb.style.overflow = 'visible';
      thumb.appendChild(svg);

      // Lancer l'animation après un frame pour que le DOM soit peint
      requestAnimationFrame(function () {
        requestAnimationFrame(function () {
          rect.style.transition = 'stroke-dashoffset ' + DURATION + 'ms linear';
          rect.style.strokeDashoffset = '0';
        });
      });
    }

    // ── Aller à un slide ──────────────────────────────────────
    function goTo(index, userClick) {
      // Nettoyer
      thumbs.forEach(function (t) {
        t.classList.remove('active');
        t.style.overflow = '';
        var svg = t.querySelector('.bts-progress-svg');
        if (svg) svg.remove();
      });

      current = ((index % thumbs.length) + thumbs.length) % thumbs.length;
      var thumb = thumbs[current];
      thumb.classList.add('active');

      // Déplacer le track
      if (!isScrolling) {
        isScrolling = true;
        track.scrollTo({ left: track.offsetWidth * current, behavior: 'smooth' });
        setTimeout(function () { isScrolling = false; }, 600);
      }

      // Dessiner la bordure animée
      drawBorder(thumb);
    }

    // ── Auto-avance ───────────────────────────────────────────
    function startAuto() {
      clearTimeout(autoTimer);
      autoTimer = setTimeout(function () {
        goTo(current + 1);
        startAuto();
      }, DURATION);
    }

    // ── Clic sur miniature ────────────────────────────────────
    thumbs.forEach(function (thumb, i) {
      thumb.addEventListener('click', function () {
        clearTimeout(autoTimer);
        goTo(i, true);
        startAuto();
      });
    });

    // ── Sync scroll manuel ────────────────────────────────────
    var scrollDebounce;
    track.addEventListener('scroll', function () {
      clearTimeout(scrollDebounce);
      scrollDebounce = setTimeout(function () {
        var idx = Math.round(track.scrollLeft / track.offsetWidth);
        if (idx !== current) {
          clearTimeout(autoTimer);
          goTo(idx);
          startAuto();
        }
      }, 150);
    }, { passive: true });

    // ── Init ──────────────────────────────────────────────────
    goTo(0);
    startAuto();
  }

  // ── Collections grid — flèches gauche/droite ─────────────────
  function initCollections() {
    var grid = document.querySelector('.btr-collections__grid');
    var prev = document.getElementById('btr-col-prev');
    var next = document.getElementById('btr-col-next');
    if (!grid || !prev || !next) return;

    var cardWidth = function () {
      var card = grid.querySelector('.btr-col-card');
      return card ? card.offsetWidth : 280;
    };

    prev.addEventListener('click', function () {
      grid.scrollBy({ left: -cardWidth(), behavior: 'smooth' });
    });

    next.addEventListener('click', function () {
      grid.scrollBy({ left: cardWidth(), behavior: 'smooth' });
    });

    // Rendre la grille scrollable horizontalement si overflow
    grid.style.overflowX = 'auto';
    grid.style.scrollSnapType = 'x mandatory';
    grid.style.scrollbarWidth = 'none';
    var cards = grid.querySelectorAll('.btr-col-card');
    cards.forEach(function (c) { c.style.scrollSnapAlign = 'start'; });
  }

  // ── Design Collections — flèches ─────────────────────────────
  function initDesignCollections() {
    var grid = document.getElementById('btr-dc-grid');
    var prev = document.getElementById('btr-dc-prev');
    var next = document.getElementById('btr-dc-next');
    if (!grid || !prev || !next) return;

    var cardWidth = function () {
      var card = grid.querySelector('.btr-dc-card');
      return card ? card.offsetWidth : 200;
    };

    prev.addEventListener('click', function () {
      grid.scrollBy({ left: -cardWidth(), behavior: 'smooth' });
    });

    next.addEventListener('click', function () {
      grid.scrollBy({ left: cardWidth(), behavior: 'smooth' });
    });
  }

  // ── Page Collections de Design ───────────────────────────────
  function initDesignPage() {
    var slides  = document.querySelectorAll('.bdc-hf-slide');
    var prevBtn = document.getElementById('bdc-hf-prev');
    var nextBtn = document.getElementById('bdc-hf-next');
    if (!slides.length) return;

    var current   = 0;
    var total     = slides.length;
    var autoTimer = null;
    var DELAY     = 2500; // 2.5 secondes

    // Créer les points indicateurs
    var dotsWrap = document.createElement('div');
    dotsWrap.className = 'bdc-hf-dots';
    var heroEl = document.getElementById('bdc-hero-full');
    if (heroEl) heroEl.appendChild(dotsWrap);

    var dots = [];
    for (var i = 0; i < total; i++) {
      var dot = document.createElement('button');
      dot.className = 'bdc-hf-dot' + (i === 0 ? ' active' : '');
      dot.setAttribute('aria-label', 'Slide ' + (i + 1));
      (function(idx) {
        dot.addEventListener('click', function() { goTo(idx); startAuto(); });
      })(i);
      dotsWrap.appendChild(dot);
      dots.push(dot);
    }

    function goTo(idx) {
      slides[current].classList.remove('active');
      dots[current] && dots[current].classList.remove('active');
      current = ((idx % total) + total) % total;
      slides[current].classList.add('active');
      dots[current] && dots[current].classList.add('active');
    }

    function startAuto() {
      clearInterval(autoTimer);
      autoTimer = setInterval(function() { goTo(current + 1); }, DELAY);
    }

    if (prevBtn) prevBtn.addEventListener('click', function() { goTo(current - 1); startAuto(); });
    if (nextBtn) nextBtn.addEventListener('click', function() { goTo(current + 1); startAuto(); });

    // Pause au survol du hero
    if (heroEl) {
      heroEl.addEventListener('mouseenter', function() { clearInterval(autoTimer); });
      heroEl.addEventListener('mouseleave', startAuto);
    }

    goTo(0);
    startAuto();

    // ── Flèches de navigation dans les headers de section ──
    document.querySelectorAll('.bdc-nav-btn, .bdc-row-btn').forEach(function(btn) {
      btn.addEventListener('click', function() {
        var row = document.getElementById(btn.getAttribute('data-target'));
        var dir = parseInt(btn.getAttribute('data-dir'));
        if (!row) return;
        var card = row.querySelector('.bdc-card');
        row.scrollBy({ left: dir * (card ? card.offsetWidth : 220), behavior: 'smooth' });
      });
    });
  }

  // ── Page boutique — filtres + carousels ──────────────────────
  function initShopPage() {
    var filters = document.getElementById('bsp-filters');
    if (!filters) return;

    // Scroll tabs avec le bouton →
    var tabsEl  = document.getElementById('bsp-tabs');
    var tabsBtn = document.getElementById('bsp-tabs-next');
    if (tabsBtn && tabsEl) {
      tabsBtn.addEventListener('click', function() {
        tabsEl.scrollBy({ left: 200, behavior: 'smooth' });
      });
    }

    // Clic sur un tab → scroll vers la section
    document.querySelectorAll('.bsp-tab').forEach(function(tab) {
      tab.addEventListener('click', function(e) {
        e.preventDefault();
        var catId  = tab.getAttribute('data-cat');
        var target = document.getElementById('bsp-cat-' + catId);
        if (!target) return;
        var offset = filters.offsetHeight + 60 + 16;
        var top = target.getBoundingClientRect().top + window.scrollY - offset;
        window.scrollTo({ top: top, behavior: 'smooth' });
      });
    });

    // Activer le tab correspondant à la section visible
    var sections = document.querySelectorAll('.bsp-section');
    var tabs     = document.querySelectorAll('.bsp-tab');

    function updateActiveTab() {
      var scrollY   = window.scrollY;
      var navH      = 60;
      var filterH   = filters.offsetHeight;
      var threshold = navH + filterH + 80;

      sections.forEach(function(section) {
        var top    = section.getBoundingClientRect().top + scrollY;
        var bottom = top + section.offsetHeight;

        if (scrollY + threshold >= top && scrollY + threshold < bottom) {
          var catId = section.id.replace('bsp-cat-', '');
          tabs.forEach(function(t) {
            var active = t.getAttribute('data-cat') === catId;
            t.classList.toggle('active', active);
            if (active && tabsEl) {
              // Centrer le tab actif dans la barre
              var tabLeft = t.offsetLeft - tabsEl.offsetWidth / 2 + t.offsetWidth / 2;
              tabsEl.scrollTo({ left: tabLeft, behavior: 'smooth' });
            }
          });
        }
      });
    }

    window.addEventListener('scroll', updateActiveTab, { passive: true });
    updateActiveTab();

    // Flèches carousels produits
    document.querySelectorAll('.bsp-carousel-btn').forEach(function(btn) {
      btn.addEventListener('click', function() {
        var row  = document.getElementById(btn.getAttribute('data-row'));
        if (!row) return;
        var card = row.querySelector('.bsp-card');
        row.scrollBy({ left: card ? card.offsetWidth : 260, behavior: 'smooth' });
      });
    });
  }

  // ── Init global ──────────────────────────────────────────────
  function init() {
    initReveal();
    initShowcase();
    initCollections();
    initDesignCollections();
    initDesignPage();
    initShopPage();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

})();

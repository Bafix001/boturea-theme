(function () {
  'use strict';

  /* ── Scroll shadow ───────────────────────────── */
  var nav = document.getElementById('boturea-nav');
  if (nav) {
    var onScroll = function () {
      nav.classList.toggle('scrolled', window.scrollY > 8);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  /* ── Mobile panel ────────────────────────────── */
  var hamburger   = document.getElementById('boturea-hamburger');
  var mobilePanel = document.getElementById('boturea-mobile-panel');
  var overlay     = document.getElementById('boturea-overlay');
  var panelClose  = document.getElementById('bn-panel-close');

  function openMobile() {
    if (!mobilePanel) return;
    mobilePanel.classList.add('open');
    overlay && overlay.classList.add('open');
    hamburger && hamburger.classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeMobile() {
    if (!mobilePanel) return;
    mobilePanel.classList.remove('open');
    overlay && overlay.classList.remove('open');
    hamburger && hamburger.classList.remove('open');
    document.body.style.overflow = '';
  }

  hamburger  && hamburger.addEventListener('click', function () {
    mobilePanel && mobilePanel.classList.contains('open') ? closeMobile() : openMobile();
  });
  panelClose && panelClose.addEventListener('click', closeMobile);
  overlay    && overlay.addEventListener('click', function () { closeMobile(); closeSearch(); });

  /* ── Barre de recherche ──────────────────────── */
  var searchBar       = document.getElementById('boturea-search-bar');
  var searchClose     = document.getElementById('boturea-search-close');
  var searchBtnDesk   = document.getElementById('boturea-search-btn');
  var searchBtnMobile = document.getElementById('boturea-search-btn-mobile');
  var searchInput     = searchBar && searchBar.querySelector('input[type="search"]');

  function openSearch() {
    if (!searchBar) return;
    searchBar.classList.add('open');
    setTimeout(function () { searchInput && searchInput.focus(); }, 80);
  }

  function closeSearch() {
    if (!searchBar) return;
    searchBar.classList.remove('open');
  }

  searchBtnDesk   && searchBtnDesk.addEventListener('click', openSearch);
  searchBtnMobile && searchBtnMobile.addEventListener('click', openSearch);
  searchClose     && searchClose.addEventListener('click', closeSearch);

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { closeSearch(); closeMobile(); }
  });

})();

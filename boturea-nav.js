(function () {
  'use strict';

  // Sticky shadow
  const nav = document.getElementById('boturea-nav');
  if (nav) {
    window.addEventListener('scroll', function () {
      nav.classList.toggle('scrolled', window.scrollY > 10);
    }, { passive: true });
  }

  // Dropdowns desktop → HOVER
  const dropdownItems = document.querySelectorAll('.boturea-nav__links .has-dropdown');
  let hoverTimeout;
  dropdownItems.forEach(function (item) {
    item.addEventListener('mouseenter', function () {
      clearTimeout(hoverTimeout);
      dropdownItems.forEach(function (d) { d.classList.remove('open'); });
      item.classList.add('open');
    });
    item.addEventListener('mouseleave', function () {
      hoverTimeout = setTimeout(function () {
        item.classList.remove('open');
      }, 120);
    });
    const trigger = item.querySelector('a, span');
    if (trigger) {
      trigger.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          const isOpen = item.classList.contains('open');
          dropdownItems.forEach(function (d) { d.classList.remove('open'); });
          if (!isOpen) item.classList.add('open');
        }
        if (e.key === 'Escape') item.classList.remove('open');
      });
    }
  });

  document.addEventListener('click', function (e) {
    if (!nav || !nav.contains(e.target)) {
      dropdownItems.forEach(function (d) { d.classList.remove('open'); });
    }
  });

  // Hamburger + mobile panel
  const hamburger   = document.getElementById('boturea-hamburger');
  const mobilePanel = document.getElementById('boturea-mobile-panel');
  const overlay     = document.getElementById('boturea-overlay');

  function openMenu() {
    if(hamburger) hamburger.classList.add('open');
    if(mobilePanel) mobilePanel.classList.add('open');
    if(overlay) overlay.classList.add('open');
    if(hamburger) hamburger.setAttribute('aria-expanded', 'true');
    
    // Empêche le scroll en arrière-plan
    document.body.style.overflow = 'hidden';
    document.body.classList.add('menu-is-open');
  }

  function closeMenu() {
    if(hamburger) hamburger.classList.remove('open');
    if(mobilePanel) mobilePanel.classList.remove('open');
    if(overlay) overlay.classList.remove('open');
    if(hamburger) hamburger.setAttribute('aria-expanded', 'false');
    
    // Réactive le scroll
    document.body.style.overflow = '';
    document.body.classList.remove('menu-is-open');
  }

  if (hamburger) {
    hamburger.addEventListener('click', function () {
      hamburger.classList.contains('open') ? closeMenu() : openMenu();
    });
  }
  if (overlay) overlay.addEventListener('click', closeMenu);

  // Sous-menus mobiles
  document.querySelectorAll('.boturea-mobile-panel .has-sub').forEach(function (item) {
    const trigger = item.querySelector('span');
    const submenu = item.querySelector('.mobile-submenu');
    if (!trigger || !submenu) return;
    trigger.addEventListener('click', function () {
      submenu.classList.toggle('open');
    });
  });

  // Barre de recherche — écoute pill desktop ET icône mobile
  const searchBtnDesktop = document.getElementById('boturea-search-btn');
  const searchBtnMobile  = document.getElementById('boturea-search-btn-mobile');
  const searchBar   = document.getElementById('boturea-search-bar');
  const searchClose = document.getElementById('boturea-search-close');
  const searchInput = searchBar ? searchBar.querySelector('input') : null;

  function openSearch() {
    if (!searchBar) return;
    searchBar.classList.add('open');
    if (searchInput) setTimeout(function () { searchInput.focus(); }, 100);
  }
  function closeSearch() {
    if (searchBar) searchBar.classList.remove('open');
  }

  if (searchBtnDesktop) searchBtnDesktop.addEventListener('click', openSearch);
  if (searchBtnMobile)  searchBtnMobile.addEventListener('click', openSearch);
  if (searchClose)      searchClose.addEventListener('click', closeSearch);

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      closeSearch();
      closeMenu();
    }
  });

})();
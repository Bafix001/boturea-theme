(function () {
  'use strict';

  if (!window.boturea_cart) return;

  var overlay, panel, body, titleEl;
  var busy = false;
  var lastCartHtml = '';
  var lastCartCount = 0;
  // Traductions (anglais) : dictionnaire défini en <head> par functions.php.
  var t = window.boturea_t || function (s) { return s; };

  function q(sel, ctx) { return (ctx || document).querySelector(sel); }
  function qa(sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); }

  function init() {
    overlay = document.getElementById('boturea-cart-drawer');
    if (!overlay) return;
    panel   = q('.bcd-panel', overlay);
    body    = q('.bcd-body', overlay);
    titleEl = q('.bcd-head__title', overlay);

    overlay.addEventListener('click', function (e) {
      if (e.target === overlay) close();
    });
    q('.bcd-close', overlay).addEventListener('click', close);
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !overlay.hidden) close();
    });

    qa('.boturea-cart-trigger').forEach(function (link) {
      link.addEventListener('click', function (e) {
        e.preventDefault();
        showCartMode();
        open();
        refresh();
      });
    });

    body.addEventListener('click', handleBodyClick);

    /* "Ajouter au panier" sur les cartes produit (catégorie, boutique,
       best-sellers...) : rien n'interceptait jamais ces clics — le lien
       (href="/panier/?add-to-cart=ID", pour un produit simple) naviguait
       donc normalement au lieu d'ouvrir le panier latéral. Délégation sur
       le document entier : couvre toutes les grilles de produits, sans
       dépendre de la façon dont chaque page les affiche. */
    document.addEventListener('click', function (e) {
      var buyBtn = e.target.closest('.bpl-card__buy[data-product-id]');
      if (!buyBtn) return;
      e.preventDefault();
      addFromCard(buyBtn);
    });
  }

  function addFromCard(btn) {
    if (busy || btn.classList.contains('bcd-atc-loading')) return;
    btn.classList.add('bcd-atc-loading');

    var data = new FormData();
    data.set('product_id', btn.getAttribute('data-product-id'));
    data.set('quantity', '1');

    fetch(window.boturea_cart.add_url, { method: 'POST', credentials: 'same-origin', body: data })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        btn.classList.remove('bcd-atc-loading');
        if (!res || res.error) return;
        if (window.jQuery && res.fragments) {
          window.jQuery(document.body).trigger('added_to_cart', [res.fragments, res.cart_hash, window.jQuery(btn)]);
        }
        if (window.boturea_show_added) window.boturea_show_added(res);
      })
      .catch(function () { btn.classList.remove('bcd-atc-loading'); });
  }

  function open() {
    overlay.hidden = false;
    requestAnimationFrame(function () { overlay.classList.add('show'); });
    document.documentElement.classList.add('bcd-lock');
  }

  function close() {
    overlay.classList.remove('show');
    document.documentElement.classList.remove('bcd-lock');
    setTimeout(function () { overlay.hidden = true; }, 280);
  }

  function setCartCount(n) {
    n = parseInt(n, 10) || 0;
    lastCartCount = n;
    qa('.boturea-cart-count').forEach(function (el) { el.textContent = String(n); });
  }

  function showAddedMode(addedHtml) {
    if (titleEl) titleEl.textContent = t('Ajouté au panier');
    body.innerHTML = addedHtml;
  }

  function showCartMode() {
    if (titleEl) {
      var n = lastCartCount;
      titleEl.innerHTML = t('Votre panier') + ' <span class="bcd-head__count">(' + n + ' ' + t(n > 1 ? 'articles' : 'article') + ')</span>';
    }
    body.innerHTML = lastCartHtml;
  }

  function setBusy(state) {
    busy = state;
    body.classList.toggle('bcd-busy', state);
  }

  function handleBodyClick(e) {
    var minus    = e.target.closest('.bcd-qty-btn--minus');
    var plus     = e.target.closest('.bcd-qty-btn--plus');
    var remove   = e.target.closest('.bcd-item__remove');
    var xadd     = e.target.closest('.bcd-xsell__add[data-product-id]');
    var continueBtn = e.target.closest('.bcd-added__continue');
    var viewCartBtn = e.target.closest('.bcd-added__viewcart');

    if (continueBtn) { close(); return; }
    if (viewCartBtn) { showCartMode(); return; }

    if (minus || plus) {
      var item = e.target.closest('.bcd-item');
      var key  = item.getAttribute('data-cart-key');
      var valueEl = q('.bcd-qty-value', item);
      var current = parseInt(valueEl.textContent, 10) || 1;
      var next = minus ? Math.max(0, current - 1) : current + 1;
      updateQty(key, next);
      return;
    }

    if (remove) {
      var ritem = e.target.closest('.bcd-item');
      updateQty(ritem.getAttribute('data-cart-key'), 0);
      return;
    }

    if (xadd) {
      quickAdd(xadd);
    }
  }

  function updateQty(key, qty) {
    if (busy) return;
    setBusy(true);
    var data = new FormData();
    data.set('cart_item_key', key);
    data.set('quantity', String(qty));

    fetch(window.boturea_cart.qty_url, { method: 'POST', credentials: 'same-origin', body: data })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        setBusy(false);
        if (!res || res.error) return;
        lastCartHtml = res.drawer_html;
        setCartCount(res.cart_count);
        showCartMode();
      })
      .catch(function () { setBusy(false); });
  }

  function quickAdd(btn) {
    if (busy) return;
    setBusy(true);
    var pid = btn.getAttribute('data-product-id');
    var data = new FormData();
    data.set('product_id', pid);
    data.set('quantity', '1');

    var attrsRaw = btn.getAttribute('data-attrs');
    if (attrsRaw) {
      try {
        var attrs = JSON.parse(attrsRaw);
        Object.keys(attrs).forEach(function (key) { data.set(key, attrs[key]); });
      } catch (err) { /* ignore */ }
    }

    fetch(window.boturea_cart.add_url, { method: 'POST', credentials: 'same-origin', body: data })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        setBusy(false);
        if (!res || res.error) return;
        lastCartHtml = res.drawer_html;
        setCartCount(res.cart_count);
        showCartMode();
        if (window.jQuery && res.fragments) {
          window.jQuery(document.body).trigger('added_to_cart', [res.fragments, res.cart_hash, window.jQuery(btn)]);
        }
      })
      .catch(function () { setBusy(false); });
  }

  function refresh() {
    fetch(window.boturea_cart.get_url, { credentials: 'same-origin' })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (!res) return;
        lastCartHtml = res.drawer_html;
        setCartCount(res.cart_count);
        showCartMode();
      })
      .catch(function () {});
  }

  /* Étape 1 : "Ajouté au panier" — appelé juste après un ajout réussi
     depuis une fiche produit. Le panier complet est mis en cache pour
     un basculement instantané au clic sur "Voir le panier". */
  window.boturea_show_added = function (res) {
    if (!overlay || !res) return;
    lastCartHtml = res.drawer_html;
    setCartCount(res.cart_count);
    showAddedMode(res.added_html);
    open();
  };

  /* Étape 2 (ou accès direct) : panier complet. */
  window.boturea_open_cart_drawer = function (html, count) {
    if (!overlay) return;
    lastCartHtml = html;
    setCartCount(count);
    showCartMode();
    open();
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();

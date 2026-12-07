/* Devise d'affichage FCFA / EUR — affichage uniquement.
   Le paiement, les commandes et les e-mails restent en FCFA (FedaPay
   n'encaisse pas l'euro) ; le taux est fixe (parité officielle du franc CFA).

   Inline en <head> (voir functions.php) : pas de report LiteSpeed, les prix
   sont convertis dès leur apparition dans la page. Rien n'est calculé côté
   serveur : les pages restent identiques pour tout le monde dans le cache.

   Le choix est mémorisé dans un cookie ("boturea_cur"). Sans cookie, le pays
   du visiteur est demandé au serveur (géolocalisation, appel jamais mis en
   cache) : zone FCFA ou pays inconnu → FCFA, sinon → EUR. */
(function () {
  'use strict';

  var C = window.boturea_cur || {};
  var t = window.boturea_t || function (x) { return x; };
  var RATE = C.rate || 655.957;
  var COOKIE = 'boturea_cur';
  var DAY = 86400;

  function getCookie() {
    var m = document.cookie.match(/(?:^|; )boturea_cur=([^;]+)/);
    return m ? m[1] : '';
  }
  function setCookie(v, days) {
    try {
      document.cookie = COOKIE + '=' + v + '; path=/; max-age=' + (days * DAY) + '; SameSite=Lax';
    } catch (e) { /* cookies bloqués : pas de mémorisation */ }
  }

  var cur = getCookie() === 'EUR' ? 'EUR' : 'XOF';
  var observer = null;

  var fmt;
  try {
    fmt = new Intl.NumberFormat(document.documentElement.lang || 'fr-FR', { style: 'currency', currency: 'EUR' });
  } catch (e) {
    fmt = new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'EUR' });
  }

  function parse(el) {
    var s = el.textContent || '';
    s = s.replace(/[^0-9.,]/g, '');
    if (C.th) s = s.split(C.th).join('');
    if (C.dec && C.dec !== '.') s = s.split(C.dec).join('.');
    return parseFloat(s);
  }

  /* Convertit (ou restaure) un montant WooCommerce selon la devise courante. */
  function apply(el) {
    if (!el.__bo) {
      var v = parse(el);
      if (isNaN(v)) return;
      el.__bo = { html: el.innerHTML, v: v };
    }
    if (el.getAttribute('data-bo') === cur) return;
    if (cur === 'EUR') {
      el.innerHTML = '<bdi>' + fmt.format(el.__bo.v / RATE) + '</bdi>';
    } else {
      el.innerHTML = el.__bo.html;
    }
    el.setAttribute('data-bo', cur);
  }

  function scan(root) {
    var list = (root || document).querySelectorAll('.woocommerce-Price-amount');
    for (var i = 0; i < list.length; i++) apply(list[i]);
  }

  function startObserver() {
    if (observer || !window.MutationObserver) return;
    observer = new MutationObserver(function (muts) {
      for (var i = 0; i < muts.length; i++) {
        var added = muts[i].addedNodes;
        for (var j = 0; j < added.length; j++) {
          var n = added[j];
          if (n.nodeType !== 1) continue;
          if (n.matches && n.matches('.woocommerce-Price-amount')) apply(n);
          if (n.querySelectorAll) scan(n);
        }
      }
    });
    observer.observe(document.documentElement, { childList: true, subtree: true });
  }

  function stopObserver() {
    if (observer) { observer.disconnect(); observer = null; }
  }

  function refreshSwitches() {
    var btns = document.querySelectorAll('[data-bcur-switch] button[data-cur]');
    for (var i = 0; i < btns.length; i++) {
      var on = btns[i].getAttribute('data-cur') === cur;
      btns[i].classList.toggle('is-active', on);
      btns[i].setAttribute('aria-pressed', on ? 'true' : 'false');
    }
  }

  function setCurrency(next) {
    cur = next === 'EUR' ? 'EUR' : 'XOF';
    document.documentElement.setAttribute('data-bcur', cur);
    if (cur === 'EUR') {
      scan(document);
      startObserver();
    } else {
      stopObserver();
      scan(document); // restaure les montants déjà convertis
    }
    refreshSwitches();
  }

  function chooseManually(next) {
    setCookie(next, 365);
    setCurrency(next);
    hideBanner();
  }

  /* ── Sélecteur FCFA | € (rempli dans chaque [data-bcur-switch]) ── */
  function buildSwitches() {
    var hosts = document.querySelectorAll('[data-bcur-switch]');
    for (var i = 0; i < hosts.length; i++) {
      if (hosts[i].__built) continue;
      hosts[i].__built = true;
      hosts[i].innerHTML =
        '<span class="bcur-pill" role="group" aria-label="Devise">' +
        '<button type="button" data-cur="XOF">FCFA</button>' +
        '<button type="button" data-cur="EUR">€</button></span>';
    }
    refreshSwitches();
  }

  document.addEventListener('click', function (e) {
    var b = e.target.closest ? e.target.closest('[data-bcur-switch] button[data-cur]') : null;
    if (b) { e.preventDefault(); chooseManually(b.getAttribute('data-cur')); return; }
    var act = e.target.closest ? e.target.closest('[data-bcur-banner] [data-act]') : null;
    if (!act) return;
    chooseManually(act.getAttribute('data-act') === 'xof' ? 'XOF' : 'EUR');
  });

  /* ── Bandeau affiché quand l'euro a été choisi automatiquement ── */
  var banner = null;
  function showBanner() {
    if (banner || !document.body) return;
    banner = document.createElement('div');
    banner.className = 'bcur-banner';
    banner.setAttribute('data-bcur-banner', '');
    banner.setAttribute('role', 'status');
    banner.innerHTML =
      '<span class="bcur-banner__text">' + t('Prix affichés en euros (€). Le paiement est encaissé en FCFA.') + '</span>' +
      '<span class="bcur-banner__actions">' +
      '<button type="button" data-act="xof">' + t('Voir en FCFA') + '</button>' +
      '<button type="button" data-act="eur" class="is-primary">OK</button></span>';
    document.body.appendChild(banner);
  }
  function hideBanner() {
    if (banner && banner.parentNode) banner.parentNode.removeChild(banner);
    banner = null;
  }

  /* ── Détection du pays à la première visite ── */
  function detect() {
    var done = false;
    var timer = setTimeout(function () { done = true; }, 3500);
    var body = 'action=boturea_geo';
    fetch(C.ajax, {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: body
    })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        clearTimeout(timer);
        if (done || !res || (res.cur !== 'EUR' && res.cur !== 'XOF')) return;
        setCookie(res.cur, 30);
        if (res.cur === 'EUR') {
          setCurrency('EUR');
          if (document.body) showBanner();
          else document.addEventListener('DOMContentLoaded', showBanner);
        }
      })
      .catch(function () { clearTimeout(timer); });
  }

  /* ── Démarrage ── */
  document.documentElement.setAttribute('data-bcur', cur);
  if (cur === 'EUR') startObserver();

  function ready() {
    buildSwitches();
    if (cur === 'EUR') scan(document);
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ready);
  else ready();

  if (!getCookie()) detect();

  window.boturea_set_currency = chooseManually;
})();

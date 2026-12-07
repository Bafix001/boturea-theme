(function () {
  'use strict';

  window.addEventListener('load', function () {
    if (!document.querySelector('form.woocommerce-checkout')) return;
    setTimeout(buildSteps, 300);
  });

  function buildSteps() {
    var form = document.querySelector('form.woocommerce-checkout');
    if (!form) return;

    /* Annuler display:none CSS sur custDetails le temps de lire les éléments */
    var custDetails = form.querySelector('#customer_details');
    if (custDetails) custDetails.style.removeProperty('display');

    /* Éléments WooCommerce */
    var billing     = form.querySelector('.woocommerce-billing-fields');
    var shipSection = form.querySelector('.woocommerce-shipping-fields');
    var additional  = form.querySelector('.woocommerce-additional-fields');
    var orderHead   = document.getElementById('order_review_heading');
    var orderReview = document.getElementById('order_review');

    if (!billing || !orderReview) return;

    /* ── Créer le wrapper ── */
    var wrap = document.createElement('div');
    wrap.className = 'bco-steps';
    form.insertBefore(wrap, form.firstChild.nextSibling || form.firstChild);

    /* ═══ ÉTAPE 1 : Facturation ═══ */
    var s1 = step(1, 'Détails de facturation', true);
    wrap.appendChild(s1);
    s1.querySelector('.bco-body').appendChild(billing);
    if (additional) s1.querySelector('.bco-body').appendChild(additional);
    addBtn(s1, 'Continuer', function () {
      if (!validateFields(s1)) return;
      closeStep(s1, summaryBilling());
      s2.classList.remove('bco-step--locked');
      openStep(s2);
    });

    /* ═══ ÉTAPE 2 : Livraison ═══ */
    var s2 = step(2, 'Adresse de livraison', false);
    wrap.appendChild(s2);

    /* Checkbox "adresse différente" */
    var chkWrap = document.createElement('div');
    chkWrap.className = 'bco-toggle-wrap';
    chkWrap.innerHTML =
      '<label class="bco-toggle">' +
        '<input type="checkbox" id="bco-diff-addr" />' +
        '<span>Mon adresse de livraison est différente de mon adresse de facturation</span>' +
      '</label>';
    s2.querySelector('.bco-body').appendChild(chkWrap);

    /* ── Champs de livraison ── */
    var wcH3 = document.getElementById('ship-to-different-address');

    /* Créer la zone qui contiendra les champs */
    var shipZone = document.createElement('div');
    shipZone.className = 'bco-ship-zone';
    shipZone.style.display = 'none';
    s2.querySelector('.bco-body').appendChild(shipZone);

    if (shipSection) {
      /* Masquer l'en-tête WooCommerce natif */
      if (wcH3) wcH3.style.display = 'none';
      /* Déplacer la section livraison */
      shipSection.style.display = 'block';
      shipZone.appendChild(shipSection);

      /* Forcer tous les éléments internes à être visibles */
      shipSection.querySelectorAll('[style]').forEach(function (el) {
        el.removeAttribute('style');
      });
      /* Re-cacher seulement le h3 */
      if (wcH3) wcH3.style.display = 'none';
    } else {
      /* WooCommerce n'a pas généré les champs — on les crée manuellement */
      shipZone.innerHTML =
        '<div class="bco-manual-ship">' +
          '<div class="bco-ship-row">' +
            '<div class="bco-ship-field"><label>Prénom *</label><input type="text" name="shipping_first_name" class="input-text" /></div>' +
            '<div class="bco-ship-field"><label>Nom *</label><input type="text" name="shipping_last_name" class="input-text" /></div>' +
          '</div>' +
          '<div class="bco-ship-field"><label>Adresse *</label><input type="text" name="shipping_address_1" class="input-text" placeholder="Numéro et nom de rue" /></div>' +
          '<div class="bco-ship-field"><label>Ville *</label><input type="text" name="shipping_city" class="input-text" /></div>' +
          '<div class="bco-ship-field"><label>Code postal *</label><input type="text" name="shipping_postcode" class="input-text" /></div>' +
        '</div>';
    }

    /* Écouter le checkbox — ouverture garantie */
    var bcoChk = document.getElementById('bco-diff-addr');
    if (bcoChk) {
      bcoChk.addEventListener('change', function () {
        shipZone.style.display = this.checked ? 'block' : 'none';
      });
    }

    addBtn(s2, 'Continuer', function () {
      var diff = document.getElementById('bco-diff-addr').checked;
      if (diff && !validateFields(s2)) return;
      closeStep(s2, diff ? 'Adresse de livraison différente' : 'Même adresse que la facturation');
      s3.classList.remove('bco-step--locked');
      openStep(s3);
    });

    /* ═══ ÉTAPE 3 : Récapitulatif & Paiement ═══ */
    var s3 = step(3, 'Récapitulatif & Paiement', false);
    wrap.appendChild(s3);
    if (orderHead)   { orderHead.style.display = 'block'; s3.querySelector('.bco-body').appendChild(orderHead); }
    if (orderReview) s3.querySelector('.bco-body').appendChild(orderReview);

    /* Cacher l'ancien conteneur */
    if (custDetails) custDetails.style.display = 'none';
  }

  /* ── Créer une étape ── */
  function step(n, title, open) {
    var d = document.createElement('div');
    d.className = 'bco-step' + (open ? ' bco-step--open' : ' bco-step--locked');
    d.dataset.step = n;
    d.innerHTML =
      '<div class="bco-header">' +
        '<span class="bco-num">' + n + '</span>' +
        '<span class="bco-title">' + title + '</span>' +
        '<button type="button" class="bco-edit" style="display:none">Modifier</button>' +
      '</div>' +
      '<div class="bco-summary" style="display:none"></div>' +
      '<div class="bco-body"' + (open ? '' : ' style="display:none"') + '></div>';
    return d;
  }

  function addBtn(s, label, fn) {
    var b = document.createElement('button');
    b.type = 'button';
    b.className = 'bco-btn';
    b.textContent = label + ' →';
    b.addEventListener('click', fn);
    s.querySelector('.bco-body').appendChild(b);
  }

  function closeStep(s, summary) {
    s.classList.remove('bco-step--open');
    s.classList.add('bco-step--done');
    s.querySelector('.bco-body').style.display = 'none';
    var sum = s.querySelector('.bco-summary');
    sum.textContent = summary;
    sum.style.display = 'block';
    s.querySelector('.bco-num').textContent = '✓';
    var edit = s.querySelector('.bco-edit');
    edit.style.display = 'inline-flex';
    edit.onclick = function () {
      s.querySelector('.bco-body').style.display = 'block';
      sum.style.display = 'none';
      edit.style.display = 'none';
      s.classList.remove('bco-step--done');
      s.classList.add('bco-step--open');
    };
  }

  function openStep(s) {
    s.querySelector('.bco-body').style.display = 'block';
    s.classList.add('bco-step--open');
    setTimeout(function () { s.scrollIntoView({ behavior: 'smooth', block: 'nearest' }); }, 50);
  }

  function validateFields(s) {
    var ok = true;
    s.querySelectorAll('input[required], select[required]').forEach(function (f) {
      if (!f.value.trim()) {
        f.style.borderColor = '#ef4444';
        ok = false;
        f.addEventListener('input', function () { f.style.borderColor = ''; }, { once: true });
      }
    });
    return ok;
  }

  function summaryBilling() {
    var fn = v('billing_first_name'), ln = v('billing_last_name'),
        em = v('billing_email'), ci = v('billing_city');
    return [fn + ' ' + ln, em, ci].filter(Boolean).join(' · ');
  }

  function v(id) { var e = document.getElementById(id); return e ? e.value.trim() : ''; }

})();

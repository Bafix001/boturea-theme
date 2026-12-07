(function () {
  'use strict';

  // Traductions (anglais) : dictionnaire défini en <head> par functions.php.
  var t = window.boturea_t || function (s) { return s; };

  var COLOR_MAP = {
    'noir':'#1d1d1f','black':'#1d1d1f','gris':'#8e8e93','gray':'#8e8e93','grey':'#8e8e93',
    'vert':'#2D4A35','green':'#2D4A35','violet':'#7c3aed','violet clair':'#a78bfa','violet-clair':'#a78bfa',
    'bleu':'#2563eb','blue':'#2563eb','rose':'#ec4899','pink':'#ec4899','orange':'#E8A020',
    'transparent':'transparent','blanc':'#ffffff','white':'#ffffff','rouge':'#ef4444','red':'#ef4444',
    'jaune':'#eab308','yellow':'#eab308',
  };

  /* ── 1. Galerie miniatures + points de pagination ────────── */
  function initGallery() {
    var mainImg  = document.getElementById('bsp-main-img');
    var thumbWrap = document.getElementById('bssp-thumbs');
    var dotsWrap  = document.getElementById('bsp-dots');
    if (!mainImg || !thumbWrap) return;

    function goTo(index, src) {
      if (!src) return;
      mainImg.style.opacity = '0';
      setTimeout(function () { mainImg.src = src; mainImg.style.opacity = '1'; }, 150);

      thumbWrap.querySelectorAll('.bssp-thumb').forEach(function (t) {
        t.classList.toggle('active', t.getAttribute('data-index') === String(index));
      });
      if (dotsWrap) {
        dotsWrap.querySelectorAll('.bsp-dot').forEach(function (d) {
          d.classList.toggle('active', d.getAttribute('data-index') === String(index));
        });
      }
    }

    /* Event delegation : fonctionne même si on clique sur l'<img> intérieure */
    thumbWrap.addEventListener('click', function (e) {
      var thumb = e.target.closest('.bssp-thumb');
      if (!thumb) return;
      e.preventDefault();
      goTo(thumb.getAttribute('data-index'), thumb.getAttribute('data-full'));
    });

    if (dotsWrap) {
      dotsWrap.addEventListener('click', function (e) {
        var dot = e.target.closest('.bsp-dot');
        if (!dot) return;
        var idx = dot.getAttribute('data-index');
        var thumb = thumbWrap.querySelector('.bssp-thumb[data-index="' + idx + '"]');
        if (thumb) goTo(idx, thumb.getAttribute('data-full'));
      });
    }
  }

  /* ── 2. Variation → image (WooCommerce found_variation) ──
     Quand une couleur est choisie, la galerie est remplacée par les
     photos propres à CETTE couleur (image principale + image secondaire
     éventuelle), au lieu de mélanger toutes les couleurs. ── */
  function initVariationImages() {
    if (!window.jQuery) return;

    var thumbWrap = document.getElementById('bssp-thumbs');
    var dotsWrap  = document.getElementById('bsp-dots');
    var mainImg   = document.getElementById('bsp-main-img');
    if (!mainImg) return;

    // Sauvegarde de la galerie d'origine (produit, avant sélection de couleur)
    var defaultThumbsHTML = thumbWrap ? thumbWrap.innerHTML : '';
    var defaultDotsHTML   = dotsWrap ? dotsWrap.innerHTML : '';

    function setMain(src) {
      mainImg.style.opacity = '0';
      setTimeout(function () { mainImg.src = src; mainImg.style.opacity = '1'; }, 150);
    }

    function buildThumb(src, index, alt) {
      var btn = document.createElement('button');
      btn.className = 'bssp-thumb' + (index === 0 ? ' active' : '');
      btn.setAttribute('data-full', src);
      btn.setAttribute('data-index', String(index));
      btn.setAttribute('aria-label', alt || ('Image ' + (index + 1)));
      var img = document.createElement('img');
      img.src = src;
      img.alt = '';
      img.loading = 'lazy';
      img.style.pointerEvents = 'none';
      btn.appendChild(img);
      return btn;
    }

    function buildDot(index) {
      var dot = document.createElement('button');
      dot.className = 'bsp-dot' + (index === 0 ? ' active' : '');
      dot.setAttribute('data-index', String(index));
      return dot;
    }

    window.jQuery(document.body).on('found_variation', function (e, variation) {
      if (!variation || !variation.image || !variation.image.src) return;

      var images = [variation.image.src];
      if (variation.extra_images && variation.extra_images.length) {
        images = images.concat(variation.extra_images);
      }

      setMain(images[0]);

      if (thumbWrap) {
        thumbWrap.innerHTML = '';
        images.forEach(function (src, i) { thumbWrap.appendChild(buildThumb(src, i)); });
      }
      if (dotsWrap) {
        dotsWrap.innerHTML = '';
        images.forEach(function (src, i) { dotsWrap.appendChild(buildDot(i)); });
      }
    });

    window.jQuery(document.body).on('reset_data', function () {
      if (thumbWrap) thumbWrap.innerHTML = defaultThumbsHTML;
      if (dotsWrap) dotsWrap.innerHTML = defaultDotsHTML;
      var first = thumbWrap ? thumbWrap.querySelector('.bssp-thumb') : null;
      if (first) setMain(first.getAttribute('data-full'));
    });
  }

  /* ── 3. Cartes couleur (façon "sélectionner le type de coque") ── */
  function buildColorSwatches(select) {
    var row   = select.closest('tr');
    var thEl  = row ? row.querySelector('th') : null;
    var label = thEl ? thEl.innerText.trim() : 'Couleur';

    // Récupère l'image de variation associée à chaque couleur, si disponible
    var form = select.closest('form.variations_form');
    var variations = [];
    if (form && form.dataset.product_variations) {
      try { variations = JSON.parse(form.dataset.product_variations); } catch (e) { variations = []; }
    }
    var attrName = select.getAttribute('name');
    var imageByValue = {};
    variations.forEach(function (v) {
      if (v && v.attributes && v.attributes[attrName] && v.image && v.image.src) {
        imageByValue[v.attributes[attrName]] = v.image.src;
      }
    });

    var preselected = Array.from(select.options).find(function (o) { return o.selected && o.value; });

    var wrap = document.createElement('div');
    wrap.className = 'bsp-color-wrap';
    var labelEl = document.createElement('div');
    labelEl.className = 'bsp-color-label';
    labelEl.innerHTML = label + ' : <span id="bsp-color-val">' + (preselected ? bspEscapeHtml(preselected.text.trim()) : '—') + '</span>';
    wrap.appendChild(labelEl);
    var cardRow = document.createElement('div');
    cardRow.className = 'bsp-color-cards';
    wrap.appendChild(cardRow);

    // "Noir" en premier quand il existe, le reste garde son ordre d'origine.
    var COLOR_PRIORITY = ['noir'];
    var opts = Array.from(select.options).filter(function (o) { return o.value; });
    opts.sort(function (a, b) {
      var pa = COLOR_PRIORITY.indexOf(a.text.trim().toLowerCase());
      var pb = COLOR_PRIORITY.indexOf(b.text.trim().toLowerCase());
      if (pa === -1) pa = COLOR_PRIORITY.length;
      if (pb === -1) pb = COLOR_PRIORITY.length;
      return pa - pb;
    });

    opts.forEach(function (opt) {
      var key = opt.text.trim().toLowerCase();
      var img = imageByValue[opt.value];

      var card = document.createElement('button');
      card.type = 'button';
      card.className = 'bsp-color-card';
      if (opt.selected) card.classList.add('active');

      var color = COLOR_MAP[key] || '#ccc';

      var thumb = document.createElement('span');
      thumb.className = 'bsp-color-card__thumb';
      if (img) {
        var imgEl = document.createElement('img');
        imgEl.src = img;
        imgEl.alt = opt.text.trim();
        imgEl.loading = 'lazy';
        thumb.appendChild(imgEl);
      } else {
        thumb.className += key === 'transparent' ? ' bsp-color-card__thumb--transparent' : '';
        if (key !== 'transparent') thumb.style.background = color;
      }
      var check = document.createElement('span');
      check.className = 'bsp-color-card__check';
      check.innerHTML = '<svg viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg>';
      thumb.appendChild(check);
      card.appendChild(thumb);

      var name = document.createElement('span');
      name.className = 'bsp-color-card__name';
      var dot = document.createElement('span');
      dot.className = 'bsp-color-card__dot';
      if (key !== 'transparent') dot.style.background = color;
      else dot.style.background = 'repeating-conic-gradient(#ccc 0% 25%, #f0f0f0 0% 50%) 50% / 6px 6px';
      name.appendChild(dot);
      name.appendChild(document.createTextNode(opt.text.trim()));
      card.appendChild(name);

      card.addEventListener('click', function () {
        select.value = opt.value;
        window.jQuery ? window.jQuery(select).trigger('change') : select.dispatchEvent(new Event('change', {bubbles:true}));
        cardRow.querySelectorAll('.bsp-color-card').forEach(function (c) { c.classList.remove('active'); });
        card.classList.add('active');
        var v = document.getElementById('bsp-color-val');
        if (v) v.textContent = opt.text.trim();
      });
      cardRow.appendChild(card);
    });

    var td = select.closest('td');
    if (td) {
      td.insertBefore(wrap, td.firstChild);
      if (thEl) thEl.style.display = 'none';
    }
  }

  /* ── 4. Pills modèle ───────────────────────────────────── */
  function buildPills(select) {
    var row   = select.closest('tr');
    var thEl  = row ? row.querySelector('th') : null;
    var name  = (select.getAttribute('name') || '').toLowerCase();
    var label = name === 'attribute_pa_modele'
      ? t('Choisissez votre téléphone')
      : (thEl ? thEl.innerText.trim() : t('Modèle'));

    var wrap = document.createElement('div');
    wrap.className = 'bsp-pills-wrap';
    var lbl = document.createElement('span');
    lbl.className = 'bsp-pills-label';
    lbl.textContent = label;
    wrap.appendChild(lbl);
    var pillRow = document.createElement('div');
    pillRow.className = 'bsp-pills';
    wrap.appendChild(pillRow);

    Array.from(select.options).forEach(function (opt) {
      if (!opt.value) return;
      var pill = document.createElement('button');
      pill.type = 'button';
      pill.className = 'bsp-pill';
      pill.textContent = opt.text.trim();
      if (opt.selected) pill.classList.add('active');

      pill.addEventListener('click', function () {
        select.value = opt.value;
        window.jQuery ? window.jQuery(select).trigger('change') : select.dispatchEvent(new Event('change', {bubbles:true}));
        pillRow.querySelectorAll('.bsp-pill').forEach(function (p) { p.classList.remove('active'); });
        pill.classList.add('active');
      });
      pillRow.appendChild(pill);
    });

    var td = select.closest('td');
    if (td) {
      td.insertBefore(wrap, td.firstChild);
      if (thEl) thEl.style.display = 'none';
    }
  }

  /* ── Présélection depuis l'URL (ex: ?attribute_pa_couleur=noir) ──
     Permet aux pastilles couleur des pages catégorie de renvoyer vers
     la bonne variante déjà sélectionnée, au lieu de toujours ouvrir
     la fiche produit sur son option par défaut. */
  function preselectFromUrl() {
    var params;
    try { params = new URLSearchParams(window.location.search); } catch (e) { return; }

    document.querySelectorAll('.bsp-form-wrap .variations_form select').forEach(function (sel) {
      var name = sel.getAttribute('name');
      if (!name || !params.has(name)) return;
      var wanted = params.get(name);
      var match = Array.from(sel.options).find(function (o) { return o.value === wanted; });
      if (!match) return;
      sel.value = wanted;
      window.jQuery ? window.jQuery(sel).trigger('change') : sel.dispatchEvent(new Event('change', { bubbles: true }));
    });
  }

  /* ── 5. Initialiser les selects en swatches/pills ───────── */
  function initVariations() {
    var colorKeys = ['attribute_pa_couleur','attribute_couleur','attribute_Couleur','attribute_pa_color','attribute_color'];
    document.querySelectorAll('.bsp-form-wrap .variations_form select').forEach(function (sel) {
      var name = (sel.getAttribute('name') || '').toLowerCase();
      if (colorKeys.some(function (k) { return name === k.toLowerCase(); })) {
        buildColorSwatches(sel);
        return;
      }
      // pa_modele : un seul choix possible par produit — déjà affiché par le
      // vrai sélecteur de modèle (liens vers les produits frères) plus haut.
      // On sélectionne automatiquement l'unique option au lieu d'afficher une pilule redondante.
      if (name === 'attribute_pa_modele') {
        var onlyOpt = Array.from(sel.options).find(function (o) { return o.value; });
        if (onlyOpt && sel.options.length <= 2) {
          sel.value = onlyOpt.value;
          window.jQuery ? window.jQuery(sel).trigger('change') : sel.dispatchEvent(new Event('change', {bubbles:true}));
          var row = sel.closest('tr');
          if (row) row.style.display = 'none';
          return;
        }
      }
      buildPills(sel);
    });
  }

  /* ── 6. Accordéon (Description / Avis) ─────────────────── */
  function initTabs() {
    setTimeout(function () {
      var container = document.querySelector('.bsp-lower .woocommerce-tabs');
      if (!container) return;
      var tabItems = container.querySelectorAll('ul.tabs li');
      var panels   = container.querySelectorAll('.panel');
      if (!tabItems.length || !panels.length) return;

      function toggle(id) {
        var isOpen = false;
        panels.forEach(function (p) {
          if (p.id === id) isOpen = p.style.display === 'block';
        });
        panels.forEach(function (p) { p.style.display = (p.id === id && !isOpen) ? 'block' : 'none'; });
        tabItems.forEach(function (li) {
          var a = li.querySelector('a');
          li.classList.toggle('active', a && a.getAttribute('href').replace('#', '') === id && !isOpen);
        });
      }

      var first = tabItems[0] && tabItems[0].querySelector('a');
      if (first) toggle(first.getAttribute('href').replace('#', ''));

      tabItems.forEach(function (li) {
        var a = li.querySelector('a'); if (!a) return;
        var na = a.cloneNode(true); a.parentNode.replaceChild(na, a);
        na.addEventListener('click', function (e) { e.preventDefault(); toggle(na.getAttribute('href').replace('#', '')); });
      });
    }, 300);
  }

  /* ── 7. Tableau attributs ──────────────────────────────── */
  function initAttrTable() {
    var table = document.querySelector('.bsp-lower .woocommerce-product-attributes');
    if (!table) return;
    var wrap = document.createElement('div'); wrap.className = 'bsp-attr-table';
    table.querySelectorAll('tr').forEach(function (row) {
      var th = row.querySelector('th'), td = row.querySelector('td'); if (!th || !td) return;
      var item = document.createElement('div'); item.className = 'bsp-attr-row';
      var labelText = th.textContent.trim();
      var lbl  = document.createElement('div'); lbl.className = 'bsp-attr-label'; lbl.textContent = labelText;
      var val  = document.createElement('div'); val.className = 'bsp-attr-value';
      var rawText = td.textContent.trim();
      // Le poids/dimensions utilisent une virgule décimale (ex: "0,05 kg") — ne pas la
      // confondre avec une liste de valeurs séparées par virgule (ex: attributs couleur).
      var isNumericField = /^(poids|dimensions)$/i.test(labelText);
      var items = isNumericField ? [rawText] : rawText.split(',').map(function (s) { return s.trim(); }).filter(Boolean);
      if (items.length > 1) { items.forEach(function (v) { var p = document.createElement('span'); p.className = 'bsp-attr-pill'; p.textContent = v; val.appendChild(p); }); }
      else { val.textContent = rawText; }
      item.appendChild(lbl); item.appendChild(val); wrap.appendChild(item);
    });
    table.replaceWith(wrap);
  }

  /* ── 8. Ajout au panier en AJAX + toast stylé ──────────── */
  var bspToastTimer = null;

  function bspEscapeHtml(str) {
    var div = document.createElement('div');
    div.textContent = str || '';
    return div.innerHTML;
  }

  function bspHideToast(toast) {
    toast.classList.remove('show');
    setTimeout(function () { toast.remove(); }, 300);
  }

  function bspShowToast(opts) {
    var existing = document.getElementById('bsp-toast');
    if (existing) bspHideToast(existing);
    if (bspToastTimer) clearTimeout(bspToastTimer);

    var toast = document.createElement('div');
    toast.id = 'bsp-toast';
    toast.className = 'bsp-toast' + (opts.ok ? '' : ' bsp-toast--error');

    if (opts.ok) {
      toast.innerHTML =
        '<div class="bsp-toast__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg></div>' +
        (opts.img ? '<img class="bsp-toast__img" src="' + opts.img + '" alt="" />' : '') +
        '<div class="bsp-toast__body"><strong>' + t('Ajouté au panier') + '</strong><span>' + bspEscapeHtml(opts.title) + '</span></div>' +
        (opts.cartUrl ? '<a class="bsp-toast__cta" href="' + opts.cartUrl + '">Voir le panier</a>' : '') +
        '<button type="button" class="bsp-toast__close" aria-label="Fermer">&times;</button>';
    } else {
      toast.innerHTML =
        '<div class="bsp-toast__icon bsp-toast__icon--error"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 6 6 18M6 6l12 12"/></svg></div>' +
        '<div class="bsp-toast__body"><strong>' + bspEscapeHtml(opts.message) + '</strong></div>' +
        '<button type="button" class="bsp-toast__close" aria-label="Fermer">&times;</button>';
    }

    document.body.appendChild(toast);
    requestAnimationFrame(function () { toast.classList.add('show'); });
    toast.querySelector('.bsp-toast__close').addEventListener('click', function () { bspHideToast(toast); });
    bspToastTimer = setTimeout(function () { bspHideToast(toast); }, 4000);
  }

  function initAjaxAddToCart() {
    var form = document.querySelector('form.cart');
    if (!form || !window.boturea_cart) return;

    form.addEventListener('submit', function (e) {
      if (typeof form.checkValidity === 'function' && !form.checkValidity()) return;

      var button = form.querySelector('.single_add_to_cart_button');
      if (!button || button.disabled || button.classList.contains('disabled')) return;

      e.preventDefault();
      button.disabled = true;
      button.classList.add('bsp-atc-loading');

      var data = new FormData(form);

      /* Renommé en "product_id" : le champ natif "add-to-cart" est aussi lu
         par WC_Form_Handler::add_to_cart_action() (câblé sur 'wp_loaded',
         donc actif même pour un appel admin-ajax.php), ce qui ajoutait
         l'article une deuxième fois en plus de notre propre appel. */
      var addToCartField = form.querySelector('[name="add-to-cart"]');
      data.delete('add-to-cart');
      data.set('product_id', addToCartField ? addToCartField.value : button.value);

      fetch(window.boturea_cart.add_url, { method: 'POST', credentials: 'same-origin', body: data })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          button.disabled = false;
          button.classList.remove('bsp-atc-loading');

          if (!res || res.error) {
            bspShowToast({ ok: false, message: (res && res.message) ? res.message : "Une erreur est survenue." });
            return;
          }

          if (window.jQuery) {
            window.jQuery(document.body).trigger('added_to_cart', [res.fragments, res.cart_hash, window.jQuery(button)]);
          }

          if (window.boturea_show_added) {
            window.boturea_show_added(res);
          }
        })
        .catch(function () {
          button.disabled = false;
          button.classList.remove('bsp-atc-loading');
          bspShowToast({ ok: false, message: t("Impossible d'ajouter au panier. Réessayez.") });
        });
    });
  }

  /* ── Stepper de quantité (+ / −) autour du champ natif WooCommerce ── */
  function initQuantityStepper() {
    document.querySelectorAll('.quantity').forEach(function (wrap) {
      if (wrap.dataset.bspStepper) return;
      var input = wrap.querySelector('input.qty');
      if (!input) return;
      wrap.dataset.bspStepper = '1';

      var minus = document.createElement('button');
      minus.type = 'button';
      minus.className = 'bsp-qty-btn bsp-qty-btn--minus';
      minus.setAttribute('aria-label', t('Diminuer la quantité'));
      minus.textContent = '−';

      var plus = document.createElement('button');
      plus.type = 'button';
      plus.className = 'bsp-qty-btn bsp-qty-btn--plus';
      plus.setAttribute('aria-label', t('Augmenter la quantité'));
      plus.textContent = '+';

      wrap.insertBefore(minus, input);
      wrap.appendChild(plus);

      function step(dir) {
        var min = parseFloat(input.min) || 1;
        var max = input.max !== '' && input.max != null ? parseFloat(input.max) : Infinity;
        var stepVal = parseFloat(input.step) || 1;
        var val = (parseFloat(input.value) || min) + dir * stepVal;
        val = Math.min(max, Math.max(min, val));
        if (val !== parseFloat(input.value)) {
          input.value = val;
          input.dispatchEvent(new Event('change', { bubbles: true }));
        }
      }
      minus.addEventListener('click', function () { step(-1); });
      plus.addEventListener('click', function () { step(1); });
    });
  }

  /* ── Init ──────────────────────────────────────────────── */
  function init() {
    initGallery();            // galerie en premier, pas de dépendance
    initVariationImages();    // écouter WooCommerce avant de créer les swatches
    preselectFromUrl();       // ?attribute_pa_couleur=xxx avant de construire les swatches
    initVariations();         // créer swatches + pills
    initTabs();
    initAjaxAddToCart();
    initQuantityStepper();
    if (window.jQuery) {
      window.jQuery(document.body).on('found_variation reset_data', initQuantityStepper);
    }
    setTimeout(initAttrTable, 200);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

})();

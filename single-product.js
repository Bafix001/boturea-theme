(function() {
  'use strict';

  var colorMap = {
    'noir':'#1d1d1f','noir-mat':'#2a2a2a','gris':'#8e8e93',
    'vert':'#2D4A35','vert-boturea':'#2D4A35','violet':'#7c3aed',
    'violet-clair':'#a78bfa','bleu':'#2563eb','rose':'#ec4899',
    'orange':'#E8A020','beige-sable':'#c8b49a','or-champagne':'#d4af6e',
    'transparent':'transparent','transparent-bleute':'#b3d4e8','transparent-fume':'#9a9a9a',
  };

  function initColorSwatches() {
    var selects = document.querySelectorAll('body.single-product .variations_form select');

    selects.forEach(function(select) {
      if (select.dataset.swatchDone) return;
      select.dataset.swatchDone = '1';

      var options = Array.from(select.options).filter(function(o) { return o.value; });
      if (!options.length) return;

      var td = select.closest('td');
      if (!td) return;

      // Récupérer le nom de l'attribut depuis la ligne WooCommerce
      var tr = select.closest('tr');
      var attrName = 'Couleur';
      if (tr) {
        var labelEl = tr.querySelector('.label label');
        if (labelEl) attrName = labelEl.textContent.trim();
      }

      // Row label style Apple : "Couleur  ·  Choisissez votre coloris"
      var labelRow = document.createElement('div');
      labelRow.className = 'bts-color-label-row';
      labelRow.innerHTML =
        '<span class="bts-attr-name">' + attrName + '</span>' +
        '<span class="bts-attr-sep"> · </span>' +
        '<span class="bts-selected-label">Choisissez votre coloris.</span>';
      td.insertBefore(labelRow, select);
      var selectedLabel = labelRow.querySelector('.bts-selected-label');

      // Swatches
      var swatchWrap = document.createElement('div');
      swatchWrap.className = 'bts-color-swatches';

      options.forEach(function(opt) {
        var slug  = opt.value;
        var label = opt.text.trim();
        var color = colorMap[slug.toLowerCase()] || '#ccc';

        var swatch = document.createElement('button');
        swatch.type = 'button';
        swatch.className = 'bts-color-swatch';
        swatch.title = label;
        swatch.setAttribute('aria-label', label);
        swatch.style.background = slug === 'transparent'
          ? 'linear-gradient(135deg,#fff 50%,#d0d0d0 50%)'
          : color;

        swatch.addEventListener('click', function() {
          swatchWrap.querySelectorAll('.bts-color-swatch').forEach(function(s) {
            s.classList.remove('selected');
          });
          swatch.classList.add('selected');
          select.value = slug;
          if (window.jQuery) jQuery(select).val(slug).trigger('change');
          selectedLabel.textContent = label;
        });

        swatchWrap.appendChild(swatch);
      });

      td.insertBefore(swatchWrap, select);

      // Sync si WooCommerce reset
      select.addEventListener('change', function() {
        swatchWrap.querySelectorAll('.bts-color-swatch').forEach(function(s) {
          s.classList.remove('selected');
        });
        if (select.value) {
          var current = select.options[select.selectedIndex];
          var active = swatchWrap.querySelector('[title="' + current.text.trim() + '"]');
          if (active) active.classList.add('selected');
          selectedLabel.textContent = current.text.trim();
        } else {
          selectedLabel.textContent = 'Choisissez votre coloris.';
        }
      });
    });
  }

  window.addEventListener('load', function() {
    setTimeout(initColorSwatches, 120);
  });
})();
(function($) {
  'use strict';

  function initCart() {
    if (!$('body.woocommerce-cart').length) return;

    $('table.cart tr.cart_item').each(function() {
      var $row = $(this);
      
      // Bouton supprimer
      var $remove = $row.find('.product-remove a.remove');
      if ($remove.length && !$remove.hasClass('bts-styled')) { $remove.addClass('bts-styled'); }

      // Quantité select
      var $input = $row.find('.product-quantity input.qty');
      if ($input.length && !$input.data('bts-done')) {
        $input.data('bts-done', true);
        var cur = parseInt($input.val(), 10) || 1;
        var min = parseInt($input.attr('min'), 10) || 1;
        var max = Math.max(10, parseInt($input.attr('max'), 10) || 10);

        var $sel = $('<select class="bts-apple-qty" aria-label="Quantité"></select>');
        for (var i = min; i <= max; i++) {
          $sel.append('<option value="' + i + '"' + (i === cur ? ' selected' : '') + '>' + i + '</option>');
        }
        $input.before($sel);

        $sel.on('change', function() {
          $input.val($(this).val()).trigger('change');
          $('button[name="update_cart"]').prop('disabled', false).trigger('click');
        });
      }
      $row.find('.bts-apple-meta').remove();
    });

    var $checkout = $('.wc-proceed-to-checkout');
    if ($checkout.length && !$('.bts-apple-checkout-wrap').length) {
      $checkout.wrap('<div class="bts-apple-checkout-wrap"></div>');
    }
    
    // On génère le HTML de la popup
    buildUpsellPopup();
  }

  /* ══ CRÉATION DU HTML DE LA POP-UP ══ */
  function buildUpsellPopup() {
    // Si elle existe déjà dans la page, on ne la recrée pas
    if ($('.bts-popup-overlay').length) return;

    // --- TES RÉGLAGES ---
    var upsellProductID = 123; // Remplace par le VRAI ID du produit (ex: le verre trempé)
    var upsellImage = 'https://boturea.com/wp-content/uploads/2026/05/silicone-liquide-300x300.jpg'; // Met une vraie URL d'image

    var popupHTML = `
      <div class="bts-popup-overlay">
        <div class="bts-popup-content">
          <div class="bts-popup-close">×</div>
          <img src="${upsellImage}" alt="Accessoire recommandé">
          <h3>Complétez votre style</h3>
          <p>La protection d'écran ultra-résistante, indispensable pour protéger votre appareil des chutes.</p>
          <span class="bts-price">CFA 5,000.00</span>
          <div class="bts-popup-actions">
            <a href="?add-to-cart=${upsellProductID}" class="bts-popup-btn-add">Ajouter et continuer</a>
            <button type="button" class="bts-popup-btn-skip">Non merci, passer la commande</button>
          </div>
        </div>
      </div>
    `;

    $('body').append(popupHTML);
  }

  /* ══ INTERCEPTION DES CLICS (Sécurisé hors AJAX) ══ */
  
  // 1. Quand on clique sur le gros bouton "Valider la commande"
  $(document).on('click', '.wc-proceed-to-checkout .checkout-button', function(e) {
    e.preventDefault(); // On bloque l'envoi vers la page commander
    $('.bts-popup-overlay').addClass('bts-active'); // On affiche la popup
  });

  // 2. Quand on clique sur la Croix ou "Non merci"
  $(document).on('click', '.bts-popup-close, .bts-popup-btn-skip', function(e) {
    e.preventDefault();
    $('.bts-popup-overlay').removeClass('bts-active'); // On ferme la popup
    
    // On envoie manuellement le client vers la page de paiement
    window.location.href = '/commander/'; 
  });

  // Initialisation
  $(document).ready(initCart);
  // Re-initialisation après rechargement AJAX du panier par WooCommerce
  $(document).on('updated_cart_totals updated_wc_div', initCart);

})(jQuery);
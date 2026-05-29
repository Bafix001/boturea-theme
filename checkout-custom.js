(function ($) {
  'use strict';

  function initCheckout() {
    if (!$('body.woocommerce-checkout').length) return;
    
    initAccordion();
    fixPlaceholders();
    syncCouponState();
    syncShippingAddressState();
    initShippingCards();
  }

  /* ══ LOGIQUE ACCORDÉON ══ */
  function initAccordion() {
    if ($('.bts-step-section').length) return;

    var $billWrap = $('<div class="bts-step-section active" id="step-billing"></div>');
    $billWrap.append('<div class="bts-step-header"><h3>1. Détails de facturation</h3><span class="bts-edit" style="display:none;">Modifier</span></div>');
    $('.woocommerce-billing-fields').before($billWrap);
    $billWrap.append($('.woocommerce-billing-fields'));
    $billWrap.append('<div class="bts-step-actions"><button type="button" class="bts-next" data-next="step-shipping">Continuer vers l\'expédition</button></div>');

    var $shipWrap = $('<div class="bts-step-section" id="step-shipping"></div>');
    $shipWrap.append('<div class="bts-step-header"><h3>2. Adresse d\'expédition</h3><span class="bts-edit" style="display:none;">Modifier</span></div>');
    $('#step-billing').after($shipWrap);
    $('.woocommerce-additional-fields').appendTo('.woocommerce-shipping-fields');
    $shipWrap.append($('.woocommerce-shipping-fields'));
    $shipWrap.append('<div class="bts-step-actions"><button type="button" class="bts-next" data-next="step-review">Continuer vers le récapitulatif</button></div>');

    $('#order_review_heading').hide();
    var $revWrap = $('<div class="bts-step-section" id="step-review"></div>');
    $revWrap.append('<div class="bts-step-header"><h3>3. Récapitulatif de commande</h3></div>');
    $('#step-shipping').after($revWrap);
    $revWrap.append($('#order_review'));

    $('#step-shipping .woocommerce-shipping-fields, #step-shipping .bts-step-actions').hide();
    $('#step-review #order_review').hide();

    $('form.checkout').on('click', '.bts-next', function(e) {
      e.preventDefault();
      var $current = $(this).closest('.bts-step-section');
      var nextId = $(this).data('next');

      $current.removeClass('active').addClass('completed');
      $current.find('.bts-step-header .bts-edit').fadeIn(200);
      $current.children('div:not(.bts-step-header)').slideUp(300);

      var $next = $('#' + nextId);
      $next.addClass('active').removeClass('completed');
      $next.find('.bts-step-header .bts-edit').hide();
      $next.children('div:not(.bts-step-header)').slideDown(300, function() {
          $('html, body').animate({ scrollTop: $next.offset().top - 40 }, 400);
      });
    });

    $('form.checkout').on('click', '.bts-step-header', function(e) {
      var $current = $(this).closest('.bts-step-section');
      if ($current.hasClass('active')) return;

      $('.bts-step-section.active').removeClass('active').addClass('completed')
        .find('.bts-step-header .bts-edit').fadeIn(200).end()
        .children('div:not(.bts-step-header)').slideUp(300);

      $current.addClass('active').removeClass('completed');
      $current.find('.bts-step-header .bts-edit').hide();
      $current.children('div:not(.bts-step-header)').slideDown(300, function() {
          $('html, body').animate({ scrollTop: $current.offset().top - 40 }, 400);
      });
    });
  }

  function fixPlaceholders() {
    var $phone = $('#billing_phone');
    var $email = $('#billing_email');
    if ($phone.length && !$phone.attr('placeholder')) $phone.attr('placeholder', 'Ex. +229 97 00 00 00');
    if ($email.length && !$email.attr('placeholder')) $email.attr('placeholder', 'vous@exemple.com');
  }

  function syncCouponState() {
    var $toggle = $('.woocommerce-form-coupon-toggle');
    var $form   = $('form.checkout_coupon.woocommerce-form-coupon');
    if ($toggle.length) $toggle.toggleClass('bts-coupon-open', $form.is(':visible'));
  }

  function syncShippingAddressState() {
    var $cb      = $('#ship-to-different-address-checkbox');
    var $fields  = $('.shipping_address');
    if ($cb.length) $fields.toggleClass('bts-is-visible', $cb.is(':checked'));
  }

  /* ══ EXTRACTION DU PRIX ET AFFICHAGE EN BAS ══ */
  function initShippingCards() {
    var $list = $('#shipping_method');
    if (!$list.length) return;

    function refreshSelected() {
      $list.find('li').each(function () {
        var $li    = $(this);
        var $radio = $li.find('input[type="radio"]');
        $li.toggleClass('bts-shipping-selected', $radio.is(':checked'));
      });
      // On lance la fonction qui gère le prix et supprime les ":"
      extractShippingPrice();
    }

    refreshSelected();

    $list.off('click.bts').on('click.bts', 'li', function (e) {
      var $li    = $(this);
      var $radio = $li.find('input[type="radio"]');
      if ($radio.length && !$radio.is(':checked')) {
        $radio.prop('checked', true);
        refreshSelected();
        $(document.body).trigger('update_checkout');
      }
    });
  }

  function extractShippingPrice() {
    // 1. Suppression de la vieille ligne (pour éviter les doublons quand ça rafraîchit)
    $('.bts-custom-shipping-row').remove(); 
    
    var $list = $('#shipping_method');
    if (!$list.length) return;

    // 2. SUPPRESSION SÉCURISÉE DES ":" (Ne détruit pas le HTML du label, touche juste au texte)
    $list.find('label').contents().filter(function() {
      return this.nodeType === 3; // Cible uniquement les noeuds de texte pur
    }).each(function() {
      if (this.textContent.indexOf(':') !== -1) {
        this.textContent = this.textContent.replace(/:/g, '');
      }
    });

    // 3. Récupération du bouton radio coché
    var $checked = $list.find('input:checked');
    if (!$checked.length) {
        $checked = $list.find('input[type="hidden"]');
    }

    // 4. Création de la ligne en bas avec gestion "Gratuit" et "À calculer"
    if ($checked.length) {
        var $label = $checked.closest('li').find('label');
        var $priceSpan = $label.find('.woocommerce-Price-amount');
        
        var priceHtml = '';
        if ($priceSpan.length) {
            // On clone l'élément du prix
            priceHtml = $priceSpan.first().prop('outerHTML');
        } else {
            // On détecte si c'est gratuit ou non défini
            var methodValue = $checked.val() || '';
            var labelText = $label.text().toLowerCase();
            
            if (methodValue.indexOf('free_shipping') !== -1 || methodValue.indexOf('local_pickup') !== -1 || labelText.indexOf('retrait') !== -1) {
                priceHtml = '<span class="woocommerce-Price-amount amount">Gratuit</span>';
            } else {
                priceHtml = '<span class="woocommerce-Price-amount amount" style="font-size:13px; color:var(--muted); font-weight:500;">À calculer</span>';
            }
        }

        // On injecte la ligne juste avant le total
        var $newRow = $('<tr class="bts-custom-shipping-row"><th>Frais d\'expédition</th><td>' + priceHtml + '</td></tr>');
        $('tr.order-total').before($newRow);
    }
  }

  /* ══ ÉVÉNEMENTS GLOBAUX ══ */
  $(document).ready(initCheckout);
  $(document).on('click', '.showcoupon', function () { setTimeout(syncCouponState, 80); });
  $(document).on('change', '#ship-to-different-address-checkbox', function () { setTimeout(syncShippingAddressState, 50); });
  
  // Dès que WooCommerce met à jour le panier (ajax), on relance l'extraction du prix.
  // C'est CA qui empêche la ligne de disparaître dans le vide !
  $(document.body).on('updated_checkout', function () { 
      initShippingCards(); 
  });

})(jQuery);
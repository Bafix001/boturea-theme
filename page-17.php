<?php
/**
 * Template Name: Boturea Home
 */
get_header(); ?>

<section class="bt-hero">
  <div class="bt-left">
    <div class="bt-text">
      <div class="bt-pill"><span class="bt-dot"></span>iPhone, Samsung &amp; plus encore</div>
      <h1 class="bt-title">Protège ce<br>qui <em>compte.</em></h1>
      <p class="bt-sub">Coques MagSafe, protège-écrans et accessoires premium. Livraison rapide à Cotonou. Paiement Mobile Money.</p>
      <div class="bt-actions">
        <a href="<?php echo esc_url(home_url('/boutique/')); ?>" class="bt-btn bt-btn-gold">
          Voir la boutique
          <svg class="bt-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
        <a href="<?php echo esc_url(home_url('/boutique/?cat=coques')); ?>" class="bt-btn bt-btn-ghost">Voir les coques</a>
      </div>
      <div class="bt-badges-row">
        <span class="bt-tag bt-tag-green">✓ Protection certifiée</span>
        <span class="bt-tag bt-tag-gold">MagSafe Compatible</span>
      </div>
      <div class="bt-stats">
        <div><div class="bt-stat-num">28+</div><div class="bt-stat-label">Références<br>disponibles</div></div>
        <div><div class="bt-stat-num">MoMo</div><div class="bt-stat-label">Paiement<br>sécurisé</div></div>
        <div><div class="bt-stat-num">J+1</div><div class="bt-stat-label">Livraison<br>Cotonou</div></div>
      </div>
    </div>
  </div>

  <div class="bt-divider"></div>

  <div class="bt-right">
    <div class="bt-visual">
      <div class="bt-card bt-card-a">
        <div class="bt-card__img-area">
          <img src="https://boturea.com/wp-content/uploads/2026/05/hero-coque-liquide.png" alt="Coque Liquide MagSafe" loading="eager">
        </div>
        <div class="bt-card-label">Coque Liquide · <span class="bt-price">dès 15 000 FCFA</span></div>
      </div>
      <div class="bt-cards-row">
        <div class="bt-card bt-card-b">
          <div class="bt-card__img-area">
            <img src="https://boturea.com/wp-content/uploads/2026/05/hero-coque-silicone.png" alt="Coque Silicone" loading="eager">
          </div>
          <div class="bt-card-label">Silicone · <span class="bt-price">10 000 F</span></div>
        </div>
        <div class="bt-card bt-card-c">
          <div class="bt-card__img-area">
            <img src="https://boturea.com/wp-content/uploads/2026/05/hero-porte-cartes.png" alt="Porte-cartes MagSafe" loading="eager">
          </div>
          <div class="bt-card-label">Porte-cartes · <span class="bt-price">25K F</span></div>
        </div>
      </div>
    </div>
  </div>

  <div class="bt-scroll-hint">
    <span>Défiler</span>
    <div class="bt-scroll-line"></div>
  </div>
</section>


<!-- CATÉGORIES -->
<section class="btr-showcase">
  <div class="btr-showcase__track" id="btr-showcase-track">
    <?php
    $cat_slugs = ['coques-de-telephone','protecteurs-decran','accessoires-iphone'];
    $cat_meta  = [
      'coques-de-telephone'  => ['label'=>'Coques premium', 'sub'=>'Protection ultime et design élégant pour iPhone et Samsung.', 'btn'=>'Voir les coques'],
      'protecteurs-decran'   => ['label'=>'Verres trempés', 'sub'=>'Une armure invisible contre les chocs et les rayures.', 'btn'=>'Protéger mon écran'],
      'accessoires-iphone'   => ['label'=>'Accessoires', 'sub'=>'Chargeurs, porte-cartes et supports magnétiques.', 'btn'=>'Découvrir'],
    ];
    
    $slide_index = 0;
    foreach($cat_slugs as $slug):
      $term = get_term_by('slug', $slug, 'product_cat');
      if(!$term) continue;
      // On demande l'image en taille 'full' pour éviter les pixels sur grand écran
      $tid  = get_term_meta($term->term_id, 'thumbnail_id', true);
      $img  = $tid ? wp_get_attachment_image_url($tid, 'full') : 'https://boturea.com/wp-content/uploads/2026/05/feature-coque-silicone-boturea.jpg'; // Image de secours
      $meta = $cat_meta[$slug] ?? ['label'=>$term->name,'sub'=>'','btn'=>'Découvrir'];
    ?>
    <div class="btr-showcase__slide" data-index="<?php echo $slide_index; ?>">
      <img src="<?php echo esc_url($img); ?>" class="btr-showcase__bg" alt="Background" loading="lazy">
      
      <div class="btr-showcase__overlay"></div>
      
      <div class="btr-showcase__content reveal">
        <span class="btr-eyebrow btr-eyebrow--gold">Nos gammes</span>
        <h2 class="btr-showcase__title"><?php echo esc_html($meta['label']); ?></h2>
        <p class="btr-showcase__desc"><?php echo esc_html($meta['sub']); ?></p>
        <a href="<?php echo esc_url(get_term_link($term)); ?>" class="btr-btn btr-btn--gold"><?php echo esc_html($meta['btn']); ?></a>
      </div>
    </div>
    <?php $slide_index++; endforeach; ?>
  </div>

  <div class="btr-showcase__nav reveal reveal-delay-2">
    <?php
    $slide_index = 0;
    foreach($cat_slugs as $slug):
      $term = get_term_by('slug', $slug, 'product_cat');
      if(!$term) continue;
      $tid  = get_term_meta($term->term_id, 'thumbnail_id', true);
      $img  = $tid ? wp_get_attachment_image_url($tid, 'thumbnail') : 'https://boturea.com/wp-content/uploads/2026/05/feature-coque-silicone-boturea.jpg';
    ?>
    <button class="btr-showcase__thumb <?php echo $slide_index === 0 ? 'active' : ''; ?>" data-target="<?php echo $slide_index; ?>" aria-label="Voir slide <?php echo $slide_index + 1; ?>">
      <img src="<?php echo esc_url($img); ?>" alt="Miniature">
    </button>
    <?php $slide_index++; endforeach; ?>
  </div>
</section>
<!-- BESTSELLERS -->
<section class="btr-bestsellers">
  <div class="btr-bestsellers__inner">
    <div class="btr-section-header btr-section-header--light reveal">
      <span class="btr-eyebrow btr-eyebrow--gold">Nos best-sellers</span>
      <h2 class="btr-section-title btr-section-title--white">Les plus <em>populaires</em></h2>
    </div>
    
    <div class="btr-bestsellers__grid">
      <?php
      $bestsellers = wc_get_products(['limit'=>4,'orderby'=>'popularity','order'=>'DESC','status'=>'publish']);
      $bi = 1;
      foreach($bestsellers as $product):
        $pid = $product->get_id();
        $img = get_the_post_thumbnail_url($pid, 'woocommerce_single');
        $url = get_permalink($pid);
        $badge = $product->is_on_sale() ? '<span class="btr-badge btr-badge--sale">Promo</span>' : '';
      ?>
      <article class="btr-product-card reveal reveal-delay-<?php echo $bi++; ?>">
        <a href="<?php echo esc_url($url); ?>" class="btr-product-card__link" tabindex="-1" aria-hidden="true">
          <div class="btr-product-card__img-wrap">
            <?php if($img): ?>
            <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($product->get_name()); ?>" loading="lazy" class="btr-product-card__img">
            <?php else: ?><div class="btr-product-card__img-placeholder"></div><?php endif; ?>
            <?php echo $badge; ?>
          </div>
        </a>
        <div class="btr-product-card__body">
          <a href="<?php echo esc_url($url); ?>" class="btr-product-card__name"><?php echo esc_html($product->get_name()); ?></a>
          <div class="btr-product-card__price"><?php echo $product->get_price_html(); ?></div>
        </div>
        <div class="btr-product-card__footer">
          <?php woocommerce_template_loop_add_to_cart(['product'=>$product]); ?>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    
    <div class="btr-bestsellers__cta reveal">
      <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="btr-btn btr-btn--gold">
        Voir tout le catalogue
        <svg width="18" height="18" viewBox="0 0 18 18" fill="none"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </a>
    </div>
  </div>
</section>
<!-- FEATURE -->
<section class="btr-feature">
  <div class="btr-feature__inner">
    <div class="btr-feature__media reveal">
      <img src="https://boturea.com/wp-content/uploads/2026/05/feature-coque-silicone-boturea.jpg" alt="Accessoires Boturea" class="btr-feature__img" loading="lazy">
      <div class="btr-feature__deco"></div>
      <!-- Badge flottant -->
      <div class="btr-feature__floating-badge">
        <div>
          <div class="bt-stat-num" style="color:var(--g)">J+1</div>
          <div class="bt-stat-label">Livraison Cotonou</div>
        </div>
        <div style="width:1px;height:36px;background:#eee;"></div>
        <div>
          <div class="bt-stat-num" style="color:var(--gold)">MoMo</div>
          <div class="bt-stat-label">Paiement Mobile</div>
        </div>
      </div>
    </div>
    <div class="btr-feature__content reveal reveal-delay-2">
      <span class="btr-eyebrow">Pourquoi Boturea ?</span>
      <h2 class="btr-feature__title">Protégez votre téléphone<br><em>sans compromis</em> sur le style</h2>
      <p class="btr-feature__desc">Chaque accessoire Boturea est sélectionné pour sa résistance et son design. Livraison J+1 à Cotonou, paiement 100&nbsp;% Mobile Money.</p>
      <ul class="btr-feature__list">
        <?php foreach([
          'Protection certifiée chocs &amp; rayures',
          'Compatible MagSafe — fixation magnétique garantie',
          '28 références disponibles à Cotonou',
          'Retour gratuit sous 7 jours'
        ] as $f): ?>
        <li class="btr-feature__list-item">
          <span class="btr-feature__check"><svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8l3.5 3.5L13 4" stroke="#2D4A35" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
          <?php echo $f; ?>
        </li>
        <?php endforeach; ?>
      </ul>
      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="btr-btn btr-btn--dark">Découvrir nos produits</a>
      </div>
    </div>
  </div>
</section>


<!-- RÉASSURANCE -->
<section class="btr-reassurance">
  <div class="btr-reassurance__inner">
    <div class="btr-reassurance__item reveal">
      <div class="btr-reassurance__icon-wrap">
        <svg class="btr-reassurance__icon" viewBox="0 0 48 48" fill="none"><rect x="2" y="14" width="30" height="20" rx="3" fill="#f5f5f7" stroke="#2D4A35" stroke-width="2"/><path d="M32 20h8l6 8v6h-14V20z" fill="#f5f5f7" stroke="#2D4A35" stroke-width="2" stroke-linejoin="round"/><circle cx="11" cy="36" r="4" fill="#2D4A35"/><circle cx="37" cy="36" r="4" fill="#2D4A35"/><path d="M8 22h14" stroke="#E8A020" stroke-width="2" stroke-linecap="round"/><path d="M5 26h10" stroke="#E8A020" stroke-width="2" stroke-linecap="round"/></svg>
      </div>
      <h3 class="btr-reassurance__title">Livraison J+1</h3>
      <p class="btr-reassurance__desc">Commandez avant 18 h, livré le lendemain à Cotonou.</p>
    </div>
    <div class="btr-reassurance__divider"></div>
    <div class="btr-reassurance__item reveal reveal-delay-2">
      <div class="btr-reassurance__icon-wrap">
        <svg class="btr-reassurance__icon" viewBox="0 0 48 48" fill="none"><rect x="13" y="4" width="22" height="38" rx="4" fill="#f5f5f7" stroke="#2D4A35" stroke-width="2"/><circle cx="24" cy="37" r="2" fill="#2D4A35"/><line x1="19" y1="10" x2="29" y2="10" stroke="#2D4A35" stroke-width="2" stroke-linecap="round"/><text x="24" y="27" text-anchor="middle" font-family="Inter,sans-serif" font-size="13" font-weight="700" fill="#E8A020">₣</text></svg>
      </div>
      <h3 class="btr-reassurance__title">Paiement Mobile Money</h3>
      <p class="btr-reassurance__desc">MTN MoMo &amp; Moov Money acceptés.</p>
    </div>
    <div class="btr-reassurance__divider"></div>
    <div class="btr-reassurance__item reveal reveal-delay-3">
      <div class="btr-reassurance__icon-wrap">
        <svg class="btr-reassurance__icon" viewBox="0 0 48 48" fill="none"><path d="M8 24 C8 13.5 16.5 5 27 5 C37.5 5 46 13.5 46 24 C46 34.5 37.5 43 27 43 C20 43 13.8 39.2 10.5 33.5" stroke="#2D4A35" stroke-width="2.2" stroke-linecap="round" fill="none"/><path d="M2 32 L10.5 33.5 L9 25" stroke="#2D4A35" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" fill="none"/><path d="M19 24l5.5 5.5L34 19" stroke="#E8A020" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </div>
      <h3 class="btr-reassurance__title">Retours sous 7 jours</h3>
      <p class="btr-reassurance__desc">On le reprend sans poser de questions.</p>
    </div>
  </div>
</section>

<?php get_footer(); ?>
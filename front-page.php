<?php
/**
 * Template Name: Boturea Home
 * Template Post Type: page
 * Description: Modern homepage for Boturea e-commerce
 */

get_header(); ?>

<!-- ════════════════════════════════════════════════════════════
     HERO SECTION — Vidéo plein écran + texte centré
     ════════════════════════════════════════════════════════════ -->
<section class="bt-hero bt-hero--video">

  <!-- Vidéo de fond -->
  <video class="bt-hero__video"
         autoplay muted loop playsinline
         preload="metadata"
         poster="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/videos/hero-poster.jpg' ); ?>">
    <source src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/videos/hero-video.mp4' ); ?>" type="video/mp4" />
  </video>

  <!-- Overlay sombre pour la lisibilité -->
  <div class="bt-hero__overlay"></div>

  <!-- Contenu centré -->
  <div class="bt-hero__content">

    <!-- Pill / Badge -->
    <div class="bt-pill">
      <span class="bt-dot"></span>
      iPhone, Samsung &amp; plus encore
    </div>

    <!-- Main Title -->
    <h1 class="bt-title">
      Protège ce qui <em>compte.</em>
    </h1>

    <!-- Subtitle -->
    <p class="bt-sub">
      Coques MagSafe, protège-écrans et accessoires premium. Livraison rapide à Cotonou. Paiement Mobile Money.
    </p>

    <!-- Call-to-Action Buttons -->
    <div class="bt-actions">
      <a href="<?php echo esc_url(boturea_shop_url()); ?>" class="bt-btn bt-btn-gold">
        Voir la boutique
        <svg class="bt-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <path d="M5 12h14M12 5l7 7-7 7" />
        </svg>
      </a>
      <a href="<?php echo esc_url(boturea_cat_url('coques-de-telephone')); ?>" class="bt-btn bt-btn-ghost">
        Voir les coques
      </a>
    </div>

    <!-- Trust Badges -->
    <div class="bt-badges-row">
      <span class="bt-tag bt-tag-green">✓ Protection certifiée</span>
      <span class="bt-tag bt-tag-gold">MagSafe Compatible</span>
    </div>
  </div>

  <!-- Barre du bas : stats + paiements (discrète) -->
  <div class="bt-hero__bottom">

    <!-- Stats -->
    <div class="bt-stats">
      <div class="bt-stat-item">
        <div class="bt-stat-icon">
          <svg viewBox="0 0 20 20" fill="none" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
            <path d="M10 2l1.8 5.5H18l-4.6 3.4 1.8 5.5L10 13l-5.2 3.4 1.8-5.5L2 7.5h6.2z"/>
          </svg>
        </div>
        <div class="bt-stat-num">28+</div>
        <div class="bt-stat-label">Produits premium</div>
      </div>

      <div class="bt-stat-sep"></div>

      <div class="bt-stat-item">
        <div class="bt-stat-icon">
          <svg viewBox="0 0 20 20" fill="none" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 8h10l2.5 3.5V14H3V8z"/><path d="M1 5h12"/><circle cx="6" cy="16" r="1.2"/><circle cx="14" cy="16" r="1.2"/>
          </svg>
        </div>
        <div class="bt-stat-num">Rapide</div>
        <div class="bt-stat-label">Livraison express</div>
      </div>

      <div class="bt-stat-sep"></div>

      <div class="bt-stat-item">
        <div class="bt-stat-icon">
          <svg viewBox="0 0 20 20" fill="none" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
            <path d="M10 2l1.5 4.5H16l-3.8 2.8 1.5 4.5L10 11l-3.7 2.8 1.5-4.5L4 6.5h4.5z"/><path d="M10 18v-5"/>
          </svg>
        </div>
        <div class="bt-stat-num">30j</div>
        <div class="bt-stat-label">Satisfait ou remboursé</div>
      </div>
    </div>

    <!-- Paiements sécurisés -->
    <div class="bt-payments">
      <div class="bt-payments__header">
        <svg viewBox="0 0 16 16" fill="none" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
          <rect x="2" y="7" width="12" height="8" rx="1.5"/>
          <path d="M5 7V5a3 3 0 0 1 6 0v2"/>
          <circle cx="8" cy="11" r="1" fill="currentColor" stroke="none"/>
        </svg>
        Paiement 100% sécurisé · SSL 3D Secure
      </div>
      <div class="bt-payments__icons">
        <span class="bt-pay bt-pay--visa">VISA</span>
        <span class="bt-pay bt-pay--mc">
          <span class="bt-pay-mc-left"></span><span class="bt-pay-mc-right"></span>
        </span>
        <span class="bt-pay bt-pay--amex">AMEX</span>
        <span class="bt-pay bt-pay--apple">⬛ Pay</span>
        <span class="bt-pay bt-pay--momo">MoMo</span>
        <span class="bt-pay bt-pay--moov">Moov</span>
      </div>
    </div>
  </div>

  <!-- Scroll Indicator -->
  <div class="bt-scroll-hint">
    <span>Défiler</span>
    <div class="bt-scroll-line"></div>
  </div>
</section>

<!-- ════════════════════════════════════════════════════════════
     SHOWCASE — Slider GSAP (timed-cards style)
     ════════════════════════════════════════════════════════════ -->
<?php
$bts_cats = [
  'coques-de-telephone' => ['place'=>'Coques MagSafe','title'=>'COQUES','title2'=>'PREMIUM','desc'=>'Protection ultime et design élégant pour iPhone & Samsung. Compatibilité MagSafe garantie.','btn'=>'Voir les coques','fallback'=>get_stylesheet_directory_uri().'/assets/images/scrolly/coque.avif'],
  'accessoires-iphone'  => ['place'=>'Accessoires premium','title'=>'ACCESSOIRES','title2'=>'ESSENTIELS','desc'=>'Verres trempés 9H, porte-cartes et accessoires premium pour iPhone et Samsung. Choisissez votre modèle sur la fiche produit.','btn'=>'Découvrir','fallback'=>get_stylesheet_directory_uri().'/assets/images/scrolly/porte-carte.avif'],
];
// Ces textes sont injectés dans des données JS (animation au défilement) :
// TranslatePress ne les voit pas, on choisit donc la langue ici.
if ( function_exists( 'boturea_is_en' ) && boturea_is_en() ) {
  $bts_cats['coques-de-telephone'] = array_merge( $bts_cats['coques-de-telephone'], [
    'place' => 'MagSafe cases', 'title' => 'CASES', 'title2' => 'PREMIUM',
    'desc'  => 'Ultimate protection and elegant design for iPhone & Samsung. MagSafe compatibility guaranteed.',
    'btn'   => 'View cases',
  ] );
  $bts_cats['accessoires-iphone'] = array_merge( $bts_cats['accessoires-iphone'], [
    'place' => 'Premium accessories', 'title' => 'ACCESSORIES', 'title2' => 'ESSENTIALS',
    'desc'  => '9H tempered glass, card holders and premium accessories for iPhone and Samsung. Choose your model on the product page.',
    'btn'   => 'Discover',
  ] );
}
$bts_data = [];
foreach ($bts_cats as $slug => $m) {
  $term = get_term_by('slug', $slug, 'product_cat');
  $url  = $term ? get_term_link($term) : home_url('/boutique/');
  /* Utiliser uniquement l'image définie, pas celle de WooCommerce */
  $bts_data[] = ['place'=>$m['place'],'title'=>$m['title'],'title2'=>$m['title2'],'description'=>$m['desc'],'image'=>$m['fallback'],'url'=>$url,'btn'=>$m['btn']];
}
?>

<section class="bts-section" id="bts-section">
  <div class="bts-indicator"></div>
  <div id="bts-demo"></div>

  <div class="bts-details" id="bts-details-even">
    <div class="bts-place-box"><div class="bts-text"></div></div>
    <div class="bts-title-box-1"><div class="bts-title-1"></div></div>
    <div class="bts-title-box-2"><div class="bts-title-2"></div></div>
    <div class="bts-desc"></div>
    <div class="bts-cta"><a class="bts-discover" href="" id="bts-link-even">Voir les produits →</a></div>
  </div>

  <div class="bts-details" id="bts-details-odd">
    <div class="bts-place-box"><div class="bts-text"></div></div>
    <div class="bts-title-box-1"><div class="bts-title-1"></div></div>
    <div class="bts-title-box-2"><div class="bts-title-2"></div></div>
    <div class="bts-desc"></div>
    <div class="bts-cta"><a class="bts-discover" href="" id="bts-link-odd">Voir les produits →</a></div>
  </div>

  <div class="bts-pagination" id="bts-pagination">
    <div class="bts-arrow bts-arrow-left" id="bts-arrow-left">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
      </svg>
    </div>
    <div class="bts-arrow bts-arrow-right" id="bts-arrow-right">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
      </svg>
    </div>
    <div class="bts-progress-sub-container">
      <div class="bts-progress-sub-background">
        <div class="bts-progress-sub-foreground"></div>
      </div>
    </div>
    <div class="bts-slide-numbers" id="bts-slide-numbers"></div>
  </div>

  <div class="bts-cover"></div>
</section>
<script>var btsData=<?php echo json_encode($bts_data,JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE); ?>;</script>

<!-- ════════════════════════════════════════════════════════════
     COLLECTIONS — Grille style rhinoshield
     ════════════════════════════════════════════════════════════ -->
<section class="btr-collections">

  <div class="btr-collections__head">
    <h2 class="btr-collections__title">Nos Collections</h2>
    <div class="btr-collections__nav">
      <a href="<?php echo esc_url(home_url('/nos-collections/')); ?>" class="btr-collections__all">Voir plus</a>
    </div>
  </div>

  <div class="btr-collections__grid">
    <?php
    $collections = [
      [
        'name' => 'Coques Silicone',
        'sub'  => 'MagSafe · iPhone 16 & 17',
        'url'  => boturea_cat_url('coques-de-telephone'),
        'bg'   => '#edf3ef',
        'sku'  => 'BOT-COQ-SIL-IP16',
      ],
      [
        'name' => 'Silicone Liquide',
        'sub'  => 'Toucher velours · Premium',
        'url'  => boturea_cat_url('coques-de-telephone'),
        'bg'   => '#f0ecf5',
        'sku'  => 'BOT-COQ-LIQ-IP16P',
      ],
      [
        'name' => 'Transparente',
        'sub'  => 'Anti-jaunissement · MagSafe',
        'url'  => boturea_cat_url('coques-de-telephone'),
        'bg'   => '#f5f0ec',
        'sku'  => 'BOT-COQ-TRP-IP16',
      ],
      [
        'name' => 'Verres trempés',
        'sub'  => 'Protection 9H · iPhone & Samsung',
        'url'  => boturea_cat_url('accessoires-iphone'),
        'bg'   => '#ecf0f5',
        'sku'  => 'BOT-VER-IP16',
      ],
      [
        'name' => 'Accessoires',
        'sub'  => 'Verres trempés & porte-cartes',
        'url'  => boturea_cat_url('accessoires-iphone'),
        'bg'   => '#f5ecec',
        'sku'  => 'BOT-PC-TISSAGE-001',
      ],
    ];

    foreach ($collections as $col) :
      $pid = wc_get_product_id_by_sku($col['sku']);
      $img = $pid ? get_the_post_thumbnail_url($pid, 'woocommerce_single') : '';
    ?>
    <a class="btr-col-card" href="<?php echo esc_url($col['url']); ?>">
      <div class="btr-col-card__info">
        <span class="btr-col-card__name"><?php echo esc_html($col['name']); ?></span>
        <span class="btr-col-card__sub"><?php echo esc_html($col['sub']); ?></span>
      </div>
      <div class="btr-col-card__img" style="background:<?php echo esc_attr($col['bg']); ?>;">
        <?php if ($img) : ?>
          <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($col['name']); ?>" loading="lazy" />
        <?php endif; ?>
      </div>
      <span class="btr-col-card__cta">
        Découvrir
        <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
      </span>
    </a>
    <?php endforeach; ?>
  </div>

</section>

<!-- ════════════════════════════════════════════════════════════
     DESIGN COLLECTIONS — Placeholders (remplacer img par vraie URL)
     ════════════════════════════════════════════════════════════ -->
<section class="btr-design-cols">

  <div class="btr-design-cols__head">
    <h2 class="btr-design-cols__title">Collections de Design</h2>
    <div class="btr-design-cols__nav">
      <a href="<?php echo esc_url(home_url('/collections-design/')); ?>" class="btr-design-cols__pill">Voir plus</a>
    </div>
  </div>

  <div class="btr-design-cols__grid" id="btr-dc-grid">
    <?php
    /* ── Collections de design — remplacer 'img' par l'URL réelle quand dispo ── */
    $design_collections = [
      [
        'name'  => 'Naruto Shippuden',
        'img'   => get_stylesheet_directory_uri() . '/assets/images/design/naruto.webp',
        'color' => '#FF6B35',
        'emoji' => '🍥',
      ],
      [
        'name'  => 'Marvel',
        'img'   => get_stylesheet_directory_uri() . '/assets/images/design/marvel.jpg',
        'color' => '#E30000',
        'emoji' => '⚡',
      ],
      [
        'name'  => 'One Piece',
        'img'   => get_stylesheet_directory_uri() . '/assets/images/design/one-piece.webp',
        'color' => '#1A1A2E',
        'emoji' => '☠️',
      ],
      [
        'name'  => 'Dragon Ball',
        'img'   => get_stylesheet_directory_uri() . '/assets/images/design/dragon-ball.webp',
        'color' => '#F5A623',
        'emoji' => '🐉',
      ],
      [
        'name'  => 'Nature & Fleurs',
        'img'   => get_stylesheet_directory_uri() . '/assets/images/design/fleur.avif',
        'color' => '#2D4A35',
        'emoji' => '🌿',
      ],
      [
        'name'  => 'Minimaliste',
        'img'   => get_stylesheet_directory_uri() . '/assets/images/design/minimaliste.jpg',
        'color' => '#1d1d1f',
        'emoji' => '◼',
      ],
      [
        'name'  => 'Sport',
        'img'   => '',
        'color' => '#0057B7',
        'emoji' => '⚽',
      ],
      [
        'name'  => 'Vintage',
        'img'   => '',
        'color' => '#8B4513',
        'emoji' => '📷',
      ],
    ];

    foreach ($design_collections as $col) : ?>
    <a class="btr-dc-card" href="<?php echo esc_url(home_url('/collections-design/')); ?>">

      <!-- Nom au-dessus (comme rhinoshield) -->
      <div class="btr-dc-card__label">
        <?php echo esc_html($col['name']); ?>
      </div>

      <!-- Image ou placeholder coloré -->
      <div class="btr-dc-card__img"
           style="background: <?php echo esc_attr($col['color']); ?>;">
        <?php if (!empty($col['img'])) : ?>
          <img src="<?php echo esc_url($col['img']); ?>"
               alt="<?php echo esc_attr($col['name']); ?>"
               loading="lazy" />
        <?php else : ?>
          <!-- Placeholder : sera remplacé par la vraie image -->
          <div class="btr-dc-placeholder">
            <span class="btr-dc-placeholder__emoji"><?php echo $col['emoji']; ?></span>
            <span class="btr-dc-placeholder__text">Image à venir</span>
          </div>
        <?php endif; ?>
      </div>

    </a>
    <?php endforeach; ?>
  </div>

</section>

<!-- ════════════════════════════════════════════════════════════
     TICKER — Séparateur animé
     ════════════════════════════════════════════════════════════ -->
<div class="btr-ticker" aria-hidden="true">
  <div class="btr-ticker__track">
    <?php
    $items = [
      ['icon' => '★', 'text' => '28+ Produits premium'],
      ['icon' => '✦', 'text' => 'Compatible MagSafe'],
      ['icon' => '★', 'text' => 'Livraison rapide & express'],
      ['icon' => '★', 'text' => 'Paiement 100% sécurisé'],
      ['icon' => '✦', 'text' => 'Protection certifiée 9H'],
      ['icon' => '★', 'text' => 'Garantie 2 ans'],
      ['icon' => '✦', 'text' => 'Silicone MagSafe premium'],
    ];
    // Double pour la boucle infinie
    $all = array_merge($items, $items);
    foreach ($all as $item) :
    ?>
    <span class="btr-ticker__item">
      <em><?php echo $item['icon']; ?></em>
      <?php echo esc_html($item['text']); ?>
    </span>
    <?php endforeach; ?>
  </div>
</div>

<!-- ════════════════════════════════════════════════════════════
     BEST-SELLERS — Style rhinoshield (blanc, minimal)
     ════════════════════════════════════════════════════════════ -->
<section class="btr-bestsellers">
  <div class="btr-bestsellers__inner">

    <div class="btr-bs-head">
      <div>
        <span class="btr-bs-eyebrow">✦ Les plus populaires</span>
        <h2 class="btr-bs-title">Best-Sellers</h2>
      </div>
      <div class="btr-bs-head-right">
        <div class="btr-bs-pulse-dot"></div>
        <span class="btr-bs-live">Mis à jour en temps réel</span>
      </div>
    </div>

    <div class="btr-bs-grid">
      <?php
      // Collections de Design écartées ici aussi (produits sans vraies
      // photos pour l'instant) — cf. page-best-sellers.php, même règle.
      // Les produits design sont rangés dans les SOUS-catégories (Vintage,
      // Sport, Animé & Manga…), pas directement dans "collections-de-design" :
      // has_term() ne remonte pas la hiérarchie tout seul, il faut donc
      // aussi lister les enfants de cette catégorie.
      $bs_design_cat_ids = [];
      $bs_design_parent  = get_term_by( 'slug', 'collections-de-design', 'product_cat' );
      if ( $bs_design_parent ) {
        $bs_design_cat_ids[] = $bs_design_parent->term_id;
        $bs_design_children  = get_term_children( $bs_design_parent->term_id, 'product_cat' );
        if ( ! is_wp_error( $bs_design_children ) ) {
          $bs_design_cat_ids = array_merge( $bs_design_cat_ids, $bs_design_children );
        }
      }

      // Exclusion faite directement dans la requête (au niveau base de
      // données) plutôt qu'en filtrant après coup un lot limité de
      // candidats — avec ~24 produits design sur le site, un simple lot
      // de "20 plus populaires" pouvait être entièrement composé de
      // produits design et ne laisser aucun candidat valide.
      $bs_query_args = [
        'limit'   => 4,
        'orderby' => 'popularity',
        'order'   => 'DESC',
        'status'  => 'publish',
      ];
      if ( $bs_design_cat_ids ) {
        $bs_query_args['tax_query'] = [[
          'taxonomy' => 'product_cat',
          'field'    => 'term_id',
          'terms'    => $bs_design_cat_ids,
          'operator' => 'NOT IN',
        ]];
      }
      $bestsellers = wc_get_products( $bs_query_args );
      $rank_labels = ['🔥 N°1', '⭐ N°2', '✦ N°3', '✦ N°4'];
      $bi = 0;
      foreach ($bestsellers as $product) :
        $pid   = $product->get_id();
        $img   = get_the_post_thumbnail_url($pid, 'woocommerce_single');
        $url   = get_permalink($pid);
        $rank  = $rank_labels[$bi] ?? ('N°' . ($bi+1));
        $delay = $bi * 0.12;
      ?>
      <article class="btr-bs-card btr-bs-card--rank-<?php echo $bi+1; ?> reveal"
               style="animation-delay:<?php echo $delay; ?>s">

        <!-- Badge rang -->
        <span class="btr-bs-rank"><?php echo $rank; ?></span>

        <!-- Numéro en grand en fond -->
        <span class="btr-bs-rank-bg"><?php echo $bi+1; ?></span>

        <!-- Effet shimmer -->
        <div class="btr-bs-shimmer"></div>

        <a href="<?php echo esc_url($url); ?>" class="btr-bs-card__link">
          <div class="btr-bs-card__img">
            <?php if ($img) : ?>
              <img src="<?php echo esc_url($img); ?>"
                   alt="<?php echo esc_attr($product->get_name()); ?>"
                   loading="lazy" />
            <?php endif; ?>
          </div>
        </a>

        <div class="btr-bs-card__body">
          <a href="<?php echo esc_url($url); ?>" class="btr-bs-card__name">
            <?php echo esc_html($product->get_name()); ?>
          </a>
          <div class="btr-bs-card__price"><?php echo $product->get_price_html(); ?></div>
          <?php woocommerce_template_loop_add_to_cart(['product' => $product]); ?>
        </div>

      </article>
      <?php $bi++; endforeach; ?>
    </div>


    <div class="btr-bs-cta">
      <a href="<?php echo esc_url(boturea_shop_url()); ?>">
        Voir tout le catalogue
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M5 12h14M12 5l7 7-7 7"/>
        </svg>
      </a>
    </div>

  </div>
</section>

<!-- Séparateur -->
<div class="btr-divider-wave" aria-hidden="true">
  <svg viewBox="0 0 1440 72" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M0,40 C240,80 480,0 720,40 C960,80 1200,0 1440,40 L1440,72 L0,72 Z" fill="var(--gray)"/>
  </svg>
  <div class="btr-divider-wave__line">
    <span></span>
    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M12 2l2.4 7.4H22l-6.2 4.5 2.4 7.4L12 17l-6.2 4.3 2.4-7.4L2 9.4h7.6z" fill="var(--gold)" opacity=".9"/>
    </svg>
    <span></span>
  </div>
</div>

<!-- ════════════════════════════════════════════════════════════
     À PROPOS — Split editorial (blanc, différent du showcase)
     ════════════════════════════════════════════════════════════ -->
<section class="btr-about">

  <!-- Gauche : vidéo plein hauteur -->
  <div class="btr-about__visual reveal">
    <video autoplay muted loop playsinline style="width:100%;height:100%;object-fit:cover;display:block;">
      <source src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/collections/coque-accessoire.mp4' ); ?>" type="video/mp4" />
    </video>

    <!-- Badge flottant sur l'image -->
    <div class="btr-about__badge">
      <div class="btr-about__badge-item">
        <span class="btr-about__badge-num">28+</span>
        <span class="btr-about__badge-text">Références premium</span>
      </div>
      <div class="btr-about__badge-sep"></div>
      <div class="btr-about__badge-item">
        <span class="btr-about__badge-num" style="color:var(--gold)">Rapide</span>
        <span class="btr-about__badge-text">Livraison express</span>
      </div>
    </div>
  </div>

  <!-- Droite : contenu + boutons À propos -->
  <div class="btr-about__content reveal reveal-delay-2">

    <div class="btr-about__eyebrow">
      <span class="btr-about__dot"></span>
      À propos de nous
    </div>

    <h2 class="btr-about__title">
      Protégez votre téléphone<br /><em>sans compromis</em> sur le style
    </h2>

    <p class="btr-about__desc">
      Chaque accessoire Boturea est sélectionné pour sa résistance et son design. Livraison J+1 à Cotonou, paiement 100&nbsp;% Mobile Money.
    </p>

    <ul class="btr-about__list">
      <?php foreach ([
        'Protection certifiée chocs &amp; rayures',
        'Compatible MagSafe — fixation magnétique garantie',
        '28 références disponibles à Cotonou',
      ] as $item) : ?>
      <li class="btr-about__list-item">
        <span class="btr-about__check">
          <svg width="12" height="12" viewBox="0 0 16 16" fill="none">
            <path d="M3 8l3.5 3.5L13 4" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </span>
        <?php echo $item; ?>
      </li>
      <?php endforeach; ?>
    </ul>

    <!-- Boutons À propos -->
    <div class="btr-about__btns">
      <a href="<?php echo esc_url(home_url('/a-propos/')); ?>" class="btr-about__btn btr-about__btn--primary">
        Notre histoire
      </a>
      <a href="<?php echo esc_url(home_url('/a-propos/#valeurs')); ?>" class="btr-about__btn btr-about__btn--outline">
        Nos valeurs
      </a>
      <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btr-about__btn btr-about__btn--text">
        Nous contacter →
      </a>
    </div>

  </div>
</section>

<!-- Espace réservé pour la prochaine section (à venir) -->

<?php get_footer();

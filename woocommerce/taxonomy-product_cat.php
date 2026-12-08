<?php
/**
 * Page catégorie produit — grille façon BURGA
 */
defined( 'ABSPATH' ) || exit;

get_header();

$cat   = get_queried_object();
$name  = $cat ? $cat->name : get_bloginfo( 'name' );
$desc  = $cat ? $cat->description : '';
$count = $cat ? $cat->count : 0;

// Bannières locales — priorité sur l'image WooCommerce
$local_banners = [
    'coques-de-telephone' => get_stylesheet_directory_uri() . '/assets/images/banniere/banniere-coque.jpg',
    'accessoires-iphone'  => get_stylesheet_directory_uri() . '/assets/images/banniere/banniere-acceuille.jpg',
    'protecteurs-decran'  => get_stylesheet_directory_uri() . '/assets/images/banniere/banniere-verre-trempe.jpg',
];

if ( $cat && isset( $local_banners[ $cat->slug ] ) ) {
    $bg_img = $local_banners[ $cat->slug ];
} else {
    $thumb_id = $cat ? get_term_meta( $cat->term_id, 'thumbnail_id', true ) : 0;
    $bg_img   = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'full' ) : '';
}

// ── Filtres disponibles, calculés à partir des vrais produits de cette catégorie ──
$modeles = $cat ? boturea_category_available_terms( $cat->term_id, 'pa_modele' ) : [];
usort( $modeles, function ( $a, $b ) { return strnatcasecmp( $a->name, $b->name ); } );

$type_slugs = [ 'rigide', 'silicone-liquide', 'transparente' ];
$type_labels = [ 'rigide' => 'Rigide (MagSafe)', 'silicone-liquide' => 'Liquide (MagSafe)', 'transparente' => 'Transparente (MagSafe)' ];
$types = $cat ? boturea_category_available_terms( $cat->term_id, 'product_tag', $type_slugs ) : [];

$couleurs = $cat ? boturea_category_available_terms( $cat->term_id, 'pa_couleur' ) : [];
usort( $couleurs, function ( $a, $b ) { return strnatcasecmp( $a->name, $b->name ); } );

$selected_modele  = isset( $_GET['modele'] ) ? sanitize_title( wp_unslash( $_GET['modele'] ) ) : '';
$selected_type    = isset( $_GET['type'] ) ? sanitize_title( wp_unslash( $_GET['type'] ) ) : '';
$selected_couleurs = isset( $_GET['couleur'] ) ? array_map( 'sanitize_title', (array) wp_unslash( $_GET['couleur'] ) ) : [];
$active_filters_count = ( $selected_modele ? 1 : 0 ) + ( $selected_type ? 1 : 0 ) + count( $selected_couleurs );

// ── Boutons de marque (iPhone / Samsung) : déduits du début du slug des
// modèles présents dans la catégorie. Affichés seulement s'il y a au moins
// 2 marques. Le filtre lui-même est appliqué dans functions.php (pre_get_posts).
$brands = array_filter( boturea_brand_labels(), function ( $brand ) use ( $modeles ) {
    foreach ( $modeles as $m ) {
        if ( 0 === strpos( $m->slug, $brand . '-' ) ) return true;
    }
    return false;
}, ARRAY_FILTER_USE_KEY );
$selected_marque = isset( $_GET['marque'] ) ? sanitize_key( wp_unslash( $_GET['marque'] ) ) : '';
if ( ! isset( $brands[ $selected_marque ] ) ) $selected_marque = '';
if ( $selected_marque ) {
    // Le menu « Modèle » ne propose plus que les modèles de la marque choisie.
    $modeles = array_values( array_filter( $modeles, function ( $m ) use ( $selected_marque ) {
        return 0 === strpos( $m->slug, $selected_marque . '-' );
    } ) );
}
?>

<div class="bpl-wrap bcat-page">

  <!-- ── Hero catégorie ── -->
  <div class="bcat-hero" <?php if ( $bg_img ) : ?>style="--bcat-bg: url('<?php echo esc_url( $bg_img ); ?>')"<?php endif; ?>>
    <?php if ( ! $bg_img ) : ?><div class="bcat-hero__gradient"></div><?php endif; ?>
    <div class="bcat-hero__overlay"></div>
    <div class="bcat-hero__content">
      <span class="bcat-hero__eyebrow">Nos produits</span>
      <h1 class="bcat-hero__title"><?php echo esc_html( $name ); ?></h1>
      <?php if ( $desc ) : ?>
        <p class="bcat-hero__desc"><?php echo esc_html( $desc ); ?></p>
      <?php endif; ?>
    </div>
  </div>

  <?php if ( $cat && 'accessoires-iphone' === $cat->slug ) :
    // ── Page "Accessoires" : 2 bandeaux horizontaux avec argumentaire ──
    // get_page_by_path() ignore le statut : en cas de doublon (ex: un ancien
    // produit à la corbeille avec le même slug), il peut renvoyer la mauvaise
    // version. On force explicitement le statut "publish".
    $bacc_find_product = function ( $slug ) {
        $found = get_posts( [
            'name'           => $slug,
            'post_type'      => 'product',
            'post_status'    => 'publish',
            'posts_per_page' => 1,
        ] );
        return $found ? $found[0] : null;
    };
    $porte_cartes = $bacc_find_product( 'porte-cartes-en-tissage-avec-magsafe-pour-iphone' );
    // Le protège-écran renvoie vers la page catégorie (pas une fiche produit précise) :
    // la fiche produit n'a plus de sélecteur de modèle, donc c'est la page catégorie,
    // avec son filtre "Modèle", qui permet au client de choisir son téléphone.
    $verre_cat = get_term_by( 'slug', 'protecteurs-decran', 'product_cat' );

    $features = [];
    if ( $porte_cartes ) {
      $features[] = [
        'img'     => get_stylesheet_directory_uri() . '/assets/images/banniere/banniere-porte-carte.jpg',
        'eyebrow' => 'Choisissez votre couleur',
        'title'   => 'Porte-cartes MagSafe',
        'text'    => "Fini le portefeuille encombrant : le porte-cartes se fixe directement au dos de l'iPhone grâce à l'aimant MagSafe et garde vos cartes et votre argent toujours à portée de main. Tissage résistant, look minimaliste, une seule chose à emporter en sortant.",
        'points'  => [ 'Fixation MagSafe puissante et stable', 'Tissage résistant, look premium et minimaliste', 'Jusqu\'à 3 cartes glissées facilement' ],
        'url'     => get_permalink( $porte_cartes->ID ),
      ];
    }
    if ( $verre_cat ) {
      $features[] = [
        'img'     => get_stylesheet_directory_uri() . '/assets/images/banniere/banniere-verre-trempe.jpg',
        'eyebrow' => 'Choisissez votre modèle',
        'title'   => 'Protège-écran en verre trempé',
        'text'    => "Un écran fissuré, ça n'arrive pas qu'aux autres. Le verre trempé absorbe les chocs et résiste aux rayures du quotidien (clés, sable, trottoir) tout en restant invisible : transparence totale, tactile fluide, et compatible reconnaissance faciale.",
        'points'  => [ 'Dureté 9H, résiste aux rayures et aux chocs', 'Transparence HD, ne dénature pas l\'écran', 'Pose sans bulle, découpe adaptée à chaque modèle' ],
        'url'     => get_term_link( $verre_cat ),
      ];
    }
  ?>
  <div class="bacc-features">
    <?php foreach ( $features as $f ) : ?>
    <div class="bacc-feature">
      <div class="bacc-feature__img">
        <img src="<?php echo esc_url( $f['img'] ); ?>" alt="<?php echo esc_attr( $f['title'] ); ?>" loading="lazy" />
      </div>
      <div class="bacc-feature__content">
        <span class="bacc-feature__eyebrow"><?php echo esc_html( $f['eyebrow'] ); ?></span>
        <h2 class="bacc-feature__title"><?php echo esc_html( $f['title'] ); ?></h2>
        <p class="bacc-feature__text"><?php echo esc_html( $f['text'] ); ?></p>
        <ul class="bacc-feature__points">
          <?php foreach ( $f['points'] as $point ) : ?>
          <li>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>
            <?php echo esc_html( $point ); ?>
          </li>
          <?php endforeach; ?>
        </ul>
        <a href="<?php echo esc_url( $f['url'] ); ?>" class="bacc-feature__cta">
          Découvrir
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php else : ?>

  <!-- ── Toolbar ──
       IMPORTANT : woocommerce_catalog_ordering() affiche son PROPRE
       <form>. Il ne doit jamais se retrouver imbriqué dans le nôtre —
       un <form> dans un <form> est invalide, le navigateur "casse"
       l'imbrication (même bug déjà rencontré avec le coupon du
       checkout), et un champ caché que WooCommerce y ajoute pour
       préserver "modele"/"type" (avec l'ancienne valeur) finissait par
       écraser silencieusement notre propre sélection à chaque nouvelle
       soumission — le filtre restait bloqué sur le premier choix. Les
       deux formulaires sont donc de vrais frères, jamais l'un dans
       l'autre. -->
  <?php if ( count( $brands ) > 1 ) : $brand_base = get_term_link( $cat ); ?>
  <nav class="bcat-brands" aria-label="Marque">
    <a href="<?php echo esc_url( $brand_base ); ?>" class="bcat-brand<?php echo $selected_marque ? '' : ' is-active'; ?>">Tous</a>
    <?php foreach ( $brands as $brand => $label ) : ?>
      <a href="<?php echo esc_url( add_query_arg( 'marque', $brand, $brand_base ) ); ?>"
         class="bcat-brand<?php echo $selected_marque === $brand ? ' is-active' : ''; ?>"
         <?php echo $selected_marque === $brand ? 'aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?></a>
    <?php endforeach; ?>
  </nav>
  <?php endif; ?>

  <div class="bpl-toolbar bpl-toolbar--filters">
    <span class="bpl-count">
      <?php woocommerce_result_count(); ?>
    </span>

    <div class="bpl-toolbar__controls">

      <form class="bpl-toolbar__filters-form" method="get">
        <?php if ( isset( $_GET['orderby'] ) ) : ?>
          <input type="hidden" name="orderby" value="<?php echo esc_attr( wp_unslash( $_GET['orderby'] ) ); ?>" />
        <?php endif; ?>
        <?php if ( $selected_marque ) : ?>
          <input type="hidden" name="marque" value="<?php echo esc_attr( $selected_marque ); ?>" />
        <?php endif; ?>

        <?php if ( ! empty( $modeles ) ) : ?>
        <div class="bpl-select-wrap">
          <select name="modele" class="bpl-filter-select" onchange="this.form.submit()">
            <option value="">Tous les modèles</option>
            <?php foreach ( $modeles as $m ) : ?>
              <option value="<?php echo esc_attr( $m->slug ); ?>" <?php selected( $selected_modele, $m->slug ); ?>><?php echo esc_html( $m->name ); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <?php endif; ?>

        <?php if ( ! empty( $types ) ) : ?>
        <div class="bpl-select-wrap">
          <select name="type" class="bpl-filter-select" onchange="this.form.submit()">
            <option value="">Tous les types</option>
            <?php foreach ( $types as $t ) : ?>
              <option value="<?php echo esc_attr( $t->slug ); ?>" <?php selected( $selected_type, $t->slug ); ?>>
                <?php echo esc_html( $type_labels[ $t->slug ] ?? ucfirst( $t->name ) ); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <?php endif; ?>

        <?php if ( ! empty( $couleurs ) ) : ?>
        <div class="bpl-filters-drop">
          <button type="button" class="bpl-filters-btn" id="bpl-filters-toggle">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="6" x2="20" y2="6"/><line x1="8" y1="12" x2="16" y2="12"/><line x1="11" y1="18" x2="13" y2="18"/></svg>
            Filtres
            <?php if ( $active_filters_count > 0 ) : ?><span class="bpl-filters-badge"><?php echo (int) $active_filters_count; ?></span><?php endif; ?>
          </button>
          <div class="bpl-filters-panel" id="bpl-filters-panel" hidden>
            <span class="bpl-filters-panel__label">Couleur</span>
            <div class="bpl-filters-panel__list">
              <?php foreach ( $couleurs as $c ) : ?>
              <label class="bpl-filters-check">
                <input type="checkbox" name="couleur[]" value="<?php echo esc_attr( $c->slug ); ?>" <?php checked( in_array( $c->slug, $selected_couleurs, true ) ); ?> />
                <?php echo esc_html( $c->name ); ?>
              </label>
              <?php endforeach; ?>
            </div>
            <button type="submit" class="bpl-filters-apply">Appliquer</button>
          </div>
        </div>
        <?php endif; ?>
      </form>

      <div class="bpl-ordering">
        <?php woocommerce_catalog_ordering(); ?>
      </div>

    </div>
  </div>

  <!-- ── Grille produits ── -->
  <?php if ( woocommerce_product_loop() ) : ?>

  <?php
  // Blocs par marque (Samsung d'abord, puis iPhone) quand aucune marque ni
  // aucun modèle n'est choisi. Une nouvelle coque Samsung ou iPhone rejoint
  // son bloc toute seule, d'après son modèle.
  $group_by_brand = ! $selected_marque && ! $selected_modele && count( $brands ) >= 2;
  $current_brand  = null;
  if ( $group_by_brand ) {
      global $wp_query;
      $brand_rank = array_flip( [ 'samsung', 'iphone' ] );
      $rank = function ( $post ) use ( $brand_rank ) {
          $b = boturea_product_brand( $post->ID );
          return $brand_rank[ $b ] ?? 99;
      };
      usort( $wp_query->posts, function ( $a, $b ) use ( $rank ) { return $rank( $a ) <=> $rank( $b ); } );
      $wp_query->rewind_posts();
  }
  ?>
  <?php if ( ! $group_by_brand ) : ?><ul class="products bpl-grid"><?php endif; ?>
    <?php
    while ( have_posts() ) :
      the_post();
      global $product;
      if ( $group_by_brand ) {
          $p_brand = boturea_product_brand( get_the_ID() );
          if ( $p_brand !== $current_brand ) {
              if ( null !== $current_brand ) echo '</ul>';
              $current_brand = $p_brand;
              $all_labels    = boturea_brand_labels();
              if ( isset( $all_labels[ $p_brand ] ) ) {
                  echo '<h2 class="bcat-brand-title"><span class="bcat-brand-title__bar"></span>' . esc_html( $all_labels[ $p_brand ] ) . '</h2>';
              }
              echo '<ul class="products bpl-grid">';
          }
      }
      $pid        = $product->get_id();
      $url        = get_permalink( $pid );
      $name_p     = $product->get_name();
      $is_var     = $product->is_type( 'variable' );
      $cart_url   = $is_var ? $url : esc_url( add_query_arg( 'add-to-cart', $pid, wc_get_cart_url() ) );
      $buy_label  = $is_var ? 'Choix des options' : 'Ajouter au panier';

      // Toutes les images (principale + galerie) pour le carrousel de la carte.
      $main_img_id = $product->get_image_id();
      $gallery_ids = $product->get_gallery_image_ids();
      $card_imgs   = $main_img_id ? array_merge( [ $main_img_id ], $gallery_ids ) : $gallery_ids;

      // Pastilles couleur (si le produit a l'attribut pa_couleur).
      $p_couleur_terms = wp_get_post_terms( $pid, 'pa_couleur', [ 'fields' => 'all' ] );
      if ( is_wp_error( $p_couleur_terms ) ) $p_couleur_terms = [];

      // Sous-titre : "{Modèle} Coque • {Type}"
      $p_modele_terms = wp_get_post_terms( $pid, 'pa_modele', [ 'fields' => 'all' ] );
      $p_modele = ( ! is_wp_error( $p_modele_terms ) && ! empty( $p_modele_terms ) ) ? $p_modele_terms[0]->name : '';
      $p_type_terms = wp_get_post_terms( $pid, 'product_tag', [ 'fields' => 'all' ] );
      $p_type = '';
      if ( ! is_wp_error( $p_type_terms ) ) {
        foreach ( $p_type_terms as $tt ) {
          if ( isset( $type_labels[ $tt->slug ] ) ) { $p_type = $type_labels[ $tt->slug ]; break; }
        }
      }
      $subtitle_parts = array_filter( [ $p_modele ? $p_modele . ' Coque' : $name, $p_type ] );
      $subtitle = implode( ' • ', $subtitle_parts );

      // Top vente : basé sur les vraies ventes de la catégorie
      $is_bestseller = false;
      if ( $cat && (float) $product->get_total_sales() > 0 ) {
        static $bs_ids = null;
        if ( $bs_ids === null ) {
          $bs_ids = wc_get_products( [
            'category' => [ $cat->slug ], 'limit' => 3, 'status' => 'publish',
            'orderby' => 'popularity', 'order' => 'DESC', 'return' => 'ids',
          ] );
        }
        $is_bestseller = in_array( $pid, $bs_ids, true );
      }
    ?>
    <li class="product bpl-card">

      <?php if ( $is_bestseller ) : ?>
      <span class="bpl-card__badge">Top vente</span>
      <?php endif; ?>

      <!-- Image + carrousel -->
      <?php
        // Une seule vraie balise <img> (chargement paresseux natif intact),
        // les autres photos de la galerie sont listées en data-gallery et
        // le JS change juste le "src" au clic sur les flèches — même
        // mécanisme déjà utilisé (et fiable) par shop-slider.js, plutôt que
        // d'empiler plusieurs <img> masquées qui perturbaient le lazy-load.
        $gallery_urls    = [];
        $gallery_by_color = []; // slug pa_couleur => index dans $gallery_urls

        // Priorité à une photo par couleur (produit variable) : c'est ce que
        // les pastilles couleur affichent, donc la seule galerie de carte
        // qui a du sens dès qu'elle existe — même si le produit a par
        // ailleurs sa propre galerie WooCommerce (photos génériques,
        // plusieurs angles...) qui ne correspond à aucune couleur précise
        // et rendait les pastilles inopérantes sur ces fiches-là.
        if ( $is_var ) {
          $variation_imgs = [];
          foreach ( $product->get_available_variations() as $variation ) {
            $vimg   = $variation['attributes']['attribute_pa_couleur'] ?? '';
            $vimgurl = $variation['image']['url'] ?? '';
            if ( ! $vimgurl ) continue;
            $idx = array_search( $vimgurl, $variation_imgs, true );
            if ( false === $idx ) {
              $variation_imgs[] = $vimgurl;
              $idx = count( $variation_imgs ) - 1;
            }
            if ( $vimg && ! isset( $gallery_by_color[ $vimg ] ) ) {
              $gallery_by_color[ $vimg ] = $idx;
            }
          }
          if ( count( $variation_imgs ) > 1 ) {
            $gallery_urls = $variation_imgs;
          }
        }

        // À défaut (produit simple, ou variable sans photo par couleur) :
        // la galerie WooCommerce classique de la fiche.
        if ( count( $gallery_urls ) <= 1 ) {
          $gallery_urls = [];
          $gallery_by_color = [];
          foreach ( $card_imgs as $img_id ) {
            $u = wp_get_attachment_image_url( $img_id, 'woocommerce_single' );
            if ( $u ) $gallery_urls[] = $u;
          }
        }

        $main_card_img = $gallery_urls[0] ?? '';
      ?>
      <div class="bpl-card__img" <?php echo count( $gallery_urls ) > 1 ? 'data-gallery="' . esc_attr( wp_json_encode( $gallery_urls ) ) . '"' : ''; ?>>
        <a href="<?php echo esc_url( $url ); ?>" class="bpl-card__img-link">
          <?php if ( $main_card_img ) : ?>
            <img src="<?php echo esc_url( $main_card_img ); ?>"
                 alt="<?php echo esc_attr( $name_p ); ?>"
                 loading="lazy" />
          <?php else : ?>
            <div style="width:80%;height:80%;background:var(--border);border-radius:12px;"></div>
          <?php endif; ?>
        </a>
        <?php if ( count( $gallery_urls ) > 1 ) : ?>
        <span class="bpl-card__counter"><span class="bpl-card__counter-current">1</span> / <?php echo count( $gallery_urls ); ?></span>
        <?php endif; ?>
      </div>

      <!-- Infos -->
      <div class="bpl-card__info">
        <a href="<?php echo esc_url( $url ); ?>" class="bpl-card__name">
          <?php echo esc_html( $name_p ); ?>
        </a>
        <?php if ( $subtitle ) : ?>
          <span class="bpl-card__desc"><?php echo esc_html( $subtitle ); ?></span>
        <?php endif; ?>

        <div class="bpl-card__price-row">
          <span class="bpl-card__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
          <?php if ( $p_couleur_terms ) : ?>
          <div class="bpl-card__swatches">
            <?php foreach ( array_slice( $p_couleur_terms, 0, 5 ) as $c ) :
              $swatch_index = $gallery_by_color[ $c->slug ] ?? null;
            ?>
              <button type="button"
                      class="bpl-card__swatch<?php echo ( 0 === $swatch_index ) ? ' active' : ''; ?>"
                      <?php echo null !== $swatch_index ? 'data-gallery-index="' . esc_attr( $swatch_index ) . '"' : ''; ?>
                      style="background:<?php echo esc_attr( boturea_color_hex( $c->name ) ); ?>"
                      title="<?php echo esc_attr( $c->name ); ?>"
                      aria-label="Voir en <?php echo esc_attr( $c->name ); ?>"></button>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
        </div>

        <div class="bpl-card__actions">
          <a href="<?php echo esc_url( $cart_url ); ?>"
             class="bpl-card__buy"
             <?php echo ! $is_var ? 'data-product-id="' . esc_attr( $pid ) . '"' : ''; ?>>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            <?php echo esc_html( $buy_label ); ?>
          </a>
        </div>
      </div>

    </li>
    <?php endwhile; ?>
  </ul>

  <!-- Pagination -->
  <div class="bpl-pagination">
    <?php woocommerce_pagination(); ?>
  </div>

  <?php else : ?>
  <div style="padding:80px 48px;text-align:center;color:var(--muted);font-family:var(--font-body);">
    Aucun produit trouvé dans cette catégorie.
  </div>
  <?php endif; ?>

  <?php endif; // fin branche accessoires-iphone ?>

</div>

<script>
(function () {
  var btn = document.getElementById('bpl-filters-toggle');
  var panel = document.getElementById('bpl-filters-panel');
  if (!btn || !panel) return;
  btn.addEventListener('click', function (e) {
    e.stopPropagation();
    panel.hidden = !panel.hidden;
  });
  document.addEventListener('click', function (e) {
    if (!panel.hidden && !panel.contains(e.target) && e.target !== btn) panel.hidden = true;
  });
})();
</script>

<?php get_footer(); ?>

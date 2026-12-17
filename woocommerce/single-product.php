<?php
/**
 * Single Product — Style Apple / Boturea
 */
defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
    the_post();
    global $product;

    $pid         = $product->get_id();
    $main_id     = $product->get_image_id();
    $gallery_ids = $product->get_gallery_image_ids();
    $all_imgs    = $main_id ? array_merge( [ $main_id ], $gallery_ids ) : $gallery_ids;
    $main_img    = $main_id ? wp_get_attachment_image_url( $main_id, 'woocommerce_single' ) : '';
    $rating      = $product->get_average_rating();
    $rev_count   = $product->get_review_count();
    $is_variable = $product->is_type( 'variable' );

    // Filet de sécurité : si le produit parent n'a pas d'image propre (oubli
    // fréquent en admin), on utilise la photo de la première variation trouvée
    // au lieu de laisser la page sans image — le JS de sélection de couleur
    // dépend d'une balise <img id="bsp-main-img"> toujours présente.
    if ( ! $main_img && $is_variable ) {
        $first_variation_id = current( $product->get_children() );
        if ( $first_variation_id ) {
            $fallback_img_id = get_post_thumbnail_id( $first_variation_id );
            if ( $fallback_img_id ) {
                $main_img = wp_get_attachment_image_url( $fallback_img_id, 'woocommerce_single' );
                if ( ! in_array( $fallback_img_id, $all_imgs, true ) ) {
                    array_unshift( $all_imgs, $fallback_img_id );
                }
            }
        }
    }

    // Catégories pour le fil d'Ariane
    $cats = get_the_terms( $pid, 'product_cat' );
    $cat  = ( $cats && ! is_wp_error( $cats ) ) ? array_shift( $cats ) : null;

    // ── Promo réelle (réduction WooCommerce) ──
    $is_on_sale = $product->is_on_sale();
    $discount_percent = 0;
    if ( $is_on_sale ) {
        // Produits variables : le parent n'a pas de prix propre, on prend la fourchette min des variations
        $reg = $is_variable ? $product->get_variation_regular_price( 'min', true ) : $product->get_regular_price();
        $cur = $is_variable ? $product->get_variation_price( 'min', true ) : $product->get_price();
        if ( is_numeric( $reg ) && (float) $reg > 0 ) {
            $discount_percent = round( ( ( (float) $reg - (float) $cur ) / (float) $reg ) * 100 );
        }
    }

    // ── Top vente : basé sur les vraies ventes de la catégorie ──
    $is_bestseller = false;
    if ( $cat && (float) $product->get_total_sales() > 0 ) {
        $bs_products = wc_get_products( [
            'category' => [ $cat->slug ],
            'limit'    => 3,
            'status'   => 'publish',
            'orderby'  => 'popularity',
            'order'    => 'DESC',
            'return'   => 'ids',
        ] );
        $is_bestseller = in_array( $pid, $bs_products, true );
    }

?>

<div class="bsp-page">

  <!-- ── Fil d'Ariane ── -->
  <nav class="bsp-breadcrumb">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Accueil</a>
    <span>›</span>
    <?php if ( $cat ) : ?>
      <a href="<?php echo esc_url( get_term_link( $cat ) ); ?>"><?php echo esc_html( $cat->name ); ?></a>
      <span>›</span>
    <?php endif; ?>
    <span><?php the_title(); ?></span>
  </nav>

  <!-- ── Layout 2 colonnes ── -->
  <div class="bsp-layout">

    <!-- GAUCHE : Galerie images -->
    <div class="bsp-gallery">

      <!-- Image principale -->
      <div class="bsp-gallery__main">

        <?php if ( $is_on_sale && $discount_percent > 0 || $is_bestseller ) : ?>
        <div class="bsp-float-badges">
          <?php if ( $is_bestseller ) : ?>
            <span class="bsp-fbadge bsp-fbadge--dark">Top vente</span>
          <?php endif; ?>
          <?php if ( $is_on_sale && $discount_percent > 0 ) : ?>
            <span class="bsp-fbadge bsp-fbadge--sale">-<?php echo esc_html( $discount_percent ); ?>%</span>
          <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if ( $main_img ) : ?>
          <img id="bsp-main-img"
               src="<?php echo esc_url( $main_img ); ?>"
               alt="<?php the_title_attribute(); ?>" />
        <?php endif; ?>

        <?php if ( count( $all_imgs ) > 1 || $is_variable ) : ?>
        <div class="bsp-gallery__dots" id="bsp-dots">
          <?php foreach ( $all_imgs as $i => $img_id ) : ?>
            <button class="bsp-dot <?php echo $i === 0 ? 'active' : ''; ?>" data-index="<?php echo (int) $i; ?>" aria-label="Aller à l'image <?php echo $i + 1; ?>"></button>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>

      <!-- Miniatures -->
      <?php if ( count( $all_imgs ) > 1 || $is_variable ) : ?>
      <div class="bsp-gallery__thumbs" id="bssp-thumbs">
        <?php foreach ( $all_imgs as $i => $img_id ) :
          $full  = wp_get_attachment_image_url( $img_id, 'woocommerce_single' );
          $thumb = wp_get_attachment_image_url( $img_id, 'thumbnail' );
        ?>
        <button class="bssp-thumb <?php echo $i === 0 ? 'active' : ''; ?>"
                data-full="<?php echo esc_url( $full ); ?>"
                data-index="<?php echo (int) $i; ?>"
                aria-label="Image <?php echo $i + 1; ?>">
          <img src="<?php echo esc_url( $thumb ); ?>" alt="" loading="lazy" style="pointer-events:none;" />
        </button>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

    </div>

    <!-- DROITE : Buy-box -->
    <div class="bsp-info">

      <!-- « Nouveau » : produit mis en ligne depuis moins de 60 jours -->
      <?php $created = $product->get_date_created(); ?>
      <?php if ( $created && $created->getTimestamp() > time() - 60 * DAY_IN_SECONDS ) : ?>
        <span class="bsp-new">Nouveau</span>
      <?php endif; ?>

      <!-- Titre -->
      <h1 class="bsp-title"><?php the_title(); ?></h1>

      <!-- Rating -->
      <?php if ( wc_review_ratings_enabled() && $rev_count > 0 ) : ?>
      <div class="bsp-rating">
        <div class="bsp-stars">
          <?php for ( $s = 1; $s <= 5; $s++ ) :
            $cls = $s <= floor($rating) ? 'full' : ( ( $rating - floor($rating) >= 0.5 && $s === floor($rating) + 1 ) ? 'half' : 'empty' );
          ?>
          <svg class="bsp-star bsp-star--<?php echo $cls; ?>" viewBox="0 0 20 20">
            <path d="M10 1l2.39 6.26H19l-5.3 3.74 2.08 6.26L10 13.5l-5.78 3.76 2.08-6.26L1 7.26h6.61z"
                  <?php echo $cls === 'full' ? 'fill="currentColor"' : ( $cls === 'half' ? 'fill="currentColor" clip-path="inset(0 50% 0 0)"' : 'fill="none" stroke="currentColor" stroke-width="1.2"' ); ?>/>
          </svg>
          <?php endfor; ?>
        </div>
        <a href="#reviews" class="bsp-rating-link"><?php echo absint( $rev_count ); ?> avis</a>
      </div>
      <?php endif; ?>

      <!-- Stock + expédition -->
      <div class="bsp-shipline">
        <?php if ( $product->is_in_stock() ) : ?>
          <span class="bsp-shipline__dot"></span> <span class="bsp-shipline__label bsp-shipline__label--ok">En stock</span>
        <?php else : ?>
          <span class="bsp-shipline__dot bsp-shipline__dot--off"></span> <span class="bsp-shipline__label bsp-shipline__label--off">Rupture de stock</span>
        <?php endif; ?>
        <span class="bsp-shipline__sep">|</span> Livraison rapide
      </div>

      <!-- Prix -->
      <div class="bsp-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>

      <!-- Description courte -->
      <?php if ( $product->get_short_description() ) : ?>
      <div class="bsp-excerpt"><?php echo wp_kses_post( $product->get_short_description() ); ?></div>
      <?php endif; ?>

      <hr class="bsp-sep" />

      <!-- Formulaire variations / quantité / Ajouter au panier -->
      <div class="bsp-form-wrap">
        <?php woocommerce_template_single_add_to_cart(); ?>
      </div>

      <!-- Livraison & retours -->
      <div class="bsp-delivery-box">
        <div class="bsp-delivery-row">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7h11v9H3zM14 10h4l3 3v3h-7z"/><circle cx="7.5" cy="18.5" r="1.5"/><circle cx="17.5" cy="18.5" r="1.5"/></svg>
          <div class="bsp-delivery-row__body">
            <span class="bsp-delivery-row__title">Livraison rapide</span>
            <span class="bsp-delivery-row__desc">Cotonou&nbsp;: expédition sous 24h ouvrées. Reste du Bénin&nbsp;: délai variable.</span>
          </div>
        </div>
      </div>

      <!-- Méta -->
      <div class="bsp-meta"><?php woocommerce_template_single_meta(); ?></div>

    </div><!-- /.bsp-info -->
  </div><!-- /.bsp-layout -->

  <!-- ── Pourquoi ce produit (optionnel, rempli depuis l'admin) ── -->
  <?php $why_blocks = boturea_get_why_blocks( $pid ); ?>
  <?php if ( ! empty( $why_blocks ) ) : ?>
  <div class="bsp-why">
    <?php foreach ( $why_blocks as $wb ) : ?>
    <div class="bsp-why__row">
      <div class="bsp-why__img">
        <img src="<?php echo esc_url( $wb['img'] ); ?>" alt="<?php echo esc_attr( $wb['title'] ); ?>" loading="lazy" />
      </div>
      <div class="bsp-why__content">
        <h2 class="bsp-why__title"><?php echo esc_html( $wb['title'] ); ?></h2>
        <p class="bsp-why__text"><?php echo esc_html( $wb['text'] ); ?></p>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <!-- ── Onglets & Produits liés ── -->
  <div class="bsp-lower">
    <?php woocommerce_output_product_data_tabs(); ?>

    <?php
    // Produits similaires — rendu custom
    $related_ids = wc_get_related_products( $pid, 4 );
    if ( ! empty( $related_ids ) ) :
    ?>
    <div class="bsp-related">
      <div class="bsp-related__head">
        <h2 class="bsp-related__title">Recommandé pour vous</h2>
        <?php if ( $cat ) : ?>
        <a href="<?php echo esc_url( get_term_link( $cat ) ); ?>" class="bsp-related__all">
          Voir tout
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 12h14M12 5l7 7-7 7"/>
          </svg>
        </a>
        <?php endif; ?>
      </div>

      <div class="bsp-related__grid">
        <?php foreach ( $related_ids as $rel_id ) :
          $rel = wc_get_product( $rel_id );
          if ( ! $rel ) continue;
          $rel_img   = get_the_post_thumbnail_url( $rel_id, 'woocommerce_single' );
          $rel_url   = get_permalink( $rel_id );
          $rel_name  = $rel->get_name();
          $rel_short = wp_trim_words( wp_strip_all_tags( $rel->get_short_description() ), 8, '' );
        ?>
        <a href="<?php echo esc_url( $rel_url ); ?>" class="bsp-rel-card">
          <div class="bsp-rel-card__img">
            <?php if ( $rel_img ) : ?>
              <img src="<?php echo esc_url( $rel_img ); ?>" alt="<?php echo esc_attr( $rel_name ); ?>" loading="lazy" />
            <?php endif; ?>
          </div>
          <div class="bsp-rel-card__info">
            <span class="bsp-rel-card__name"><?php echo esc_html( $rel_name ); ?></span>
            <?php if ( $rel_short ) : ?>
              <span class="bsp-rel-card__desc"><?php echo esc_html( $rel_short ); ?></span>
            <?php endif; ?>
            <span class="bsp-rel-card__price"><?php echo wp_kses_post( $rel->get_price_html() ); ?></span>
          </div>
          <span class="bsp-rel-card__arrow">→</span>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

  </div>

</div>

<?php
endwhile;
get_footer();
?>

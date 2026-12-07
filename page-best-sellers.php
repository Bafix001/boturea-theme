<?php
/**
 * Template Name: Best-Sellers
 * Description: Hero statique + produits populaires par catégorie
 */

defined( 'ABSPATH' ) || exit;
get_header();

// Catégories de premier niveau (même logique que boutique)
$all_sections = [];
$top_cats = get_terms( [
    'taxonomy'   => 'product_cat',
    'parent'     => 0,
    'hide_empty' => true,
    'orderby'    => 'popularity',
    'exclude'    => get_option( 'default_product_cat' ),
] );

if ( ! empty( $top_cats ) && ! is_wp_error( $top_cats ) ) {
    foreach ( $top_cats as $cat ) {
        // Collections Design : gamme volontairement écartée en attendant de
        // vraies photos produit (doublons de variations connus, cf. audit
        // catalogue) — ne pas l'afficher tant qu'elle n'est pas prête.
        if ( 'collections-de-design' === $cat->slug ) {
            continue;
        }
        if ( 'uncategorized' === $cat->slug ) {
            $subcats = get_terms( [ 'taxonomy' => 'product_cat', 'parent' => $cat->term_id, 'hide_empty' => true ] );
            if ( ! empty( $subcats ) && ! is_wp_error( $subcats ) ) {
                foreach ( $subcats as $sub ) $all_sections[] = $sub;
            }
        } else {
            $all_sections[] = $cat;
        }
    }
}
?>

<main class="bdc-page">
  <?php boturea_breadcrumb(); ?>

  <!-- ── Hero statique Best-Sellers ── -->
  <div class="bdc-static-hero bdc-static-hero--bestsellers">
    <div class="bdc-static-hero__content">
      <span class="bdc-hf-eyebrow">Boturea</span>
      <h1 class="bdc-static-hero__title">Best-Sellers</h1>
      <p class="bdc-static-hero__desc">Les produits préférés de nos clients — protection et style réunis.</p>
    </div>
  </div>

  <!-- ── Sections par catégorie, triées par popularité ── -->
  <div class="bdc-sections">
    <?php foreach ( $all_sections as $cat ) :
        $products = wc_get_products( [
            'category' => [ $cat->slug ],
            'limit'    => 10,
            'status'   => 'publish',
            'orderby'  => 'popularity',
            'order'    => 'DESC',
        ] );
        if ( empty( $products ) ) continue;
        $row_id = 'bs-row-' . $cat->term_id;
    ?>
    <section class="bdc-section">
      <div class="bdc-section__head">
        <h2 class="bdc-section__title">
          <span class="bdc-section__bar"></span>
          <?php echo esc_html( $cat->name ); ?>
        </h2>
        <div class="bdc-section__nav">
        </div>
      </div>
      <div class="bdc-row-wrap">
        <div class="bdc-row" id="<?php echo esc_attr( $row_id ); ?>">
          <?php foreach ( $products as $product ) :
            $pid = $product->get_id();
            $img = get_the_post_thumbnail_url( $pid, 'woocommerce_single' );
            $url = get_permalink( $pid );
          ?>
          <a class="bdc-card" href="<?php echo esc_url( $url ); ?>">
            <div class="bdc-card__img">
              <?php if ( $img ) : ?>
                <img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $product->get_name() ); ?>" loading="lazy" />
              <?php else : ?>
                <div class="bdc-card__img-ph"></div>
              <?php endif; ?>
            </div>
            <div class="bdc-card__name"><?php echo esc_html( $product->get_name() ); ?></div>
          </a>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php endforeach; ?>
  </div>

</main>

<?php get_footer(); ?>

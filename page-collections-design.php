<?php
/**
 * Template Name: Collections de Design
 *
 * FONCTIONNEMENT AUTOMATIQUE :
 * - Chaque sous-catégorie de "Collections de Design" = 1 section
 * - Les produits de chaque sous-catégorie = les cartes dans cette section
 * - Hero = les images des sous-catégories (ou 1ère image produit en fallback)
 * - Tout se met à jour automatiquement à l'import CSV WooCommerce
 *
 * STRUCTURE CSV ATTENDUE (colonne "Categories") :
 * Collections de Design > Animé
 * Collections de Design > Super-Héros
 * Collections de Design > Nature
 * etc.
 */

get_header();

/* ── Trouver la catégorie parente ── */
$parent_cat = get_term_by( 'slug', 'collections-de-design', 'product_cat' );

/* Fallback slug français si WordPress l'a sanitisé différemment */
if ( ! $parent_cat ) {
    $parent_cat = get_term_by( 'name', 'Collections de Design', 'product_cat' );
}

/* ── Récupérer toutes les sous-catégories ── */
$subcats = [];
if ( $parent_cat && ! is_wp_error( $parent_cat ) ) {
    $subcats = get_terms( [
        'taxonomy'   => 'product_cat',
        'parent'     => $parent_cat->term_id,
        'hide_empty' => true,
        'orderby'    => 'name',
        'order'      => 'ASC',
    ] );
}

/* ── Helper : obtenir l'image d'une catégorie ── */
function bdc_get_cat_image( $cat, $size = 'full' ) {
    $thumb_id = get_term_meta( $cat->term_id, 'thumbnail_id', true );
    if ( $thumb_id ) {
        return wp_get_attachment_image_url( $thumb_id, $size );
    }
    /* Fallback : 1ère image produit de la catégorie */
    $products = wc_get_products( [
        'category' => [ $cat->slug ],
        'limit'    => 1,
        'status'   => 'publish',
    ] );
    if ( ! empty( $products ) ) {
        $img = get_the_post_thumbnail_url( $products[0]->get_id(), $size );
        if ( $img ) return $img;
    }
    return '';
}
?>

<main class="bdc-page">
  <?php boturea_breadcrumb(); ?>

<!-- ═══════════════════════════════════════════════════════════════
     HERO PLEIN-ÉCRAN — 1 catégorie par slide, défilement auto
     ══════════════════════════════════════════════════════════════ -->
<section class="bdc-hero-full" id="bdc-hero-full">
  <div class="bdc-hf-track" id="bdc-hf-track">

    <?php
    $banner_map = [
        'anime-manga'  => get_stylesheet_directory_uri() . '/assets/images/banniere/banniere-manga.jpg',
        'minimaliste'  => get_stylesheet_directory_uri() . '/assets/images/banniere/banniere-minimaliste.jpg',
        'nature'       => get_stylesheet_directory_uri() . '/assets/images/banniere/banniere-fleur.jpg',
        'nature-fleurs'=> get_stylesheet_directory_uri() . '/assets/images/banniere/banniere-fleur.jpg',
        'sport'        => get_stylesheet_directory_uri() . '/assets/images/banniere/banniere-foot.jpg',
        'super-heros'  => get_stylesheet_directory_uri() . '/assets/images/banniere/banniere-super-heros.jpg',
        'vintage'      => get_stylesheet_directory_uri() . '/assets/images/banniere/banniere-vintage.jpg',
    ];

    // Bannière figée : les 6 images d'origine, dans le même ordre,
    // indépendamment des produits publiés.
    $hero_slides = [
        'Animé & Manga'   => 'anime-manga',
        'Minimaliste'     => 'minimaliste',
        'Nature & Fleurs' => 'nature-fleurs',
        'Sport'           => 'sport',
        'Super-Héros'     => 'super-heros',
        'Vintage'         => 'vintage',
    ];
    $slide_i = 0;
    foreach ( $hero_slides as $slide_name => $slide_slug ) :
        $bg_img = $banner_map[ $slide_slug ];
    ?>
    <div class="bdc-hf-slide <?php echo $slide_i === 0 ? 'active' : ''; ?>" data-index="<?php echo $slide_i; ?>">
      <img class="bdc-hf-bg"
           src="<?php echo esc_url( $bg_img ); ?>"
           alt="<?php echo esc_attr( $slide_name ); ?>"
           loading="<?php echo $slide_i === 0 ? 'eager' : 'lazy'; ?>" />
    </div>
    <?php $slide_i++; endforeach; ?>

  </div><!-- /.bdc-hf-track -->

  <!-- Défilement automatique uniquement — pas de flèches manuelles -->

  <!-- Les points indicateurs sont injectés par JS (bdc-hf-dots) -->

</section><!-- /.bdc-hero-full -->


<!-- ═══════════════════════════════════════════════════════════════
     SECTIONS PAR CATÉGORIE — 1 section par sous-catégorie, avec ses
     produits publiés. Carte = même carte que les pages catégorie
     (boturea_render_design_card dans inc/collections-design.php).
     ══════════════════════════════════════════════════════════════ -->
<div class="bdc-sections">

  <?php if ( ! empty( $subcats ) && ! is_wp_error( $subcats ) ) :
      foreach ( $subcats as $cat ) :
          $products = wc_get_products( [
              'category' => [ $cat->slug ],
              'limit'    => 24,
              'status'   => 'publish',
              'orderby'  => 'menu_order',
              'order'    => 'ASC',
          ] );
          if ( empty( $products ) ) continue;
  ?>
  <section class="bdc-section" id="<?php echo esc_attr( $cat->slug ); ?>">
    <div class="bdc-section__head">
      <h2 class="bdc-section__title">
        <span class="bdc-section__bar"></span>
        <?php echo esc_html( $cat->name ); ?>
      </h2>
    </div>
    <ul class="products bpl-grid bdc-grid">
      <?php foreach ( $products as $product ) boturea_render_design_card( $product ); ?>
    </ul>
  </section>
  <?php endforeach; endif; ?>

</div><!-- /.bdc-sections -->

</main>

<?php get_footer(); ?>

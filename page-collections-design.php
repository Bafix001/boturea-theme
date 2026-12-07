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

    if ( ! empty( $subcats ) && ! is_wp_error( $subcats ) ) :
        $slide_i = 0;
        foreach ( $subcats as $cat ) :
            $bg_img   = bdc_get_cat_image( $cat, 'full' );
            if ( ! $bg_img && isset( $banner_map[ $cat->slug ] ) ) {
                $bg_img = $banner_map[ $cat->slug ];
            }
            $cat_url  = get_term_link( $cat );
            $cat_desc = $cat->description ?: 'Découvrez notre collection ' . $cat->name . '.';
    ?>
    <div class="bdc-hf-slide <?php echo $slide_i === 0 ? 'active' : ''; ?>" data-index="<?php echo $slide_i; ?>">
      <?php if ( $bg_img ) : ?>
        <img class="bdc-hf-bg"
             src="<?php echo esc_url( $bg_img ); ?>"
             alt="<?php echo esc_attr( $cat->name ); ?>"
             loading="<?php echo $slide_i === 0 ? 'eager' : 'lazy'; ?>" />
      <?php else : ?>
        <div class="bdc-hf-bg bdc-hf-bg--placeholder"></div>
      <?php endif; ?>

    </div>
    <?php $slide_i++; endforeach; ?>

    <?php else : /* Aucune catégorie encore */ ?>
    <div class="bdc-hf-slide active">
      <div class="bdc-hf-bg bdc-hf-bg--placeholder"></div>
      <div class="bdc-hf-overlay"></div>
      <div class="bdc-hf-content">
        <span class="bdc-hf-eyebrow">Collections de Design</span>
        <h1 class="bdc-hf-title">VOS COLLECTIONS ARRIVENT</h1>
        <p class="bdc-hf-sub">Importez votre CSV WooCommerce pour voir les collections s'afficher automatiquement.</p>
      </div>
    </div>
    <?php endif; ?>

  </div><!-- /.bdc-hf-track -->

  <!-- Défilement automatique uniquement — pas de flèches manuelles -->

  <!-- Les points indicateurs sont injectés par JS (bdc-hf-dots) -->

</section><!-- /.bdc-hero-full -->


<!-- ═══════════════════════════════════════════════════════════════
     SECTIONS PAR CATÉGORIE — 1 section par sous-catégorie
     Titre = nom de la catégorie (ex: Animé, Super-Héros…)
     Cartes = produits de cette catégorie
     ══════════════════════════════════════════════════════════════ -->
<div class="bdc-sections">

  <?php if ( ! empty( $subcats ) && ! is_wp_error( $subcats ) ) :
      foreach ( $subcats as $cat ) :

          /* Produits de cette catégorie, triés par popularité */
          $products = wc_get_products( [
              'category' => [ $cat->slug ],
              'limit'    => 12,
              'status'   => 'publish',
              'orderby'  => 'popularity',
              'order'    => 'DESC',
          ] );

          if ( empty( $products ) ) continue;

          $row_id = 'bdc-row-' . $cat->term_id;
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
            $pid  = $product->get_id();
            $img  = get_the_post_thumbnail_url( $pid, 'woocommerce_single' );
            $url  = get_permalink( $pid );
            $name = $product->get_name();
        ?>
        <a class="bdc-card" href="<?php echo esc_url( $url ); ?>">
          <div class="bdc-card__img">
            <?php if ( $img ) : ?>
              <img src="<?php echo esc_url( $img ); ?>"
                   alt="<?php echo esc_attr( $name ); ?>"
                   loading="lazy" />
            <?php else : ?>
              <div class="bdc-card__img-ph"></div>
            <?php endif; ?>
          </div>
          <div class="bdc-card__name"><?php echo esc_html( $name ); ?></div>
        </a>
        <?php endforeach; ?>
      </div><!-- /.bdc-row -->

    </div><!-- /.bdc-row-wrap -->
  </section>

  <?php endforeach; ?>

  <?php else : ?>
  <div class="bdc-empty">
    <p>Aucune collection trouvée.</p>
    <p>Importez votre CSV dans <strong>WooCommerce → Produits → Importer</strong><br />
       avec la colonne Categories remplie ainsi :<br />
       <code>Collections de Design &gt; Animé</code></p>
  </div>
  <?php endif; ?>

</div><!-- /.bdc-sections -->

</main>

<?php get_footer(); ?>

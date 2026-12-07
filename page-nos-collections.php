<?php
/**
 * Template Name: Nos Collections
 */
defined( 'ABSPATH' ) || exit;
get_header();

$cats_config = [
    'coques-de-telephone' => [
        'img' => get_stylesheet_directory_uri() . '/assets/images/banniere/banniere-coque.jpg',
    ],
    'accessoires-iphone' => [
        'img' => get_stylesheet_directory_uri() . '/assets/images/banniere/banniere-porte-carte.jpg',
    ],
];

$design_config = [
    ['name' => 'Naruto Shippuden', 'img' => get_stylesheet_directory_uri() . '/assets/images/collections/collection-naruto.jpg'],
    ['name' => 'Marvel',           'img' => get_stylesheet_directory_uri() . '/assets/images/collections/collection-marvel.jpg'],
    ['name' => 'One Piece',        'img' => get_stylesheet_directory_uri() . '/assets/images/collections/collection-onepice.jpg'],
    ['name' => 'Dragon Ball',      'img' => get_stylesheet_directory_uri() . '/assets/images/collections/collection-dbz.jpg'],
    ['name' => 'Nature & Fleurs',  'img' => get_stylesheet_directory_uri() . '/assets/images/collections/Collection-fleur-nature.jpg'],
    ['name' => 'Minimaliste',      'img' => get_stylesheet_directory_uri() . '/assets/images/collections/Colletion-minimaliste.jpg'],
];

$design_url = home_url('/collections-design/');
?>

<div class="bnc-page">

  <?php boturea_breadcrumb(); ?>

  <!-- Hero -->
  <section class="bnc-hero" style="background-image:url('<?php echo esc_url(get_stylesheet_directory_uri().'/assets/images/banniere/banniere-acceuille.jpg'); ?>')">
    <div class="bnc-hero__content">
      <span class="bnc-hero__eyebrow">Boturea</span>
      <h1 class="bnc-hero__title">Nos<br /><em>Collections</em></h1>
      <p class="bnc-hero__sub">Toute notre gamme d'accessoires premium pour iPhone &amp; Samsung.</p>
    </div>
    <div class="bnc-hero__deco"></div>
  </section>

  <!-- Grille collections principales -->
  <section class="bnc-grid">
    <?php foreach ($cats_config as $slug => $config) :
      $term = get_term_by('slug', $slug, 'product_cat');
      if (!$term || is_wp_error($term)) continue;
      $url  = get_term_link($term);
      $name = $term->name;
      $img  = $config['img'];
    ?>
    <a class="bnc-card" href="<?php echo esc_url($url); ?>">
      <div class="bnc-card__bg" style="background-image:url('<?php echo esc_url($img); ?>')"></div>
      <div class="bnc-card__overlay"></div>
      <div class="bnc-card__content">
        <h2 class="bnc-card__title"><?php echo esc_html($name); ?></h2>
        <span class="bnc-card__btn">
          Voir la collection
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 12h14M12 5l7 7-7 7"/>
          </svg>
        </span>
      </div>
    </a>
    <?php endforeach; ?>
  </section>

  <!-- Titre section design -->
  <div class="bnc-design-header">
    <h2 class="bnc-design-header__title">Collections Design</h2>
    <a href="<?php echo esc_url($design_url); ?>" class="bnc-design-header__link">
      Voir tout
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="14" height="14">
        <path d="M5 12h14M12 5l7 7-7 7"/>
      </svg>
    </a>
  </div>

  <!-- Grille collections design -->
  <section class="bnc-grid bnc-grid--design">
    <?php foreach ($design_config as $col) : ?>
    <a class="bnc-card bnc-card--sm" href="<?php echo esc_url($design_url); ?>">
      <div class="bnc-card__bg" style="background-image:url('<?php echo esc_url($col['img']); ?>')"></div>
      <div class="bnc-card__overlay"></div>
      <div class="bnc-card__content">
        <h3 class="bnc-card__title"><?php echo esc_html($col['name']); ?></h3>
        <span class="bnc-card__btn">
          Explorer
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 12h14M12 5l7 7-7 7"/>
          </svg>
        </span>
      </div>
    </a>
    <?php endforeach; ?>
  </section>

</div>

<?php get_footer(); ?>

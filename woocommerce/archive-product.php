<?php
/**
 * Page Boutique — Sidebar filtres + Grille produits
 */
defined( 'ABSPATH' ) || exit;
get_header();

remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
boturea_breadcrumb();
do_action( 'woocommerce_before_main_content' );

/* ── Données pour les filtres ── */
$current_cat  = get_queried_object();
$current_slug = ( $current_cat instanceof WP_Term ) ? $current_cat->slug : '';
$shop_url     = get_permalink( wc_get_page_id('shop') );

// Catégories principales
$filter_cats = get_terms([
    'taxonomy'   => 'product_cat',
    'parent'     => 0,
    'hide_empty' => true,
    'exclude'    => get_option('default_product_cat'),
]);

// Attribut Modèle
$attr_model = wc_get_attribute_taxonomies();
$model_terms = get_terms([ 'taxonomy' => 'pa_modele', 'hide_empty' => true ]);
if ( is_wp_error($model_terms) ) $model_terms = [];

// Attribut Couleur
$color_terms = get_terms([ 'taxonomy' => 'pa_couleur', 'hide_empty' => true ]);
if ( is_wp_error($color_terms) ) $color_terms = [];

$color_map = [
    'noir'=>'#1d1d1f','gris'=>'#8e8e93','vert'=>'#2D4A35','violet'=>'#7c3aed',
    'bleu'=>'#2563eb','rose'=>'#ec4899','orange'=>'#E8A020','transparent'=>'transparent',
    'blanc'=>'#ffffff','rouge'=>'#ef4444','jaune'=>'#eab308',
];

// Filtres actifs depuis l'URL
$active_model  = isset($_GET['filter_pa_modele'])  ? sanitize_text_field($_GET['filter_pa_modele'])  : '';
$active_color  = isset($_GET['filter_pa_couleur']) ? sanitize_text_field($_GET['filter_pa_couleur']) : '';
$has_filters   = $current_slug || $active_model || $active_color;

function bsh_filter_url($base, $params = []) {
    $url = $base;
    if (!empty($params)) $url = add_query_arg($params, $url);
    return esc_url($url);
}
?>

<div class="bsh-page">
<div class="bsh-layout">

  <!-- ── SIDEBAR FILTRES ── -->
  <aside class="bsh-sidebar">

    <div class="bsh-sidebar__header">
      <h3 class="bsh-sidebar__title">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <line x1="4" y1="6" x2="20" y2="6"/><line x1="8" y1="12" x2="16" y2="12"/><line x1="11" y1="18" x2="13" y2="18"/>
        </svg>
        Filtres
      </h3>
      <?php if ($has_filters) : ?>
      <a href="<?php echo esc_url($shop_url); ?>" class="bsh-clear-filters">Effacer</a>
      <?php endif; ?>
    </div>

    <!-- Catégories -->
    <?php if (!empty($filter_cats) && !is_wp_error($filter_cats)) : ?>
    <div class="bsh-filter-group">
      <button class="bsh-filter-group__title" onclick="this.parentNode.classList.toggle('open')">
        Catégorie
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M6 9l6 6 6-6"/>
        </svg>
      </button>
      <div class="bsh-filter-group__body">
        <a href="<?php echo esc_url($shop_url); ?>"
           class="bsh-filter-item <?php echo !$current_slug ? 'active' : ''; ?>">
          Tout voir
        </a>
        <?php foreach ($filter_cats as $cat) :
          $active = ($current_slug === $cat->slug);
        ?>
        <a href="<?php echo esc_url(get_term_link($cat)); ?>"
           class="bsh-filter-item <?php echo $active ? 'active' : ''; ?>">
          <?php echo esc_html($cat->name); ?>
          <span>(<?php echo absint($cat->count); ?>)</span>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

    <!-- Modèle téléphone -->
    <?php if (!empty($model_terms)) : ?>
    <div class="bsh-filter-group open">
      <button class="bsh-filter-group__title" onclick="this.parentNode.classList.toggle('open')">
        Modèle
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M6 9l6 6 6-6"/>
        </svg>
      </button>
      <div class="bsh-filter-group__body">
        <?php foreach ($model_terms as $term) :
          $active = ($active_model === $term->slug);
          $base   = $current_slug ? get_term_link($current_cat) : $shop_url;
          $url    = $active
            ? bsh_filter_url($base)
            : bsh_filter_url($base, ['filter_pa_modele' => $term->slug]);
        ?>
        <a href="<?php echo $url; ?>"
           class="bsh-filter-item <?php echo $active ? 'active' : ''; ?>">
          <?php echo esc_html($term->name); ?>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

    <!-- Couleur -->
    <?php if (!empty($color_terms)) : ?>
    <div class="bsh-filter-group">
      <button class="bsh-filter-group__title" onclick="this.parentNode.classList.toggle('open')">
        Couleur
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M6 9l6 6 6-6"/>
        </svg>
      </button>
      <div class="bsh-filter-group__body">
        <div class="bsh-color-swatches">
          <?php foreach ($color_terms as $term) :
            $key   = strtolower($term->slug);
            $color = $color_map[$key] ?? '#ccc';
            $active = ($active_color === $term->slug);
            $base  = $current_slug ? get_term_link($current_cat) : $shop_url;
            $url   = $active
              ? bsh_filter_url($base, $active_model ? ['filter_pa_modele' => $active_model] : [])
              : bsh_filter_url($base, array_filter(['filter_pa_modele' => $active_model, 'filter_pa_couleur' => $term->slug]));
          ?>
          <a href="<?php echo $url; ?>"
             class="bsh-color-swatch <?php echo $active ? 'active' : ''; ?> <?php echo $key === 'transparent' ? 'transparent' : ''; ?>"
             style="background:<?php echo esc_attr($color); ?>;"
             title="<?php echo esc_attr($term->name); ?>">
          </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <?php endif; ?>

  </aside>

  <!-- ── PRODUITS ── -->
  <div class="bsh-main">

    <div class="bsh-grid-head">
      <h2 class="bsh-grid-title">
        <?php echo is_search() ? 'Résultats pour « ' . esc_html( get_search_query() ) . ' »' : ( $current_slug ? esc_html($current_cat->name) : 'Tous les produits' ); ?>
      </h2>
      <div class="bsh-grid-meta">
        <div class="bsh-ordering"><?php woocommerce_catalog_ordering(); ?></div>
      </div>
    </div>

    <?php if (woocommerce_product_loop()) : ?>
    <div class="bsh-grid">
      <?php while (have_posts()) : the_post(); global $product;
        $pid      = $product->get_id();
        $img      = get_the_post_thumbnail_url($pid, 'woocommerce_single');
        $url      = get_permalink($pid);
        $name     = $product->get_name();
        $price    = $product->get_price_html();
        $is_var   = $product->is_type('variable');
        $cart_url = $is_var ? $url : esc_url(add_query_arg('add-to-cart', $pid, wc_get_cart_url()));
      ?>
      <div class="bsh-product">
        <a href="<?php echo esc_url($url); ?>" class="bsh-product__img-wrap" tabindex="-1" aria-hidden="true">
          <?php if ($img) : ?>
            <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($name); ?>" loading="lazy" />
          <?php else : ?>
            <div class="bsh-product__placeholder"></div>
          <?php endif; ?>
        </a>
        <div class="bsh-product__info">
          <a href="<?php echo esc_url($url); ?>" class="bsh-product__name"><?php echo esc_html($name); ?></a>
          <span class="bsh-product__price"><?php echo wp_kses_post($price); ?></span>
          <?php // Bouton toujours visible (mobile) : même bouton que la page Coques, ouvre le panier latéral. ?>
          <a href="<?php echo esc_url($cart_url); ?>" class="bsh-product__buy bpl-card__buy"<?php echo ! $is_var ? ' data-product-id="' . esc_attr($pid) . '"' : ''; ?>>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            <?php echo $is_var ? 'Choix des options' : 'Ajouter au panier'; ?>
          </a>
        </div>
      </div>
      <?php endwhile; ?>
    </div>

    <div class="bsh-pagination"><?php woocommerce_pagination(); ?></div>

    <?php else : ?>
    <p class="bsh-empty">Aucun produit trouvé.</p>
    <?php endif; ?>

  </div>

</div><!-- /.bsh-layout -->
</div><!-- /.bsh-page -->

<?php
do_action('woocommerce_after_main_content');
get_footer();
?>

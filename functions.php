<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// ══════════════════════════════════════════
// CACHE BUSTING HELPER - Auto version via filemtime()
// ══════════════════════════════════════════
/**
 * Get file modification time for cache busting
 * @param string $file_path Path to the file
 * @return int|false File modification time or false if file doesn't exist
 */
function boturea_get_file_version( $file_path ) {
    $full_path = get_stylesheet_directory() . $file_path;
    return file_exists( $full_path ) ? filemtime( $full_path ) : false;
}

// Chargement du thème parent Astra et style.css du thème enfant
function boturea_enqueue_parent() {
    // Parent theme style
    wp_enqueue_style(
        'astra-theme-css',
        get_template_directory_uri() . '/style.css'
    );
    // Child theme main style
    wp_enqueue_style(
        'boturea-style',
        get_stylesheet_directory_uri() . '/style.css',
        ['astra-theme-css'],
        filemtime( get_stylesheet_directory() . '/style.css' )
    );
}
add_action( 'wp_enqueue_scripts', 'boturea_enqueue_parent', 10 );

// Chargement CSS et JS du menu Boturea
function boturea_enqueue_nav() {
    wp_enqueue_style(
        'boturea-cormorant',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600&display=swap',
        [], null
    );
    wp_enqueue_style(
        'boturea-nav',
        get_stylesheet_directory_uri() . '/boturea-nav.css',
        ['boturea-cormorant'], filemtime( get_stylesheet_directory() . '/boturea-nav.css' )
    );
    wp_enqueue_script(
        'boturea-nav',
        get_stylesheet_directory_uri() . '/boturea-nav.js',
        [], filemtime( get_stylesheet_directory() . '/boturea-nav.js' ), true
    );
    if ( function_exists('WC') ) {
        wp_localize_script('boturea-nav', 'botureaNav', [
            'cartUrl'    => wc_get_cart_url(),
            'accountUrl' => get_permalink( get_option('woocommerce_myaccount_page_id') ),
            'cartCount'  => WC()->cart ? WC()->cart->get_cart_contents_count() : 0,
        ]);
    }
}
add_action( 'wp_enqueue_scripts', 'boturea_enqueue_nav', 20 );

// CSS home
function boturea_enqueue_home_css() {
    if ( is_front_page() ) {
        wp_enqueue_style(
            'boturea-front',
            get_stylesheet_directory_uri() . '/front-page.css',
            [], filemtime( get_stylesheet_directory() . '/front-page.css' )
        );
    }
}
add_action( 'wp_enqueue_scripts', 'boturea_enqueue_home_css', 30 );

// CSS boutique WooCommerce
function boturea_enqueue_shop_css() {
    if ( is_shop() || is_product_category() || is_product_tag() ) {
        wp_enqueue_style(
            'boturea-shop',
            get_stylesheet_directory_uri() . '/shop.css',
            [], filemtime( get_stylesheet_directory() . '/shop.css' )
        );
    }
}
add_action( 'wp_enqueue_scripts', 'boturea_enqueue_shop_css', 30 );
// CSS + JS page détail produit
function boturea_enqueue_single_css() {
    if ( is_product() ) {
        wp_enqueue_style(
            'boturea-single-product',
            get_stylesheet_directory_uri() . '/single-product.css',
            [], filemtime( get_stylesheet_directory() . '/single-product.css' )
        );
        wp_enqueue_script(
            'boturea-single-product-js',
            get_stylesheet_directory_uri() . '/single-product.js',
            [], filemtime( get_stylesheet_directory() . '/single-product.js' ),
            true
        );
    }
}
add_action( 'wp_enqueue_scripts', 'boturea_enqueue_single_css', 30 );


// Cacher le header natif Astra
function boturea_hide_astra_header() {
    echo '<style>
        #masthead { display:none!important; }
        body { padding-top: 52px !important; }
    </style>';

    if ( is_front_page() ) {
        echo '<style>
            .ast-container, .site-content, #primary, #content, .entry-content {
                padding: 0 !important;
                max-width: 100% !important;
            }
        </style>';
    }
}
add_action( 'wp_head', 'boturea_hide_astra_header' );

// Injecter le menu Boturea
function boturea_inject_nav() {
    $cart_url    = function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/cart/');
    $account_url = get_option('woocommerce_myaccount_page_id')
        ? get_permalink( get_option('woocommerce_myaccount_page_id') )
        : home_url('/mon-compte/');
    $cart_count  = ( function_exists('WC') && WC()->cart )
        ? WC()->cart->get_cart_contents_count() : 0;
    ?>
<nav id="boturea-nav" role="navigation" aria-label="Navigation principale">
  <div class="boturea-nav__inner">

    <button class="boturea-hamburger" id="boturea-hamburger" aria-expanded="false" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>

    <div class="boturea-nav__logo">
      <a href="<?php echo esc_url(home_url('/')); ?>">
        <img src="https://boturea.com/wp-content/uploads/2026/05/logo-boturea-1.png" alt="Boturea" height="32" />
        <span class="boturea-nav__logo-text">Boturea</span>
      </a>
    </div>

    <ul class="boturea-nav__links">
      <li class="has-dropdown">
        <span tabindex="0">Coques</span>
        <ul class="boturea-nav__dropdown">
          <li><a href="<?php echo esc_url(home_url('/coques/iphone/')); ?>">iPhone</a></li>
          <li><a href="<?php echo esc_url(home_url('/coques/samsung/')); ?>">Samsung</a></li>
          <li><a href="<?php echo esc_url(home_url('/coques/magsafe/')); ?>">MagSafe</a></li>
        </ul>
      </li>
      <li class="has-dropdown">
        <span tabindex="0">Accessoires</span>
        <ul class="boturea-nav__dropdown">
          <li><a href="<?php echo esc_url(home_url('/accessoires/protection-ecran/')); ?>">Protection écran</a></li>
          <li><a href="<?php echo esc_url(home_url('/accessoires/chargeurs/')); ?>">Chargeurs</a></li>
          <li><a href="<?php echo esc_url(home_url('/accessoires/supports/')); ?>">Supports</a></li>
        </ul>
      </li>
      <li><a href="<?php echo esc_url(home_url('/nouveautes/')); ?>">Nouveautés</a></li>
      <li><a href="<?php echo esc_url(home_url('/a-propos/')); ?>">À propos</a></li>
    </ul>

    <div class="boturea-nav__icons">

  <!-- Pill recherche desktop -->
  <button class="boturea-nav__search-pill" id="boturea-search-btn" aria-label="Rechercher">
    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <circle cx="11" cy="11" r="7"/><path d="m21 21-4.35-4.35"/>
    </svg>
    Rechercher
  </button>

  <!-- Icône loupe mobile -->
  <button class="boturea-nav__icon-btn boturea-search-mobile" id="boturea-search-btn-mobile" aria-label="Rechercher">
    <svg viewBox="0 0 24 24" fill="none" stroke="#1d1d1f" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
      <circle cx="11" cy="11" r="7"/><path d="m21 21-4.35-4.35"/>
    </svg>
  </button>

  <a class="boturea-nav__icon-btn" href="<?php echo esc_url($account_url); ?>" aria-label="Mon compte">
    <svg viewBox="0 0 24 24" fill="none" stroke="#1d1d1f" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
      <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
      <circle cx="12" cy="7" r="4"/>
    </svg>
  </a>

  <a class="boturea-nav__icon-btn" href="<?php echo esc_url($cart_url); ?>" aria-label="Panier" style="position:relative">
    <svg viewBox="0 0 24 24" fill="none" stroke="#1d1d1f" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
      <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
      <line x1="3" y1="6" x2="21" y2="6"/>
      <path d="M16 10a4 4 0 0 1-8 0"/>
    </svg>
    <?php if($cart_count > 0): ?>
    <span class="boturea-cart-count"><?php echo esc_html($cart_count); ?></span>
    <?php endif; ?>
  </a>

</div>

  </div>
</nav>

<div class="boturea-search-bar" id="boturea-search-bar">
  <form method="get" action="<?php echo esc_url(home_url('/')); ?>">
    <input type="search" name="s" placeholder="Rechercher un produit…" autocomplete="off" />
    <button type="submit" aria-label="Rechercher">
      <svg viewBox="0 0 24 24" fill="none" stroke="#1d1d1f" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="11" cy="11" r="7"/>
        <path d="m21 21-4.35-4.35"/>
      </svg>
    </button>
  </form>
  <button id="boturea-search-close" aria-label="Fermer">
    <svg viewBox="0 0 24 24" fill="none" stroke="#1d1d1f" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
      <path d="M18 6 6 18M6 6l12 12"/>
    </svg>
  </button>
</div>

<div class="boturea-mobile-panel" id="boturea-mobile-panel">
  <nav>
    <ul>
      <li><a href="<?php echo esc_url(home_url('/')); ?>">Accueil</a></li>
      
      <li class="has-sub">
        <span tabindex="0">Coques <svg width="14" viewBox="0 0 24 24" fill="none" stroke="#1d1d1f" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></span>
        <ul class="mobile-submenu">
          <li><a href="<?php echo esc_url(home_url('/coques/iphone/')); ?>">iPhone</a></li>
          <li><a href="<?php echo esc_url(home_url('/coques/samsung/')); ?>">Samsung</a></li>
          <li><a href="<?php echo esc_url(home_url('/coques/magsafe/')); ?>">MagSafe</a></li>
        </ul>
      </li>
      
      <li class="has-sub">
        <span tabindex="0">Accessoires <svg width="14" viewBox="0 0 24 24" fill="none" stroke="#1d1d1f" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></span>
        <ul class="mobile-submenu">
          <li><a href="<?php echo esc_url(home_url('/accessoires/protection-ecran/')); ?>">Protection écran</a></li>
          <li><a href="<?php echo esc_url(home_url('/accessoires/chargeurs/')); ?>">Chargeurs</a></li>
          <li><a href="<?php echo esc_url(home_url('/accessoires/supports/')); ?>">Supports</a></li>
        </ul>
      </li>
      
      <li><a href="<?php echo esc_url(home_url('/nouveautes/')); ?>">Nouveautés</a></li>
      <li><a href="<?php echo esc_url(home_url('/a-propos/')); ?>">À propos</a></li>
    </ul>
  </nav>

  <div class="boturea-mobile-icons">
    <a href="<?php echo esc_url($account_url); ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="#1d1d1f" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
        <circle cx="12" cy="7" r="4"/>
      </svg>
      Mon compte
    </a>
    <a href="<?php echo esc_url($cart_url); ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="#1d1d1f" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
        <line x1="3" y1="6" x2="21" y2="6"/>
        <path d="M16 10a4 4 0 0 1-8 0"/>
      </svg>
      Panier
    </a>
  </div>
</div>
<div class="boturea-overlay" id="boturea-overlay"></div>
    <?php
}
add_action( 'wp_body_open', 'boturea_inject_nav', 1 );

// Force le template pour la page d'accueil statique
function boturea_force_home_template( $template ) {
    if ( is_front_page() ) {
        $custom = get_stylesheet_directory() . '/page-17.php';
        if ( file_exists( $custom ) ) {
            return $custom;
        }
    }
    return $template;
}
add_filter( 'template_include', 'boturea_force_home_template' );

// ── Hooks boutique WooCommerce ──

function boturea_shop_hero() {
    if ( ! is_shop() && ! is_product_category() ) return;

    $title = is_product_category() ? single_cat_title('', false) : 'Notre boutique';
    $desc  = is_product_category()
        ? get_queried_object()->description
        : 'Coques MagSafe, protège-écrans et accessoires premium pour iPhone & Samsung.';

    echo '<div class="bts-hero">';
    echo '<div class="bts-breadcrumb-custom">';
    echo '<a href="' . esc_url(home_url('/')) . '">Accueil</a><span>/</span>';
    if ( is_product_category() ) {
        echo '<a href="' . esc_url(get_permalink(wc_get_page_id('shop'))) . '">Boutique</a><span>/</span>';
    }
    echo '<span>' . esc_html($title) . '</span>';
    echo '</div>';
    echo '<h1 class="bts-hero__title">' . esc_html($title) . '</h1>';
    if ( $desc ) {
        echo '<p class="bts-hero__desc">' . esc_html($desc) . '</p>';
    }
    echo '</div>';

    $current_cat = is_product_category() ? get_queried_object()->slug : '';
    $shop_url    = get_permalink(wc_get_page_id('shop'));
    $categories  = get_terms([
        'taxonomy'   => 'product_cat',
        'hide_empty' => true,
        'parent'     => 0,
        'exclude'    => get_option('default_product_cat'),
    ]);

    echo '<div class="bts-toolbar">';
    echo '<div class="bts-filters">';
    echo '<a href="' . esc_url($shop_url) . '" class="bts-filter-btn ' . ( ! $current_cat ? 'active' : '' ) . '">Tout</a>';
    if ( ! is_wp_error($categories) ) {
        foreach ( $categories as $cat ) {
            echo '<a href="' . esc_url(get_term_link($cat)) . '" class="bts-filter-btn ' . ( $current_cat === $cat->slug ? 'active' : '' ) . '">' . esc_html($cat->name) . '</a>';
        }
    }
    echo '</div>';
    echo '<div class="bts-toolbar__right">';
    echo '</div>';
    echo '</div>';
}
add_action('woocommerce_before_shop_loop', 'boturea_shop_hero', 1);

remove_action('woocommerce_before_shop_loop', 'woocommerce_result_count', 20);
remove_action('woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30);

function boturea_shop_ordering() {
    if ( ! is_shop() && ! is_product_category() ) return;
    echo '<div style="display:flex;align-items:center;gap:16px;margin-bottom:28px;">';
    woocommerce_result_count();
    woocommerce_catalog_ordering();
    echo '</div>';
}
add_action('woocommerce_before_shop_loop', 'boturea_shop_ordering', 5);

// ── Pastilles couleurs sous chaque produit ──
// ── Remplace boturea_color_swatches dans functions.php ──────
// Cherche : add_action('woocommerce_after_shop_loop_item_title', 'boturea_color_swatches', 5);
// Remplace TOUTE la fonction boturea_color_swatches() par ceci :

function boturea_color_swatches() {
    global $product;
    if ( ! $product ) return;

    // Lire l'attribut couleur (global)
    $colors_raw = $product->get_attribute('Couleur')
        ?: $product->get_attribute('couleur')
        ?: $product->get_attribute('pa_couleur');

    if ( ! $colors_raw ) return;

    $colors = array_map('trim', explode(',', $colors_raw));
    if ( empty($colors) ) return;

    // Map couleur_slug → couleur CSS
    $color_map = [
        'noir'         => '#1d1d1f',
        'black'        => '#1d1d1f',
        'gris'         => '#8e8e93',
        'gray'         => '#8e8e93',
        'grey'         => '#8e8e93',
        'vert'         => '#2D4A35',
        'green'        => '#2D4A35',
        'violet'       => '#7c3aed',
        'violet-clair' => '#a78bfa',
        'violet clair' => '#a78bfa',
        'purple'       => '#7c3aed',
        'bleu'         => '#2563eb',
        'blue'         => '#2563eb',
        'rose'         => '#ec4899',
        'pink'         => '#ec4899',
        'orange'       => '#E8A020',
        'transparent'  => 'transparent',
        'blanc'        => '#ffffff',
        'white'        => '#ffffff',
        'rouge'        => '#ef4444',
        'red'          => '#ef4444',
        'jaune'        => '#eab308',
        'yellow'       => '#eab308',
    ];

    // Map couleur_slug → URL image variation
    $variation_images = [];
    if ( $product->is_type('variable') ) {
        $variations = $product->get_available_variations();
        foreach ( $variations as $v ) {
            $attrs = $v['attributes'] ?? [];
            $color_slug = $attrs['attribute_pa_couleur']
                ?? $attrs['attribute_couleur']
                ?? $attrs['attribute_Couleur']
                ?? '';
            if ( $color_slug && ! empty($v['image']['url']) ) {
                $variation_images[ $color_slug ] = $v['image']['url'];
            }
        }
    }

    echo '<div class="bts-swatches">';
    $shown = 0;
    foreach ( array_slice($colors, 0, 6) as $color ) {
        $label = trim($color);
        $key   = strtolower($label);
        $slug  = sanitize_title($label);
        $css   = $color_map[$key] ?? $color_map[$slug] ?? '#ccc';
        $cls   = ($key === 'transparent') ? 'bts-swatch bts-swatch--transparent' : 'bts-swatch';

        // Image de la variation pour cette couleur
        $img_url = $variation_images[$slug] ?? $variation_images[$key] ?? '';
        $data_img = $img_url ? ' data-image="' . esc_url($img_url) . '"' : '';

        echo '<span class="' . esc_attr($cls) . '" style="background:' . esc_attr($css) . ';" title="' . esc_attr($label) . '"' . $data_img . '></span>';
        $shown++;
    }
    if ( count($colors) > 6 ) {
        echo '<span class="bts-swatch-more">+' . (count($colors) - 6) . '</span>';
    }
    echo '</div>';
}
add_action('woocommerce_after_shop_loop_item_title', 'boturea_color_swatches', 5);

// ── Galerie data pour slider hover — via filtre post_class ──
function boturea_gallery_data() {
    global $product;
    if ( ! $product ) return;

    $gallery_ids = $product->get_gallery_image_ids();
    if ( empty($gallery_ids) ) return;

    $images = [];

    // Image principale
    $main_id = $product->get_image_id();
    if ( $main_id ) {
        $url = wp_get_attachment_image_url($main_id, 'woocommerce_single');
        if ( $url ) $images[] = $url;
    }
    // Images galerie
    foreach ( $gallery_ids as $id ) {
        $url = wp_get_attachment_image_url($id, 'woocommerce_single');
        if ( $url ) $images[] = $url;
    }

    if ( count($images) < 2 ) return;

    // Stocker dans une variable globale pour le filtre post_thumbnail_html
    $GLOBALS['bts_current_gallery'] = $images;
}
add_action('woocommerce_before_shop_loop_item_title', 'boturea_gallery_data', 1);

// Injecter data-gallery sur le wrap via JS inline propre
function boturea_inject_gallery_script() {
    global $product;
    if ( ! isset($GLOBALS['bts_current_gallery']) ) return;

    $images = $GLOBALS['bts_current_gallery'];
    unset($GLOBALS['bts_current_gallery']);

    // JSON encodé proprement, sans double échappement
    $json = json_encode($images, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

    echo '<script>
(function(){
  var items = document.querySelectorAll("ul.products li.product");
  var last = items[items.length-1];
  if(last){
    var wrap = last.querySelector(".astra-shop-thumbnail-wrap");
    if(wrap) wrap.setAttribute("data-gallery", ' . json_encode($json) . ');
  }
})();
</script>';
}
add_action('woocommerce_after_shop_loop_item', 'boturea_inject_gallery_script', 1);

// ── Enqueue JS slider boutique ──
function boturea_enqueue_shop_js() {
    if ( is_shop() || is_product_category() ) {
        wp_enqueue_script(
            'boturea-shop-slider',
            get_stylesheet_directory_uri() . '/shop-slider.js',
            [], filemtime( get_stylesheet_directory() . '/shop-slider.js' ),
            true
        );
        wp_enqueue_script(
            'boturea-shop-carousel',
            get_stylesheet_directory_uri() . '/shop-carousel.js',
            [], filemtime( get_stylesheet_directory() . '/shop-carousel.js' ),
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'boturea_enqueue_shop_js', 35);

// Masquer le nombre exact de stock
add_filter('woocommerce_get_availability_text', function($text, $product) {
    if ($product->is_in_stock()) return 'En stock';
    return 'Rupture de stock';
}, 10, 2);

// CSS + JS page Panier Customisé Style Apple
function boturea_enqueue_cart_assets() {
    if ( is_cart() ) {
        wp_enqueue_style(
            'boturea-cart-custom',
            get_stylesheet_directory_uri() . '/cart-custom.css',
            [], filemtime( get_stylesheet_directory() . '/cart-custom.css' )
        );
        wp_enqueue_script(
            'boturea-cart-custom-js',
            get_stylesheet_directory_uri() . '/cart-custom.js',
            ['jquery'], filemtime( get_stylesheet_directory() . '/cart-custom.js' ),
            true
        );
    }
}
add_action( 'wp_enqueue_scripts', 'boturea_enqueue_cart_assets', 30 );

// CSS + JS page Commander
function boturea_enqueue_checkout_assets() {
    if ( function_exists('is_checkout') && is_checkout() && ! is_wc_endpoint_url('order-received') && ! is_wc_endpoint_url('order-pay') ) {
        wp_enqueue_style(
            'boturea-checkout-custom',
            get_stylesheet_directory_uri() . '/checkout-custom.css',
            [],
            filemtime( get_stylesheet_directory() . '/checkout-custom.css' )
        );

        wp_enqueue_script(
            'boturea-checkout-custom-js',
            get_stylesheet_directory_uri() . '/checkout-custom.js',
            ['jquery'],
            filemtime( get_stylesheet_directory() . '/checkout-custom.js' ),
            true
        );
    }
}
add_action( 'wp_enqueue_scripts', 'boturea_enqueue_checkout_assets', 30 );

function boturea_enqueue_thankyou_css() {
    if ( is_order_received_page() ) {
        wp_enqueue_style(
            'boturea-thankyou',
            get_stylesheet_directory_uri() . '/thankyou-custom.css',
            [], filemtime( get_stylesheet_directory() . '/thankyou-custom.css' )
        );
    }
}
add_action( 'wp_enqueue_scripts', 'boturea_enqueue_thankyou_css', 30 );

function boturea_enqueue_home_js() {
    if ( is_front_page() ) {
        wp_enqueue_script(
            'boturea-home-reveal',
            get_stylesheet_directory_uri() . '/home-reveal.js',
            [], filemtime( get_stylesheet_directory() . '/home-reveal.js' ),
            true
        );
    }
}
add_action( 'wp_enqueue_scripts', 'boturea_enqueue_home_js', 30 );

// Désactiver le calcul des frais de port uniquement sur la page panier
add_filter( 'woocommerce_cart_ready_to_calc_shipping', function( $show_shipping ) {
    if ( is_cart() ) {
        return false; // Coupe le calcul sur le panier
    }
    return $show_shipping; // Laisse le calcul actif sur le checkout
}, 99 );

// ══════════════════════════════════════════
// CAROUSEL WRAPPER — Transform grid to carousel
// ══════════════════════════════════════════
function boturea_wrap_carousel() {
    if ( is_shop() || is_product_category() ) {
        ?>
        <div class="bts-carousel">
            <div class="carousel-wrapper">
                <ul class="products columns-4 carousel-track">
        <?php
    }
}
function boturea_close_carousel() {
    if ( is_shop() || is_product_category() ) {
        ?>
                </ul>
            </div>
            <div class="carousel-controls">
                <button class="carousel-prev" aria-label="Previous products">←</button>
                <div class="carousel-dots"></div>
                <button class="carousel-next" aria-label="Next products">→</button>
            </div>
        </div>
        <script>
            (function() {
                const carousel = document.querySelector('.bts-carousel');
                if (!carousel) return;
                
                const slides = carousel.querySelectorAll('.carousel-slide');
                slides.forEach((_, i) => {
                    const dot = document.createElement('span');
                    dot.className = `carousel-dot ${i === 0 ? 'active' : ''}`;
                    carousel.querySelector('.carousel-dots').appendChild(dot);
                });
            })();
        </script>
        <?php
    }
}

add_action('woocommerce_after_shop_loop', function() {
    remove_action('woocommerce_after_shop_loop', 'woocommerce_pagination', 10);
}, 9);

// Wrap each product in carousel-slide
add_filter('post_class', function($classes, $post_id = null) {
    if ( (is_shop() || is_product_category()) && get_post_type($post_id) === 'product' ) {
        $classes[] = 'carousel-slide';
    }
    return $classes;
}, 10, 2);
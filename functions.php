<?php
/**
 * Astra Child Theme - Functions
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// Styles d'exemple « Collections Design », redirections, outil admin de nettoyage.
require_once get_stylesheet_directory() . '/inc/collections-design.php';
require_once get_stylesheet_directory() . '/inc/prix-2026-12.php'; // nouveaux prix, appliqués une fois
if ( is_admin() ) {
    require_once get_stylesheet_directory() . '/inc/admin-nettoyage.php';
}

// ══════════════════════════════════════════════════════════════
// SEO — titres (déjà gérés par WordPress/Astra), meta description,
// Open Graph, Twitter Card, canonical et données structurées JSON-LD.
// Aucun plugin SEO n'était actif : ces balises étaient toutes absentes
// (vérifié sur la home, une fiche produit et une catégorie).
// ══════════════════════════════════════════════════════════════

// Description par défaut du site, réutilisée partout où aucun contenu
// plus spécifique (extrait, description produit/catégorie) n'existe.
function boturea_default_description() {
    $tagline = get_bloginfo( 'description' );
    return $tagline ? $tagline : 'Boturea — coques, verres trempés et accessoires premium pour iPhone et Samsung. Protection maximale, compatibilité MagSafe et livraison rapide.';
}

// Description adaptée au type de page actuellement affichée.
function boturea_current_description() {
    if ( is_front_page() ) {
        return boturea_default_description();
    }
    if ( function_exists( 'is_product' ) && is_product() ) {
        $product = wc_get_product( get_the_ID() );
        if ( $product ) {
            $desc = $product->get_short_description();
            if ( ! $desc ) $desc = $product->get_description();
            $desc = wp_strip_all_tags( $desc );
            if ( $desc ) return wp_trim_words( $desc, 35, '…' );
        }
    }
    if ( function_exists( 'is_product_category' ) && is_product_category() ) {
        $term = get_queried_object();
        if ( $term && ! empty( $term->description ) ) {
            return wp_trim_words( wp_strip_all_tags( $term->description ), 35, '…' );
        }
        return 'Découvrez notre sélection ' . single_cat_title( '', false ) . ' — qualité premium, compatibilité MagSafe, livraison rapide.';
    }
    if ( is_singular() ) {
        $excerpt = get_the_excerpt();
        if ( $excerpt ) return wp_trim_words( wp_strip_all_tags( $excerpt ), 35, '…' );
    }
    return boturea_default_description();
}

// Image représentative de la page actuelle (Open Graph / Twitter Card).
function boturea_current_image() {
    if ( function_exists( 'is_product' ) && is_product() ) {
        $img_id = get_post_thumbnail_id( get_the_ID() );
        if ( $img_id ) {
            $src = wp_get_attachment_image_src( $img_id, 'large' );
            if ( $src ) return $src[0];
        }
    } elseif ( is_singular() && has_post_thumbnail() ) {
        $src = wp_get_attachment_image_src( get_post_thumbnail_id(), 'large' );
        if ( $src ) return $src[0];
    }
    $site_icon = get_site_icon_url( 512 );
    if ( $site_icon ) return $site_icon;
    return get_stylesheet_directory_uri() . '/assets/images/logo/Principal.png';
}

add_action( 'wp_head', function () {
    if ( is_admin() ) return;

    $description = boturea_current_description();
    $image       = boturea_current_image();
    $site_name   = get_bloginfo( 'name' );

    // Canonical — WordPress fournit déjà l'URL canonique correcte pour
    // les contenus singuliers (produits, pages) ; on construit la même
    // chose pour les autres types de page (catégories, boutique...).
    // is_front_page() d'abord et explicitement : sur "latest posts" (page
    // d'accueil non singulière), le repli plus bas reprendrait l'URL brute
    // avec ses éventuels paramètres de requête (?nocache=..., etc.).
    if ( is_front_page() ) {
        $canonical = home_url( '/' );
    } elseif ( is_singular() ) {
        $canonical = wp_get_canonical_url();
    } elseif ( function_exists( 'is_product_category' ) && is_product_category() ) {
        $canonical = get_term_link( get_queried_object() );
    } elseif ( function_exists( 'is_shop' ) && is_shop() ) {
        $canonical = get_permalink( wc_get_page_id( 'shop' ) );
    } else {
        $path = strtok( $_SERVER['REQUEST_URI'] ?? '', '?' );
        $canonical = home_url( $path );
    }
    if ( is_wp_error( $canonical ) || ! $canonical ) $canonical = home_url( '/' );

    echo "\n<!-- SEO Boturea -->\n";
    echo '<meta name="description" content="' . esc_attr( $description ) . '" />' . "\n";
    echo '<link rel="canonical" href="' . esc_url( $canonical ) . '" />' . "\n";

    echo '<meta property="og:site_name" content="' . esc_attr( $site_name ) . '" />' . "\n";
    echo '<meta property="og:locale" content="fr_FR" />' . "\n";
    echo '<meta property="og:type" content="' . ( ( function_exists( 'is_product' ) && is_product() ) ? 'product' : 'website' ) . '" />' . "\n";
    echo '<meta property="og:title" content="' . esc_attr( wp_get_document_title() ) . '" />' . "\n";
    echo '<meta property="og:description" content="' . esc_attr( $description ) . '" />' . "\n";
    echo '<meta property="og:url" content="' . esc_url( $canonical ) . '" />' . "\n";
    if ( $image ) echo '<meta property="og:image" content="' . esc_url( $image ) . '" />' . "\n";

    echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr( wp_get_document_title() ) . '" />' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '" />' . "\n";
    if ( $image ) echo '<meta name="twitter:image" content="' . esc_url( $image ) . '" />' . "\n";
    echo "<!-- /SEO Boturea -->\n";
}, 1 );

// Données structurées JSON-LD — Organization/WebSite sur tout le site,
// Product sur les fiches produit, BreadcrumbList partout où le fil
// d'ariane (boturea_breadcrumb) s'affiche.
add_action( 'wp_footer', function () {
    if ( is_admin() ) return;

    $graphs = [];

    $graphs[] = [
        '@type' => 'Organization',
        '@id'   => home_url( '/#organization' ),
        'name'  => get_bloginfo( 'name' ),
        'url'   => home_url( '/' ),
        'logo'  => get_stylesheet_directory_uri() . '/assets/images/logo/Principal.png',
        // Réseaux officiels : aide Google à relier le site à ses comptes.
        'sameAs' => [
            'https://www.instagram.com/boturea_officiel/',
            'https://www.tiktok.com/@boturea_officiel',
        ],
    ];
    $graphs[] = [
        '@type'   => 'WebSite',
        '@id'     => home_url( '/#website' ),
        'name'    => get_bloginfo( 'name' ),
        'url'     => home_url( '/' ),
        'publisher' => [ '@id' => home_url( '/#organization' ) ],
    ];

    if ( function_exists( 'is_product' ) && is_product() ) {
        $product = wc_get_product( get_the_ID() );
        if ( $product ) {
            $img_id  = get_post_thumbnail_id( get_the_ID() );
            $img_url = $img_id ? wp_get_attachment_image_url( $img_id, 'large' ) : '';
            $graphs[] = [
                '@type'       => 'Product',
                'name'        => $product->get_name(),
                'description' => wp_strip_all_tags( $product->get_short_description() ?: $product->get_description() ),
                'image'       => $img_url ? [ $img_url ] : [],
                'sku'         => $product->get_sku() ?: (string) $product->get_id(),
                'offers'      => [
                    '@type'         => 'Offer',
                    'url'           => get_permalink( $product->get_id() ),
                    'priceCurrency' => get_woocommerce_currency(),
                    'price'         => $product->get_price() ?: '0',
                    'availability'  => $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                ],
            ];
        }
    }

    // Fil d'ariane — même logique que boturea_breadcrumb() (functions.php)
    // pour rester cohérent avec ce qui s'affiche à l'écran.
    if ( ! is_front_page() ) {
        $crumbs = [ [ 'name' => 'Accueil', 'item' => home_url( '/' ) ] ];
        if ( function_exists( 'is_shop' ) && is_shop() ) {
            $crumbs[] = [ 'name' => 'Boutique', 'item' => get_permalink( wc_get_page_id( 'shop' ) ) ];
        } elseif ( function_exists( 'is_product_category' ) && is_product_category() ) {
            $crumbs[] = [ 'name' => 'Boutique', 'item' => get_permalink( wc_get_page_id( 'shop' ) ) ];
            $crumbs[] = [ 'name' => single_cat_title( '', false ), 'item' => get_term_link( get_queried_object() ) ];
        } elseif ( function_exists( 'is_product' ) && is_product() ) {
            $crumbs[] = [ 'name' => 'Boutique', 'item' => get_permalink( wc_get_page_id( 'shop' ) ) ];
            $cats = get_the_terms( get_the_ID(), 'product_cat' );
            if ( $cats && ! is_wp_error( $cats ) ) {
                $cat = array_shift( $cats );
                $crumbs[] = [ 'name' => $cat->name, 'item' => get_term_link( $cat ) ];
            }
            $crumbs[] = [ 'name' => get_the_title(), 'item' => get_permalink() ];
        } elseif ( is_page() ) {
            $crumbs[] = [ 'name' => get_the_title(), 'item' => get_permalink() ];
        }

        if ( count( $crumbs ) > 1 ) {
            $list_items = [];
            foreach ( $crumbs as $i => $crumb ) {
                $list_items[] = [
                    '@type'    => 'ListItem',
                    'position' => $i + 1,
                    'name'     => $crumb['name'],
                    'item'     => $crumb['item'],
                ];
            }
            $graphs[] = [
                '@type'           => 'BreadcrumbList',
                'itemListElement' => $list_items,
            ];
        }
    }

    $json_ld = [
        '@context' => 'https://schema.org',
        '@graph'   => $graphs,
    ];
    // Slashes volontairement PAS déséchappés (JSON_UNESCAPED_SLASHES) : ce
    // JSON est injecté tel quel dans un <script>, "/" échappé en "\/" évite
    // qu'un contenu produit contenant "</script>" ne casse la page.
    echo '<script type="application/ld+json">' . wp_json_encode( $json_ld, JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}, 5 );

// Allègement : WordPress charge par défaut un script + du CSS pour le
// support des emojis "legacy" (navigateurs très anciens) sur chaque
// page — inutile ici, tous les navigateurs modernes affichent les
// emojis nativement.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'rsd_link' );

// Le canonical natif de WordPress (rel_canonical, ne couvre que les
// contenus singuliers) fait doublon avec le nôtre ci-dessus, qui couvre
// aussi les catégories produit et la boutique.
remove_action( 'wp_head', 'rel_canonical' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );

// ══════════════════════════════════════════════════════════════
// NOTICES WOOCOMMERCE — pop-up flottant (bouton fermer + disparition
// automatique), style commun défini dans assets/css/notices.css.
// Script inline synchrone (pas enqueue) pour éviter tout risque de JS
// différé par LiteSpeed sur un élément déjà présent au chargement ; un
// MutationObserver couvre aussi les notices injectées en AJAX (coupon,
// ajout au panier sans rechargement de page).
// ══════════════════════════════════════════════════════════════
add_action( 'wp_footer', function () {
    if ( is_admin() ) return;
    ?>
    <script>
    (function () {
      var CLOSE_ICON = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>';

      function setup( el ) {
        if ( el.dataset.bnoticeInit ) return;
        el.dataset.bnoticeInit = '1';

        var btn = document.createElement( 'button' );
        btn.type = 'button';
        btn.className = 'bnotice-close';
        btn.setAttribute( 'aria-label', 'Fermer' );
        btn.innerHTML = CLOSE_ICON;
        btn.addEventListener( 'click', function () { el.remove(); } );
        el.appendChild( btn );

        if ( el.classList.contains( 'woocommerce-message' ) || el.classList.contains( 'woocommerce-info' ) ) {
          setTimeout( function () { if ( el.isConnected ) el.remove(); }, 5000 );
        }
      }

      var SELECTOR = '.woocommerce-error, .woocommerce-message, .woocommerce-info';
      document.querySelectorAll( SELECTOR ).forEach( setup );

      new MutationObserver( function ( mutations ) {
        mutations.forEach( function ( m ) {
          m.addedNodes.forEach( function ( n ) {
            if ( n.nodeType !== 1 ) return;
            if ( n.matches && n.matches( SELECTOR ) ) setup( n );
            if ( n.querySelectorAll ) n.querySelectorAll( SELECTOR ).forEach( setup );
          } );
        } );
      } ).observe( document.body, { childList: true, subtree: true } );
    })();
    </script>
    <?php
} );

// ══════════════════════════════════════════════════════════════
// STYLES & SCRIPTS
// ══════════════════════════════════════════════════════════════

add_action( 'wp_enqueue_scripts', 'boturea_enqueue_styles' );

function boturea_enqueue_styles() {
    wp_enqueue_style( 'astra-style', get_template_directory_uri() . '/style.css' );

    // ── Police Plus Jakarta Sans ──
    wp_enqueue_style(
        'boturea-jakarta',
        'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
        [], null
    );

    // ── Navigation ──
    wp_enqueue_style(
        'boturea-nav',
        get_stylesheet_directory_uri() . '/boturea-nav.css',
        [ 'boturea-jakarta' ],
        filemtime( get_stylesheet_directory() . '/boturea-nav.css' )
    );
    wp_enqueue_script(
        'boturea-nav',
        get_stylesheet_directory_uri() . '/boturea-nav.js',
        [],
        filemtime( get_stylesheet_directory() . '/boturea-nav.js' ),
        true
    );

    // ── Footer ──
    wp_enqueue_style(
        'boturea-footer',
        get_stylesheet_directory_uri() . '/assets/css/footer.css',
        [],
        filemtime( get_stylesheet_directory() . '/assets/css/footer.css' )
    );

    // ── CSS modulaire (design system) ──
    $css_files = [
        'variables'    => '/assets/css/variables.css',
        'collections'  => '/assets/css/collections.css',
        'page-design'         => '/assets/css/page-design.css',
        'page-nos-collections'=> '/assets/css/page-nos-collections.css',
        'page-about'          => '/assets/css/page-about.css',
        'page-contact'        => '/assets/css/page-contact.css',
        'page-404'            => '/assets/css/page-404.css',
        'notices'             => '/assets/css/notices.css',
        'chatbot'             => '/assets/css/chatbot.css',
        'currency'            => '/assets/css/currency.css',
        'legal'               => '/assets/css/legal.css',
        'shop-hero'    => '/assets/css/shop-hero.css',
        'shop-page'    => '/assets/css/shop-page.css',
        'category-page'  => '/assets/css/category-page.css',
        'single-product' => '/assets/css/single-product.css',
        'account'        => '/assets/css/account.css', // v2
        'login'          => '/assets/css/login.css',
        'product-loop'   => '/assets/css/product-loop.css',
        'cart'           => '/assets/css/cart.css',
        'cart-drawer'    => '/assets/css/cart-drawer.css',
        'checkout'       => '/assets/css/checkout.css',
        'responsive'     => '/assets/css/responsive.css',
        'hero'        => '/assets/css/hero.css',
        'showcase'    => '/assets/css/showcase.css',
        'bestsellers' => '/assets/css/bestsellers.css',
        'feature'     => '/assets/css/feature.css',
        'reassurance' => '/assets/css/reassurance.css',
        'woocommerce' => '/assets/css/woocommerce.css',
        'child-style' => '/style.css',
    ];

    foreach ( $css_files as $handle => $path ) {
        wp_enqueue_style(
            'astra-child-' . $handle,
            get_stylesheet_directory_uri() . $path,
            [],
            filemtime( get_stylesheet_directory() . $path )
        );
    }

    // GSAP pour le showcase (uniquement sur la homepage)
    if ( is_front_page() ) {
        wp_enqueue_script( 'gsap', get_stylesheet_directory_uri() . '/assets/js/gsap.min.js', [], '3.12.5', true );
        wp_enqueue_script(
            'boturea-showcase',
            get_stylesheet_directory_uri() . '/assets/js/showcase-gsap.js',
            [ 'gsap' ],
            filemtime( get_stylesheet_directory() . '/assets/js/showcase-gsap.js' ),
            true
        );
    }

    wp_enqueue_script(
        'astra-child-interactions',
        get_stylesheet_directory_uri() . '/assets/js/interactions.js',
        [],
        filemtime( get_stylesheet_directory() . '/assets/js/interactions.js' ),
        true
    );

    // Panier latéral : chargé partout (le déclencheur est l'icône panier du header)
    wp_enqueue_script(
        'boturea-cart-drawer',
        get_stylesheet_directory_uri() . '/assets/js/cart-drawer.js',
        [],
        filemtime( get_stylesheet_directory() . '/assets/js/cart-drawer.js' ),
        true
    );
    wp_localize_script( 'boturea-cart-drawer', 'boturea_cart', [
        'get_url'    => admin_url( 'admin-ajax.php' ) . '?action=boturea_get_cart_drawer',
        'qty_url'    => admin_url( 'admin-ajax.php' ) . '?action=boturea_cart_update_qty',
        'remove_url' => admin_url( 'admin-ajax.php' ) . '?action=boturea_cart_remove_item',
        'add_url'    => admin_url( 'admin-ajax.php' ) . '?action=boturea_add_to_cart',
        'cart_url'   => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/panier/' ),
    ] );

    // JS single product : uniquement sur les fiches produit
    if ( function_exists( 'is_product' ) && is_product() ) {
        wp_enqueue_script(
            'boturea-single-product',
            get_stylesheet_directory_uri() . '/assets/js/single-product.js',
            [ 'jquery', 'boturea-cart-drawer' ],
            filemtime( get_stylesheet_directory() . '/assets/js/single-product.js' ),
            true
        );
    }

    // Cartes produit des pages catégorie : carrousel image (flèches) + favoris.
    if ( function_exists( 'is_product_category' ) && is_product_category() ) {
        wp_enqueue_script(
            'boturea-category-page',
            get_stylesheet_directory_uri() . '/assets/js/category-page.js',
            [],
            filemtime( get_stylesheet_directory() . '/assets/js/category-page.js' ),
            true
        );
    }
}

// Filet de sécurité : WC_Form_Handler::add_to_cart_action() est câblé sur
// 'wp_loaded' et traite CHAQUE requête (y compris admin-ajax.php) dès qu'un
// champ $_REQUEST['add-to-cart'] est présent — indépendamment de l'action
// ajax appelée. Notre JS ne poste plus ce nom de champ (product_id à la
// place, voir boturea_ajax_add_to_cart), mais on désactive quand même ce
// gestionnaire classique tôt, avant qu'il ne s'exécute, par prudence — sinon
// un article posté deux fois (une fois par ce gestionnaire natif, une fois
// par notre propre appel à add_to_cart) était compté deux fois d'affilée.
add_action( 'init', function () {
    if ( isset( $_GET['action'] ) && 'boturea_add_to_cart' === $_GET['action'] ) {
        remove_action( 'wp_loaded', [ 'WC_Form_Handler', 'add_to_cart_action' ], 20 );
    }
}, 5 );

// Ajout au panier AJAX depuis la fiche produit.
// WC_AJAX::add_to_cart (le endpoint natif wc-ajax) ne lit jamais les
// champs attribute_pa_* postés par le formulaire — il ne fonctionne que
// pour une variation dont tous les attributs sont explicitement fixés.
// Dès qu'un attribut est en "Any" (ex: un porte-cartes utilisable sur
// plusieurs modèles), WooCommerce exige que le client précise sa valeur,
// ce qui casse le endpoint natif ("Modèle est un champ obligatoire").
// On réimplémente donc l'équivalent du formulaire classique en AJAX,
// avec en plus le vrai message d'erreur renvoyé directement.
add_action( 'wp_ajax_boturea_add_to_cart', 'boturea_ajax_add_to_cart' );
add_action( 'wp_ajax_nopriv_boturea_add_to_cart', 'boturea_ajax_add_to_cart' );
function boturea_ajax_add_to_cart() {
    if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
        wp_send_json( [ 'error' => true, 'message' => "Le panier n'est pas disponible." ] );
    }

    $product_id   = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
    $quantity     = empty( $_POST['quantity'] ) ? 1 : wc_stock_amount( wp_unslash( $_POST['quantity'] ) );
    $variation_id = isset( $_POST['variation_id'] ) ? absint( $_POST['variation_id'] ) : 0;

    $variation = [];
    foreach ( $_POST as $key => $value ) {
        if ( 0 === strpos( $key, 'attribute_' ) ) {
            $variation[ $key ] = wc_clean( wp_unslash( $value ) );
        }
    }

    $passed_validation = apply_filters( 'woocommerce_add_to_cart_validation', true, $product_id, $quantity, $variation_id, $variation );
    $cart_item_key      = $passed_validation ? WC()->cart->add_to_cart( $product_id, $quantity, $variation_id, $variation ) : false;

    if ( $cart_item_key ) {
        do_action( 'woocommerce_ajax_added_to_cart', $product_id );

        ob_start();
        woocommerce_mini_cart();
        $mini_cart = ob_get_clean();

        wp_send_json( [
            'error'       => false,
            'fragments'   => apply_filters( 'woocommerce_add_to_cart_fragments', [
                'div.widget_shopping_cart_content' => '<div class="widget_shopping_cart_content">' . $mini_cart . '</div>',
            ] ),
            'cart_hash'   => WC()->cart->get_cart_hash(),
            'cart_count'  => WC()->cart->get_cart_contents_count(),
            'added_html'  => boturea_render_added_to_cart( $cart_item_key ),
            'drawer_html' => boturea_render_cart_drawer(),
        ] );
    }

    $messages = [];
    foreach ( wc_get_notices( 'error' ) as $notice ) {
        $messages[] = wp_strip_all_tags( is_array( $notice ) ? ( $notice['notice'] ?? '' ) : $notice );
    }
    wc_clear_notices();

    wp_send_json( [
        'error'   => true,
        'message' => $messages ? implode( ' ', $messages ) : "Impossible d'ajouter ce produit au panier.",
    ] );
}

// ══════════════════════════════════════════════════════════════
// PANIER LATÉRAL (drawer)
// ══════════════════════════════════════════════════════════════

// Seuil de livraison gratuite. Modifiable ici, ET reflété réellement
// sur les frais de port (pas juste une promesse visuelle dans le panier).
define( 'BOTUREA_FREE_SHIPPING_THRESHOLD', 20000 );

add_filter( 'woocommerce_package_rates', function ( $rates, $package ) {
    if ( ! WC()->cart || WC()->cart->get_subtotal() < BOTUREA_FREE_SHIPPING_THRESHOLD ) {
        return $rates;
    }
    foreach ( $rates as $rate ) {
        if ( 'flat_rate' === $rate->method_id ) {
            $rate->cost = 0;
            if ( ! empty( $rate->taxes ) ) {
                $rate->taxes = array_map( '__return_zero', $rate->taxes );
            }
        }
    }
    return $rates;
}, 100, 2 );

/**
 * Suggestion croisée intelligente basée sur ce qu'il y a DANS le panier :
 * si le panier contient une coque pour un modèle donné, propose le
 * protège-écran du même modèle (et inversement) — jamais de titre deviné.
 */
function boturea_get_cart_model_cross_sell( $limit = 2 ) {
    if ( ! WC()->cart || WC()->cart->is_empty() ) {
        return [];
    }

    $model_terms   = [];
    $cats_in_cart  = [];
    $ids_in_cart   = [];

    foreach ( WC()->cart->get_cart() as $item ) {
        $pid = $item['product_id'];
        $ids_in_cart[] = $pid;
        $ids_in_cart[] = $item['variation_id'] ?: $pid;

        $terms = wp_get_post_terms( $pid, 'pa_modele', [ 'fields' => 'ids' ] );
        if ( ! is_wp_error( $terms ) ) {
            $model_terms = array_merge( $model_terms, $terms );
        }

        if ( has_term( 'coques-de-telephone', 'product_cat', $pid ) ) {
            $cats_in_cart['coques-de-telephone'] = true;
        }
        if ( has_term( 'protecteurs-decran', 'product_cat', $pid ) ) {
            $cats_in_cart['protecteurs-decran'] = true;
        }
    }

    $model_terms = array_unique( $model_terms );
    if ( empty( $model_terms ) ) {
        return [];
    }

    // Cible : la catégorie opposée à ce qui est déjà dans le panier.
    // Si les deux (ou aucune) sont déjà présentes, on ne suggère rien.
    if ( isset( $cats_in_cart['coques-de-telephone'] ) && ! isset( $cats_in_cart['protecteurs-decran'] ) ) {
        $target_slug = 'protecteurs-decran';
    } elseif ( isset( $cats_in_cart['protecteurs-decran'] ) && ! isset( $cats_in_cart['coques-de-telephone'] ) ) {
        $target_slug = 'coques-de-telephone';
    } else {
        return [];
    }

    // On récupère un lot plus large que $limit, car certains résultats
    // seront écartés par le filtre is_purchasable() (prix manquant,
    // rupture de stock…) — plafonner la requête à $limit ferait perdre
    // des candidats valides qui existent réellement au-delà du plafond.
    $fetch_count = max( $limit * 4, 20 );

    $query = new WP_Query( [
        'post_type'           => 'product',
        'post_status'         => 'publish',
        'posts_per_page'      => $fetch_count,
        'post__not_in'        => array_unique( $ids_in_cart ),
        'ignore_sticky_posts' => true,
        'tax_query'           => [
            'relation' => 'AND',
            [ 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => $target_slug ],
            [ 'taxonomy' => 'pa_modele', 'field' => 'term_id', 'terms' => $model_terms ],
        ],
    ] );

    // Pas de repli hors-modèle : suggérer un protège-écran pour un AUTRE
    // téléphone que celui déjà dans le panier n'a aucun sens pour le
    // client. On affiche donc uniquement les vraies correspondances par
    // modèle, quitte à en montrer moins que $limit.
    $products = [];
    foreach ( $query->posts as $post ) {
        if ( count( $products ) >= $limit ) break;
        $p = wc_get_product( $post->ID );
        if ( $p && $p->is_purchasable() ) {
            $products[] = $p;
        }
    }

    return $products;
}

/**
 * Résout une variation "ajoutable en un clic" pour un produit variable
 * de la suggestion croisée : variation par défaut du produit si définie,
 * sinon la première variation achetable en stock. Résout aussi les
 * attributs stockés en "Any" (ex: pa_modele vide) quand le produit
 * parent n'a qu'une seule valeur possible pour cet attribut — jamais
 * de choix arbitraire quand plusieurs valeurs réelles existent.
 *
 * @return array{0:int,1:array} [variation_id, attributs à poster]
 */
function boturea_pick_cross_sell_variation( $product ) {
    if ( ! $product->is_type( 'variable' ) ) {
        return [ 0, [] ];
    }

    $variation_id  = 0;
    $default_attrs = $product->get_default_attributes();
    if ( $default_attrs ) {
        $data_store   = WC_Data_Store::load( 'product' );
        $variation_id = $data_store->find_matching_product_variation( $product, $default_attrs );
    }

    if ( ! $variation_id ) {
        foreach ( $product->get_children() as $vid ) {
            $v = wc_get_product( $vid );
            if ( $v && $v->is_purchasable() && $v->is_in_stock() ) {
                $variation_id = $vid;
                break;
            }
        }
    }

    if ( ! $variation_id ) {
        return [ 0, [] ];
    }

    $variation      = wc_get_product( $variation_id );
    $stored_attrs   = $variation->get_variation_attributes();
    $resolved_attrs = [];

    foreach ( $stored_attrs as $key => $value ) {
        if ( '' !== $value ) {
            continue; // valeur déjà concrète sur la variation
        }
        $attr_name = str_replace( 'attribute_', '', $key );
        $terms     = wc_get_product_terms( $product->get_id(), $attr_name, [ 'fields' => 'slugs' ] );
        if ( 1 === count( $terms ) ) {
            $resolved_attrs[ $key ] = $terms[0];
        }
    }

    // Si un attribut reste ambigu (plusieurs valeurs réelles possibles,
    // stockées "Any" sur la variation), impossible d'ajouter en un clic
    // de façon fiable — on laisse la fiche produit décider.
    foreach ( $stored_attrs as $key => $value ) {
        if ( '' === $value && ! isset( $resolved_attrs[ $key ] ) ) {
            return [ 0, [] ];
        }
    }

    return [ $variation_id, $resolved_attrs ];
}

/**
 * Bloc de suggestion croisée (image + nom + prix + ajout rapide),
 * partagé entre l'étape "ajouté au panier" et le panier complet.
 */
function boturea_render_xsell_block( $heading, $limit = 2 ) {
    $cross_sell = boturea_get_cart_model_cross_sell( $limit );
    if ( ! $cross_sell ) {
        return '';
    }

    ob_start();
    ?>
    <div class="bcd-xsell">
      <div class="bcd-xsell__head"><?php echo esc_html( $heading ); ?></div>
      <div class="bcd-xsell__list">
        <?php foreach ( $cross_sell as $xp ) :
          $xp_img = wp_get_attachment_image_url( $xp->get_image_id(), 'thumbnail' );

          if ( $xp->is_type( 'simple' ) ) {
              $xp_add_id    = $xp->get_id();
              $xp_add_attrs = [];
              $xp_can_add   = true;
          } else {
              list( $xp_add_id, $xp_add_attrs ) = boturea_pick_cross_sell_variation( $xp );
              $xp_can_add = (bool) $xp_add_id;
          }
        ?>
        <div class="bcd-xsell__row">
          <a href="<?php echo esc_url( $xp->get_permalink() ); ?>" class="bcd-xsell__thumb">
            <?php if ( $xp_img ) : ?><img src="<?php echo esc_url( $xp_img ); ?>" alt="<?php echo esc_attr( $xp->get_name() ); ?>" /><?php endif; ?>
          </a>
          <div class="bcd-xsell__info">
            <a href="<?php echo esc_url( $xp->get_permalink() ); ?>" class="bcd-xsell__name"><?php echo esc_html( wp_strip_all_tags( $xp->get_name() ) ); ?></a>
            <span class="bcd-xsell__price"><?php echo wp_kses_post( $xp->get_price_html() ); ?></span>
          </div>
          <?php if ( $xp_can_add ) : ?>
            <button type="button" class="bcd-xsell__add"
                    data-product-id="<?php echo esc_attr( $xp_add_id ); ?>"
                    <?php if ( $xp_add_attrs ) : ?>data-attrs="<?php echo esc_attr( wp_json_encode( $xp_add_attrs ) ); ?>"<?php endif; ?>
                    aria-label="Ajouter">+</button>
          <?php else : ?>
            <a href="<?php echo esc_url( $xp->get_permalink() ); ?>" class="bcd-xsell__add bcd-xsell__add--link" aria-label="Voir le produit">→</a>
          <?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php
    return ob_get_clean();
}

/**
 * Rendu de l'étape "Ajouté au panier" : l'article qui vient d'être ajouté,
 * les boutons Continuer/Voir le panier, et une suggestion croisée.
 */
function boturea_render_added_to_cart( $cart_item_key ) {
    if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
        return '';
    }
    $item = WC()->cart->get_cart_item( $cart_item_key );
    if ( ! $item ) {
        return '';
    }

    $p = $item['data'];
    $thumb_id = $item['variation_id'] ? get_post_thumbnail_id( $item['variation_id'] ) : 0;
    if ( ! $thumb_id ) $thumb_id = $p->get_image_id();
    $img  = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'thumbnail' ) : wc_placeholder_img_src();
    $meta = wc_get_formatted_cart_item_data( $item, true );

    ob_start();
    ?>
    <div class="bcd-added">
      <div class="bcd-added__item">
        <a href="<?php echo esc_url( $p->get_permalink() ); ?>" class="bcd-added__thumb">
          <img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $p->get_name() ); ?>" />
        </a>
        <div class="bcd-added__info">
          <a href="<?php echo esc_url( $p->get_permalink() ); ?>" class="bcd-added__name"><?php echo esc_html( wp_strip_all_tags( $p->get_name() ) ); ?></a>
          <?php if ( $meta ) : ?><div class="bcd-added__meta"><?php echo wp_kses_post( $meta ); ?></div><?php endif; ?>
          <span class="bcd-added__price"><?php echo wp_kses_post( wc_price( $item['line_total'] + $item['line_tax'] ) ); ?></span>
        </div>
        <span class="bcd-added__check">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg>
        </span>
      </div>

      <div class="bcd-added__actions">
        <button type="button" class="bcd-added__continue">Continuer vos achats</button>
        <button type="button" class="bcd-added__viewcart">Voir le panier</button>
      </div>

      <?php echo boturea_render_xsell_block( 'Recommandé pour vous' ); ?>
    </div>
    <?php
    return ob_get_clean();
}

/**
 * Rendu HTML complet du contenu du panier latéral. Utilisé au premier
 * chargement de page ET renvoyé par les endpoints AJAX (ajout, quantité,
 * suppression) pour rafraîchir le panneau sans recharger la page.
 */
function boturea_render_cart_drawer() {
    if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
        return '';
    }

    ob_start();
    $cart = WC()->cart;

    if ( $cart->is_empty() ) :
        ?>
        <div class="bcd-empty">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
          <p>Votre panier est vide.</p>
          <a href="<?php echo esc_url( boturea_shop_url() ); ?>" class="bcd-empty__cta">Continuer mes achats</a>
        </div>
        <?php
        return ob_get_clean();
    endif;

    $subtotal  = (float) $cart->get_subtotal();
    $remaining = BOTUREA_FREE_SHIPPING_THRESHOLD - $subtotal;
    ?>

    <?php if ( $remaining <= 0 ) : ?>
      <div class="bcd-shipping bcd-shipping--unlocked">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7h11v9H3zM14 10h4l3 3v3h-7z"/><circle cx="7.5" cy="18.5" r="1.5"/><circle cx="17.5" cy="18.5" r="1.5"/></svg>
        <span>Vous avez débloqué la <strong>livraison gratuite</strong></span>
      </div>
    <?php else : ?>
      <div class="bcd-shipping">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7h11v9H3zM14 10h4l3 3v3h-7z"/><circle cx="7.5" cy="18.5" r="1.5"/><circle cx="17.5" cy="18.5" r="1.5"/></svg>
        <span>Plus que <strong><?php echo wp_kses_post( wc_price( $remaining ) ); ?></strong> pour la livraison gratuite</span>
      </div>
      <div class="bcd-shipping-bar"><div class="bcd-shipping-bar__fill" style="width:<?php echo esc_attr( min( 100, round( $subtotal / BOTUREA_FREE_SHIPPING_THRESHOLD * 100 ) ) ); ?>%"></div></div>
    <?php endif; ?>

    <div class="bcd-items">
      <?php foreach ( $cart->get_cart() as $key => $item ) :
        $p = $item['data'];
        if ( ! $p ) continue;
        $thumb_id = $item['variation_id'] ? get_post_thumbnail_id( $item['variation_id'] ) : 0;
        if ( ! $thumb_id ) $thumb_id = $p->get_image_id();
        $img  = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'thumbnail' ) : wc_placeholder_img_src();
        $meta = wc_get_formatted_cart_item_data( $item, true );
      ?>
      <div class="bcd-item" data-cart-key="<?php echo esc_attr( $key ); ?>">
        <a href="<?php echo esc_url( $p->get_permalink() ); ?>" class="bcd-item__thumb">
          <img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $p->get_name() ); ?>" />
        </a>
        <div class="bcd-item__info">
          <a href="<?php echo esc_url( $p->get_permalink() ); ?>" class="bcd-item__name"><?php echo esc_html( wp_strip_all_tags( $p->get_name() ) ); ?></a>
          <?php if ( $meta ) : ?><div class="bcd-item__meta"><?php echo wp_kses_post( $meta ); ?></div><?php endif; ?>
          <div class="bcd-item__qty">
            <button type="button" class="bcd-qty-btn bcd-qty-btn--minus" aria-label="Diminuer">−</button>
            <span class="bcd-qty-value"><?php echo (int) $item['quantity']; ?></span>
            <button type="button" class="bcd-qty-btn bcd-qty-btn--plus" aria-label="Augmenter">+</button>
          </div>
        </div>
        <div class="bcd-item__right">
          <span class="bcd-item__price"><?php echo wp_kses_post( wc_price( $item['line_total'] + $item['line_tax'] ) ); ?></span>
          <button type="button" class="bcd-item__remove" aria-label="Retirer du panier">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0-1 14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2L4 6"/></svg>
          </button>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <?php echo boturea_render_xsell_block( 'Complétez le look' ); ?>

    <div class="bcd-footer">
      <div class="bcd-subtotal">
        <span>Sous-total</span>
        <strong><?php echo wp_kses_post( wc_price( $subtotal ) ); ?></strong>
      </div>
      <a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="bcd-checkout">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
        Passer la commande
      </a>
      <div class="bcd-payments">
        <span class="bcd-pay bcd-pay--mtn">MTN MoMo</span>
        <span class="bcd-pay bcd-pay--moov">Moov Money</span>
        <span class="bcd-pay bcd-pay--visa">VISA</span>
        <span class="bcd-pay bcd-pay--mc"><span class="bcd-pay--mc__dot bcd-pay--mc__dot--1"></span><span class="bcd-pay--mc__dot bcd-pay--mc__dot--2"></span></span>
      </div>
    </div>
    <?php
    return ob_get_clean();
}

add_action( 'wp_ajax_boturea_get_cart_drawer', 'boturea_ajax_get_cart_drawer' );
add_action( 'wp_ajax_nopriv_boturea_get_cart_drawer', 'boturea_ajax_get_cart_drawer' );
function boturea_ajax_get_cart_drawer() {
    if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
        wp_send_json( [ 'drawer_html' => '', 'cart_count' => 0 ] );
    }
    wp_send_json( [
        'drawer_html' => boturea_render_cart_drawer(),
        'cart_count'  => WC()->cart->get_cart_contents_count(),
    ] );
}

add_action( 'wp_ajax_boturea_cart_update_qty', 'boturea_ajax_cart_update_qty' );
add_action( 'wp_ajax_nopriv_boturea_cart_update_qty', 'boturea_ajax_cart_update_qty' );
function boturea_ajax_cart_update_qty() {
    if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
        wp_send_json( [ 'error' => true ] );
    }
    $key = isset( $_POST['cart_item_key'] ) ? sanitize_text_field( wp_unslash( $_POST['cart_item_key'] ) ) : '';
    $qty = isset( $_POST['quantity'] ) ? wc_stock_amount( wp_unslash( $_POST['quantity'] ) ) : 0;

    if ( $key && $qty > 0 ) {
        WC()->cart->set_quantity( $key, $qty, true );
    } elseif ( $key && $qty <= 0 ) {
        WC()->cart->remove_cart_item( $key );
    }

    wp_send_json( [
        'error'       => false,
        'drawer_html' => boturea_render_cart_drawer(),
        'cart_count'  => WC()->cart->get_cart_contents_count(),
    ] );
}

add_action( 'wp_ajax_boturea_cart_remove_item', 'boturea_ajax_cart_remove_item' );
add_action( 'wp_ajax_nopriv_boturea_cart_remove_item', 'boturea_ajax_cart_remove_item' );
function boturea_ajax_cart_remove_item() {
    if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
        wp_send_json( [ 'error' => true ] );
    }
    $key = isset( $_POST['cart_item_key'] ) ? sanitize_text_field( wp_unslash( $_POST['cart_item_key'] ) ) : '';
    if ( $key ) {
        WC()->cart->remove_cart_item( $key );
    }
    wp_send_json( [
        'error'       => false,
        'drawer_html' => boturea_render_cart_drawer(),
        'cart_count'  => WC()->cart->get_cart_contents_count(),
    ] );
}

add_action( 'wp_footer', function () {
    if ( is_admin() ) return;
    ?>
    <div id="boturea-cart-drawer" class="bcd-overlay" hidden>
      <aside class="bcd-panel" role="dialog" aria-modal="true" aria-label="Votre panier">
        <div class="bcd-head">
          <h2 class="bcd-head__title">Votre panier <span class="bcd-head__count">(<?php echo (int) ( function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0 ); ?> article<?php echo ( WC()->cart && WC()->cart->get_cart_contents_count() > 1 ) ? 's' : ''; ?>)</span></h2>
          <button type="button" class="bcd-close" aria-label="Fermer">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
          </button>
        </div>
        <div class="bcd-body"><?php echo boturea_render_cart_drawer(); ?></div>
      </aside>
    </div>
    <?php
} );


// ══════════════════════════════════════════════════════════════
// CHECKOUT — mise en page 2 colonnes façon BURGA
// ══════════════════════════════════════════════════════════════

// Déplace le paiement (méthodes + bouton "Passer la commande") hors du
// résumé de commande, vers la colonne de gauche — par défaut WooCommerce
// met les deux dans #order_review, ce qui empêche un vrai résumé "juste
// les articles + total" dans la colonne de droite.
add_action( 'init', function () {
    if ( ! function_exists( 'is_checkout' ) ) return;
    remove_action( 'woocommerce_checkout_order_review', 'woocommerce_checkout_payment', 20 );
    add_action( 'woocommerce_checkout_after_customer_details', 'woocommerce_checkout_payment', 10 );
    add_action( 'woocommerce_checkout_after_customer_details', function () {
        echo '<h3 class="bco-payment-title">Paiement</h3>';
    }, 9 );
} );

// Le formulaire code promo DOIT rester à sa position WooCommerce par
// défaut (avant le <form> de checkout, via woocommerce_before_checkout_form)
// — c'est une vraie balise <form> autonome que WooCommerce intercepte en
// JS pour l'appliquer en AJAX. Il était auparavant déplacé à l'intérieur
// du <form> de checkout (woocommerce_checkout_before_order_review), ce
// qui est invalide en HTML (formulaire imbriqué dans un formulaire) : le
// navigateur supprimait silencieusement sa balise <form>, cassant à la
// fois l'application AJAX du code et le style (plus aucune classe
// .checkout_coupon à cibler en CSS — le bouton "Appliquer" retombait sur
// le style Woo générique, d'où l'aspect "trop gros et bizarre"). On ne
// touche donc plus à sa position — seulement à son style, en CSS.

// Mode de paiement choisi (« momo » par défaut, ou « card »), lu dans la
// soumission finale du formulaire OU dans le rafraîchissement Ajax du
// récapitulatif (WooCommerce y envoie le formulaire sérialisé en post_data).
function boturea_pay_method_posted() {
    $value = '';
    if ( isset( $_POST['billing_pay_method'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
        $value = wc_clean( wp_unslash( $_POST['billing_pay_method'] ) ); // phpcs:ignore
    } elseif ( isset( $_POST['post_data'] ) ) { // phpcs:ignore
        parse_str( wp_unslash( $_POST['post_data'] ), $pd ); // phpcs:ignore
        $value = isset( $pd['billing_pay_method'] ) ? wc_clean( $pd['billing_pay_method'] ) : '';
    }
    return 'card' === $value ? 'card' : 'momo';
}

// En Mobile Money, le pays est toujours le Bénin (même si le client avait
// touché au sélecteur en regardant l'option carte).
add_filter( 'woocommerce_checkout_posted_data', function ( $data ) {
    if ( isset( $data['billing_pay_method'] ) && 'card' !== $data['billing_pay_method'] ) {
        $data['billing_country'] = 'BJ';
    }
    return $data;
} );

// Depuis que le pays est un vrai sélecteur, le script d'adresse de WooCommerce
// remet ses libellés standards (« Numéro et nom de rue ») par-dessus les
// nôtres : on les fixe à la source, dans les champs d'adresse par défaut.
add_filter( 'woocommerce_default_address_fields', function ( $fields ) {
    if ( isset( $fields['address_1'] ) ) {
        $fields['address_1']['label']       = 'Adresse de livraison';
        $fields['address_1']['placeholder'] = 'Ville, quartier, rue, repère (ex. Cadjèhoun, face pharmacie)';
    }
    return $fields;
} );

// Checkout épuré façon "one-page" : pas de nom d'entreprise, pas de notes
// de commande — des champs que la quasi-totalité des clients laissent
// vides et qui allongent le formulaire pour rien.
add_filter( 'woocommerce_checkout_fields', function ( $fields ) {
    // Formulaire réduit au strict nécessaire pour livrer au Bénin : le
    // client trouvait qu'on lui demandait trop de choses et que ça
    // décourageait l'achat. Pays fixé à Bénin (on ne livre que là — voir
    // CGV), plus de ville/département/code postal ni de complément d'adresse (tout
    // tient dans le champ « Adresse de livraison »), et l'adresse
    // de livraison est celle de facturation (pas de seconde adresse).
    unset(
        $fields['billing']['billing_company'],
        $fields['billing']['billing_address_2'],
        $fields['billing']['billing_state']
    );

    // Deux parcours selon le mode de paiement choisi :
    //  - Mobile Money (par défaut) : formulaire court, pays fixé à Bénin,
    //    e-mail facultatif ;
    //  - Carte bancaire (clients internationaux) : e-mail, pays, ville et
    //    code postal obligatoires (reçu, et adresse complète pour DHL/UPS).
    // Ces champs sont toujours présents dans la page (masqués en CSS/JS en
    // mode Mobile Money) ; c'est ICI, à la validation, que « obligatoire »
    // dépend du choix posté.
    $card = ( 'card' === boturea_pay_method_posted() );

    $fields['billing']['billing_pay_method'] = [
        'type'     => 'radio',
        'label'    => 'Comment souhaitez-vous payer ?',
        'required' => true,
        'default'  => 'momo',
        'priority' => 1,
        'class'    => [ 'form-row-wide', 'bpay-choice' ],
        'options'  => [
            'momo' => 'Mobile Money (MTN, Moov)',
            'card' => 'Carte bancaire (Visa, Mastercard)',
        ],
    ];

    $fields['billing']['billing_country']['label']    = 'Pays';
    $fields['billing']['billing_country']['default']  = 'BJ';
    $fields['billing']['billing_country']['required'] = $card;
    $fields['billing']['billing_country']['class']    = [ 'form-row-wide', 'bpay-extra' ];
    $fields['billing']['billing_country']['priority'] = 85;
    $fields['billing']['billing_city']['label']       = 'Ville';
    $fields['billing']['billing_city']['required']    = $card;
    $fields['billing']['billing_city']['class']       = [ 'form-row-first', 'bpay-extra' ];
    $fields['billing']['billing_city']['priority']    = 86;
    $fields['billing']['billing_postcode']['label']   = 'Code postal';
    $fields['billing']['billing_postcode']['required'] = $card;
    $fields['billing']['billing_postcode']['class']   = [ 'form-row-last', 'bpay-extra' ];
    $fields['billing']['billing_postcode']['priority'] = 87;

    $fields['billing']['billing_address_1']['label']       = 'Adresse de livraison';
    $fields['billing']['billing_address_1']['placeholder'] = 'Ville, quartier, rue, repère (ex. Cotonou, Cadjèhoun, face pharmacie)';

    // Deux champs par ligne : prénom/nom, téléphone/e-mail.
    $fields['billing']['billing_first_name']['class'] = [ 'form-row-first' ];
    $fields['billing']['billing_last_name']['class']  = [ 'form-row-last' ];
    $fields['billing']['billing_phone']['class']      = [ 'form-row-first' ];
    $fields['billing']['billing_email']['class']      = [ 'form-row-last' ];

    // E-mail facultatif : le téléphone suffit pour livrer. Sans e-mail,
    // WooCommerce n'envoie aucun message au client (ses e-mails clients ne
    // partent que s'il y a un destinataire) ; avec e-mail, tout part normalement.
    $fields['billing']['billing_email']['required']    = $card;
    $fields['billing']['billing_email']['placeholder'] = 'Reçu et suivi de commande';

    return $fields;
} );
add_filter( 'default_checkout_billing_country', function () { return 'BJ'; } );
// Livraison à l'adresse de facturation : masque la case "Expédier à une
// adresse différente" et tout le bloc d'adresse de livraison.
add_filter( 'option_woocommerce_ship_to_destination', function () { return 'billing_only'; } );
add_filter( 'woocommerce_enable_order_notes_field', '__return_false' );

// ── Vrai découpage en 2 panneaux plein écran ──
// Un CSS Grid/flex "à plat" sur les enfants directs du <form> s'est révélé
// fragile (les hauteurs de ligne se calculent sur toute la grille, pas par
// colonne) : on enveloppe donc explicitement chaque colonne dans son
// propre <div>, ouvert/fermé à des points précis du template WooCommerce.
// Colonne gauche : ouverte juste avant #customer_details, refermée juste
// avant la bannière de livraison (donc après le paiement, déplacé ci-dessus
// dans cette même zone).
add_action( 'woocommerce_checkout_before_customer_details', function () {
    echo '<div class="bco-cols"><div class="bco-col-left">';
}, 1 );

// Colonne droite : ouverte ici (juste avant le titre "Votre commande",
// masqué en CSS), refermée après #order_review.
add_action( 'woocommerce_checkout_before_order_review_heading', function () {
    echo '</div><div class="bco-col-right"><div class="bco-col-right__inner">';

    if ( ! WC()->cart ) return;
    $subtotal  = (float) WC()->cart->get_subtotal();
    $remaining = BOTUREA_FREE_SHIPPING_THRESHOLD - $subtotal;
    ?>
    <div class="bco-summary-shipping">
      <?php if ( $remaining <= 0 ) : ?>
        <div class="bco-summary-shipping__banner bco-summary-shipping__banner--unlocked">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7h11v9H3zM14 10h4l3 3v3h-7z"/><circle cx="7.5" cy="18.5" r="1.5"/><circle cx="17.5" cy="18.5" r="1.5"/></svg>
          <span>Vous avez débloqué la <strong>livraison gratuite</strong></span>
        </div>
      <?php else : ?>
        <div class="bco-summary-shipping__banner">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7h11v9H3zM14 10h4l3 3v3h-7z"/><circle cx="7.5" cy="18.5" r="1.5"/><circle cx="17.5" cy="18.5" r="1.5"/></svg>
          <span>Plus que <strong><?php echo wp_kses_post( wc_price( $remaining ) ); ?></strong> pour la livraison gratuite</span>
        </div>
      <?php endif; ?>
    </div>
    <?php
}, 1 );

add_action( 'woocommerce_checkout_after_order_review', function () {
    echo '</div></div></div>'; // ferme .bco-col-right__inner, .bco-col-right, .bco-cols
}, 100 );

// Miniature produit dans le tableau de résumé du checkout (WooCommerce
// n'en affiche pas par défaut sur cette page).
add_filter( 'woocommerce_cart_item_name', function ( $name, $cart_item, $cart_item_key ) {
    if ( ! is_checkout() || is_wc_endpoint_url( 'order-received' ) ) {
        return $name;
    }
    $product = $cart_item['data'];
    if ( ! $product ) return $name;

    $thumb_id = $cart_item['variation_id'] ? get_post_thumbnail_id( $cart_item['variation_id'] ) : 0;
    if ( ! $thumb_id ) $thumb_id = $product->get_image_id();
    $img = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'thumbnail' ) : wc_placeholder_img_src();

    return '<span class="bco-item-row">'
        . '<span class="bco-item-thumb"><img src="' . esc_url( $img ) . '" alt="" /><span class="bco-item-qty">' . (int) $cart_item['quantity'] . '</span></span>'
        . '<span class="bco-item-name">' . $name . '</span>'
        . '</span>';
}, 10, 3 );

// La quantité (× 2) est maintenant affichée dans le badge sur la miniature.
add_filter( 'woocommerce_checkout_cart_item_quantity', function ( $quantity_html, $cart_item, $cart_item_key ) {
    if ( ! is_checkout() || is_wc_endpoint_url( 'order-received' ) ) {
        return $quantity_html;
    }
    return '';
}, 10, 3 );

// ══════════════════════════════════════════════════════════════
// PAGE "MERCI" (order-received) — mise en page 2 colonnes
// ══════════════════════════════════════════════════════════════

// Colonnes gauche/droite de la page merci — de VRAIS conteneurs (et non
// plus des cases de grille CSS partagées) pour que la hauteur de chacun
// soit indépendante de l'autre. Une grille CSS calcule la hauteur de
// chaque LIGNE sur le plus grand élément des deux colonnes ; comme le
// DOM natif de WooCommerce place les adresses tout à la fin (après le
// tableau de détails), la grille éloignait ces deux blocs de droite l'un
// de l'autre, donnant l'impression de 2 cartes disjointes. On ouvre donc
// la colonne gauche ici (avant l'accueil), on la referme et on ouvre la
// droite juste après (avant le récapitulatif de commande, priorité 15),
// et on referme le tout une fois TOUT le contenu affiché (priorité 100
// sur woocommerce_thankyou, après le tableau + les adresses). Résultat :
// adresses désormais à droite, sous le tableau, dans la même carte.
add_action( 'woocommerce_before_thankyou', function () {
    echo '<div class="bor-cols"><div class="bor-col-left">';
}, 4 );

// Bloc d'accueil (titre + sous-texte) affiché à la place de la notice
// WooCommerce par défaut pour les commandes réussies — les commandes en
// échec gardent la notice d'origine (lien pour réessayer le paiement).
// Les boutons d'action sont affichés juste en dessous, dans la même
// colonne (déplacés ici depuis la section adresses, qui passe à droite).
add_action( 'woocommerce_before_thankyou', function ( $order_id ) {
    $order = wc_get_order( $order_id );
    if ( ! $order || $order->has_status( 'failed' ) ) return;

    echo '<div class="bor-hero">'
        . '<span class="bor-hero__badge" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg></span>'
        . '<h1 class="bor-hero__title">Commande confirmée<br />avec succès !</h1>'
        . '<p class="bor-hero__desc">Merci d\'avoir choisi Boturea. Votre commande sera traitée sous 24h ouvrées. Vous recevrez un e-mail dès qu\'elle aura été expédiée.</p>'
        . '</div>';

    $url = $order->get_view_order_url();
    if ( ! $url ) $url = wc_get_account_endpoint_url( 'orders' );
    echo '<div class="bor-actions">'
        . '<a class="bor-track-btn" href="' . esc_url( $url ) . '">Suivre ma commande</a>'
        . '<a class="bor-home-link" href="' . esc_url( home_url( '/' ) ) . '">Retour à l\'accueil</a>'
        . '</div>';
}, 10 );

add_action( 'woocommerce_before_thankyou', function () {
    echo '</div><div class="bor-col-right">';
}, 15 );

// Les adresses seules passent à gauche, sous les boutons ("Détails de la
// commande" reste à droite avec le récapitulatif "Total"). Sa position
// dans le DOM (après le do_action woocommerce_thankyou, donc après la
// colonne droite déjà refermée) empêche de la faire naître directement
// dans .bor-col-left via un simple hook PHP séquentiel — on la déplace
// donc en JS, en script inline synchrone (pas de wp_footer, pas
// d'écoute d'évènement) : il s'exécute immédiatement à la lecture de la
// page, juste après que l'élément existe déjà dans le DOM, donc aucun
// risque lié au JS différé de LiteSpeed (qui ne vise que les scripts
// externes chargés via wp_enqueue_script).
add_action( 'woocommerce_thankyou', function () {
    echo '</div></div>'; // ferme .bor-col-right, .bor-cols
    echo '<script>(function(){'
        . 'var left=document.querySelector(".bor-col-left");'
        . 'var right=document.querySelector(".bor-col-right");'
        . 'if(!left||!right) return;'
        . 'var customer=right.querySelector(".woocommerce-customer-details");'
        . 'if(customer) left.appendChild(customer);'
        . '})();</script>';
}, 100 );

// Miniature produit dans le tableau "Détails de la commande" de la page
// merci (WooCommerce n'en affiche pas par défaut sur cette page).
add_filter( 'woocommerce_order_item_name', function ( $item_name, $item, $is_visible ) {
    if ( ! function_exists( 'is_order_received_page' ) || ! is_order_received_page() ) {
        return $item_name;
    }
    $product = is_callable( [ $item, 'get_product' ] ) ? $item->get_product() : false;
    if ( ! $product ) return $item_name;

    $thumb_id = $product->get_image_id();
    $img = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'thumbnail' ) : wc_placeholder_img_src();
    $qty  = is_callable( [ $item, 'get_quantity' ] ) ? (int) $item->get_quantity() : 1;
    $badge = $qty > 1 ? '<span class="bor-item-qty">' . $qty . '</span>' : '';

    // Le "× N" natif de WooCommerce (product-quantity, hors de ce filtre)
    // est masqué en CSS : la quantité est reportée en badge sur la
    // miniature, comme dans le récapitulatif du checkout.
    return '<span class="bor-item-row">'
        . '<span class="bor-item-thumb"><img src="' . esc_url( $img ) . '" alt="" />' . $badge . '</span>'
        . '<span class="bor-item-name">' . $item_name . '</span>'
        . '</span>';
}, 10, 3 );

// Ligne "Statut du paiement" ajoutée au tableau récapitulatif de la page
// merci (WooCommerce n'affiche cette information nulle part par défaut).
add_filter( 'woocommerce_get_order_item_totals', function ( $total_rows, $order, $tax_display ) {
    if ( ! function_exists( 'is_order_received_page' ) || ! is_order_received_page() ) {
        return $total_rows;
    }
    if ( ! $order || $order->has_status( 'failed' ) ) return $total_rows;

    $total_rows['bor_payment_status'] = [
        'label' => 'Statut du paiement :',
        'value' => '<span class="bor-status-success"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>Réussi</span>',
    ];

    return $total_rows;
}, 10, 3 );

// Notice "Transaction terminée avec succès" — quand la redirection
// post-paiement FedaPay atterrit sur le panier ou le checkout au lieu de
// la page de confirmation (bug connu, à corriger côté réglages du
// gateway FedaPay dans wp-admin), WooCommerce affiche cette notice
// restée en session. Elle porte la même classe .woocommerce-message que
// les notices légitimes ("produit ajouté", "coupon appliqué"), donc pas
// moyen de la cibler proprement en CSS sans les masquer toutes — on la
// retire donc en JS, par contenu, sur n'importe quelle page WooCommerce
// où elle pourrait apparaître (pas seulement panier/checkout).
add_action( 'wp_footer', function () {
    if ( ! function_exists( 'is_woocommerce' ) ) return;
    if ( ! ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) ) return;
    ?>
    <script>
    (function(){
      document.querySelectorAll('.woocommerce-message, .woocommerce-notice').forEach(function(el){
        if (el.textContent.indexOf('Transaction termin') !== -1) el.remove();
      });
    })();
    </script>
    <?php
} );

// ══════════════════════════════════════════════════════════════
// NETTOYAGE PONCTUEL — anti-slash littéraux dans les descriptions
// produit (ex : "l\'iPhone" au lieu de "l'iPhone"), probablement issus
// d'un import mal échappé. Se déclenche automatiquement une seule fois
// (protégé par une option) au prochain chargement de wp-admin — pas
// d'action manuelle nécessaire au-delà de se connecter normalement.
// À retirer une fois la correction confirmée (voir CHANGELOG du thème).
// ══════════════════════════════════════════════════════════════
add_action( 'admin_init', function () {
    if ( get_option( 'boturea_slashes_fixed_v1' ) ) return;
    if ( ! current_user_can( 'manage_woocommerce' ) ) return;

    global $wpdb;
    $products = $wpdb->get_results( "SELECT ID, post_content, post_excerpt, post_title FROM {$wpdb->posts} WHERE post_type = 'product'" );

    foreach ( $products as $p ) {
        $new_content = stripslashes( $p->post_content );
        $new_excerpt = stripslashes( $p->post_excerpt );
        $new_title   = stripslashes( $p->post_title );

        if ( $new_content !== $p->post_content || $new_excerpt !== $p->post_excerpt || $new_title !== $p->post_title ) {
            $wpdb->update(
                $wpdb->posts,
                [
                    'post_content' => $new_content,
                    'post_excerpt' => $new_excerpt,
                    'post_title'   => $new_title,
                ],
                [ 'ID' => $p->ID ]
            );
            clean_post_cache( $p->ID );
        }
    }

    update_option( 'boturea_slashes_fixed_v1', 1 );
} );

// ══════════════════════════════════════════════════════════════
// NETTOYAGE PONCTUEL — réécriture de la page "Politique en matière de
// remboursements et de retours" (/retours/), restée au contenu
// d'exemple en anglais généré par défaut par WooCommerce à
// l'installation ("This is a sample page.", {email address}...). Même
// mécanisme que le nettoyage des apostrophes ci-dessus : se déclenche
// une seule fois au prochain chargement de wp-admin. À retirer une
// fois la correction confirmée.
// ══════════════════════════════════════════════════════════════
add_action( 'admin_init', function () {
    if ( get_option( 'boturea_retours_page_fixed_v2' ) ) return;
    if ( ! current_user_can( 'manage_woocommerce' ) ) return;
    if ( ! function_exists( 'wc_get_page_id' ) ) return;

    // La page publique est /retours/ (v1 visait la page désignée dans les
    // réglages WooCommerce, qui n'est pas celle-ci : le contenu d'exemple
    // anglais restait en ligne). On cible donc d'abord le slug.
    $found   = get_page_by_path( 'retours' );
    $page_id = $found ? (int) $found->ID : (int) wc_get_page_id( 'refund_returns' );
    if ( ! $page_id || $page_id < 1 ) return;

    $content = <<<'HTML'
<p class="bleg-updated"><strong>Dernière mise à jour :</strong> 18 septembre 2026</p>

<h2>1. Objet</h2>
<p>Cette page détaille la politique de retour, d&rsquo;échange et de remboursement applicable aux produits achetés sur <strong>boturea.com</strong>, exploité par <strong>MOLLE SARL</strong>. Elle complète les <a href="/cgv/">Conditions Générales de Vente</a>.</p>

<h2>2. Délai de retour</h2>
<p>Vous disposez de <strong>7 jours calendaires</strong> à compter de la réception de votre commande pour demander un retour, un échange ou un remboursement.</p>
<p>Passé ce délai, nous ne pouvons malheureusement plus accepter de retour, sauf produit défectueux ou non conforme (voir la section « Produit défectueux ou endommagé » ci-dessous, qui n&rsquo;est pas soumise à ce délai de 7 jours).</p>

<h2>3. Conditions d&rsquo;éligibilité</h2>
<p>Pour être accepté, l&rsquo;article retourné doit :</p>
<ul>
<li>être non utilisé et dans l&rsquo;état dans lequel il a été reçu ;</li>
<li>être retourné dans son emballage d&rsquo;origine, avec l&rsquo;ensemble de ses accessoires ;</li>
<li>être accompagné du numéro de commande ou d&rsquo;une preuve d&rsquo;achat.</li>
</ul>

<h2>4. Produits non retournables</h2>
<p>Certains articles ne peuvent pas être repris pour des raisons d&rsquo;hygiène ou de sécurité une fois ouverts ou installés, notamment :</p>
<ul>
<li>les verres trempés et protections d&rsquo;écran déjà posés ;</li>
<li>les articles en promotion ou soldés, sauf mention contraire précisée au moment de l&rsquo;achat.</li>
</ul>

<h2>5. Comment faire une demande de retour</h2>
<p>Pour initier un retour, contactez-nous avant de renvoyer un article :</p>
<ul>
<li>par e-mail : <a href="mailto:contact@boturea.com">contact@boturea.com</a> ;</li>
<li>par téléphone : <a href="tel:+2290140540026">+229 01 40 54 00 26</a>.</li>
</ul>
<p>Merci d&rsquo;indiquer votre numéro de commande et le motif du retour. Nous vous communiquerons ensuite la marche à suivre pour nous faire parvenir l&rsquo;article.</p>

<h2>6. Frais de retour</h2>
<p>Si le retour résulte d&rsquo;un changement d&rsquo;avis, les frais de renvoi de l&rsquo;article sont à la charge du client.</p>
<p>Si le retour est dû à une erreur de notre part (produit défectueux, non conforme ou différent de la commande), les frais de retour sont pris en charge par MOLLE SARL.</p>

<h2>7. Remboursement</h2>
<p>Une fois votre retour reçu et vérifié, nous vous informons par e-mail ou par téléphone de l&rsquo;acceptation ou du refus du remboursement.</p>
<p>En cas d&rsquo;acceptation, le remboursement est effectué selon le même moyen de paiement que celui utilisé lors de la commande (Mobile Money, carte bancaire ou virement), dans un délai de <strong>5 à 7 jours ouvrés</strong> après validation.</p>

<h2>8. Échange</h2>
<p>Si vous souhaitez un autre modèle, une autre couleur ou une autre taille plutôt qu&rsquo;un remboursement, contactez-nous : nous vous proposons un échange dans la limite des stocks disponibles.</p>

<h2>9. Produit défectueux ou endommagé</h2>
<p>Si vous recevez un article défectueux, endommagé pendant le transport ou différent de ce que vous avez commandé, contactez-nous dans les <strong>48 heures</strong> suivant la réception, si possible avec une photo du produit concerné.</p>
<p>Dans ce cas, un remplacement ou un remboursement complet vous est proposé, sans frais de retour à votre charge.</p>

<h2>10. Contact</h2>
<p>Pour toute question relative à un retour ou un remboursement :</p>
<p><strong>MOLLE SARL</strong><br />
E-mail : <a href="mailto:contact@boturea.com">contact@boturea.com</a><br />
Téléphone : <a href="tel:+2290140540026">+229 01 40 54 00 26</a><br />
Adresse : Calavi, Bénin</p>
HTML;

    global $wpdb;
    $wpdb->update(
        $wpdb->posts,
        [ 'post_content' => $content ],
        [ 'ID' => $page_id ]
    );
    update_post_meta( $page_id, '_wp_page_template', 'page-legal.php' );
    clean_post_cache( $page_id );

    update_option( 'boturea_retours_page_fixed_v2', 1 );
} );

// ══════════════════════════════════════════════════════════════
// SETUP THÈME
// ══════════════════════════════════════════════════════════════

add_action( 'after_setup_theme', 'boturea_woocommerce_setup' );

function boturea_woocommerce_setup() {
    add_theme_support( 'woocommerce', [
        'thumbnail_image_width' => 600,
        'single_image_width'    => 900,
        'product_grid'          => [
            'default_rows'    => 3,
            'min_rows'        => 1,
            'default_columns' => 3,
            'min_columns'     => 2,
            'max_columns'     => 4,
        ],
    ] );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );
}

// Supprimer le crédit Astra en bas de page
add_filter( 'astra_footer_copyright_text', '__return_empty_string' );
add_filter( 'astra_credit_link',           '__return_empty_string' );
add_action( 'wp_head', function () {
    echo '<style>
        .ast-footer-copyright,
        .footer-sml-layout,
        #colophon .site-info,
        .ast-small-footer { display:none !important; }
    </style>';
} );

// Pas de sidebar sur les pages WooCommerce
add_action( 'wp_head', 'boturea_custom_astra_filters' );

function boturea_custom_astra_filters() {
    add_filter( 'astra_container_default_sidebar_layout', function() { return 'no-sidebar'; } );
}

// ══════════════════════════════════════════════════════════════
// HEADER & NAVIGATION
// ══════════════════════════════════════════════════════════════

// Masque le header Astra natif
function boturea_hide_astra_header() {
    echo '<style>#masthead{display:none!important;}</style>';
}
add_action( 'wp_head', 'boturea_hide_astra_header' );

// L'en-tête Astra n'était que masqué en CSS : ses deux anciens menus
// WordPress (iPhone 15/14/13, liens /categorie/… en 404, ancres #services,
// #reviews, #whyus sans section) restaient dans le HTML, lus par Google et
// les lecteurs d'écran. On ne le génère plus du tout : la navigation du
// site est boturea_inject_nav().
add_action( 'wp', function () {
    remove_all_actions( 'astra_header' );
} );

// Helper : URL d'une catégorie produit WooCommerce
function boturea_cat_url( $slug ) {
    if ( ! function_exists( 'get_term_by' ) ) return home_url( '/boutique/' );
    $term = get_term_by( 'slug', $slug, 'product_cat' );
    return ( $term && ! is_wp_error( $term ) ) ? get_term_link( $term ) : home_url( '/boutique/' );
}

// Helper : URL boutique
function boturea_shop_url() {
    return function_exists( 'wc_get_page_id' ) ? get_permalink( wc_get_page_id( 'shop' ) ) : home_url( '/boutique/' );
}

function boturea_inject_nav() {
    // En-tête simplifié sur le checkout (logo seul, pas de menu ni de
    // distraction) — même logique que BURGA et la plupart des boutiques :
    // on garde le client concentré sur la validation de sa commande.
    // La page de confirmation (order-received) retrouve le header complet.
    if ( function_exists( 'is_checkout' ) && is_checkout() && ! is_wc_endpoint_url( 'order-received' ) ) {
        ?>
        <nav id="boturea-nav" class="boturea-nav--checkout" role="navigation" aria-label="Navigation">
          <div class="boturea-nav__inner boturea-nav__inner--checkout">
            <div class="boturea-nav__wordmark">
              <a href="<?php echo esc_url( home_url( '/' ) ); ?>">BOTUREA</a>
            </div>
            <?php echo boturea_lang_switch(); ?><span data-bcur-switch></span>
          </div>
        </nav>
        <?php
        return;
    }

    $cart_url    = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/panier/' );
    $account_url = get_option( 'woocommerce_myaccount_page_id' )
        ? get_permalink( get_option( 'woocommerce_myaccount_page_id' ) )
        : home_url( '/mon-compte/' );
    $cart_count  = ( function_exists( 'WC' ) && WC()->cart )
        ? WC()->cart->get_cart_contents_count() : 0;
    $shop        = boturea_shop_url();

    // URLs catégories — slugs générés par WooCommerce à l'import
    $url_coques      = boturea_cat_url( 'coques-de-telephone' );
    $url_accessoires = boturea_cat_url( 'accessoires-iphone' );
    ?>
<nav id="boturea-nav" role="navigation" aria-label="Navigation principale">
  <div class="boturea-nav__inner">

    <!-- Hamburger mobile -->
    <button class="boturea-hamburger" id="boturea-hamburger" aria-expanded="false" aria-label="Ouvrir le menu">
      <span></span><span></span><span></span>
    </button>

    <!-- Logo -->
    <div class="boturea-nav__logo">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
        <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/logo/Principal.png' ); ?>" alt="Boturea" />
      </a>
    </div>

    <!-- Liens desktop -->
    <ul class="boturea-nav__links">

      <li>
        <a href="<?php echo esc_url( $url_coques ); ?>">Coques</a>
      </li>

      <li>
        <a href="<?php echo esc_url( $url_accessoires ); ?>">Accessoires</a>
      </li>

      <li>
        <a href="<?php echo esc_url( home_url('/collections-design/') ); ?>">Collections Design</a>
      </li>

      <li>
        <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a>
      </li>

      <li>
        <a href="<?php echo esc_url( home_url( '/a-propos/' ) ); ?>">À propos</a>
      </li>

    </ul>

    <!-- Icônes -->
    <div class="boturea-nav__icons">

      <!-- Devise FCFA | € -->
      <?php echo boturea_lang_switch(); ?><span data-bcur-switch></span>

      <!-- Pill recherche (desktop) -->
      <button class="boturea-nav__search-pill" id="boturea-search-btn" aria-label="Rechercher">
        <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="11" cy="11" r="7"/><path d="m21 21-4.35-4.35"/>
        </svg>
        Rechercher
      </button>

      <!-- Compte -->
      <a class="boturea-nav__icon-btn" href="<?php echo esc_url( $account_url ); ?>" aria-label="Mon compte">
        <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
          <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
          <circle cx="12" cy="7" r="4"/>
        </svg>
      </a>

      <!-- Panier -->
      <a class="boturea-nav__icon-btn boturea-cart-trigger" href="<?php echo esc_url( $cart_url ); ?>" aria-label="Panier">
        <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
          <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
          <line x1="3" y1="6" x2="21" y2="6"/>
          <path d="M16 10a4 4 0 0 1-8 0"/>
        </svg>
        <?php if ( $cart_count > 0 ) : ?>
          <span class="boturea-cart-count"><?php echo esc_html( $cart_count ); ?></span>
        <?php endif; ?>
      </a>

    </div>
  </div><!-- /.boturea-nav__inner -->
</nav>

<!-- ══ BARRE DE RECHERCHE ════════════════════════════════════ -->
<div class="boturea-search-bar" id="boturea-search-bar" role="search">
  <form method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <input type="search" name="s" placeholder="Rechercher un produit…" autocomplete="off" />
      <input type="hidden" name="post_type" value="product" />
    <button type="submit" aria-label="Lancer la recherche">
      <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="11" cy="11" r="7"/><path d="m21 21-4.35-4.35"/>
      </svg>
    </button>
  </form>
  <button id="boturea-search-close" aria-label="Fermer la recherche">
    <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
      <path d="M18 6 6 18M6 6l12 12"/>
    </svg>
  </button>
</div>

<!-- ══ PANNEAU MOBILE ════════════════════════════════════════ -->
<div class="boturea-mobile-panel" id="boturea-mobile-panel" role="dialog" aria-modal="true" aria-label="Menu mobile">

  <button class="bn-panel-close" id="bn-panel-close" aria-label="Fermer le menu">
    <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
      <path d="M18 6 6 18M6 6l12 12"/>
    </svg>
  </button>

  <nav>
    <ul>

      <!-- Coques -->
      <li>
        <a href="<?php echo esc_url( $url_coques ); ?>">Coques</a>
      </li>

      <!-- Accessoires -->
      <li>
        <a href="<?php echo esc_url( $url_accessoires ); ?>">Accessoires</a>
      </li>

      <li><a href="<?php echo esc_url( home_url('/collections-design/') ); ?>">Collections Design</a></li>
      <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Accueil</a></li>
      <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a></li>
      <li><a href="<?php echo esc_url( home_url( '/a-propos/' ) ); ?>">À propos</a></li>

    </ul>
  </nav>

  <div class="boturea-mobile-icons">
    <?php echo boturea_lang_switch(); ?><span data-bcur-switch></span>
    <a href="<?php echo esc_url( $account_url ); ?>">
      <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
        <circle cx="12" cy="7" r="4"/>
      </svg>
      Mon compte
    </a>
    <a href="<?php echo esc_url( $cart_url ); ?>" class="boturea-cart-trigger">
      <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
        <line x1="3" y1="6" x2="21" y2="6"/>
        <path d="M16 10a4 4 0 0 1-8 0"/>
      </svg>
      Panier<?php if ( $cart_count > 0 ) echo ' <span>(' . esc_html( $cart_count ) . ')</span>'; ?>
    </a>
  </div>

</div><!-- /.boturea-mobile-panel -->

<div class="boturea-overlay" id="boturea-overlay"></div>
    <?php
}
add_action( 'wp_body_open', 'boturea_inject_nav', 1 );

// ══════════════════════════════════════════════════════════════
// HERO BOUTIQUE
// ══════════════════════════════════════════════════════════════

function boturea_shop_hero_banner() {
    if ( ! is_shop() || is_search() ) return; // pas de bannière sur les résultats de recherche
    ?>
<div class="bsh-hero">

  <!-- Fond image plein écran -->
  <div class="bsh-bg" style="background-image:url('<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/banniere/banniere-acceuille.jpg' ); ?>');"></div>
  <div class="bsh-overlay"></div>

  <!-- Contenu gauche -->
  <div class="bsh-content">
    <span class="bsh-eyebrow">Toute la boutique</span>
    <h1 class="bsh-title">
      Nos produits<br />
      <em>Boturea</em>
    </h1>
    <p class="bsh-desc">
      Coques MagSafe, protège-écrans et accessoires premium
      pour iPhone &amp; Samsung. Qualité sans compromis.
    </p>
  </div>

</div>
    <?php
}
add_action( 'woocommerce_before_main_content', 'boturea_shop_hero_banner', 5 );

// ══════════════════════════════════════════════════════════════
// FIL D'ARIANE GLOBAL
// ══════════════════════════════════════════════════════════════

function boturea_breadcrumb() {
    if ( is_front_page() ) return;
    static $rendered = false;
    if ( $rendered ) return;
    $rendered = true;

    $items = [];

    // Accueil toujours en premier
    $items[] = '<a href="' . esc_url( home_url('/') ) . '">Accueil</a>';

    if ( is_shop() ) {
        $items[] = '<span>Boutique</span>';

    } elseif ( is_product_category() ) {
        $items[] = '<a href="' . esc_url( get_permalink( wc_get_page_id('shop') ) ) . '">Boutique</a>';
        $items[] = '<span>' . esc_html( single_cat_title('', false) ) . '</span>';

    } elseif ( is_product() ) {
        $items[] = '<a href="' . esc_url( get_permalink( wc_get_page_id('shop') ) ) . '">Boutique</a>';
        $cats = get_the_terms( get_the_ID(), 'product_cat' );
        if ( $cats && ! is_wp_error($cats) ) {
            $cat = array_shift($cats);
            $items[] = '<a href="' . esc_url( get_term_link($cat) ) . '">' . esc_html($cat->name) . '</a>';
        }
        $items[] = '<span>' . esc_html( get_the_title() ) . '</span>';

    } elseif ( is_cart() ) {
        $items[] = '<span>Panier</span>';

    } elseif ( is_checkout() ) {
        $items[] = '<span>Commander</span>';

    } elseif ( is_account_page() ) {
        $items[] = '<span>Mon compte</span>';

    } elseif ( is_page() ) {
        $items[] = '<span>' . esc_html( get_the_title() ) . '</span>';

    } elseif ( is_search() ) {
        $items[] = '<span>Recherche : ' . esc_html( get_search_query() ) . '</span>';
    }

    if ( count($items) <= 1 ) return;

    echo '<nav class="boturea-breadcrumb" aria-label="Fil d\'ariane">';
    echo implode( '<span class="boturea-breadcrumb__sep">›</span>', $items );
    echo '</nav>';
}

// Ajouter le breadcrumb juste avant le contenu principal
add_action( 'wp_head', function() {
    if ( is_front_page() || is_404() ) return;
    // CSS inline pour le breadcrumb
}, 5 );

// Hook sur toutes les pages (hors homepage)
add_action( 'astra_primary_content_top',  'boturea_breadcrumb', 5 );
add_action( 'woocommerce_before_main_content', function() {
    // Supprimer le breadcrumb WooCommerce natif (on utilise le nôtre)
    remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
    boturea_breadcrumb();
}, 5 );

// Remplacer le nombre de stock par "Disponible"
add_filter( 'woocommerce_get_availability_text', function( $text, $product ) {
    return $product->is_in_stock() ? 'Disponible' : 'Rupture de stock';
}, 10, 2 );

// ══════════════════════════════════════════════════════════════
// IMAGES SUR LES CARTES PRODUITS (shop loop)
// ══════════════════════════════════════════════════════════════

// Précharge les URLs des images de galerie pour le slider au survol.
// Si un produit a plusieurs images, on stocke la liste dans une variable
// globale que le script suivant injecte en data-gallery sur la carte.
function boturea_gallery_data() {
    global $product;
    if ( ! $product ) return;

    $gallery_ids = $product->get_gallery_image_ids();
    if ( empty( $gallery_ids ) ) return;

    $images = [];

    $main_id = $product->get_image_id();
    if ( $main_id ) {
        $url = wp_get_attachment_image_url( $main_id, 'woocommerce_single' );
        if ( $url ) $images[] = $url;
    }

    foreach ( $gallery_ids as $id ) {
        $url = wp_get_attachment_image_url( $id, 'woocommerce_single' );
        if ( $url ) $images[] = $url;
    }

    if ( count( $images ) < 2 ) return;

    $GLOBALS['bts_current_gallery'] = $images;
}
add_action( 'woocommerce_before_shop_loop_item_title', 'boturea_gallery_data', 1 );

// Écrit l'attribut data-gallery sur le wrapper de la dernière carte rendue.
// category-page.js lit cet attribut pour le carrousel de pastilles couleur.
function boturea_inject_gallery_script() {
    if ( ! isset( $GLOBALS['bts_current_gallery'] ) ) return;

    $images = $GLOBALS['bts_current_gallery'];
    unset( $GLOBALS['bts_current_gallery'] );

    $json = json_encode( $images, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );

    echo '<script>
(function(){
  var items = document.querySelectorAll("ul.products li.product");
  var last  = items[items.length - 1];
  if ( last ) {
    var wrap = last.querySelector(".astra-shop-thumbnail-wrap, .woocommerce-LoopProduct-link");
    if ( wrap ) wrap.setAttribute("data-gallery", ' . json_encode( $json ) . ');
  }
})();
</script>';
}
add_action( 'woocommerce_after_shop_loop_item', 'boturea_inject_gallery_script', 1 );

// ══════════════════════════════════════════════════════════════
// FOOTER
// ══════════════════════════════════════════════════════════════

function boturea_inject_footer() {
    // Checkout épuré façon "one-page" : pas de footer marketing/newsletter
    // pour ne pas allonger une page que l'utilisateur doit pouvoir remplir
    // sans avoir à scroller au-delà du formulaire + récap de commande.
    if ( function_exists( 'is_checkout' ) && is_checkout() && ! is_wc_endpoint_url( 'order-received' ) ) {
        return;
    }

    $shop        = boturea_shop_url();
    $url_coques  = boturea_cat_url( 'coques-de-telephone' );
    $url_access  = boturea_cat_url( 'accessoires-iphone' );
    $account_url = get_option( 'woocommerce_myaccount_page_id' )
        ? get_permalink( get_option( 'woocommerce_myaccount_page_id' ) )
        : home_url( '/mon-compte/' );
    ?>
<footer id="boturea-footer">

  <!-- ── Newsletter ─────────────────────────────────────── -->
  <div class="bf-newsletter">
    <div class="bf-newsletter-inner">
      <div class="bf-newsletter-text">
        <h3>Restez dans la boucle</h3>
        <p>Nouveautés, offres exclusives et conseils — directement dans votre boîte mail.</p>
      </div>
      <form class="bf-newsletter-form" onsubmit="return false;">
        <input type="email" placeholder="votre@email.com" autocomplete="email" />
        <button type="submit">S'inscrire</button>
      </form>
    </div>
  </div>

  <!-- ── Trust bar ──────────────────────────────────────── -->
  <div class="bf-trust">
    <div class="bf-trust-inner">

      <div class="bf-trust-item">
        <div class="bf-trust-icon">
          <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </div>
        <div class="bf-trust-label">
          Livraison rapide
          <span>Expédition sous 24h ouvrées</span>
        </div>
      </div>

      <div class="bf-trust-item">
        <div class="bf-trust-icon">
          <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        </div>
        <div class="bf-trust-label">
          Paiement sécurisé
          <span>SSL · 3D Secure · chiffré</span>
        </div>
      </div>

      <div class="bf-trust-item">
        <div class="bf-trust-icon">
          <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        </div>
        <div class="bf-trust-label">
          Garantie 2 ans
          <span>Sur tous nos produits</span>
        </div>
      </div>

    </div>
  </div>

  <!-- ── Colonnes principales ───────────────────────────── -->
  <div class="bf-main">

    <!-- Brand -->
    <div class="bf-brand">
      <div>
        <a class="bf-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
          <span class="bf-logo__img" role="img" aria-label="Boturea"></span>
        </a>
        <p>Coques MagSafe, protège-écrans et accessoires premium pour iPhone &amp; Samsung. Qualité sans compromis.</p>
      </div>
      <div class="bf-socials">
        <!-- Instagram -->
        <a class="bf-social-btn" href="https://www.instagram.com/boturea_officiel/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
          <svg viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
        </a>
        <!-- TikTok -->
        <a class="bf-social-btn" href="https://www.tiktok.com/@boturea_officiel" target="_blank" rel="noopener noreferrer" aria-label="TikTok">
          <svg viewBox="0 0 24 24"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"/></svg>
        </a>
        <!-- Facebook -->
        <a class="bf-social-btn" href="#" aria-label="Facebook">
          <svg viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
        </a>
      </div>
    </div>

    <!-- Coques -->
    <div class="bf-col">
      <h4>Coques</h4>
      <ul>
        <li><a href="<?php echo esc_url( add_query_arg( 'filter_modele', 'iphone-16', $url_coques ) ); ?>">iPhone 16</a></li>
        <li><a href="<?php echo esc_url( add_query_arg( 'filter_modele', 'iphone-16-pro', $url_coques ) ); ?>">iPhone 16 Pro</a></li>
        <li><a href="<?php echo esc_url( add_query_arg( 'filter_modele', 'iphone-16-pro-max', $url_coques ) ); ?>">iPhone 16 Pro Max</a></li>
        <li><a href="<?php echo esc_url( add_query_arg( 'filter_modele', 'iphone-17', $url_coques ) ); ?>">iPhone 17</a></li>
        <li><a href="<?php echo esc_url( add_query_arg( 'filter_modele', 'iphone-17-pro', $url_coques ) ); ?>">iPhone 17 Pro</a></li>
        <li><a href="<?php echo esc_url( $url_coques ); ?>">Voir tout</a></li>
      </ul>
    </div>

    <!-- Accessoires -->
    <div class="bf-col">
      <h4>Accessoires</h4>
      <ul>
        <li><a href="<?php echo esc_url( $url_access ); ?>">Verres trempés iPhone &amp; Samsung</a></li>
        <li><a href="<?php echo esc_url( $url_access ); ?>">Porte-cartes MagSafe</a></li>
        <li><a href="<?php echo esc_url( $url_access ); ?>">Voir tous les accessoires</a></li>
        <li><a href="<?php echo esc_url( $shop ); ?>">Tous les produits</a></li>
      </ul>
    </div>

    <!-- Contact -->
    <div class="bf-col bf-col--contact">
      <h4>Contact &amp; Aide</h4>
      <div class="bf-contact-items">
        <div class="bf-contact-item">
          <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
          <a href="mailto:contact@boturea.com">contact@boturea.com</a>
        </div>
        <div class="bf-contact-item">
          <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
          <a href="tel:+2290140540026">+229 01 40 54 00 26</a>
        </div>
        <div class="bf-contact-item">
          <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
          <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Nous contacter</a>
        </div>
        <div class="bf-contact-item">
          <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
          <span>Calavi, Bénin</span>
        </div>
      </div>
    </div>

  </div><!-- /.bf-main -->

  <!-- ── Bottom bar ──────────────────────────────────────── -->
  <div class="bf-bottom">
    <div class="bf-bottom-inner">

      <div class="bf-legal">
        <span>© <?php echo date('Y'); ?> Boturea</span>
        <span class="bf-dot">·</span>
        <a href="<?php echo esc_url( home_url( '/mentions-legales/' ) ); ?>">Mentions légales</a>
        <span class="bf-dot">·</span>
        <a href="<?php echo esc_url( home_url( '/cgv/' ) ); ?>">CGV</a>
        <span class="bf-dot">·</span>
        <a href="<?php echo esc_url( home_url( '/politique-de-confidentialite/' ) ); ?>">Confidentialité</a>
        <span class="bf-dot">·</span>
        <a href="<?php echo esc_url( home_url( '/cookies/' ) ); ?>">Cookies</a>
        <span class="bf-dot">·</span>
        <a href="<?php echo esc_url( $account_url ); ?>">Mon compte</a>
      </div>

      <?php echo boturea_lang_switch(); ?><span data-bcur-switch></span>

      <div class="bf-payments" data-no-translation aria-label="Moyens de paiement acceptés">
        <span class="bf-pay bf-pay--visa">VISA</span>
        <span class="bf-pay bf-pay--mc" aria-label="Mastercard"><i></i><i></i></span>
        <span class="bf-pay bf-pay--momo">MTN MoMo</span>
        <span class="bf-pay bf-pay--moov">Moov Money</span>
      </div>

    </div>
  </div>

</footer>
    <?php
}
add_action( 'wp_footer', 'boturea_inject_footer', 1 );

// CSS mobile compte — injecté dans <head>, classes actuelles du template
add_action( 'wp_head', function() {
    if ( ! is_account_page() ) return;
    echo '<style id="bac-mobile-css">
/* ── Conteneurs Astra ── */
.woocommerce-account #content,
.woocommerce-account #primary,
.woocommerce-account #main,
.woocommerce-account .ast-container,
.woocommerce-account .entry-content,
.woocommerce-account .site-content{overflow-x:hidden!important;max-width:100%!important;width:100%!important;padding:0!important;margin:0!important;box-sizing:border-box!important}

@media(max-width:900px){
  html,body{overflow-x:hidden!important}

  /* Wrapper */
  .bac-wrap{padding:8px 8px 60px!important;width:100%!important;max-width:100%!important;box-sizing:border-box!important;overflow-x:hidden!important}
  .bac-greeting{font-size:.82rem!important;margin-bottom:10px!important}

  /* Layout 1 colonne */
  .bac-layout{display:flex!important;flex-direction:column!important;gap:8px!important;width:100%!important}

  /* Sidebar réduite */
  .bac-sidebar{position:static!important;width:100%!important;gap:6px!important;box-sizing:border-box!important}

  /* Profil compact horizontal */
  .bac-profile-card{display:flex!important;flex-direction:row!important;align-items:center!important;gap:10px!important;text-align:left!important;padding:10px 12px!important;width:100%!important;box-sizing:border-box!important;border-radius:12px!important}
  .bac-avatar{width:36px!important;height:36px!important;min-width:36px!important;min-height:36px!important;font-size:.9rem!important;margin:0!important;flex-shrink:0!important}
  .bac-profile-name{font-size:.78rem!important;margin-bottom:1px!important}
  .bac-profile-email{font-size:.65rem!important;overflow:hidden!important;text-overflow:ellipsis!important;white-space:nowrap!important;max-width:180px!important}

  /* Nav = barre d onglets slim */
  .bac-nav-list{display:flex!important;flex-direction:row!important;overflow-x:auto!important;overflow-y:hidden!important;scrollbar-width:none!important;border-radius:10px!important;width:100%!important;box-sizing:border-box!important;border:1px solid var(--border)!important}
  .bac-nav-list::-webkit-scrollbar{display:none!important}
  .bac-nav-list::before{display:none!important}
  .bac-nav-item{flex-shrink:0!important;white-space:nowrap!important;border-left:none!important;border-bottom:none!important;padding:10px 12px!important;font-size:.72rem!important;gap:6px!important}
  .bac-nav-item svg{width:14px!important;height:14px!important}
  .bac-nav-item--active{background:#2D4A35!important;color:#fff!important;border-radius:0!important;border-left:none!important;border-bottom:none!important}
  .bac-nav-item--active *{color:#fff!important}
  .bac-nav-item--active svg{stroke:#fff!important;opacity:1!important}
  .bac-nav-item--logout{border-top:none!important;margin-top:0!important}

  /* Contenu compact */
  .bac-content{padding:14px 12px!important;border-radius:12px!important;width:100%!important;box-sizing:border-box!important;overflow:hidden!important;min-width:0!important}

  /* Stats 3 col compactes */
  .bac-stats-row{display:grid!important;grid-template-columns:repeat(3,1fr)!important;gap:6px!important;margin-bottom:14px!important}
  .bac-stat-card{padding:10px 6px!important;border-radius:10px!important}
  .bac-stat-card__icon{width:32px!important;height:32px!important;margin-bottom:6px!important}
  .bac-stat-card__num{font-size:.95rem!important}
  .bac-stat-card__label{font-size:.58rem!important}

  /* Titres */
  .bac-page-title{font-size:1rem!important;margin-bottom:12px!important}
  .bac-section-title{font-size:.58rem!important;margin:12px 0 6px!important}

  /* Activité */
  .bac-activity-item{padding:9px 0!important;gap:8px!important}
  .bac-activity-content strong{font-size:.78rem!important}
  .bac-activity-content small{font-size:.68rem!important}
  .bac-badge{font-size:.65rem!important;padding:2px 8px!important}

  /* Actions */
  .bac-actions{flex-direction:column!important;gap:6px!important;margin-top:12px!important}
  .bac-btn{width:100%!important;justify-content:center!important;padding:10px 16px!important;font-size:.82rem!important}

  /* Adresses */
  .bac-content .woocommerce-Addresses,
  .woocommerce-account .woocommerce-Addresses{grid-template-columns:1fr!important}
}

@media(max-width:480px){
  .bac-wrap{padding:8px!important}
  .bac-nav-item{padding:9px 9px!important;font-size:.7rem!important}
  .bac-content{padding:14px 12px!important}
  .bac-stats-row{gap:6px!important}
  .bac-stat-card{padding:10px 6px!important}
}

@media(max-width:375px){
  .bac-stats-row{grid-template-columns:1fr!important;gap:6px!important}
  .bac-stat-card{display:flex!important;flex-direction:row!important;align-items:center!important;text-align:left!important;gap:10px!important;padding:12px!important}
  .bac-stat-card__icon{margin:0!important;flex-shrink:0!important}
  .bac-wrap{padding:6px!important}
}
</style>';
}, 99 );

// Permet au client de fournir une adresse de livraison différente s'il
// le souhaite (case à cocher), sans la forcer par défaut pour tout le
// monde — la case cochée d'office doublait inutilement la longueur du
// formulaire (particulièrement gênant sur mobile).
add_filter( 'woocommerce_cart_needs_shipping_address', '__return_true' );

// ══════════════════════════════════════════════════════════════
// TEMPLATE MON COMPTE — bypass complet d'Astra
// ══════════════════════════════════════════════════════════════
add_filter( 'template_include', function( $template ) {
    if ( function_exists( 'is_account_page' ) && is_account_page() ) {
        $custom = get_stylesheet_directory() . '/page-mon-compte.php';
        if ( file_exists( $custom ) ) {
            return $custom;
        }
    }
    return $template;
}, 99 );

// ══════════════════════════════════════════════════════════════
// FILTRES PAGE CATÉGORIE (modèle / type / couleur)
// ══════════════════════════════════════════════════════════════
add_action( 'pre_get_posts', function ( $query ) {
    if ( is_admin() || ! $query->is_main_query() ) return;
    if ( ! is_tax( 'product_cat' ) ) return;

    $tax_query = (array) $query->get( 'tax_query' );

    if ( ! empty( $_GET['modele'] ) ) {
        $tax_query[] = [
            'taxonomy' => 'pa_modele',
            'field'    => 'slug',
            'terms'    => sanitize_title( wp_unslash( $_GET['modele'] ) ),
        ];
    }

    // Bouton de marque (iPhone / Samsung) : tous les modèles dont le slug
    // commence par la marque. Ignoré si un modèle précis est déjà choisi.
    $marque = sanitize_key( wp_unslash( $_GET['marque'] ?? '' ) );
    if ( empty( $_GET['modele'] ) && isset( boturea_brand_labels()[ $marque ] ) ) {
        $brand_models = array_filter(
            (array) get_terms( [ 'taxonomy' => 'pa_modele', 'fields' => 'slugs', 'hide_empty' => false ] ),
            function ( $slug ) use ( $marque ) { return 0 === strpos( $slug, $marque . '-' ); }
        );
        if ( $brand_models ) {
            $tax_query[] = [
                'taxonomy' => 'pa_modele',
                'field'    => 'slug',
                'terms'    => array_values( $brand_models ),
            ];
        }
    }

    if ( ! empty( $_GET['type'] ) ) {
        $tax_query[] = [
            'taxonomy' => 'product_tag',
            'field'    => 'slug',
            'terms'    => sanitize_title( wp_unslash( $_GET['type'] ) ),
        ];
    }

    if ( ! empty( $_GET['couleur'] ) ) {
        $couleurs = array_map( 'sanitize_title', (array) wp_unslash( $_GET['couleur'] ) );
        $tax_query[] = [
            'taxonomy' => 'pa_couleur',
            'field'    => 'slug',
            'terms'    => $couleurs,
        ];
    }

    if ( count( $tax_query ) > 1 && ! isset( $tax_query['relation'] ) ) {
        $tax_query['relation'] = 'AND';
    }

    $query->set( 'tax_query', $tax_query );
} );

/**
 * Couleur hex approximative pour un nom de couleur produit — miroir du
 * COLOR_MAP JS (assets/js/single-product.js), pour les pastilles couleur
 * affichées côté serveur sur les cartes produit (pages catégorie).
 */
function boturea_color_hex( $name ) {
    $map = [
        'noir' => '#1d1d1f', 'black' => '#1d1d1f',
        'gris' => '#8e8e93', 'gray' => '#8e8e93', 'grey' => '#8e8e93',
        'vert' => '#2D4A35', 'green' => '#2D4A35',
        'violet' => '#7c3aed', 'violet clair' => '#a78bfa',
        'bleu' => '#2563eb', 'blue' => '#2563eb',
        'rose' => '#ec4899', 'pink' => '#ec4899',
        'orange' => '#E8A020',
        'transparent' => 'transparent',
        'blanc' => '#ffffff', 'white' => '#ffffff',
        'rouge' => '#ef4444', 'red' => '#ef4444',
        'jaune' => '#eab308', 'yellow' => '#eab308',
    ];
    $key = strtolower( trim( $name ) );
    return $map[ $key ] ?? '#ccc';
}

/** Marques reconnues dans les slugs pa_modele (iphone-16, samsung-galaxy-s26…). */
function boturea_brand_labels() {
    return [ 'iphone' => 'iPhone', 'samsung' => 'Samsung' ];
}

/**
 * Termes pa_modele réellement présents parmi les produits publiés d'une catégorie.
 */
function boturea_category_available_terms( $cat_term_id, $taxonomy, $only_slugs = null ) {
    $product_ids = get_posts( [
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'fields'         => 'ids',
        'tax_query'      => [ [
            'taxonomy' => 'product_cat',
            'field'    => 'term_id',
            'terms'    => $cat_term_id,
        ] ],
    ] );
    if ( empty( $product_ids ) ) return [];

    $terms = wp_get_object_terms( $product_ids, $taxonomy, [ 'fields' => 'all' ] );
    if ( is_wp_error( $terms ) ) return [];

    $seen = [];
    $out  = [];
    foreach ( $terms as $t ) {
        if ( $only_slugs && ! in_array( $t->slug, $only_slugs, true ) ) continue;
        if ( isset( $seen[ $t->slug ] ) ) continue;
        $seen[ $t->slug ] = true;
        $out[] = $t;
    }
    return $out;
}

// ══════════════════════════════════════════════════════════════
// PHOTOS SECONDAIRES PAR VARIATION (WooCommerce ne gère qu'une seule
// image par variation nativement — on ajoute jusqu'à 4 champs de plus
// pour la mini-galerie de couleur sur la page produit).
// ══════════════════════════════════════════════════════════════

define( 'BOTUREA_VARIATION_EXTRA_IMAGES', 4 ); // nombre de photos secondaires par variation

add_action( 'woocommerce_product_after_variable_attributes', function ( $loop, $variation_data, $variation ) {
    ?>
    <div class="options_group form-row form-row-full bt-var-images-group" style="padding:10px 0;">
        <p class="form-field" style="margin-bottom:6px;"><label><?php esc_html_e( 'Photos secondaires (jusqu\'à 4)', 'boturea' ); ?></label></p>
        <div style="display:flex;flex-wrap:wrap;gap:14px;">
        <?php for ( $slot = 1; $slot <= BOTUREA_VARIATION_EXTRA_IMAGES; $slot++ ) :
            $meta_key = "_variation_image_extra_{$slot}";
            $img_id   = get_post_meta( $variation->ID, $meta_key, true );
        ?>
            <span class="bt-var-image2-wrap" style="display:flex;flex-direction:column;align-items:center;gap:6px;">
                <img src="<?php echo $img_id ? esc_url( wp_get_attachment_image_url( $img_id, 'thumbnail' ) ) : esc_url( wc_placeholder_img_src() ); ?>"
                     class="bt-var-image2-preview" style="width:60px;height:60px;object-fit:cover;border:1px solid #ddd;" />
                <input type="hidden" class="bt-var-image2-id" name="variation_image_extra_<?php echo (int) $slot; ?>[<?php echo esc_attr( $loop ); ?>]" value="<?php echo esc_attr( $img_id ); ?>" />
                <span>
                    <button type="button" class="button button-small bt-var-image2-set"><?php esc_html_e( 'Choisir', 'boturea' ); ?></button>
                    <button type="button" class="button button-small bt-var-image2-remove"><?php esc_html_e( 'Retirer', 'boturea' ); ?></button>
                </span>
            </span>
        <?php endfor; ?>
        </div>
    </div>
    <?php
}, 10, 3 );

add_action( 'woocommerce_save_product_variation', function ( $variation_id, $i ) {
    for ( $slot = 1; $slot <= BOTUREA_VARIATION_EXTRA_IMAGES; $slot++ ) {
        $field = "variation_image_extra_{$slot}";
        if ( ! isset( $_POST[ $field ][ $i ] ) ) continue;
        $val = absint( $_POST[ $field ][ $i ] );
        $meta_key = "_variation_image_extra_{$slot}";
        if ( $val ) {
            update_post_meta( $variation_id, $meta_key, $val );
        } else {
            delete_post_meta( $variation_id, $meta_key );
        }
    }
}, 10, 2 );

add_action( 'admin_footer', function () {
    global $post;
    if ( ! $post || 'product' !== get_post_type( $post ) ) return;
    ?>
    <script>
    jQuery(function ($) {
        // Une seule fenêtre média réutilisée pour tous les emplacements, au lieu
        // d'en recréer une par clic : évite l'empilement d'écouteurs "select" qui
        // faisait planter l'enregistrement à partir du 2e champ modifié.
        var bt_image2_wrap = null;
        var bt_image2_frame = null;

        $('#woocommerce-product-data').on('click', '.bt-var-image2-set', function (e) {
            e.preventDefault();
            bt_image2_wrap = $(this).closest('.bt-var-image2-wrap');
            if (!bt_image2_frame) {
                bt_image2_frame = wp.media({ title: 'Choisir une image', multiple: false });
                bt_image2_frame.on('select', function () {
                    var att = bt_image2_frame.state().get('selection').first().toJSON();
                    if (!bt_image2_wrap) return;
                    bt_image2_wrap.find('.bt-var-image2-id').val(att.id).trigger('change');
                    bt_image2_wrap.find('.bt-var-image2-preview').attr('src', att.sizes && att.sizes.thumbnail ? att.sizes.thumbnail.url : att.url);
                });
            }
            bt_image2_frame.open();
        });
        $('#woocommerce-product-data').on('click', '.bt-var-image2-remove', function (e) {
            e.preventDefault();
            var wrap = $(this).closest('.bt-var-image2-wrap');
            wrap.find('.bt-var-image2-id').val('').trigger('change');
            wrap.find('.bt-var-image2-preview').attr('src', '<?php echo esc_js( wc_placeholder_img_src() ); ?>');
        });
    });
    </script>
    <?php
} );

// Expose les photos secondaires dans le JSON des variations (JS front-end)
add_filter( 'woocommerce_available_variation', function ( $data, $product, $variation ) {
    $extra = [];
    for ( $slot = 1; $slot <= BOTUREA_VARIATION_EXTRA_IMAGES; $slot++ ) {
        $img_id = get_post_meta( $variation->get_id(), "_variation_image_extra_{$slot}", true );
        if ( $img_id ) {
            $url = wp_get_attachment_image_url( $img_id, 'woocommerce_single' );
            if ( $url ) $extra[] = $url;
        }
    }
    if ( $extra ) $data['extra_images'] = $extra;
    return $data;
}, 10, 3 );

// ══════════════════════════════════════════════════════════════
// SECTION "POURQUOI CE PRODUIT" — 3 blocs image + texte réutilisables
// sur n'importe quelle fiche produit (rendus uniquement si remplis).
// ══════════════════════════════════════════════════════════════

add_action( 'add_meta_boxes', function () {
    add_meta_box( 'boturea_why', 'Pourquoi ce produit (3 blocs, optionnel)', 'boturea_why_metabox', 'product', 'normal', 'default' );
} );

function boturea_why_metabox( $post ) {
    wp_nonce_field( 'boturea_why_save', 'boturea_why_nonce' );
    for ( $i = 1; $i <= 3; $i++ ) {
        $img_id = get_post_meta( $post->ID, "_why_{$i}_image", true );
        $title  = get_post_meta( $post->ID, "_why_{$i}_title", true );
        $text   = get_post_meta( $post->ID, "_why_{$i}_text", true );
        ?>
        <div style="border:1px solid #ddd;padding:14px;margin-bottom:14px;border-radius:6px;">
          <strong>Bloc <?php echo (int) $i; ?></strong>
          <p>
            <label>Image</label><br/>
            <img src="<?php echo $img_id ? esc_url( wp_get_attachment_image_url( $img_id, 'medium' ) ) : esc_url( wc_placeholder_img_src() ); ?>"
                 class="boturea-why-preview" style="width:120px;height:80px;object-fit:cover;border:1px solid #ddd;display:block;margin-bottom:6px;" />
            <input type="hidden" class="boturea-why-image-id" name="why_<?php echo $i; ?>_image" value="<?php echo esc_attr( $img_id ); ?>" />
            <button type="button" class="button boturea-why-set"><?php esc_html_e( 'Choisir', 'boturea' ); ?></button>
            <button type="button" class="button boturea-why-remove"><?php esc_html_e( 'Retirer', 'boturea' ); ?></button>
          </p>
          <p>
            <label>Titre</label><br/>
            <input type="text" name="why_<?php echo $i; ?>_title" value="<?php echo esc_attr( $title ); ?>" style="width:100%;max-width:500px;" />
          </p>
          <p>
            <label>Texte</label><br/>
            <textarea name="why_<?php echo $i; ?>_text" rows="3" style="width:100%;max-width:500px;"><?php echo esc_textarea( $text ); ?></textarea>
          </p>
        </div>
        <?php
    }
    ?>
    <script>
    jQuery(function ($) {
        $('#boturea_why').on('click', '.boturea-why-set', function (e) {
            e.preventDefault();
            var wrap = $(this).closest('div');
            var frame = wp.media({ title: 'Choisir une image', multiple: false });
            frame.on('select', function () {
                var att = frame.state().get('selection').first().toJSON();
                wrap.find('.boturea-why-image-id').val(att.id);
                wrap.find('.boturea-why-preview').attr('src', att.sizes && att.sizes.medium ? att.sizes.medium.url : att.url);
            });
            frame.open();
        });
        $('#boturea_why').on('click', '.boturea-why-remove', function (e) {
            e.preventDefault();
            var wrap = $(this).closest('div');
            wrap.find('.boturea-why-image-id').val('');
            wrap.find('.boturea-why-preview').attr('src', '<?php echo esc_js( wc_placeholder_img_src() ); ?>');
        });
    });
    </script>
    <?php
}

add_action( 'save_post_product', function ( $post_id ) {
    if ( ! isset( $_POST['boturea_why_nonce'] ) || ! wp_verify_nonce( $_POST['boturea_why_nonce'], 'boturea_why_save' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    for ( $i = 1; $i <= 3; $i++ ) {
        update_post_meta( $post_id, "_why_{$i}_image", absint( $_POST[ "why_{$i}_image" ] ?? 0 ) );
        update_post_meta( $post_id, "_why_{$i}_title", sanitize_text_field( $_POST[ "why_{$i}_title" ] ?? '' ) );
        update_post_meta( $post_id, "_why_{$i}_text", sanitize_textarea_field( $_POST[ "why_{$i}_text" ] ?? '' ) );
    }
} );

/**
 * Retourne les blocs "Pourquoi ce produit" remplis pour un produit donné.
 */
function boturea_get_why_blocks( $product_id ) {
    $blocks = [];
    for ( $i = 1; $i <= 3; $i++ ) {
        $img_id = get_post_meta( $product_id, "_why_{$i}_image", true );
        $title  = get_post_meta( $product_id, "_why_{$i}_title", true );
        $text   = get_post_meta( $product_id, "_why_{$i}_text", true );
        if ( $img_id && $title && $text ) {
            $blocks[] = [
                'img'   => wp_get_attachment_image_url( $img_id, 'large' ),
                'title' => $title,
                'text'  => $text,
            ];
        }
    }
    return $blocks;
}

// ══════════════════════════════════════════════════════════════
// PAGE CONTACT — traitement du formulaire
// ══════════════════════════════════════════════════════════════

add_action( 'admin_post_boturea_contact_form', 'boturea_handle_contact_form' );
add_action( 'admin_post_nopriv_boturea_contact_form', 'boturea_handle_contact_form' );

function boturea_handle_contact_form() {
    $redirect = wp_get_referer() ? wp_get_referer() : home_url( '/contact/' );

    // Piège à robots : rempli seulement par un bot.
    if ( ! empty( $_POST['bct_company'] ) ) {
        wp_safe_redirect( $redirect );
        exit;
    }

    if (
        ! isset( $_POST['boturea_contact_nonce'] ) ||
        ! wp_verify_nonce( $_POST['boturea_contact_nonce'], 'boturea_contact_form' )
    ) {
        wp_safe_redirect( add_query_arg( 'contact', 'error', $redirect ) );
        exit;
    }

    $name    = isset( $_POST['bct_name'] ) ? sanitize_text_field( wp_unslash( $_POST['bct_name'] ) ) : '';
    $email   = isset( $_POST['bct_email'] ) ? sanitize_email( wp_unslash( $_POST['bct_email'] ) ) : '';
    $subject = isset( $_POST['bct_subject'] ) ? sanitize_text_field( wp_unslash( $_POST['bct_subject'] ) ) : '';
    $message = isset( $_POST['bct_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['bct_message'] ) ) : '';

    if ( ! $name || ! is_email( $email ) || ! $message ) {
        wp_safe_redirect( add_query_arg( 'contact', 'error', $redirect ) );
        exit;
    }

    $mail_subject = $subject ? '[Contact Boturea] ' . $subject : '[Contact Boturea] Nouveau message de ' . $name;
    $mail_body    = "Nom : {$name}\nEmail : {$email}\n\nMessage :\n{$message}";

    $sent = wp_mail(
        'contact@boturea.com',
        $mail_subject,
        $mail_body,
        [ 'Reply-To: ' . $name . ' <' . $email . '>' ]
    );

    wp_safe_redirect( add_query_arg( 'contact', $sent ? 'sent' : 'error', home_url( '/contact/' ) ) );
    exit;
}


// ─── Devise d'affichage FCFA / EUR ──────────────────────────────────────────
// Affichage uniquement : les commandes, le paiement FedaPay et les e-mails
// restent en FCFA. Le franc CFA a une parité fixe avec l'euro (1 € =
// 655,957 FCFA), donc pas de service de taux de change à interroger.
// Tout se joue côté navigateur (assets/js/currency.js) : les pages en cache
// LiteSpeed sont identiques pour tous, aucune devise n'est calculée par
// le serveur — seule la détection du pays passe par un appel Ajax jamais
// mis en cache.
define( 'BOTUREA_EUR_RATE', 655.957 );

// Interrupteur de mise en ligne : true = ouvert à tous les visiteurs (mis en
// ligne). Repasser à false pour le réserver aux administrateurs connectés.
if ( ! defined( 'BOTUREA_CURRENCY_LIVE' ) ) {
    define( 'BOTUREA_CURRENCY_LIVE', true );
}
function boturea_currency_enabled() {
    return BOTUREA_CURRENCY_LIVE || current_user_can( 'manage_options' );
}

// Pays qui utilisent le franc CFA (UEMOA + CEMAC) : affichage en FCFA.
function boturea_cfa_countries() {
    return [ 'BJ', 'TG', 'BF', 'CI', 'ML', 'NE', 'SN', 'GW', 'CM', 'CF', 'TD', 'CG', 'GQ', 'GA' ];
}

// Script inline (et non wp_enqueue_script) : LiteSpeed ne diffère que les
// scripts externes ; les prix sont ainsi convertis dès qu'ils apparaissent,
// sans attendre la première interaction du visiteur.
add_action( 'wp_head', function () {
    $file = get_stylesheet_directory() . '/assets/js/currency.js';
    if ( ! boturea_currency_enabled() || ! is_readable( $file ) ) {
        return;
    }
    $cfg = [
        'rate' => BOTUREA_EUR_RATE,
        'ajax' => admin_url( 'admin-ajax.php' ),
        'dec'  => function_exists( 'wc_get_price_decimal_separator' ) ? wc_get_price_decimal_separator() : '.',
        'th'   => function_exists( 'wc_get_price_thousand_separator' ) ? wc_get_price_thousand_separator() : ',',
    ];
    echo '<script data-no-optimize="1" data-cfasync="false" data-litespeed-no-defer="1">window.boturea_cur='
        . wp_json_encode( $cfg ) . ';' . file_get_contents( $file ) . '</script>' . "\n";
}, 2 );

// Pays du visiteur → devise proposée à la première visite.
function boturea_geo_ajax() {
    nocache_headers();
    header( 'X-LiteSpeed-Cache-Control: no-cache' );
    $country = '';
    if ( class_exists( 'WC_Geolocation' ) ) {
        $loc     = WC_Geolocation::geolocate_ip( '', true );
        $country = strtoupper( (string) ( $loc['country'] ?? '' ) );
    }
    // Pays inconnu → FCFA : c'est le marché principal de la boutique.
    $cur = ( $country && ! in_array( $country, boturea_cfa_countries(), true ) ) ? 'EUR' : 'XOF';
    wp_send_json( [ 'country' => $country, 'cur' => $cur ] );
}
add_action( 'wp_ajax_nopriv_boturea_geo', 'boturea_geo_ajax' );
add_action( 'wp_ajax_boturea_geo', 'boturea_geo_ajax' );

// Page de paiement : rappelle (en mode euro seulement, voir currency.css)
// que le montant réellement encaissé est en FCFA. Texte choisi en PHP selon
// la langue (le montant, variable, ne doit pas devenir une "chaîne à traduire").
add_action( 'woocommerce_review_order_after_order_total', function () {
    $total = ( function_exists( 'WC' ) && WC()->cart ) ? (float) WC()->cart->get_total( 'edit' ) : 0;
    $en    = function_exists( 'boturea_is_en' ) && boturea_is_en();
    $lead  = $en ? 'Payment is collected in FCFA:' : 'Le paiement est encaissé en FCFA :';
    $rate  = '(1&nbsp;€&nbsp;=&nbsp;655,957&nbsp;FCFA)';
    echo '<tr class="bcur-note-row" data-no-translation><td colspan="2"><div class="bcur-note">' . esc_html( $lead ) . ' <strong>'
        . esc_html( number_format( $total, 0, ',', ' ' ) ) . '&nbsp;FCFA</strong> ' . $rate . '.</div></td></tr>';
} );


// ─── Anglais (TranslatePress) : non indexé tant que la traduction n'est pas prête ──
// Les pages /en/ existent dès que la langue est ajoutée dans TranslatePress,
// mais elles affichent encore du français : sans ceci, Google les
// indexerait comme des doublons. Passer BOTUREA_EN_LIVE à true au lancement.
if ( ! defined( 'BOTUREA_EN_LIVE' ) ) {
    define( 'BOTUREA_EN_LIVE', true );
}
add_filter( 'wp_robots', function ( $robots ) {
    global $TRP_LANGUAGE;
    if ( ! BOTUREA_EN_LIVE && ! empty( $TRP_LANGUAGE ) && 0 === strpos( $TRP_LANGUAGE, 'en' ) ) {
        $robots['noindex']  = true;
        $robots['nofollow'] = true;
        unset( $robots['max-image-preview'] );
    }
    return $robots;
} );


// ─── Anglais : textes générés par le thème, le paiement ou le navigateur ────────
// TranslatePress traduit le HTML rendu. Restent hors de sa portée : les
// phrases fabriquées en JavaScript (panier latéral, messages), et deux
// textes de WooCommerce / du module de paiement (description FedaPay,
// phrase de confidentialité) qu'il classe à part.
function boturea_is_en() {
    global $TRP_LANGUAGE;
    return ! empty( $TRP_LANGUAGE ) && 0 === strpos( $TRP_LANGUAGE, 'en' );
}

add_action( 'wp_head', function () {
    $dict = [
        'Ajouté au panier'                        => 'Added to cart',
        'Votre panier'                            => 'Your cart',
        'article'                                 => 'item',
        'articles'                                => 'items',
        'Choisissez votre téléphone'              => 'Choose your phone',
        'Modèle'                                  => 'Model',
        "Impossible d'ajouter au panier. Réessayez." => 'Could not add to cart. Please try again.',
        'Diminuer la quantité'                    => 'Decrease quantity',
        'Augmenter la quantité'                   => 'Increase quantity',
        'Prix affichés en euros (€). Le paiement est encaissé en FCFA.' => 'Prices shown in euros (€). Payment is collected in FCFA.',
        'Voir en FCFA'                            => 'View in FCFA',
        'Devise'                                  => 'Currency',
    ];
    echo '<script data-no-optimize="1" data-cfasync="false" data-litespeed-no-defer="1">'
        . 'window.boturea_t=(function(d){var en=(document.documentElement.lang||"").toLowerCase().indexOf("en")===0;'
        . 'return function(s){return en&&d[s]?d[s]:s}})(' . wp_json_encode( $dict, JSON_UNESCAPED_UNICODE ) . ');</script>' . "\n";
}, 1 );

// Description du moyen de paiement FedaPay (réglage du module, en français).
add_filter( 'woocommerce_gateway_description', function ( $description ) {
    if ( ! boturea_is_en() || ! is_string( $description ) ) {
        return $description;
    }
    return str_replace(
        'Payez via FedaPay; vous pouvez payer avec votre carte de crédit ou par mobile money',
        'Pay with FedaPay: you can pay by credit card or mobile money.',
        $description
    );
} );

// Phrase de confidentialité sous le paiement.
add_filter( 'woocommerce_get_privacy_policy_text', function ( $text, $type ) {
    if ( boturea_is_en() && 'checkout' === $type && false !== strpos( (string) $text, 'Vos données personnelles' ) ) {
        return 'Your personal data will be used to process your order, support your experience throughout this website, and for other purposes described in our [privacy_policy].';
    }
    return $text;
}, 10, 2 );


// ─── Sélecteur de langue FR | EN et redirection des visiteurs anglophones ──────
// Réservé aux administrateurs tant que BOTUREA_EN_LIVE est false (recette).
function boturea_lang_enabled() {
    return ( defined( 'BOTUREA_EN_LIVE' ) && BOTUREA_EN_LIVE ) || current_user_can( 'manage_options' );
}

// Adresse de la page courante dans chaque langue (slugs traduits compris).
function boturea_lang_urls() {
    static $urls = null;
    if ( null !== $urls ) {
        return $urls;
    }
    $urls = [];
    if ( ! class_exists( 'TRP_Translate_Press' ) ) {
        return $urls;
    }
    try {
        $trp       = TRP_Translate_Press::get_trp_instance();
        $converter = $trp->get_component( 'url_converter' );
        $urls['fr'] = $converter->get_url_for_language( 'fr_FR' );
        $urls['en'] = $converter->get_url_for_language( 'en_US' );
    } catch ( \Throwable $e ) {
        $urls = [];
    }
    return $urls;
}

function boturea_lang_switch() {
    if ( ! boturea_lang_enabled() ) {
        return '';
    }
    $urls = boturea_lang_urls();
    if ( empty( $urls['fr'] ) || empty( $urls['en'] ) ) {
        return '';
    }
    $en = boturea_is_en();
    return '<span class="blang-pill" data-no-translation role="group" aria-label="Language">'
        . '<a href="' . esc_url( $urls['fr'] ) . '" hreflang="fr" lang="fr" data-blang="fr" class="' . ( $en ? '' : 'is-active' ) . '">FR</a>'
        . '<a href="' . esc_url( $urls['en'] ) . '" hreflang="en" lang="en" data-blang="en" class="' . ( $en ? 'is-active' : '' ) . '">EN</a>'
        . '</span>';
}

add_action( 'wp_head', function () {
    if ( ! boturea_lang_enabled() ) {
        return;
    }
    $urls = boturea_lang_urls();
    $to   = ( ! boturea_is_en() && ! empty( $urls['en'] ) ) ? $urls['en'] : '';
    // Inline (pas de report LiteSpeed) : la redirection doit partir avant l'affichage.
    echo '<script data-no-optimize="1" data-cfasync="false" data-litespeed-no-defer="1">(function(){'
        . 'function ck(v){try{document.cookie="boturea_lang="+v+"; path=/; max-age=31536000; SameSite=Lax"}catch(e){}}'
        . 'document.addEventListener("click",function(e){var a=e.target.closest&&e.target.closest("[data-blang]");if(a)ck(a.getAttribute("data-blang"))});'
        . 'try{var to=' . wp_json_encode( $to ) . ';'
        . 'if(!to||/(?:^|; )boturea_lang=/.test(document.cookie))return;'
        . 'if(/bot|crawl|spider|slurp|lighthouse|headless|preview/i.test(navigator.userAgent))return;'
        . 'var l=(navigator.language||"").toLowerCase();if(l.indexOf("en")!==0)return;'
        . 'ck("en");location.replace(to)}catch(e){}})();</script>' . "\n";
}, 1 );


// ─── E-mail facultatif au paiement ─────────────────────────────────────────────
// FedaPay refuse de créer une transaction sans e-mail valide ("email n'est
// pas valide") : le module lit $order->billing_email tel quel. Quand le
// client n'en a pas donné, on lui fournit une adresse de remplacement,
// UNIQUEMENT le temps du paiement (après la création de la commande, dans la
// même requête) : la commande garde son e-mail vide, donc WooCommerce
// n'envoie aucun message au client. Et tout envoi vers cette adresse de
// remplacement est supprimé par pre_wp_mail.
define( 'BOTUREA_NO_EMAIL_PLACEHOLDER', 'sans-email@boturea.com' );

add_filter( 'woocommerce_order_get_billing_email', function ( $email ) {
    if ( '' === trim( (string) $email ) && did_action( 'woocommerce_checkout_order_processed' ) ) {
        return BOTUREA_NO_EMAIL_PLACEHOLDER;
    }
    return $email;
} );

add_filter( 'pre_wp_mail', function ( $short_circuit, $atts ) {
    $to = isset( $atts['to'] ) ? (array) $atts['to'] : [];
    $to = array_filter( array_map( 'trim', $to ) );
    if ( $to && count( array_filter( $to, function ( $addr ) {
        return false !== stripos( $addr, BOTUREA_NO_EMAIL_PLACEHOLDER );
    } ) ) === count( $to ) ) {
        return false; // uniquement l'adresse de remplacement : on n'envoie rien.
    }
    return $short_circuit;
}, 10, 2 );


// ─── Choix du mode de paiement : bascule du formulaire (page de paiement) ──────
// Script inline (pas de report LiteSpeed). Pose data-bpay="momo|card" sur le
// <form> pour que le CSS affiche ou masque les champs supplémentaires, et
// remet le pays à Bénin en Mobile Money.
add_action( 'wp_footer', function () {
    if ( ! function_exists( 'is_checkout' ) || ! is_checkout() || is_wc_endpoint_url( 'order-received' ) ) {
        return;
    }
    echo '<script data-no-optimize="1" data-cfasync="false" data-litespeed-no-defer="1">(function(){'
        . 'function mode(){var r=document.querySelector("input[name=billing_pay_method]:checked");return r&&r.value==="card"?"card":"momo"}'
        . 'function apply(){var f=document.querySelector("form.checkout");if(!f)return;var m=mode();'
        . 'if(f.getAttribute("data-bpay")===m)return;f.setAttribute("data-bpay",m);'
        . 'if(m==="momo"){var c=document.querySelector("#billing_country");'
        . 'if(c&&c.value&&c.value!=="BJ"){c.value="BJ";if(window.jQuery)window.jQuery(c).trigger("change");}}}'
        . 'document.addEventListener("change",function(e){if(e.target&&e.target.name==="billing_pay_method")apply()});'
        . 'if(window.jQuery)window.jQuery(document.body).on("updated_checkout init_checkout",apply);'
        . 'if(document.readyState==="loading")document.addEventListener("DOMContentLoaded",apply);else apply();'
        . '})();</script>' . "\n";
}, 99 );


// ─── E-mail « Note client » envoyé en double par FedaPay ───────────────────────
// Le module FedaPay, à chaque retour de paiement (check_order_status →
// updateOrderStatus), passe la commande en « Terminée » puis ajoute la note
// visible par le client « La commande est terminée. Merci ! » — SANS vérifier
// qu'elle n'existe pas déjà. Quand FedaPay rappelle l'adresse de retour deux
// fois pour la même commande, la note (et donc l'e-mail « Note client ») part
// deux fois. On ne peut pas modifier le module (il n'est que sur le serveur) :
// on empêche donc l'e-mail quand la même note client existe déjà pour la
// commande, et on garde une trace privée dans l'historique.
add_filter( 'woocommerce_email_enabled_customer_note', function ( $enabled, $order, $email = null ) {
    if ( ! $enabled || ! $order || ! is_object( $email ) || empty( $email->customer_note ) ) {
        return $enabled;
    }
    $note_text = trim( wp_strip_all_tags( (string) $email->customer_note ) );
    $identical = 0;
    foreach ( wc_get_order_notes( [ 'order_id' => $order->get_id(), 'type' => 'customer' ] ) as $note ) {
        if ( trim( wp_strip_all_tags( (string) $note->content ) ) === $note_text ) {
            $identical++;
        }
    }
    // La note qui vient d'être enregistrée compte pour 1 : au-delà, c'est un doublon.
    if ( $identical > 1 ) {
        $order->add_order_note( 'Doublon : l\'e-mail « Note client » identique n\'a pas été renvoyé.', false );
        return false;
    }
    return $enabled;
}, 10, 3 );


// ─── Assistant Boturea (bot de conversation, sans service tiers) ───────────────
// Réponses écrites à l'avance (assets/js/chatbot.js), en français ou en
// anglais selon la page, avec renvoi vers WhatsApp pour le reste. Aucun coût
// d'usage : pas d'IA payante, pas d'abonnement.
// Numéro WhatsApp de la boutique, au format international SANS le « + ».
define( 'BOTUREA_WHATSAPP_NUMBER', '2290140540026' ); // +229 01 40 54 00 26 (format 10 chiffres depuis 2024)

// Adresse d'une page du site dans la langue courante (slugs traduits).
function boturea_url_current_lang( $url ) {
    if ( function_exists( 'boturea_is_en' ) && boturea_is_en() && class_exists( 'TRP_Translate_Press' ) ) {
        try {
            $conv = TRP_Translate_Press::get_trp_instance()->get_component( 'url_converter' );
            return $conv->get_url_for_language( 'en_US', $url, '' );
        } catch ( \Throwable $e ) {
            return $url;
        }
    }
    return $url;
}

function boturea_chatbot_data() {
    $en = boturea_is_en();

    $threshold = defined( 'BOTUREA_FREE_SHIPPING_THRESHOLD' ) ? (int) BOTUREA_FREE_SHIPPING_THRESHOLD : 0;
    $thr       = $en ? number_format( $threshold, 0, '.', ',' ) : number_format( $threshold, 0, ',', "\xC2\xA0" );

    $t = $en ? [
        'title'     => 'Boturea assistant',
        'subtitle'  => 'Quick answers, or talk to us on WhatsApp',
        'open'      => 'Open the assistant',
        'close'     => 'Close',
        'menu'      => 'Back to menu',
        'human'     => 'Talk to an advisor',
        'waDefault' => 'Hello Boturea, I have a question.',
        'waHuman'   => 'Hello Boturea, I would like to speak with an advisor.',
    ] : [
        'title'     => 'Assistant Boturea',
        'subtitle'  => 'Réponses rapides, ou écrivez-nous sur WhatsApp',
        'open'      => "Ouvrir l'assistant",
        'close'     => 'Fermer',
        'menu'      => 'Retour au menu',
        'human'     => 'Parler à un conseiller',
        'waDefault' => 'Bonjour Boturea, j\'ai une question.',
        'waHuman'   => 'Bonjour Boturea, je souhaite parler à un conseiller.',
    ];

    $coques = boturea_url_current_lang( boturea_cat_url( 'coques-de-telephone' ) );
    $prot   = boturea_url_current_lang( boturea_cat_url( 'protecteurs-decran' ) );
    $shop   = boturea_url_current_lang( boturea_shop_url() );
    $acct   = boturea_url_current_lang( get_option( 'woocommerce_myaccount_page_id' ) ? get_permalink( get_option( 'woocommerce_myaccount_page_id' ) ) : home_url( '/mon-compte/' ) );
    $ret    = boturea_url_current_lang( home_url( '/retours/' ) );

    $iphones = [
        'iphone-16' => 'iPhone 16', 'iphone-16-pro' => 'iPhone 16 Pro', 'iphone-16-pro-max' => 'iPhone 16 Pro Max',
        'iphone-17' => 'iPhone 17', 'iphone-17-pro' => 'iPhone 17 Pro', 'iphone-17-pro-max' => 'iPhone 17 Pro Max',
    ];
    $samsungs = [ 'samsung-galaxy-s26' => 'Samsung Galaxy S26', 'samsung-galaxy-s26-ultra' => 'Samsung Galaxy S26 Ultra' ];

    $nodes = [];

    $nodes['menu'] = [
        'text'    => $en ? "Hello! I'm the Boturea assistant. How can I help you?" : "Bonjour ! Je suis l'assistant Boturea. Comment puis-je vous aider ?",
        'options' => [
            [ 'label' => $en ? 'Find my case' : 'Trouver ma coque',        'go' => 'find' ],
            [ 'label' => $en ? 'Delivery' : 'Livraison',                   'go' => 'ship' ],
            [ 'label' => $en ? 'Payment' : 'Paiement',                     'go' => 'pay' ],
            [ 'label' => $en ? 'How to order' : 'Comment commander',       'go' => 'order' ],
            [ 'label' => $en ? 'Track my order' : 'Suivre ma commande',    'go' => 'track' ],
            [ 'label' => $en ? 'Returns' : 'Retours',                      'go' => 'returns' ],
            [ 'label' => $t['human'], 'wa' => $t['waHuman'] ],
        ],
    ];

    // ── Trouver ma coque ──
    $find_opts = [];
    foreach ( $iphones + $samsungs as $slug => $label ) {
        $find_opts[] = [ 'label' => $label, 'go' => 'm_' . $slug ];
    }
    $find_opts[] = [ 'label' => $en ? 'Another phone' : 'Autre téléphone', 'go' => 'm_other' ];
    $nodes['find'] = [
        'text'    => $en ? 'Which phone do you have?' : 'Quel est votre téléphone ?',
        'options' => $find_opts,
    ];
    foreach ( $iphones as $slug => $label ) {
        $nodes[ 'm_' . $slug ] = [
            'text'    => $en
                ? "For the $label we have MagSafe cases (silicone, liquid silicone, clear), design cases and tempered glass screen protectors."
                : "Pour l'$label, nous avons des coques MagSafe (silicone, silicone liquide, transparente), des coques design et des protège-écrans en verre trempé.",
            'options' => [
                [ 'label' => $en ? "View $label cases" : "Voir les coques $label", 'url' => add_query_arg( 'filter_modele', $slug, $coques ) ],
                [ 'label' => $en ? 'View screen protectors' : 'Voir les protège-écrans', 'url' => add_query_arg( 'filter_modele', $slug, $prot ) ],
            ],
        ];
    }
    foreach ( $samsungs as $slug => $label ) {
        $nodes[ 'm_' . $slug ] = [
            'text'    => $en
                ? "For the $label we currently offer 9H tempered glass screen protectors."
                : "Pour le $label, nous proposons pour l'instant des protège-écrans en verre trempé 9H.",
            'options' => [
                [ 'label' => $en ? 'View screen protectors' : 'Voir les protège-écrans', 'url' => add_query_arg( 'filter_modele', $slug, $prot ) ],
            ],
        ];
    }
    $nodes['m_other'] = [
        'text'    => $en
            ? 'Tell us your phone model on WhatsApp and we will tell you what we can offer.'
            : 'Dites-nous votre modèle de téléphone sur WhatsApp, et nous vous dirons ce que nous pouvons vous proposer.',
        'options' => [
            [ 'label' => $en ? 'Ask on WhatsApp' : 'Demander sur WhatsApp', 'wa' => $en ? 'Hello Boturea, do you have cases for my phone? Model: ' : 'Bonjour Boturea, avez-vous des coques pour mon téléphone ? Modèle : ' ],
        ],
    ];

    // ── Livraison ──
    $free = $threshold > 0
        ? ( $en ? "\nDelivery is free from $thr FCFA of purchases." : "\nLa livraison est gratuite dès $thr FCFA d'achats." )
        : '';
    $nodes['ship'] = [
        'text'    => $en
            ? "In Cotonou: home delivery by GoZem or our own motorbike courier, shipped within 24 business hours.\nRest of Benin: national delivery, delivery time varies.\nYou can also pick up in store.\nOutside Benin: DHL / UPS.$free\nDelivery fees are shown before you pay."
            : "À Cotonou : livraison à domicile par GoZem ou par notre livreur moto, expédition sous 24 h ouvrées.\nReste du Bénin : livraison nationale, délai variable.\nVous pouvez aussi retirer votre commande en boutique.\nHors du Bénin : DHL / UPS.$free\nLes frais de livraison sont affichés avant le paiement.",
        'options' => [],
    ];

    // ── Paiement ──
    $nodes['pay'] = [
        'text'    => $en
            ? "You can pay by Mobile Money (MTN MoMo, Moov Money) or by bank card (Visa, Mastercard). Payment is secured by FedaPay.\nWith Mobile Money, the e-mail address is optional. With a card, we ask for your e-mail and a full address."
            : "Vous pouvez payer par Mobile Money (MTN MoMo, Moov Money) ou par carte bancaire (Visa, Mastercard). Le paiement est sécurisé par FedaPay.\nEn Mobile Money, l'adresse e-mail est facultative. Par carte, nous demandons votre e-mail et une adresse complète.",
        'options' => [],
    ];

    // ── Commander ──
    $nodes['order'] = [
        'text'    => $en
            ? "1. Choose your product and your phone model.\n2. Click “Add to cart”.\n3. Open the cart and click “Checkout”.\n4. Fill in your name, address and phone number, choose the delivery method.\n5. Pay with Mobile Money or by card."
            : "1. Choisissez votre produit et votre modèle de téléphone.\n2. Cliquez sur « Ajouter au panier ».\n3. Ouvrez le panier puis « Passer la commande ».\n4. Renseignez votre nom, votre adresse et votre téléphone, puis choisissez la livraison.\n5. Payez par Mobile Money ou par carte.",
        'options' => [
            [ 'label' => $en ? 'View the shop' : 'Voir la boutique', 'url' => $shop ],
        ],
    ];

    // ── Suivre ma commande ──
    $nodes['track'] = [
        'text'    => $en
            ? 'Write to us on WhatsApp with your order number (shown after your purchase) and we will tell you where it is. If you have an account, you can also see it there.'
            : 'Écrivez-nous sur WhatsApp avec votre numéro de commande (indiqué après votre achat) et nous vous dirons où elle en est. Si vous avez un compte, vous pouvez aussi la retrouver dedans.',
        'options' => [
            [ 'label' => $en ? 'Ask on WhatsApp' : 'Demander sur WhatsApp', 'wa' => $en ? 'Hello Boturea, I would like to track my order no. ' : 'Bonjour Boturea, je souhaite suivre ma commande n° ' ],
            [ 'label' => $en ? 'My account' : 'Mon compte', 'url' => $acct ],
        ],
    ];

    // ── Retours ──
    $nodes['returns'] = [
        'text'    => $en
            ? 'You have 7 days from receipt to request a return, exchange or refund. The item must be unused and in its original packaging. See the returns page for details.'
            : "Vous disposez de 7 jours à compter de la réception pour demander un retour, un échange ou un remboursement. L'article doit être non utilisé et dans son emballage d'origine. Les détails sont sur la page Retours.",
        'options' => [
            [ 'label' => $en ? 'Returns page' : 'Page Retours', 'url' => $ret ],
        ],
    ];

    return [
        'wa'    => 'https://wa.me/' . BOTUREA_WHATSAPP_NUMBER,
        't'     => $t,
        'nodes' => $nodes,
    ];
}

add_action( 'wp_footer', function () {
    // Pas sur la page de paiement (on garde le client concentré sur sa commande).
    if ( function_exists( 'is_checkout' ) && is_checkout() && ! is_wc_endpoint_url( 'order-received' ) ) {
        return;
    }
    $file = get_stylesheet_directory() . '/assets/js/chatbot.js';
    if ( ! is_readable( $file ) ) {
        return;
    }
    echo '<script data-no-optimize="1" data-cfasync="false" data-litespeed-no-defer="1">window.boturea_bot='
        . wp_json_encode( boturea_chatbot_data(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . ';'
        . file_get_contents( $file ) . '</script>' . "\n";
}, 60 );

/**
 * Recherche : toujours chercher dans les produits. Sans ça, WordPress
 * affichait une liste d'articles (avec l'e-mail de l'auteur), sans prix ni
 * bouton panier. Les anciens liens ?s=… sont renvoyés vers la recherche produits.
 */
add_action( 'template_redirect', function () {
    if ( is_admin() || ! is_search() || isset( $_GET['post_type'] ) ) return;
    wp_safe_redirect( add_query_arg( 'post_type', 'product' ), 302 );
    exit;
} );

/**
 * Prix en franc CFA au format local : « 10 000 FCFA » au lieu de
 * « CFA10,000.00 ». Le FCFA n'a pas de centimes. Ne s'applique qu'au FCFA.
 */
function boturea_is_xof() {
    return function_exists( 'get_woocommerce_currency' ) && 'XOF' === get_woocommerce_currency();
}
add_filter( 'wc_get_price_decimals', function ( $d ) { return boturea_is_xof() ? 0 : $d; } );
add_filter( 'wc_get_price_thousand_separator', function ( $s ) { return boturea_is_xof() ? "\u{00A0}" : $s; } );
add_filter( 'wc_get_price_decimal_separator', function ( $s ) { return boturea_is_xof() ? ',' : $s; } );
add_filter( 'woocommerce_currency_symbol', function ( $symbol, $currency ) {
    return 'XOF' === $currency ? 'FCFA' : $symbol;
}, 10, 2 );
add_filter( 'woocommerce_price_format', function ( $format ) {
    return boturea_is_xof() ? '%2$s&nbsp;%1$s' : $format; // montant puis « FCFA »
} );

/** Fiche produit : « Modèle » avec son accent, et pas de ligne « Poids » (inutile au client). */
add_filter( 'woocommerce_attribute_label', function ( $label ) {
    return 'Modele' === $label ? 'Modèle' : $label;
} );
add_filter( 'woocommerce_display_product_attributes', function ( $attrs ) {
    unset( $attrs['weight'], $attrs['dimensions'] );
    return $attrs;
} );

/** Titre de l'onglet (et de Google) pour l'accueil : plus parlant que « boturea.com ». */
add_filter( 'pre_get_document_title', function ( $title ) {
    return is_front_page() ? 'Boturea – Coques et accessoires iPhone & Samsung à Cotonou' : $title;
} );

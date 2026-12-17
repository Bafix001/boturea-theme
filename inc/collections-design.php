<?php
/**
 * COLLECTIONS DESIGN — coques design imprimées à la demande.
 *
 * Chaque design est un produit WooCommerce simple (1 modèle de téléphone,
 * attribut pa_modele), rangé dans une sous-catégorie de
 * « Collections de Design ». Les produits se créent en brouillon depuis
 * Outils → Nettoyage Boturea (inc/admin-nettoyage.php).
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Designs à créer, par style.
 * 'cats'  : slugs de sous-catégorie acceptés (le 1er sert à la création).
 * 'items' : fichier d'image (assets/images/inspiration/) => [ design, modèle ].
 */
function boturea_design_catalog() {
    return [
        'minimaliste' => [
            'name'  => 'Minimaliste',
            'cats'  => [ 'minimaliste' ],
            'items' => [
                'minimaliste-ecussons.jpg' => [ 'Écussons', 'iphone-17-pro' ],
                'minimaliste-vache.jpg'    => [ 'Vache', 'iphone-17-pro' ],
            ],
        ],
        'nature' => [
            'name'  => 'Nature & Fleurs',
            'cats'  => [ 'nature-fleurs', 'nature' ],
            'items' => [
                'nature-vagues.jpg' => [ 'Vagues', 'iphone-17-pro' ],
            ],
        ],
        'heritage' => [
            'name'  => 'Héritage béninois',
            'cats'  => [ 'heritage-beninois' ],
            'items' => [
                'heritage-abomey.jpg'      => [ 'Abomey', 'iphone-17-pro' ],
                'heritage-amazone.jpg'     => [ 'Amazone', 'iphone-17-pro' ],
                'heritage-egungun.jpg'     => [ 'Egoun-goun', 'iphone-17-pro' ],
                'heritage-egungun-s26.jpg' => [ 'Egoun-goun', 'samsung-galaxy-s26-ultra' ],
            ],
        ],
    ];
}

/** Nom du modèle de téléphone d'un produit (attribut pa_modele). */
function boturea_product_modele( $product ) {
    $terms = wp_get_post_terms( $product->get_id(), 'pa_modele', [ 'fields' => 'names' ] );
    return ( ! is_wp_error( $terms ) && $terms ) ? $terms[0] : $product->get_name();
}

/**
 * Carte produit identique à celle des pages catégorie (bpl-card) :
 * image → fiche produit, bouton → ajout au panier + panier latéral
 * (géré par cart-drawer.js via .bpl-card__buy[data-product-id]).
 * Titre = modèle du téléphone.
 */
function boturea_render_design_card( $product ) {
    $pid    = $product->get_id();
    $url    = get_permalink( $pid );
    $img    = get_the_post_thumbnail_url( $pid, 'woocommerce_single' );
    $is_var = $product->is_type( 'variable' );
    ?>
    <li class="product bpl-card">
      <div class="bpl-card__img">
        <a href="<?php echo esc_url( $url ); ?>" class="bpl-card__img-link">
          <?php if ( $img ) : ?>
            <img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $product->get_name() ); ?>" loading="lazy" />
          <?php endif; ?>
        </a>
      </div>
      <div class="bpl-card__info">
        <a href="<?php echo esc_url( $url ); ?>" class="bpl-card__name"><?php echo esc_html( $product->get_name() ); ?></a>
        <div class="bpl-card__price-row">
          <span class="bpl-card__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
        </div>
        <div class="bpl-card__actions">
          <a href="<?php echo esc_url( $is_var ? $url : add_query_arg( 'add-to-cart', $pid, wc_get_cart_url() ) ); ?>"
             class="bpl-card__buy"
             <?php echo $is_var ? '' : 'data-product-id="' . esc_attr( $pid ) . '"'; ?>>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            <?php echo $is_var ? 'Choix des options' : 'Ajouter au panier'; ?>
          </a>
        </div>
      </div>
    </li>
    <?php
}

// Redirections 301 des anciennes adresses, uniquement si elles sont en 404.
add_action( 'template_redirect', function () {
    if ( ! is_404() ) return;
    $path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );

    // Anciennes fiches « Coque Design … » passées en brouillon.
    if ( preg_match( '#(^|/)coque-design-[^/]+$#', $path ) ) {
        wp_safe_redirect( home_url( '/collections-design/' ), 301 );
        exit;
    }

    // Ancienne forme /categorie/<slug> → /categorie-produit/<slug>.
    if ( preg_match( '#^categorie/([^/]+)#', $path, $m ) ) {
        $term = get_term_by( 'slug', sanitize_title( $m[1] ), 'product_cat' );
        wp_safe_redirect( ( $term && ! is_wp_error( $term ) ) ? get_term_link( $term ) : boturea_cat_url( 'coques-de-telephone' ), 301 );
        exit;
    }
} );

// Page « Nos collections » retirée (doublon de l'accueil et de la boutique) :
// son ancienne adresse renvoie vers la boutique.
add_action( 'template_redirect', function () {
    $path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
    if ( preg_match( '#^(en/)?nos-collections$#', $path ) ) {
        wp_safe_redirect( boturea_shop_url(), 301 );
        exit;
    }
}, 1 );

// Une seule fois : la page « Nos collections » passe en brouillon (rien n'est
// supprimé, elle peut être republiée depuis l'admin WordPress).
add_action( 'init', function () {
    if ( get_option( 'boturea_nos_collections_brouillon' ) ) return;
    $page = get_page_by_path( 'nos-collections' );
    if ( $page && 'publish' === $page->post_status ) {
        wp_update_post( [ 'ID' => $page->ID, 'post_status' => 'draft' ] );
    }
    update_option( 'boturea_nos_collections_brouillon', 1 );
} );

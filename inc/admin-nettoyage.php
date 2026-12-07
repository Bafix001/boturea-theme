<?php
/**
 * OUTIL ADMIN — Outils → Nettoyage Boturea
 *
 * Modifications de la base lancées à la main, une par une, APRÈS une
 * sauvegarde (hPanel → Sauvegardes). Rien n'est supprimé.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'admin_menu', function () {
    add_management_page( 'Nettoyage Boturea', 'Nettoyage Boturea', 'manage_woocommerce', 'boturea-nettoyage', 'boturea_nettoyage_page' );
} );

/** Fiches « Coque Design … » encore publiées. */
function boturea_design_products() {
    global $wpdb;
    $ids    = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type='product' AND post_status='publish' AND post_name LIKE 'coque-design-%'" );
    $parent = get_term_by( 'slug', 'collections-de-design', 'product_cat' );
    if ( $parent ) {
        $ids = array_merge( $ids, get_posts( [
            'post_type' => 'product', 'post_status' => 'publish', 'numberposts' => -1, 'fields' => 'ids',
            'tax_query' => [ [ 'taxonomy' => 'product_cat', 'terms' => $parent->term_id, 'include_children' => true ] ],
        ] ) );
    }
    $ids = array_unique( array_map( 'intval', $ids ) );
    // Ne jamais toucher aux nouvelles coques design (créées par l'étape 0).
    $ids = array_filter( $ids, function ( $id ) { return ! get_post_meta( $id, '_boturea_design_file', true ); } );
    sort( $ids );
    return array_values( $ids );
}

/** Designs du catalogue pas encore créés (fichier image => infos). */
function boturea_designs_to_create() {
    global $wpdb;
    $done = $wpdb->get_col( "SELECT meta_value FROM {$wpdb->postmeta} pm JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_key = '_boturea_design_file' AND p.post_status <> 'trash'" );
    $todo = [];
    foreach ( boturea_design_catalog() as $style ) {
        foreach ( $style['items'] as $file => $item ) {
            if ( ! in_array( $file, $done, true ) ) $todo[ $file ] = [ 'style' => $style, 'design' => $item[0], 'modele' => $item[1] ];
        }
    }
    return $todo;
}

/** Contenus publiés dont l'adresse a gardé « __trashed ». */
function boturea_trashed_slugs() {
    global $wpdb;
    return $wpdb->get_results( "SELECT ID, post_type, post_title, post_name FROM {$wpdb->posts} WHERE post_status='publish' AND post_name LIKE '%\\_\\_trashed%'" );
}

function boturea_nettoyage_page() {
    if ( ! current_user_can( 'manage_woocommerce' ) ) return;
    $designs = boturea_design_products();
    $todo    = boturea_designs_to_create();
    $trashed = boturea_trashed_slugs();
    $cgv     = get_page_by_path( 'cgv' );
    $cgv_ok  = $cgv && false !== strpos( $cgv->post_content, 'id="coque-personnalisee"' );

    $btn = function ( $action, $label ) {
        echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
        wp_nonce_field( 'boturea_' . $action );
        echo '<input type="hidden" name="action" value="boturea_' . esc_attr( $action ) . '">';
        submit_button( $label, 'primary', 'submit', false, [ 'onclick' => "return confirm('Sauvegarde faite ?')" ] );
        echo '</form>';
    };
    ?>
    <div class="wrap">
      <h1>Nettoyage Boturea</h1>
      <?php if ( ! empty( $_GET['msg'] ) ) : ?>
        <div class="notice notice-success is-dismissible"><p><?php echo esc_html( sanitize_text_field( wp_unslash( $_GET['msg'] ) ) ); ?></p></div>
      <?php endif; ?>
      <div class="notice notice-warning"><p>Fais une sauvegarde complète avant de cliquer (hPanel → Sauvegardes). Rien n’est supprimé.</p></div>

      <h2>0. Nouvelles coques design (<?php echo count( $todo ); ?> à créer)</h2>
      <?php if ( $todo ) : ?>
        <p>Crée un produit simple par image, directement <strong>en ligne</strong>, avec photo, modèle de téléphone, catégorie, description et prix provisoire. Tu pourras ensuite changer prix et textes dans Produits.</p>
        <ul><?php foreach ( $todo as $t ) echo '<li>' . esc_html( $t['style']['name'] . ' : ' . $t['design'] . ' (' . $t['modele'] . ')' ) . '</li>'; ?></ul>
        <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
          <?php wp_nonce_field( 'boturea_create_designs' ); ?>
          <input type="hidden" name="action" value="boturea_create_designs">
          <p><label>Prix provisoire (FCFA) : <input type="number" name="price" value="10000" min="0" step="1" required></label></p>
          <?php submit_button( 'Créer et mettre en ligne', 'primary', 'submit', false ); ?>
        </form>
      <?php else : ?><p>✅ Fait.</p><?php endif; ?>

      <h2>1. Anciennes fiches « Coque Design » (<?php echo count( $designs ); ?>)</h2>
      <?php if ( $designs ) : ?>
        <p>Passent en brouillon. Leurs adresses redirigent vers /collections-design/.</p>
        <details><summary>Voir la liste</summary><ol>
          <?php foreach ( $designs as $id ) echo '<li>' . esc_html( get_the_title( $id ) ) . '</li>'; ?>
        </ol></details>
        <?php $btn( 'draft_designs', 'Passer en brouillon' ); ?>
      <?php else : ?><p>✅ Fait.</p><?php endif; ?>

      <h2>2. Adresses « __trashed » (<?php echo count( $trashed ); ?>)</h2>
      <?php if ( $trashed ) : ?>
        <ul><?php foreach ( $trashed as $t ) echo '<li>' . esc_html( $t->post_title ) . ' — <code>' . esc_html( $t->post_name ) . '</code></li>'; ?></ul>
        <?php $btn( 'fix_trashed', 'Nettoyer l’adresse' ); ?>
      <?php else : ?><p>✅ Fait.</p><?php endif; ?>

      <h2>3. CGV : clause « coques personnalisées »</h2>
      <?php if ( $cgv_ok ) : ?><p>✅ Fait.</p>
      <?php elseif ( $cgv ) : ?>
        <p>Ajoute une section aux CGV et une ligne à la page Retours (une révision est gardée).</p>
        <?php $btn( 'cgv', 'Ajouter la clause' ); ?>
      <?php else : ?><p>Page /cgv/ introuvable.</p><?php endif; ?>
    </div>
    <?php
}

function boturea_nettoyage_done( $action, $msg ) {
    wp_safe_redirect( add_query_arg( [ 'page' => 'boturea-nettoyage', 'msg' => rawurlencode( $msg ) ], admin_url( 'tools.php' ) ) );
    exit;
}
function boturea_nettoyage_guard( $action ) {
    if ( ! current_user_can( 'manage_woocommerce' ) ) wp_die( 'Accès refusé.', 403 );
    check_admin_referer( 'boturea_' . $action );
}

add_action( 'admin_post_boturea_draft_designs', function () {
    boturea_nettoyage_guard( 'draft_designs' );
    $n = 0;
    foreach ( boturea_design_products() as $id ) {
        if ( ! is_wp_error( wp_update_post( [ 'ID' => $id, 'post_status' => 'draft' ], true ) ) ) $n++;
    }
    boturea_nettoyage_done( 'draft_designs', $n . ' fiches passées en brouillon.' );
} );

add_action( 'admin_post_boturea_fix_trashed', function () {
    boturea_nettoyage_guard( 'fix_trashed' );
    $n = 0;
    foreach ( boturea_trashed_slugs() as $t ) {
        $new = preg_replace( '/__trashed(-\d+)?$/', '', $t->post_name );
        $new = wp_unique_post_slug( $new, $t->ID, 'publish', $t->post_type, 0 );
        // WordPress garde l'ancienne adresse et la redirige automatiquement.
        if ( ! is_wp_error( wp_update_post( [ 'ID' => $t->ID, 'post_name' => $new ], true ) ) ) $n++;
    }
    boturea_nettoyage_done( 'fix_trashed', $n . ' adresse(s) nettoyée(s). Purge le cache LiteSpeed.' );
} );

add_action( 'admin_post_boturea_cgv', function () {
    boturea_nettoyage_guard( 'cgv' );
    $cgv = get_page_by_path( 'cgv' );
    if ( $cgv && false === strpos( $cgv->post_content, 'id="coque-personnalisee"' ) ) {
        $section = <<<'HTML'
<h2 id="coque-personnalisee">Coques personnalisées</h2>
<p>Les coques personnalisées sont fabriquées à l&rsquo;unité selon les indications du client (photo, description, texte). Le client garantit qu&rsquo;il détient les droits sur les images et textes transmis. MOLLE SARL peut refuser une demande contenant un logo, une marque, un personnage protégé ou un contenu illicite ; la commande est alors annulée et remboursée avant toute impression.</p>
<p>Le prix est payé intégralement à la commande. Un aperçu est envoyé au client par WhatsApp ; l&rsquo;impression n&rsquo;est lancée qu&rsquo;après sa validation.</p>
<p>Une coque personnalisée n&rsquo;est ni reprise, ni échangée, ni remboursée, sauf défaut de fabrication ou non-conformité à l&rsquo;aperçu validé, signalé dans les 48 heures suivant la réception.</p>
HTML;
        $c   = $cgv->post_content;
        $pos = strpos( $c, '<h2>12.' );
        $c   = false === $pos ? $c . "\n" . $section : substr( $c, 0, $pos ) . $section . "\n" . substr( $c, $pos );
        wp_update_post( [ 'ID' => $cgv->ID, 'post_content' => $c ] );
    }
    $ret = get_page_by_path( 'retours' );
    if ( $ret && false === strpos( $ret->post_content, 'coque-personnalisee' ) ) {
        $li = '<li>les <a href="/cgv/#coque-personnalisee">coques personnalisées</a>, sauf défaut de fabrication ;</li>';
        $rc = preg_replace( '#(<h2>4\. Produits non retournables</h2>.*?<ul>)#su', '$1' . "\n" . $li, $ret->post_content, 1, $count );
        if ( $count ) wp_update_post( [ 'ID' => $ret->ID, 'post_content' => $rc ] );
    }
    boturea_nettoyage_done( 'cgv', 'Clause ajoutée. Purge le cache LiteSpeed.' );
} );

// ── 0. Création des coques design ─────────────────────────────────
add_action( 'admin_post_boturea_create_designs', function () {
    boturea_nettoyage_guard( 'create_designs' );
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';

    $price   = absint( $_POST['price'] ?? 10000 );
    $parent  = get_term_by( 'slug', 'collections-de-design', 'product_cat' );
    if ( ! $parent ) {
        $r      = wp_insert_term( 'Collections de Design', 'product_cat', [ 'slug' => 'collections-de-design' ] );
        $parent = get_term( $r['term_id'], 'product_cat' );
    }
    $modele_names = [ 'iphone-17-pro' => 'iPhone 17 Pro', 'samsung-galaxy-s26-ultra' => 'Samsung Galaxy S26 Ultra' ];
    $attr_id      = wc_attribute_taxonomy_id_by_name( 'modele' );
    $n = 0;

    foreach ( boturea_designs_to_create() as $file => $t ) {
        // Catégorie du style (existante, sinon créée sous « Collections de Design »).
        $cat = null;
        foreach ( $t['style']['cats'] as $slug ) {
            $cat = get_term_by( 'slug', $slug, 'product_cat' );
            if ( $cat ) break;
        }
        if ( ! $cat ) {
            $r   = wp_insert_term( $t['style']['name'], 'product_cat', [ 'slug' => $t['style']['cats'][0], 'parent' => $parent->term_id ] );
            $cat = is_wp_error( $r ) ? null : get_term( $r['term_id'], 'product_cat' );
        }

        // Modèle de téléphone (terme pa_modele, créé si besoin).
        $term = get_term_by( 'slug', $t['modele'], 'pa_modele' );
        if ( ! $term && taxonomy_exists( 'pa_modele' ) ) {
            $r    = wp_insert_term( $modele_names[ $t['modele'] ] ?? $t['modele'], 'pa_modele', [ 'slug' => $t['modele'] ] );
            $term = is_wp_error( $r ) ? null : get_term( $r['term_id'], 'pa_modele' );
        }
        $modele = $term ? $term->name : ( $modele_names[ $t['modele'] ] ?? $t['modele'] );

        // Photo : copie de l'image du thème dans la médiathèque.
        $src = get_stylesheet_directory() . '/assets/images/inspiration/' . $file;
        $tmp = wp_tempnam( $file );
        copy( $src, $tmp );
        $name     = 'Coque ' . $t['design'] . ' pour ' . $modele;
        $image_id = media_handle_sideload( [ 'name' => $file, 'tmp_name' => $tmp ], 0, $name );
        if ( is_wp_error( $image_id ) ) { @unlink( $tmp ); continue; }

        $p = new WC_Product_Simple();
        $p->set_name( $name );
        $p->set_status( 'publish' );
        $p->set_regular_price( (string) $price );
        $p->set_image_id( $image_id );
        if ( $cat ) $p->set_category_ids( [ (int) $cat->term_id ] );
        $p->set_short_description( 'Coque ' . $t['design'] . ' pour ' . $modele . ', imprimée à la demande.' );
        $p->set_description(
            '<p>Coque ' . esc_html( $t['design'] ) . ' pour ' . esc_html( $modele ) . ', de la collection ' . esc_html( $t['style']['name'] ) . '.</p>'
            . '<p>Chaque coque est imprimée à l’unité après ta commande. Nous t’envoyons un aperçu sur WhatsApp avant l’impression.</p>'
            . '<p>Produit fabriqué à la demande : paiement à la commande, ni repris ni remboursé sauf défaut de fabrication (voir <a href="/cgv/#coque-personnalisee">CGV</a>).</p>'
        );
        if ( $term && $attr_id ) {
            $a = new WC_Product_Attribute();
            $a->set_id( $attr_id );
            $a->set_name( 'pa_modele' );
            $a->set_options( [ (int) $term->term_id ] );
            $a->set_visible( true );
            $a->set_variation( false );
            $p->set_attributes( [ $a ] );
        }
        $p->update_meta_data( '_boturea_design_file', $file );
        $pid = $p->save();
        if ( $term ) wp_set_object_terms( $pid, [ (int) $term->term_id ], 'pa_modele' );
        $n++;
    }
    boturea_nettoyage_done( 'create_designs', $n . ' produits créés en brouillon. Vérifie-les dans Produits puis publie-les.' );
} );

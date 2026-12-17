<?php
/**
 * Nouveaux prix (décembre 2026), appliqués UNE SEULE FOIS.
 *
 *  - toutes les coques (silicone, silicone liquide, design) : 15 000 FCFA
 *  - porte-cartes : 10 000 FCFA
 *  - protège-écrans : 5 000 FCFA (prix normal, plus de promo barrée)
 *
 * Avant tout changement, les anciens prix (produits et couleurs) sont
 * enregistrés dans l'option « boturea_prix_sauvegarde_2026_12 ».
 * Ce fichier pourra être retiré une fois les prix vérifiés.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
    if ( get_option( 'boturea_prix_2026_12_fait' ) || ! function_exists( 'wc_get_product' ) ) return;

    $nouveaux_prix = [
        // Coques silicone et silicone liquide (produits avec couleurs)
        13 => 15000, 14 => 15000, 15 => 15000, 16 => 15000, 21 => 15000, 23 => 15000, 24 => 15000,
        310 => 15000, 311 => 15000, 312 => 15000, 313 => 15000, 314 => 15000, 741 => 15000,
        // Coques design
        755 => 15000, 757 => 15000, 759 => 15000, 761 => 15000, 763 => 15000, 765 => 15000, 767 => 15000,
        // Porte-cartes
        328 => 10000,
        // Protège-écrans
        36 => 5000, 321 => 5000, 322 => 5000, 323 => 5000, 324 => 5000, 325 => 5000, 326 => 5000, 327 => 5000,
    ];

    // 1) Sauvegarde des anciens prix
    $sauvegarde = [];
    foreach ( $nouveaux_prix as $id => $prix ) {
        $produit = wc_get_product( $id );
        if ( ! $produit ) continue;
        $ids = $produit->is_type( 'variable' ) ? array_merge( [ $id ], $produit->get_children() ) : [ $id ];
        foreach ( $ids as $vid ) {
            $sauvegarde[ $vid ] = [
                'regular' => get_post_meta( $vid, '_regular_price', true ),
                'sale'    => get_post_meta( $vid, '_sale_price', true ),
                'price'   => get_post_meta( $vid, '_price', true ),
            ];
        }
    }
    update_option( 'boturea_prix_sauvegarde_2026_12', $sauvegarde, false );

    // 2) Nouveaux prix
    foreach ( $nouveaux_prix as $id => $prix ) {
        $produit = wc_get_product( $id );
        if ( ! $produit ) continue;
        $cibles = $produit->is_type( 'variable' ) ? $produit->get_children() : [ $id ];
        foreach ( $cibles as $cid ) {
            $p = wc_get_product( $cid );
            if ( ! $p ) continue;
            $p->set_regular_price( (string) $prix );
            $p->set_sale_price( '' );
            $p->set_date_on_sale_from( null );
            $p->set_date_on_sale_to( null );
            $p->save();
        }
        if ( $produit->is_type( 'variable' ) ) {
            WC_Product_Variable::sync( $id );
        }
        wc_delete_product_transients( $id );
    }

    update_option( 'boturea_prix_2026_12_fait', current_time( 'mysql' ) );
}, 20 );

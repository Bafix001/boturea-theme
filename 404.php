<?php
/**
 * Page 404 — Style Boturea
 */
defined( 'ABSPATH' ) || exit;
get_header();
?>

<main class="b404-page">

  <section class="b404-hero">
    <span class="b404-badge" aria-hidden="true">
      <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.35-4.35"/></svg>
    </span>
    <p class="b404-code">404</p>
    <h1 class="b404-title">Cette page s'est perdue en chemin</h1>
    <p class="b404-desc">La page que vous cherchez a été déplacée, supprimée, ou n'a jamais existé. Essayez une recherche, ou repartez de la boutique.</p>

    <form method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="b404-search" role="search">
      <input type="search" name="s" placeholder="Rechercher un produit…" autocomplete="off" />
      <input type="hidden" name="post_type" value="product" />
      <button type="submit" aria-label="Lancer la recherche">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.35-4.35"/></svg>
      </button>
    </form>

    <div class="b404-actions">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="b404-btn b404-btn--primary">Retour à l'accueil</a>
      <a href="<?php echo esc_url( boturea_shop_url() ); ?>" class="b404-btn b404-btn--outline">Voir la boutique</a>
    </div>
  </section>

  <section class="b404-links">
    <span class="b404-links__label">Ou explorez</span>
    <div class="b404-links__grid">
      <a href="<?php echo esc_url( boturea_cat_url( 'coques-de-telephone' ) ); ?>">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="2" width="12" height="20" rx="3"/><line x1="10" y1="19" x2="14" y2="19"/></svg>
        Coques de téléphone
      </a>
      <a href="<?php echo esc_url( boturea_cat_url( 'accessoires-iphone' ) ); ?>">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>
        Accessoires
      </a>
      <a href="<?php echo esc_url( home_url( '/collections-design/' ) ); ?>">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
        Collections Design
      </a>
      <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        Nous contacter
      </a>
    </div>
  </section>

</main>

<?php get_footer(); ?>

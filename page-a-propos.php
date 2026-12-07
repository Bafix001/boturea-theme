<?php
/**
 * Template Name: À propos
 */
defined('ABSPATH') || exit;
get_header();
boturea_breadcrumb();
?>

<main class="bap-page">

  <!-- ══ BANNIÈRE — photo "minimaliste", laissée telle quelle
       (elle porte déjà son propre message), sans texte superposé ── -->
  <section class="bap-hero" style="--bap-hero-bg: url('<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/banniere/banniere-minimaliste.jpg' ); ?>')" aria-hidden="true"></section>

  <!-- ══ TITRE — sorti de la bannière pour ne jamais se superposer
       au texte déjà présent dans la photo ═══════════════════════ -->
  <section class="bap-title-block">
    <span class="bap-eyebrow bap-eyebrow--dark">Notre Histoire</span>
    <h1 class="bap-title-block__title">Protéger ce qui <em>compte vraiment.</em></h1>
    <p class="bap-title-block__sub">Boturea est né d'une conviction simple : votre téléphone mérite une protection aussi soignée que son design.</p>
  </section>

  <!-- ══ INTRO / MISSION ════════════════════════════════════════ -->
  <section class="bap-intro">
    <div class="bap-intro__inner">
      <div class="bap-intro__text">
        <span class="bap-eyebrow bap-eyebrow--dark">Qui sommes-nous</span>
        <h2 class="bap-intro__title">Plus qu'une coque.<br />Une expression de style.</h2>
        <p>Boturea est une marque spécialisée dans les accessoires premium pour iPhone et Samsung. Nous sélectionnons chaque produit avec la même exigence : allier protection maximale, compatibilité MagSafe et esthétique irréprochable.</p>
        <p>Depuis notre lancement, une seule règle : ne jamais faire de compromis entre la protection et le style.</p>
        <a href="<?php echo esc_url(boturea_shop_url()); ?>" class="bap-btn">Voir nos produits</a>
      </div>
      <div class="bap-intro__img">
        <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/banniere/publicitaire.jpg' ); ?>" alt="Vos accessoires smartphone premium, à partir de 5000 FCFA" loading="lazy" />
        <div class="bap-intro__badge">
          <span class="bap-intro__badge-num">28+</span>
          <span class="bap-intro__badge-label">Références premium</span>
        </div>
      </div>
    </div>
  </section>

  <!-- ══ SLIDER IMAGES ══════════════════════════════════════════ -->
  <section class="bap-slider-section">
    <div class="bap-slider-track" aria-hidden="true">
      <?php
      // Récupérer des images produits
      $slider_products = wc_get_products(['limit'=>12,'status'=>'publish','orderby'=>'rand']);
      $slider_imgs = [];
      foreach ($slider_products as $p) {
          $img = get_the_post_thumbnail_url($p->get_id(), 'medium');
          if ($img) $slider_imgs[] = ['src'=>$img, 'alt'=>$p->get_name()];
      }
      // Fallbacks
      $fallbacks = [
          'https://boturea.com/wp-content/uploads/2026/05/hero-coque-liquide.png',
          'https://boturea.com/wp-content/uploads/2026/05/hero-coque-silicone.png',
          'https://boturea.com/wp-content/uploads/2026/05/hero-porte-cartes.png',
          'https://boturea.com/wp-content/uploads/2026/06/coque.avif',
          'https://boturea.com/wp-content/uploads/2026/06/verre.avif',
          'https://boturea.com/wp-content/uploads/2026/06/porte-carte.avif',
      ];
      if (count($slider_imgs) < 6) {
          foreach ($fallbacks as $fb) $slider_imgs[] = ['src'=>$fb,'alt'=>'Boturea'];
      }
      $all_slides = array_merge($slider_imgs, $slider_imgs); // doublon pour boucle infinie
      foreach ($all_slides as $slide) :
      ?>
      <div class="bap-slide">
        <img src="<?php echo esc_url($slide['src']); ?>" alt="<?php echo esc_attr($slide['alt']); ?>" loading="lazy" />
      </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- ══ VALEURS ════════════════════════════════════════════════ -->
  <section class="bap-values">
    <div class="bap-values__inner">
      <span class="bap-eyebrow bap-eyebrow--dark">Nos engagements</span>
      <h2 class="bap-values__title">Ce qui nous définit</h2>
      <div class="bap-values__grid">
        <div class="bap-value-card">
          <div class="bap-value-card__icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
            </svg>
          </div>
          <h3>Protection certifiée</h3>
          <p>Chaque produit est testé pour résister aux chocs, rayures et chutes du quotidien. Certification 9H pour les verres.</p>
        </div>
        <div class="bap-value-card">
          <div class="bap-value-card__icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="3"/><path d="M12 1v4M12 19v4M4.22 4.22l2.83 2.83M16.95 16.95l2.83 2.83M1 12h4M19 12h4M4.22 19.78l2.83-2.83M16.95 7.05l2.83-2.83"/>
            </svg>
          </div>
          <h3>Design premium</h3>
          <p>Des matières soigneusement sélectionnées — silicone liquide, tissage, polycarbonate — pour un rendu haut de gamme.</p>
        </div>
        <div class="bap-value-card">
          <div class="bap-value-card__icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
            </svg>
          </div>
          <h3>Compatible MagSafe</h3>
          <p>Toute notre gamme est certifiée MagSafe pour une charge rapide et un alignement parfait avec l'écosystème Apple.</p>
        </div>
        <div class="bap-value-card">
          <div class="bap-value-card__icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
            </svg>
          </div>
          <h3>Livraison rapide</h3>
          <p>Expédition soignée, livraison express partout. Votre commande est traitée et envoyée sous 24h ouvrées.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ══ SECTION COQUES DESIGNER ════════════════════════════════ -->
  <section class="bap-designer">
    <div class="bap-designer__inner">
      <div class="bap-designer__text">
        <span class="bap-eyebrow">Collections de Design</span>
        <h2 class="bap-designer__title">Des coques qui<br /><em>racontent une histoire.</em></h2>
        <p>Chez Boturea, nous croyons que votre coque est une extension de votre personnalité. C'est pourquoi nous développons des collections de design exclusives — de l'animé à l'art contemporain — pour que chaque téléphone soit unique.</p>
        <p>Chaque design est travaillé dans les moindres détails, imprimé avec des encres résistantes qui ne se dégradent pas dans le temps.</p>
        <div class="bap-designer__tags">
          <span>Animé</span>
          <span>Super-Héros</span>
          <span>Nature</span>
          <span>Minimaliste</span>
          <span>Sport</span>
          <span>Vintage</span>
        </div>
        <a href="<?php echo esc_url(home_url('/collections-design/')); ?>" class="bap-btn bap-btn--outline">
          Voir les collections →
        </a>
      </div>
      <div class="bap-designer__visual">
        <div class="bap-designer__img bap-designer__img--1">
          <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/banniere/section-main.jpg' ); ?>" alt="Coques Boturea avec dragonne, plusieurs coloris" loading="lazy" />
        </div>
        <div class="bap-designer__img bap-designer__img--2">
          <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/banniere/section-main-2.jpg' ); ?>" alt="Coques Boturea tissées MagSafe" loading="lazy" />
        </div>
      </div>
    </div>
  </section>

  <!-- ══ STATS ══════════════════════════════════════════════════ -->
  <section class="bap-stats">
    <div class="bap-stats__inner">
      <div class="bap-stat">
        <span class="bap-stat__num" data-count="28">0</span><span class="bap-stat__plus">+</span>
        <span class="bap-stat__label">Références disponibles</span>
      </div>
      <div class="bap-stat-sep"></div>
      <div class="bap-stat">
        <span class="bap-stat__num" data-count="100">0</span><span class="bap-stat__plus">%</span>
        <span class="bap-stat__label">Produits testés & certifiés</span>
      </div>
      <div class="bap-stat-sep"></div>
      <div class="bap-stat">
        <span class="bap-stat__num" data-count="30">0</span><span class="bap-stat__plus">j</span>
        <span class="bap-stat__label">Satisfait ou remboursé</span>
      </div>
      <div class="bap-stat-sep"></div>
      <div class="bap-stat">
        <span class="bap-stat__num" data-count="2">0</span><span class="bap-stat__plus">ans</span>
        <span class="bap-stat__label">Garantie produit</span>
      </div>
    </div>
  </section>

  <!-- ══ CTA FINAL ══════════════════════════════════════════════ -->
  <section class="bap-cta">
    <div class="bap-cta__inner">
      <span class="bap-eyebrow">Rejoignez Boturea</span>
      <h2 class="bap-cta__title">Prêt à protéger votre téléphone avec style ?</h2>
      <p>Découvrez toute notre gamme de coques, verres trempés et accessoires MagSafe premium.</p>
      <div class="bap-cta__buttons">
        <a href="<?php echo esc_url(boturea_shop_url()); ?>" class="bap-btn">Voir la boutique</a>
        <a href="<?php echo esc_url(home_url('/collections-design/')); ?>" class="bap-btn bap-btn--outline">Collections de Design</a>
      </div>
    </div>
  </section>

</main>

<!-- JS compteur animé -->
<script>
(function(){
  var counters = document.querySelectorAll('.bap-stat__num[data-count]');
  var observer = new IntersectionObserver(function(entries){
    entries.forEach(function(entry){
      if(!entry.isIntersecting) return;
      var el = entry.target;
      var target = parseInt(el.getAttribute('data-count'));
      var start = 0;
      var duration = 1800;
      var step = duration / target;
      var timer = setInterval(function(){
        start++;
        el.textContent = start;
        if(start >= target) clearInterval(timer);
      }, step);
      observer.unobserve(el);
    });
  }, {threshold: 0.5});
  counters.forEach(function(c){ observer.observe(c); });
})();
</script>

<?php get_footer(); ?>

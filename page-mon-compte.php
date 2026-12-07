<?php
/**
 * Template page Mon Compte — Design inspiré du template Bootstrap adapté Boturea
 */
defined( 'ABSPATH' ) || exit;

get_header();

if ( ! is_user_logged_in() ) {
    echo '<div style="max-width:480px;margin:60px auto;padding:0 20px;">';
    echo do_shortcode( '[woocommerce_my_account]' );
    echo '</div>';
    get_footer();
    return;
}

$user     = wp_get_current_user();
$prenom   = $user->first_name ?: $user->display_name;
$nom      = $user->last_name  ?: '';
$email    = $user->user_email;
$initiale = strtoupper( mb_substr( $prenom, 0, 1 ) );
$endpoint = WC()->query->get_current_endpoint();

$nav = [
    'dashboard'    => [
        'label' => 'Tableau de bord',
        'icon'  => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
    ],
    'orders'       => [
        'label' => 'Mes commandes',
        'icon'  => '<path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>',
    ],
    'edit-address' => [
        'label' => 'Mes adresses',
        'icon'  => '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>',
    ],
    'edit-account' => [
        'label' => 'Mon profil',
        'icon'  => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
    ],
];
?>

<div class="bac-wrap">
  <h3 class="bac-greeting">Bonjour, <strong><?php echo esc_html( $prenom ); ?></strong> — bienvenue sur votre espace</h3>

  <div class="bac-layout">

    <!-- ── Sidebar ── -->
    <aside class="bac-sidebar">

      <!-- Profil -->
      <div class="bac-profile-card">
        <div class="bac-avatar"><?php echo esc_html( $initiale ); ?></div>
        <h6 class="bac-profile-name"><?php echo esc_html( $prenom . ' ' . $nom ); ?></h6>
        <small class="bac-profile-email"><?php echo esc_html( $email ); ?></small>
      </div>

      <!-- Navigation -->
      <nav class="bac-nav-list">
        <?php foreach ( $nav as $key => $item ) :
          $url    = wc_get_account_endpoint_url( $key );
          $active = ( $endpoint === $key || ( $key === 'dashboard' && ! $endpoint ) );
        ?>
        <a href="<?php echo esc_url( $url ); ?>"
           class="bac-nav-item <?php echo $active ? 'bac-nav-item--active' : ''; ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <?php echo $item['icon']; ?>
          </svg>
          <span><?php echo esc_html( $item['label'] ); ?></span>
        </a>
        <?php endforeach; ?>

        <a href="<?php echo esc_url( wp_logout_url( home_url() ) ); ?>" class="bac-nav-item bac-nav-item--logout">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
            <polyline points="16 17 21 12 16 7"/>
            <line x1="21" y1="12" x2="9" y2="12"/>
          </svg>
          <span>Se déconnecter</span>
        </a>
      </nav>

    </aside>

    <!-- ── Contenu ── -->
    <div class="bac-content">
      <?php
      // Supprimer hooks Astra
      global $wp_filter;
      foreach ( [ 'woocommerce_account_content', 'woocommerce_before_account_navigation', 'woocommerce_after_account_navigation' ] as $hook ) {
          if ( isset( $wp_filter[$hook] ) ) {
              foreach ( $wp_filter[$hook]->callbacks as $priority => $callbacks ) {
                  foreach ( $callbacks as $key => $cb ) {
                      $fn = $cb['function'];
                      if ( ( is_array($fn) && is_object($fn[0]) && stripos(get_class($fn[0]),'astra') !== false )
                           || ( is_string($fn) && stripos($fn,'astra') !== false ) ) {
                          unset( $wp_filter[$hook]->callbacks[$priority][$key] );
                      }
                  }
              }
          }
      }
      do_action( 'woocommerce_account_content' );
      ?>
    </div>

  </div>
</div>

<?php get_footer(); ?>

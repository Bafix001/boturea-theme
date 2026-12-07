<?php
/**
 * Mon Compte — Template Boturea from scratch
 */
defined( 'ABSPATH' ) || exit;

$user      = wp_get_current_user();
$prenom    = $user->first_name ?: $user->display_name;
$email     = $user->user_email;
$initiale  = strtoupper( mb_substr( $prenom, 0, 1 ) );
$endpoint  = WC()->query->get_current_endpoint();

// Liens de navigation
$nav_items = [
    'dashboard'    => [ 'label' => 'Tableau de bord', 'icon' => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>' ],
    'orders'       => [ 'label' => 'Mes commandes',   'icon' => '<path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>' ],
    'edit-address' => [ 'label' => 'Mes adresses',    'icon' => '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>' ],
    'edit-account' => [ 'label' => 'Mon profil',      'icon' => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>' ],
];
?>

<div class="bac-page">

  <!-- Sidebar -->
  <aside class="bac-sidebar">

    <!-- Carte profil -->
    <div class="bac-profile">
      <div class="bac-avatar"><?php echo esc_html( $initiale ); ?></div>
      <div class="bac-profile__info">
        <strong class="bac-profile__name"><?php echo esc_html( $prenom ); ?></strong>
        <span class="bac-profile__email"><?php echo esc_html( $email ); ?></span>
      </div>
    </div>

    <!-- Navigation -->
    <nav class="bac-nav">
      <?php foreach ( $nav_items as $key => $item ) :
        $url    = wc_get_account_endpoint_url( $key );
        $active = ( $endpoint === $key || ( $key === 'dashboard' && ! $endpoint ) );
      ?>
      <a href="<?php echo esc_url( $url ); ?>"
         class="bac-nav-link <?php echo $active ? 'bac-nav-link--active' : ''; ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
             stroke-linecap="round" stroke-linejoin="round">
          <?php echo $item['icon']; ?>
        </svg>
        <?php echo esc_html( $item['label'] ); ?>
      </a>
      <?php endforeach; ?>

      <a href="<?php echo esc_url( wp_logout_url( home_url() ) ); ?>" class="bac-nav-link bac-nav-link--logout">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
             stroke-linecap="round" stroke-linejoin="round">
          <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
          <polyline points="16 17 21 12 16 7"/>
          <line x1="21" y1="12" x2="9" y2="12"/>
        </svg>
        Se déconnecter
      </a>
    </nav>

  </aside>

  <!-- Contenu -->
  <div class="bac-content">
    <?php do_action( 'woocommerce_account_content' ); ?>
  </div>

</div>

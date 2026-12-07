<?php
/**
 * Dashboard — style inspiré Bootstrap template, adapté Boturea
 */
defined( 'ABSPATH' ) || exit;

$user      = wp_get_current_user();
$cid       = $user->ID;
$nb_orders = wc_get_customer_order_count( $cid );
$orders    = wc_get_orders( [ 'customer' => $cid, 'limit' => 5, 'orderby' => 'date', 'order' => 'DESC' ] );
$total     = array_reduce( $orders, fn($s,$o) => $s + $o->get_total(), 0 );
?>

<h4 class="bac-page-title">Tableau de bord</h4>

<!-- Stats cards -->
<div class="bac-stats-row">

  <div class="bac-stat-card">
    <div class="bac-stat-card__icon bac-stat-card__icon--green">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
        <line x1="3" y1="6" x2="21" y2="6"/>
        <path d="M16 10a4 4 0 0 1-8 0"/>
      </svg>
    </div>
    <div class="bac-stat-card__num"><?php echo absint( $nb_orders ); ?></div>
    <div class="bac-stat-card__label">Commande<?php echo $nb_orders > 1 ? 's' : ''; ?></div>
  </div>

  <div class="bac-stat-card">
    <div class="bac-stat-card__icon bac-stat-card__icon--gold">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/>
      </svg>
    </div>
    <div class="bac-stat-card__num"><?php echo $total > 0 ? strip_tags( wc_price( $total ) ) : '—'; ?></div>
    <div class="bac-stat-card__label">Total dépensé</div>
  </div>

  <div class="bac-stat-card">
    <div class="bac-stat-card__icon bac-stat-card__icon--green">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
      </svg>
    </div>
    <div class="bac-stat-card__num">✦</div>
    <div class="bac-stat-card__label">Client Premium</div>
  </div>

</div>

<!-- Activité récente -->
<h5 class="bac-section-title" style="margin-top:28px;">Activité récente</h5>

<?php if ( $orders ) : ?>
<ul class="bac-activity-list">
  <?php foreach ( $orders as $order ) : ?>
  <li class="bac-activity-item">
    <span class="bac-activity-dot"></span>
    <div class="bac-activity-content">
      <strong>Commande #<?php echo esc_html( $order->get_order_number() ); ?></strong>
      <small><?php echo esc_html( wc_format_datetime( $order->get_date_created(), 'd M Y' ) ); ?></small>
    </div>
    <span class="bac-badge bac-badge--<?php echo esc_attr( $order->get_status() ); ?>">
      <?php echo esc_html( wc_get_order_status_name( $order->get_status() ) ); ?>
    </span>
  </li>
  <?php endforeach; ?>
</ul>
<?php else : ?>
<p class="bac-empty">Aucune commande pour le moment. <a href="<?php echo esc_url( wc_get_page_permalink('shop') ); ?>">Découvrir nos produits</a></p>
<?php endif; ?>

<!-- Actions -->
<div class="bac-actions">
  <a href="<?php echo esc_url( wc_get_account_endpoint_url('orders') ); ?>" class="bac-btn bac-btn--primary">
    Voir toutes mes commandes
  </a>
  <a href="<?php echo esc_url( wc_get_account_endpoint_url('edit-account') ); ?>" class="bac-btn bac-btn--outline">
    Modifier mon profil
  </a>
</div>

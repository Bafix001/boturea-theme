<?php
/**
 * Orders - Historique des commandes
 */

defined( 'ABSPATH' ) || exit;

$customer_orders = wc_get_orders( [
  'customer' => get_current_user_id(),
  'paginate' => true,
  'limit'    => 10,
] );
?>

<div class="boturea-orders">
  <h1 class="boturea-orders-title">Mes commandes</h1>

  <?php if ( $customer_orders->total > 0 ) : ?>
    <div class="boturea-orders-table-wrap">
      <table class="boturea-orders-table">
        <thead>
          <tr>
            <th class="boturea-orders-col-number">Commande</th>
            <th class="boturea-orders-col-date">Date</th>
            <th class="boturea-orders-col-status">Statut</th>
            <th class="boturea-orders-col-total">Total</th>
            <th class="boturea-orders-col-action">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ( $customer_orders->orders as $order ) : ?>
            <tr class="boturea-orders-row">
              <td data-title="Commande" class="boturea-orders-col-number">
                <a href="<?php echo esc_url( $order->get_view_order_url() ); ?>" class="boturea-order-link-text">
                  #<?php echo esc_html( $order->get_order_number() ); ?>
                </a>
              </td>
              <td data-title="Date" class="boturea-orders-col-date">
                <?php echo esc_html( wc_format_datetime( $order->get_date_created(), 'd/m/Y' ) ); ?>
              </td>
              <td data-title="Statut" class="boturea-orders-col-status">
                <span class="boturea-status boturea-status-<?php echo esc_attr( $order->get_status() ); ?>">
                  <?php echo esc_html( wc_get_order_status_name( $order->get_status() ) ); ?>
                </span>
              </td>
              <td data-title="Total" class="boturea-orders-col-total">
                <?php echo wp_kses_post( $order->get_formatted_order_total() ); ?>
              </td>
              <td data-title="Action" class="boturea-orders-col-action">
                <a href="<?php echo esc_url( $order->get_view_order_url() ); ?>" class="boturea-orders-action-btn">
                  Détails →
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <?php if ( $customer_orders->max_num_pages > 1 ) : ?>
      <div class="boturea-orders-pagination">
        <?php
        echo paginate_links( [
          'base'      => esc_url( wc_get_account_endpoint_url( 'orders' ) ) . '%_%',
          'format'    => 'page/%#%/',
          'current'   => max( 1, get_query_var( 'paged' ) ),
          'total'     => $customer_orders->max_num_pages,
          'prev_next' => true,
          'prev_text' => '← Précédent',
          'next_text' => 'Suivant →',
        ] );
        ?>
      </div>
    <?php endif; ?>

  <?php else : ?>
    <p class="boturea-empty-state">
      Vous n'avez pas encore de commandes.
      <a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="boturea-empty-state-link">Commencer vos achats →</a>
    </p>
  <?php endif; ?>

</div>

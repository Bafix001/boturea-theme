<?php
/**
 * Template Name: Contact
 */
defined( 'ABSPATH' ) || exit;
get_header();
boturea_breadcrumb();

$sent  = isset( $_GET['contact'] ) && 'sent' === $_GET['contact'];
$error = isset( $_GET['contact'] ) && 'error' === $_GET['contact'];
?>

<main class="bct-page">

  <header class="bct-head">
    <h1 class="bct-title">Contactez-nous</h1>
    <p class="bct-sub">Une question sur une commande, un produit ou une livraison&nbsp;? Nous vous répondons rapidement.</p>
  </header>

  <section class="bct-body">

    <!-- Appeler / WhatsApp : deux colonnes, sans cadre -->
    <div class="bct-ways">
      <a class="bct-way" href="tel:+<?php echo esc_attr( BOTUREA_WHATSAPP_NUMBER ); ?>">
        <svg class="bct-way__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.9.34 1.79.65 2.64a2 2 0 0 1-.45 2.11L8.1 9.6a16 16 0 0 0 6 6l1.13-1.13a2 2 0 0 1 2.11-.45c.85.31 1.74.53 2.64.65A2 2 0 0 1 22 16.92z"/></svg>
        <span class="bct-way__title">Appelez-nous</span>
        <span class="bct-way__text">+229 01 40 54 00 26</span>
        <span class="bct-way__link">Appeler ›</span>
      </a>
      <a class="bct-way" href="https://wa.me/<?php echo esc_attr( BOTUREA_WHATSAPP_NUMBER ); ?>" target="_blank" rel="noopener">
        <svg class="bct-way__icon bct-way__icon--wa" viewBox="0 0 24 24" fill="currentColor"><path d="M17.47 14.38c-.3-.15-1.75-.86-2.02-.96-.27-.1-.47-.15-.66.15-.2.3-.76.96-.93 1.16-.17.2-.34.22-.64.07-.3-.15-1.25-.46-2.38-1.47-.88-.79-1.47-1.76-1.65-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.34.44-.51.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.91-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.06 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.75-.72 2-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35M12.05 21.5h-.01a9.4 9.4 0 0 1-4.79-1.31l-.34-.2-3.56.93.95-3.47-.22-.36a9.4 9.4 0 0 1-1.44-5.01c0-5.2 4.23-9.43 9.43-9.43a9.4 9.4 0 0 1 9.42 9.44c0 5.2-4.23 9.42-9.43 9.42M20.07 3.93A11.3 11.3 0 0 0 12.05.6C5.8.6.72 5.68.72 11.93c0 2 .52 3.95 1.52 5.66L.62 23.4l5.95-1.56a11.3 11.3 0 0 0 5.47 1.39h.01c6.25 0 11.33-5.08 11.33-11.33 0-3.03-1.18-5.87-3.31-8"/></svg>
        <span class="bct-way__title">WhatsApp</span>
        <span class="bct-way__text">Écrivez-nous, réponse rapide</span>
        <span class="bct-way__link">Ouvrir WhatsApp ›</span>
      </a>
    </div>

    <!-- Formulaire -->
    <div class="bct-form-wrap">
      <h2 class="bct-form-title">Ou envoyez-nous un message</h2>

      <?php if ( $sent ) : ?>
        <div class="bct-notice bct-notice--success">Votre message a bien été envoyé. Nous vous répondrons rapidement.</div>
      <?php elseif ( $error ) : ?>
        <div class="bct-notice bct-notice--error">Une erreur est survenue. Merci de réessayer dans quelques instants.</div>
      <?php endif; ?>

      <form class="bct-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
        <input type="hidden" name="action" value="boturea_contact_form" />
        <?php wp_nonce_field( 'boturea_contact_form', 'boturea_contact_nonce' ); ?>
        <!-- Piège à robots — laissé vide par un humain -->
        <input type="text" name="bct_company" class="bct-hp" tabindex="-1" autocomplete="off" />

        <div class="bct-form__row">
          <div class="bct-form__field">
            <label for="bct_name">Nom complet *</label>
            <input type="text" id="bct_name" name="bct_name" required />
          </div>
          <div class="bct-form__field">
            <label for="bct_email">Email *</label>
            <input type="email" id="bct_email" name="bct_email" required />
          </div>
        </div>

        <div class="bct-form__field">
          <label for="bct_subject">Sujet</label>
          <input type="text" id="bct_subject" name="bct_subject" />
        </div>

        <div class="bct-form__field">
          <label for="bct_message">Message *</label>
          <textarea id="bct_message" name="bct_message" rows="6" required></textarea>
        </div>

        <button type="submit" class="bct-submit">Envoyer le message</button>
      </form>
    </div>

  </section>

</main>

<?php get_footer(); ?>

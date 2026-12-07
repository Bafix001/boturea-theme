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

  <section class="bct-hero" style="background-image:url('<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/banniere/banniere-onepice.jpg' ); ?>');">
    <div class="bct-hero__overlay"></div>
    <div class="bct-hero__content">
      <span class="bct-eyebrow">On est là pour vous aider</span>
      <h1 class="bct-title">Contactez-nous</h1>
      <p class="bct-sub">Une question sur une commande, un produit, une livraison ? Écrivez-nous, nous vous répondons rapidement.</p>
    </div>
  </section>

  <section class="bct-body">

    <!-- Formulaire -->
    <div class="bct-form-wrap">
      <h2>Envoyez-nous un message</h2>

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

<?php
/**
 * Page Connexion / Inscription — Style Boturea
 */
defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_customer_login' );
?>

<?php
// Sans cet appel, les erreurs WooCommerce (email déjà utilisé, mot de
// passe invalide, nonce expiré...) restent générées en interne mais
// jamais affichées — l'utilisateur est juste renvoyé silencieusement
// sur cette même page sans aucune explication.
if ( wc_notice_count( 'error' ) > 0 || wc_notice_count( 'success' ) > 0 ) : ?>
  <div class="blf-notices">
    <?php wc_print_notices(); ?>
  </div>
<?php endif; ?>

<div class="blf-wrap">

  <!-- ══ GAUCHE — Connexion (blanc) ══════════════════════════ -->
  <div class="blf-left">
    <div class="blf-left__inner">

      <h1 class="blf-title">Connexion</h1>
      <p class="blf-subtitle">Bon retour parmi nous.</p>

      <!-- Boutons sociaux -->
      <div class="blf-socials">
        <a href="#" class="blf-social blf-social--fb">
          <svg viewBox="0 0 24 24" fill="currentColor" width="18" height="18">
            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
          </svg>
          Se connecter avec Facebook
        </a>
        <a href="#" class="blf-social blf-social--google">
          <svg viewBox="0 0 24 24" width="18" height="18">
            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
          </svg>
          Se connecter avec Google
        </a>
      </div>

      <div class="blf-divider"><span>ou</span></div>

      <!-- Formulaire -->
      <form method="post" class="blf-form">
        <?php do_action( 'woocommerce_login_form_start' ); ?>

        <div class="blf-field">
          <label for="username">Adresse e-mail</label>
          <input type="email" name="username" id="username"
                 placeholder="votre@email.com"
                 value="<?php echo ! empty( $_POST['username'] ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>"
                 autocomplete="username"
                 required />
        </div>

        <div class="blf-field">
          <div class="blf-field__head">
            <label for="password">Mot de passe</label>
            <a href="<?php echo esc_url( wp_lostpassword_url() ); ?>" class="blf-forgot">Mot de passe oublié ?</a>
          </div>
          <input type="password" name="password" id="password"
                 placeholder="••••••••"
                 autocomplete="current-password"
                 required />
        </div>

        <label class="blf-remember">
          <input type="checkbox" name="rememberme" value="forever" />
          <span>Se souvenir de moi</span>
        </label>

        <?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>
        <?php do_action( 'woocommerce_login_form' ); ?>

        <button type="submit" name="login" class="blf-submit">
          CONNEXION
        </button>

        <?php do_action( 'woocommerce_login_form_end' ); ?>
      </form>

    </div>
  </div>

  <!-- ══ DROITE — Inscription (vert Boturea) ══════════════════ -->
  <div class="blf-right">
    <div class="blf-right__inner">

      <span class="blf-right__eyebrow">✦ Nouveau client</span>
      <h2 class="blf-right__title">Rejoignez<br />la Team Boturea</h2>
      <p class="blf-right__intro">Créez votre compte et bénéficiez d'avantages exclusifs :</p>

      <ul class="blf-benefits">
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>
          <span>Code promo de <strong>5%</strong> après la configuration de votre compte</span>
        </li>
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>
          <span>Bon de réduction de <strong>10%</strong> chaque année pour votre anniversaire</span>
        </li>
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>
          <span>Historique et suivi de vos commandes en temps réel</span>
        </li>
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>
          <span>Offres exclusives et nouveautés en avant-première</span>
        </li>
      </ul>

      <!-- Formulaire d'inscription WooCommerce inline -->
      <?php if ( 'yes' === get_option( 'woocommerce_enable_myaccount_registration' ) ) : ?>

      <form method="post" class="blf-register-form">
        <?php do_action( 'woocommerce_register_form_start' ); ?>

        <div class="blf-register-fields">
          <?php if ( 'no' === get_option( 'woocommerce_registration_generate_username' ) ) : ?>
          <input type="text" name="username" id="reg_username"
                 placeholder="Nom d'utilisateur"
                 value="<?php echo ! empty( $_POST['username'] ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>"
                 required />
          <?php endif; ?>

          <input type="email" name="email" id="reg_email"
                 placeholder="Adresse e-mail"
                 value="<?php echo ! empty( $_POST['email'] ) ? esc_attr( wp_unslash( $_POST['email'] ) ) : ''; ?>"
                 required />

          <?php if ( 'no' === get_option( 'woocommerce_registration_generate_password' ) ) : ?>
          <input type="password" name="password" id="reg_password"
                 placeholder="Choisir un mot de passe"
                 required />
          <?php endif; ?>
        </div>

        <?php do_action( 'woocommerce_register_form' ); ?>
        <?php wp_nonce_field( 'woocommerce-register', 'woocommerce-register-nonce' ); ?>

        <button type="submit" name="register" class="blf-register-btn">
          CRÉER UN COMPTE
        </button>

        <?php do_action( 'woocommerce_register_form_end' ); ?>
      </form>

      <?php else : ?>

      <a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) . '?registration=true' ); ?>" class="blf-register-btn">
        CRÉER UN COMPTE
      </a>

      <?php endif; ?>

    </div>
  </div>

</div>

<?php do_action( 'woocommerce_after_customer_login' ); ?>

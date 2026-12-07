<?php
/**
 * Template Name: Page légale
 */
defined( 'ABSPATH' ) || exit;
get_header();
boturea_breadcrumb();
?>

<main class="bleg-page">
  <article class="bleg-doc">
    <h1 class="bleg-title"><?php the_title(); ?></h1>
    <div class="bleg-content">
      <?php the_content(); ?>
    </div>
  </article>
</main>

<?php get_footer(); ?>

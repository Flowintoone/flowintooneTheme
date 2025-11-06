<?php
/**
 * Single: Shop
 * Renders Gutenberg content if present; falls back to legacy layouts.
 */
get_header();

if (have_posts()) :
  while (have_posts()) : the_post();
    $content = get_post_field('post_content', get_the_ID());
    if (has_blocks(get_the_ID()) || strpos($content, '<!-- wp:') !== false) : ?>
      <main id="primary" class="site-main">
        <?php the_content(); ?>
      </main>
    <?php
    else :      $layout = get_field('shop_layout') ?: 'b'; // e.g. custom field, default B

      switch (strtolower($layout)) {
        case 'a':
          include locate_template('single-shop-layout-a.php', false, false);
          break;
        case 'c':
          include locate_template('single-shop-layout-c.php', false, false);
          break;
        case 'b':
        default:
          include locate_template('single-shop-layout-b.php', false, false);
          break;
      }
    endif;
  endwhile;
endif;

get_footer();

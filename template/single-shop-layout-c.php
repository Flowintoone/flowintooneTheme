<?php
/*
Template Name: Shop – Layout C
Template Post Type: shop
*/

get_header();
while ( have_posts() ) : the_post(); ?>
  <article <?php post_class('shop layout-c'); ?>>
    <section class="gallery">
      <?php if ($gallery = get_field('gallery')): foreach ($gallery as $img): ?>
        <img src="<?php echo esc_url($img['sizes']['large']); ?>" alt="<?php echo esc_attr($img['alt']); ?>">
      <?php endforeach; endif; ?>
    </section>
    <section class="details">
      <h1><?php the_title(); ?></h1>
      <p><?php the_field('short_description'); ?></p>
    </section>
  </article>
<?php endwhile;
get_footer();

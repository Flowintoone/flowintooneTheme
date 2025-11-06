<?php
/**
 * Template part: Top Shops Carousel (3x2 per slide) — new class names
 * Usage: get_template_part('template-parts/content', 'top-shops');
 * Requires: SwiperJS enqueued.
 */

$section_id = 'fioShopsCarousel_' . wp_generate_uuid4();


$q = new WP_Query([
  'post_type'      => 'shop',
  'posts_per_page' => 30,
  'orderby'        => 'date',
  'order'          => 'DESC',
  'no_found_rows'  => true,
]);

if (!$q->have_posts()) {
  echo '<p>' . esc_html__('No shops found.', 'flowintoone') . '</p>';
  return;
}

$slides = array_chunk($q->posts, 6); // 3x2 per slide
?>
<section class="shops-carousel" aria-labelledby="shops-carousel-title-<?= esc_attr($section_id); ?>">
  <h2 id="shops-carousel-title-<?= esc_attr($section_id); ?>" class="shops-carousel__title">
    <?php esc_html_e('Top shops', 'flowintoone'); ?>
  </h2>

  <div id="<?= esc_attr($section_id); ?>" class="swiper shops-carousel__swiper" aria-roledescription="carousel">
    <div class="swiper-wrapper">
      <?php foreach ($slides as $group): ?>
        <div class="swiper-slide">
          <div class="shops-cards">
            <?php $i = 0; ?>
            <?php foreach ($group as $post): setup_postdata($post); ?>
              <?php $delay = $i * 300; ?>
              <article <?php post_class('shop-card'); ?>
                data-aos="fade-up"
                data-aos-delay="<?= esc_attr($delay); ?>"
                data-aos-duration="2500"
                data-aos-easing="ease-out"
                data-aos-anchor="#<?= esc_attr($section_id); ?>">
                <a class="shop-card__thumb" href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
                  <?php if (has_post_thumbnail()): ?>
                    <?php the_post_thumbnail('shop_card_240x360', ['class'=>'shop-card__img','loading'=>'lazy','decoding'=>'async']); ?>
                  <?php else: ?>
                    <div class="shop-card__placeholder" aria-hidden="true"></div>
                  <?php endif; ?>
                </a>
                <a class="shop-card__title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                <a class="shop-card__cta" href="<?php the_permalink(); ?>"><?php esc_html_e('View shop', 'flowintoone'); ?></a>
              </article>
              <?php $i++; ?>
            <?php endforeach; wp_reset_postdata(); ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>


    <button class="swiper-button-prev" aria-label="<?php esc_attr_e('Previous', 'flowintoone'); ?>"></button>
    <button class="swiper-button-next" aria-label="<?php esc_attr_e('Next', 'flowintoone'); ?>"></button>
    <div class="swiper-pagination" aria-hidden="true"></div>
  </div>
</section>


<script>
document.addEventListener('DOMContentLoaded', function () {
 const swiper = new Swiper('#<?= esc_js($section_id); ?>', {
    slidesPerView: 1,
    spaceBetween: 24,
    autoplay: { delay: 100000, disableOnInteraction: false, pauseOnMouseEnter: true },
    pagination: { el: '#<?= esc_js($section_id); ?> .swiper-pagination', clickable: true },
    navigation: { nextEl: '#<?= esc_js($section_id); ?> .swiper-button-next', prevEl: '#<?= esc_js($section_id); ?> .swiper-button-prev' },
    a11y: { enabled: true },
    on: {
      init() {
        if (window.AOS) AOS.refresh();
      },
      slideChangeTransitionEnd() {
        if (window.AOS) AOS.refreshHard()
      }
    }
  });
});
</script>


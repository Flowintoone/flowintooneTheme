<?php
/**
 * Template part: Top Shops Carousel (exactly 6 cards per slide)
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

$slides = array_chunk($q->posts, 6); 
?>
<style>
section.fio-shops-carousel {
  margin-top: 5%;
}

.fio-shops-carousel_title {
    font-family: var(--font-Comfortaa);
    font-size: x-large;
    padding: 12px;
    font-weight: 700;
    color: var(--color-purple);
}

.fio-shop-cards {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 16px;
  padding: 0px 12px;
}
@media (min-width: 640px) {
  .fio-shop-cards {
    grid-template-columns: repeat(3, 1fr);
  }
}

/* card style like your mock */
.fio-shop-card {
  padding: 0px;
  position: relative;
  border-radius: 6px;
  overflow: hidden;
  box-shadow: 0 4px 10px rgba(0,0,0,0.15);
  background: #fff;
  display: flex;
  flex-direction: column;
  padding: 0px;
}

.fio-shop-card__thumb {
  display: block;
  width: 100%;
  height: 100%;
}

.fio-shop-card__img,
.fio-shop-card__placeholder {
  width: 100%;
  height: auto;
  aspect-ratio: 3/4;
  object-fit: cover;
  display: block;
}

.fio-shop-card__placeholder {
  background: #eee;
}

/* overlay title + gradient */
.fio-shop-card__title,
.fio-shop-card__cta {
  position: absolute;
  left: 0;
  width: 100%;
  padding: 8px 10px;
  color: #fff;
  text-decoration: none;
  z-index: 2;
}
.fio-shop-card__title {
  bottom: 28px;       /* sits above CTA */
  font-size: 14px;
  font-weight: 600;
}
.fio-shop-card__cta {
  bottom: 6px;
  font-size: 13px;
  font-weight: 400;
  opacity: .9;
}

.fio-shop-card::after {
  content: "";
  position: absolute;
  left: 0; right: 0; bottom: 0;
  height: 40%;
  background: linear-gradient(to top, rgba(0,0,0,0.6), rgba(0,0,0,0));
  z-index: 1;
}
span.swiper-pagination-bullet {
    background: var(--violet-top);
}

/* hide/space for pagination bullets only */
<?= esc_attr($section_id); ?> 
.swiper-pagination {
  position: static;
  margin-top: 8px;
}
</style>

<section class="fio-shops-carousel" aria-labelledby="fio-shops-carousel-title-<?= esc_attr($section_id); ?>">
  <h2 id="fio-shops-carousel-title-<?= esc_attr($section_id); ?>" class="fio-shops-carousel_title">
    <?php esc_html_e('Top partners', 'flowintoone'); ?>
  </h2>

  <div id="<?= esc_attr($section_id); ?>" class="swiper fio-shops-carousel__swiper" aria-roledescription="carousel">
    <div class="swiper-wrapper">
      <?php foreach ($slides as $group): ?>
        <div class="swiper-slide">
          <div class="fio-shop-cards">
            <?php $i = 0; foreach ($group as $post): setup_postdata($post); $delay = $i * 300; ?>
              <article <?php post_class('fio-shop-card'); ?>
                data-aos="fade-up"
                data-aos-delay="<?= esc_attr($delay); ?>"
                data-aos-duration="3000"
                data-aos-easing="ease-out"
                data-aos-anchor="#<?= esc_attr($section_id); ?>">
                
                <a class="fio-shop-card__thumb" href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
                  <?php if (has_post_thumbnail()): ?>
                    <?php the_post_thumbnail('shop_card_240x360', [
                      'class'     => 'fio-shop-card__img',
                      'loading'   => 'lazy',
                      'decoding'  => 'async'
                    ]); ?>
                  <?php else: ?>
                    <div class="fio-shop-card__placeholder" aria-hidden="true"></div>
                  <?php endif; ?>
                </a>

                <a class="fio-shop-card__title" href="<?php the_permalink(); ?>">
                  <?php the_title(); ?>
                </a>
                <a class="fio-shop-card__cta" href="<?php the_permalink(); ?>">
                  <?php esc_html_e('View shop', 'flowintoone'); ?>
                </a>
              </article>
              <?php $i++; endforeach; wp_reset_postdata(); ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- arrows removed on purpose -->
    <div class="swiper-pagination" aria-hidden="true"></div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const id = '#<?= esc_js($section_id); ?>';

  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const swiper = new Swiper(id, {
    slidesPerView: 1,
    spaceBetween: 24,
    loop: true,

    
    autoplay: prefersReducedMotion ? false : {
      delay: 6500,                 
      disableOnInteraction: false,
      pauseOnMouseEnter: true      
    },

    

    speed: 700,

    allowTouchMove: true,
    pagination: {
      el: id + ' .swiper-pagination',
      clickable: true
    },
    a11y: { enabled: true },

    on: {
      init() {
        if (prefersReducedMotion && this.autoplay) this.autoplay.stop();
        if (window.AOS) AOS.refresh();
      },
      slideChangeTransitionEnd() {
        if (window.AOS) AOS.refreshHard();
      }
    }
  });

  document.addEventListener('visibilitychange', () => {
    if (!swiper.autoplay) return;
    if (document.hidden) swiper.autoplay.stop();
    else if (!prefersReducedMotion) swiper.autoplay.start();
  });

  const root = document.querySelector(id);
  if (root && swiper.autoplay) {
    root.addEventListener('focusin', () => swiper.autoplay.stop());
    root.addEventListener('focusout', () => { if (!prefersReducedMotion) swiper.autoplay.start(); });
  }
});
</script>
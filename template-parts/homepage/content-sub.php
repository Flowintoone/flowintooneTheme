<?php
if ( ! function_exists('have_rows') || ! have_rows('subscription_field') ) { return; }

$section_id = 'fioSubs_' . wp_generate_uuid4();

function fio_subs_text_to_list($html){
  $html = trim($html ?? '');
  if ($html === '') return '';
  if (stripos($html, '<ul') !== false) return apply_filters('the_content', $html);
  $text = wp_strip_all_tags($html);
  $parts = preg_split('/\r\n|\r|\n|•/u', $text, -1, PREG_SPLIT_NO_EMPTY);
  if (!$parts) return '<p>' . esc_html($text) . '</p>';
  $out = '<ul class="fio-sub-card__list">';
  foreach ($parts as $p) { $p = trim($p); if ($p !== '') $out .= '<li>' . esc_html($p) . '</li>'; }
  $out .= '</ul>';
  return $out;
}
?>
<style>
section.fio-subs { padding: 5px 0; background: var(--cream); padding-bottom: 50px; }
.fio-subs__title{
  font-family: var(--font-Comfortaa); color: var(--mid-2);
  font-size: clamp(20px,2.2vw,28px); font-weight:700; margin:0 0 14px; padding:0 12px;
}

/* Wrapper (no #id in CSS) */
.fio-subs-carousel{ overflow: visible; width:80%; margin:0 auto; position:relative; }

/* Pagination bullets (KEEP mid-2) */
.fio-subs-carousel .swiper-pagination-bullet{ background: var(--mid-2); }

/* Slide size */
.fio-subs-carousel .swiper-slide{ height:auto; }

/* Card base */
.fio-sub-card{
  width:100%; border-radius:16px; background:#fff; overflow:hidden; position:relative; height:auto;
  box-shadow:0 10px 24px rgba(0,0,0,.18);
  transition: transform var(--transition-speed), box-shadow var(--transition-speed), background var(--transition-speed), color var(--transition-speed);
}

/* Head - BASE now orange */
.fio-sub-card__head{
  background:var(--orange); color:var(--text); text-align:center;
  
  padding:14px 12px; font-family:var(--font-Comfortaa); font-weight:700; font-size:18px;
}

/* Body - BASE now orange */
.fio-sub-card__body{
  background:var(--orange); color:var(--text);
  padding:12px;  height: 360px;
  font-family: var(--font-Comfortaa);
  font-size: 15px;
}
.fio-sub-card__list{ margin:0;}
.fio-sub-card__list li{ margin:6px 0; line-height:1.35; font-family:var(--font-Nunito); }

/* Footer: price + CTA */
.fio-sub-card__price{
  position:absolute; left:16px; bottom:30px; background:#fff; color:var(--color-black);
  padding:8px 14px; border-radius:999px; font-weight:700; box-shadow:0 6px 12px rgba(0, 0, 0, .18); font-family:var(--font-Nunito);
}
.fio-sub-card__cta{
  position:absolute; right:16px; bottom:14px; width:46px; height:46px; border-radius:50%;
  background:var(--cream); display:grid; place-items:center; box-shadow:0 6px 14px rgba(0,0,0,.18);
  transition: transform var(--transition-speed); text-decoration:none;
}
.fio-sub-card__cta:hover{ transform: translateY(-2px); }
.fio-sub-card__cta:after{ content:"›"; font-size:26px; color:var(--mid-2); line-height:1; }

/* ========== STATE COLORS SWAPPED ========== */

/* Active card (center) now ORANGE (previously violet) */
.fio-subs-carousel .swiper-slide.swiper-slide-active .fio-sub-card{
  transform: scale(1);
  box-shadow: 0 10px 24px rgba(0,0,0,.20);
}
.fio-subs-carousel .swiper-slide.swiper-slide-active .fio-sub-card__head,
.fio-subs-carousel .swiper-slide.swiper-slide-active .fio-sub-card__body{
  background: var(--orange);
  color: var(--text);
}

/* Adjacent cards (prev/next) now VIOLET (previously orange) */
.fio-subs-carousel .swiper-slide.swiper-slide-prev .fio-sub-card,
.fio-subs-carousel .swiper-slide.swiper-slide-next .fio-sub-card{
  transform: scale(.98);
  box-shadow: 0 8px 18px rgba(0,0,0,.14);
}
.fio-subs-carousel .swiper-slide.swiper-slide-prev .fio-sub-card__head,
.fio-subs-carousel .swiper-slide.swiper-slide-next .fio-sub-card__head,
.fio-subs-carousel .swiper-slide.swiper-slide-prev .fio-sub-card__body,
.fio-subs-carousel .swiper-slide.swiper-slide-next .fio-sub-card__body{
  background: var(--mid-2);
  color: #fff;
}

/* === Navigation arrows stay MID-2 === */
.fio-subs-carousel .fio-subs-navbtn{
  position:absolute; top:50%; transform:translateY(-50%);
  width:36px; height:36px; background:transparent; border:0; padding:0;
  display:grid; place-items:center; cursor:pointer; z-index:5;
  outline: none; -webkit-tap-highlight-color: transparent;
}
.fio-subs-carousel .fio-subs-prev{ left:-25px; }
.fio-subs-carousel .fio-subs-next{ right:-25px; }
.fio-subs-carousel .fio-subs-navbtn::after{ content:''; }
.fio-subs-carousel .fio-subs-prev::after
{
  content: '‹';
  font-size: 45px;
  color: var(--mid-2);
  line-height: 1;
  position: relative;
  left: 12px;
}
.fio-subs-carousel .fio-subs-next::after{    
  content: '›';
  font-size: 45px;
  color: var(--mid-2);
  line-height: 1;
  position: relative;
  right: 16px;
}
.fio-subs-carousel .fio-subs-navbtn:focus,
.fio-subs-carousel .fio-subs-navbtn:focus-visible,
.fio-subs-carousel .fio-subs-navbtn:focus:not(:focus-visible){ outline:none!important; box-shadow:none!important; }
.fio-subs-carousel .fio-subs-navbtn::-moz-focus-inner{ border:0; }

.subscription_image{
  max-height: 95px;
  background-size: cover;
  width: inherit;
}
</style>

<section class="fio-subs" aria-labelledby="fio-subs-title-<?= esc_attr($section_id); ?>">
 <div id="<?= esc_attr($section_id); ?>" class="swiper fio-subs-carousel" aria-roledescription="carousel">
    <div class="swiper-wrapper">
      <?php while (have_rows('subscription_field')): the_row();
        $title = get_sub_field('subscription_title');
        $text  = get_sub_field('subscription_text');
        $price = get_sub_field('subscription_price');
        $img = get_sub_field('subscription_image');
        $link  = get_sub_field('subscription_pagelink');
        $price_str = is_numeric($price) ? number_format((float)$price, 2, ',', '.') . "€ / m" : esc_html($price);
      
    ?>
      <div class="swiper-slide">
        <article class="fio-sub-card">
          <header class="fio-sub-card__head"><?= esc_html($title); ?></header>
          <img class="subscription_image" src="<?php echo esc_url( $img)?>">
          <div class="fio-sub-card__body"><?= fio_subs_text_to_list($text); ?></div>
          <?php if ($price): ?><div class="fio-sub-card__price"><?= esc_html($price_str); ?></div><?php endif; ?>
          <?php if ($link):
            $url = is_array($link) && isset($link['url']) ? $link['url'] : $link; ?>
            <a class="fio-sub-card__cta" href="<?= esc_url($url); ?>" aria-label="<?= esc_attr($title ?: __('Open', 'flowintoone')); ?>"></a>
          <?php endif; ?>
        </article>
      </div>
      <?php endwhile; ?>
    </div>

    <!-- arrows -->
    <button class="fio-subs-navbtn fio-subs-prev" type="button" aria-label="<?php esc_attr_e('Previous slide','flowintoone'); ?>"></button>
    <button class="fio-subs-navbtn fio-subs-next" type="button" aria-label="<?php esc_attr_e('Next slide','flowintoone'); ?>"></button>

    <div class="swiper-pagination" aria-hidden="true"></div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.fio-subs-carousel').forEach(function(el){
    new Swiper(el, {
      speed: 4000,
      spaceBetween: 24,

      centeredSlides: true,
      slidesPerView: 1.15,   // peek effect

      autoplay: { delay: 3000, disableOnInteraction: false, pauseOnMouseEnter: true },
      pagination: { el: el.querySelector('.swiper-pagination'), clickable: true },
      navigation:  { nextEl: el.querySelector('.fio-subs-next'), prevEl: el.querySelector('.fio-subs-prev') },

      breakpoints: {
        640:  { slidesPerView: 1.15, spaceBetween: 24 },
        768:  { slidesPerView: 2.15, spaceBetween: 28 },
        1024: { slidesPerView: 3.15, spaceBetween: 32 }
      }
    });
  });
});
</script>


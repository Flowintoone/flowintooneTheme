<?php
$hero  = get_field('tb_hero_section') ?: [];
$title = $hero['tb_hero_title'] ?? '';
$desc  = $hero['tb_description'] ?? '';
$rows  = $hero['tb_product_hero'] ?? []; // repeater

// optional colors from UI Palette if present on this block too:
$ui = get_field('ui_element') ?: [];
$has=false; $c=[];
foreach($ui as $r){ if(($r['acf_fc_layout']??'')==='web_color'){ $c=$r['web_color']??[]; $has=true; } }
?>
<section class="flow-hero-b">
  <div class="flow-hero-b__inner">
    <?php if ($title): ?><h2 class="flow-hero-b__title"><?php echo esc_html($title); ?></h2><?php endif; ?>

    <?php if (!empty($rows)): ?>
    <div class="swiper flow-hero-b__swiper">
      <div class="swiper-wrapper">
        <?php foreach ($rows as $row):
          $name = $row['tb_product_name_'] ?? '';
          $short = $row['tb_short_description'] ?? '';
          $gal = $row['tb_fotos'] ?? [];
          $first = is_array($gal) && $gal ? reset($gal) : $gal;
          $img = tb_img_url($first,'large');
        ?>
        <div class="swiper-slide">
          <article class="bl-glass-card" style="--card-bg:url('<?php echo esc_url($img); ?>');">
            <div class="bl-glass-card__bg" aria-hidden="true"></div>
            <div class="bl-glass-card__overlay" aria-hidden="true"></div>
            <div class="bl-glass-card__content">
              <?php if ($img): ?><div class="bl-glass-card__thumb"><img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($name); ?>" loading="lazy"></div><?php endif; ?>
              <?php if ($name): ?><h3 class="bl-glass-card__title"><?php echo esc_html($name); ?></h3><?php endif; ?>
              <?php if ($short): ?><p class="bl-glass-card__text"><?php echo wp_kses_post($short); ?></p><?php endif; ?>
            </div>
          </article>
        </div>
        <?php endforeach; ?>
      </div>
      <div class="swiper-pagination"></div>
      <div class="swiper-button-prev" aria-label="Prev"></div>
      <div class="swiper-button-next" aria-label="Next"></div>
    </div>
    <?php endif; ?>

    <?php if ($desc): ?><div class="flow-hero-b__desc"><?php echo wp_kses_post($desc); ?></div><?php endif; ?>
  </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", function () {
  if (typeof Swiper === 'undefined') return;
  const prefersReduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  new Swiper(".flow-hero-b__swiper", {
    loop:true, centeredSlides:true, grabCursor:true,
    slidesPerView:1.4, spaceBetween:18, speed:600,
    autoplay: prefersReduced ? false : { delay:3000, disableOnInteraction:false, pauseOnMouseEnter:true },
    pagination:{ el:".flow-hero-b .swiper-pagination", clickable:true },
    navigation:{ nextEl:".flow-hero-b .swiper-button-next", prevEl:".flow-hero-b .swiper-button-prev" },
    breakpoints:{ 640:{slidesPerView:1.4}, 768:{slidesPerView:2.1}, 1024:{slidesPerView:3.1} }
  });
});
</script>

<style>
.flow-hero-b{background:var(--c-dark,#0b1320);color:var(--c-text-light,#fff)}
.flow-hero-b__inner{max-width:1200px;margin:0 auto;padding:64px 20px 28px}
.flow-hero-b__title{text-align:center;margin:0 0 22px;font-size:var(--fs-heading,clamp(1.8rem,3.5vw,2.6rem))}
.flow-hero-b__desc{max-width:800px;margin:14px auto 0;text-align:center}
.bl-glass-card{position:relative;width:280px;height:360px;border-radius:18px;overflow:hidden;isolation:isolate;box-shadow:0 10px 26px rgba(0,0,0,.18);border:1px solid color-mix(in oklab, var(--c-text-light,#fff) 40%, transparent)}
.bl-glass-card__bg{position:absolute;inset:0;background-image:var(--card-bg);background-size:cover;background-position:center;filter:blur(8px);transform:scale(1.08);z-index:0}
.bl-glass-card__overlay{position:absolute;inset:0;background:linear-gradient(180deg,color-mix(in oklab, var(--c-dark,#0b1320) 25%,transparent) 0%,color-mix(in oklab, var(--c-dark,#0b1320) 55%,transparent) 55%,color-mix(in oklab, var(--c-dark,#0b1320) 75%,transparent) 100%);z-index:1;opacity:.85}
.bl-glass-card__content{position:relative;z-index:2;height:100%;display:grid;grid-template-rows:auto auto 1fr;justify-items:center;text-align:center;color:var(--c-text-light,#fff);padding:18px 16px 20px}
.bl-glass-card__thumb{margin-top:6px;width:180px;height:180px;border-radius:14px;overflow:hidden;box-shadow:0 6px 20px rgba(0,0,0,.25);border:1px solid color-mix(in oklab, var(--c-text-light,#fff) 40%, transparent)}
.bl-glass-card__thumb img{width:100%;height:100%;object-fit:cover;display:block}
.bl-glass-card__title{margin:16px 0 8px;font-weight:700;font-size:1.15rem;text-shadow:0 1px 2px rgba(0,0,0,.3)}
.bl-glass-card__text{margin:0;padding:0 8px;color:color-mix(in oklab, var(--c-text-light,#fff) 92%, black);font-size:.95rem;line-height:1.35}
.flow-hero-b .swiper-button-prev,.flow-hero-b .swiper-button-next{color:var(--c-dark,#0b1320);background:var(--c-light,#fff);width:32px;height:32px;border-radius:50%;box-shadow:0 2px 10px rgba(0,0,0,.12)}
.flow-hero-b .swiper-button-prev:after,.flow-hero-b .swiper-button-next:after{font-size:16px}
@media(min-width:768px){.bl-glass-card{width:300px;height:440px}.bl-glass-card__thumb{width:190px;height:190px}}
</style>

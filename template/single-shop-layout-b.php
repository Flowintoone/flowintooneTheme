<?php
/*
Template Name: Shop – Layout B
Template Post Type: shop
*/
get_header();

if (!function_exists('tb_img_url')) {
  function tb_img_url($img, $size = 'large') {
    if (empty($img)) return '';
    if (is_numeric($img)) return esc_url(wp_get_attachment_image_url($img, $size));
    if (is_array($img))  return esc_url($img['sizes'][$size] ?? $img['url'] ?? '');
    return esc_url($img); // assume string URL
  }
}

$hero        = get_field('tb_hero_section') ?: [];
$hero_title  = $hero['tb_hero_title'] ?? '';
$hero_desc   = $hero['tb_description'] ?? '';
$hero_rows   = $hero['tb_product_hero'] ?? []; // repeater array

$about_img   = get_field('tb_about_us_img') ?: '';
$about       = get_field('tb_about_us') ?: '';

$materials_img = get_field('tb_materials_img') ?: '';
$materials     = get_field('tb_materials') ?: '';
$ui_element     = get_field('ui_element') ?: [];
$has_web_color  = false;
$colors = [
  'light_color'        => null,
  'intermediate_color' => null,
  'darkest_color'      => null,
  'darkest_text_color' => null,
  'lightes_text_color' => null,
];

$font_prefs = [
  'mobile_text_size_'  => 'medium',
  'header_text'        => 'xx-large',
];

foreach ($ui_element as $row) {
  if (($row['acf_fc_layout'] ?? '') === 'web_color' && !empty($row['web_color'])) {
    $wc = $row['web_color'];
    foreach ($colors as $k => $_) {
      if (!empty($wc[$k])) $colors[$k] = $wc[$k];
    }
    $has_web_color = true;
  }
  if (($row['acf_fc_layout'] ?? '') === 'font_size') {
    if (!empty($row['mobile_text_size_'])) $font_prefs['mobile_text_size_'] = $row['mobile_text_size_'];
    if (!empty($row['header_text']))       $font_prefs['header_text']       = $row['header_text'];
  }
}

if (!function_exists('tb_size_token')) {
  function tb_size_token($token, $fallback = '1rem') {
    $map = [
      'small'     => '0.9rem',
      'medium'    => '1rem',
      'large'     => '1.125rem',
      'x-large'   => '1.35rem',
      'xx-large'  => 'clamp(1.8rem, 3.5vw, 2.6rem)',
      'xxx-large' => 'clamp(2.2rem, 5vw, 3.4rem)',
    ];
    return $map[strtolower($token)] ?? $fallback;
  }
}

$bodySize    = tb_size_token($font_prefs['mobile_text_size_']);
$headingSize = tb_size_token($font_prefs['header_text']);

$all_products = get_field('tb_product') ?: [];
$per_page     = 6; // EXACTLY 6 per page (desktop → 3 columns ≈ 2 rows)
$page         = isset($_GET['pg']) ? max(1, intval($_GET['pg'])) : 1;
$total        = is_array($all_products) ? count($all_products) : 0;
$total_pages  = max(1, (int) ceil($total / $per_page));
$offset       = ($page - 1) * $per_page;
$items        = array_slice($all_products, $offset, $per_page);

// preserve other query args for pager
function bl_page_url($p) {
  $p = max(1, intval($p));
  return esc_url(add_query_arg('pg', $p));
}
?>

<style>
  <?php if ($has_web_color): ?>
  section.shop-layout-b{
    --c-light:       <?php echo esc_attr($colors['light_color']); ?>;
    --c-mid:         <?php echo esc_attr($colors['intermediate_color']); ?>;
    --c-dark:        <?php echo esc_attr($colors['darkest_color']); ?>;
    --c-text-dark:   <?php echo esc_attr($colors['darkest_text_color']); ?>;
    --c-text-light:  <?php echo esc_attr($colors['lightes_text_color']); ?>;
  }
  <?php endif; ?>

  section.shop-layout-b{
    --fs-body:    <?php echo esc_attr($bodySize); ?>;
    --fs-heading: <?php echo esc_attr($headingSize); ?>;
    
  }

  /* ----------------------------
     Base / layout
  -----------------------------*/
  .shop-layout-b{
    <?php if ($has_web_color): ?>
      background: var(--c-light);
      color: var(--c-text-dark);
    <?php endif; ?>
    font-size: var(--fs-body);
  }

  .shop-layout-b-hero{
    max-width: 1200px;
    margin: 0 auto;
    padding: 64px 20px 28px;
    <?php if ($has_web_color): ?> background: var(--c-dark); <?php endif; ?>
  }

  .shop-layout-b-hero-title{
    text-align: center;
    margin: 0 0 22px;
    font-size: var(--fs-heading);
    <?php if ($has_web_color): ?> color: var(--c-text-light); <?php endif; ?>
    font-family: var(--font-Comfortaa);
  }

  .shop-layout-b-hero-description{
    max-width: 800px;
    margin: 14px auto 0;
    text-align: center;
    <?php if ($has_web_color): ?> color: var(--c-text-light); <?php endif; ?>
    font-family: var(--font-Nunito);
  }
  .shop-layout-b-hero-description h3{ font-size: larger; }

  .shop-layout-b-pricing-slider{ padding: 20px 0 6px; }
  .shop-layout-b-swiper{ overflow: visible; } /* allow peeking */
  .shop-layout-b-swiper .swiper-slide{ display:flex; justify-content:center; }

  .bl-glass-card{
    position: relative;
    width: 280px;
    height: 360px;
    border-radius: 18px;
    overflow: hidden;
    isolation: isolate;
    box-shadow: 0 10px 26px rgba(0,0,0,.18);
    border: 1px solid color-mix(in oklab, var(--c-text-light) 40%, transparent);
  }
  .bl-glass-card__bg{
    position: absolute; inset: 0;
    background-image: var(--card-bg);
    background-size: cover; background-position: center;
    filter: blur(8px);
    transform: scale(1.08);
    z-index: 0;
  }
  .bl-glass-card__overlay{
    position: absolute; inset: 0;
    background:
      linear-gradient(180deg,
        color-mix(in oklab, var(--c-dark) 25%, transparent) 0%,
        color-mix(in oklab, var(--c-dark) 55%, transparent) 55%,
        color-mix(in oklab, var(--c-dark) 75%, transparent) 100%);
    z-index: 1; opacity: .85;
  }
  .bl-glass-card__content{
    position: relative; z-index: 2; height: 100%;
    display: grid; grid-template-rows: auto auto 1fr;
    align-items: start; justify-items: center; text-align: center;
    <?php if ($has_web_color): ?> color: var(--c-text-light); <?php endif; ?>
    padding: 18px 16px 20px;
  }
  .bl-glass-card__thumb{
    margin-top: 6px; width: 180px; height: 180px;
    border-radius: 14px; overflow: hidden;
    box-shadow: 0 6px 20px rgba(0,0,0,.25);
    border: 1px solid color-mix(in oklab, var(--c-text-light) 40%, transparent);
  }
  .bl-glass-card__thumb img{ width: 100%; height: 100%; object-fit: cover; display: block; }
  .bl-glass-card__title{
    margin: 16px 0 8px;
    <?php if ($has_web_color): ?> color: var(--c-text-light); <?php endif; ?>
    font-weight: 700; font-size: 1.15rem;
    text-shadow: 0 1px 2px rgba(0,0,0,.3);
  }
  .bl-glass-card__text{
    margin: 0; padding: 0 8px;
    color: color-mix(in oklab, var(--c-text-light) 92%, black);
    font-size: .95rem; line-height: 1.35;
  }
  .shop-layout-b-first-section{    
    align-self: end;
    border-radius: 100%;
    overflow: hidden;
    height: 100%;
    width: 60%;
  }

  .main-pagination{ position:relative; bottom:0; margin-top:12px; text-align:center; }
  .main-pagination .swiper-pagination-bullet{ background: var(--c-light); opacity: .35; }
  .main-pagination .swiper-pagination-bullet-active{ opacity:1; }

  .shop-layout-b .swiper-button-prev,
  .shop-layout-b .swiper-button-next{
    <?php if ($has_web_color): ?>
      color: var(--c-dark); background: var(--c-light);
    <?php endif; ?>
    width: 32px; height: 32px; border-radius: 50%;
    box-shadow: 0 2px 10px rgba(0,0,0,.12);
  }
  .shop-layout-b .swiper-button-prev:after,
  .shop-layout-b .swiper-button-next:after{ font-size: 16px; }

  .shop-layout-b-aboutus-main {
    background-color: var(--c-mid);
    color: var(--cream);
    font-family: 'Nunito';
  }

  ul.contact-list {
    display: flex;
    text-decoration: none;
    color: var(---c-text-dark);
    gap: 15px;
    align-self: anchor-center;
    flex-direction: column;
}
  

  .contact-list a {
    text-decoration: none;
    color: var(---c-text-dark);
  }

  @media (min-width: 768px){
    .bl-glass-card{ width: 300px; height: 440px; }
    .bl-glass-card__thumb{ width: 190px; height: 190px; }
    .shop-layout-b-hero{ padding: 72px 24px 30px; }
  }

  /* ----------------------------
     Products grid (NO JS)
  -----------------------------*/
  .shop-layout-b-products{
    max-width: 1200px; margin: 40px auto; padding: 0 20px;
  }
  .products-title{
    margin: 0 0 16px; text-align: center;
    font-size: clamp(1.25rem, 2.5vw, 1.6rem);
    <?php if ($has_web_color): ?> color: var(--c-dark); <?php endif; ?>
  }

  .products-grid{    
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px; 
  } 

  .prod-card{
    display: flex; flex-direction: column; min-height: 100%;
    <?php if ($has_web_color): ?> background: var(--c-light); <?php endif; ?>
    border: 1px solid color-mix(in oklab, var(--c-mid) 30%, transparent);
    border-radius: 14px; overflow: hidden;
    box-shadow: 0 6px 16px rgba(0,0,0,.08);
  }
  .prod-card__media img{
    width: 100%; height: 160px; object-fit: cover; display: block;
    border-bottom: 1px solid color-mix(in oklab, var(--c-mid) 25%, transparent);
  }
  .prod-card__body{ padding: 14px 14px 16px; display: grid; gap: 6px; }
  .prod-card__title{
    margin: 0; font-weight: 700; font-size: 1rem;
    <?php if ($has_web_color): ?> color: var(--c-dark); <?php endif; ?>
  }
  .prod-card__text{
    margin: 0; font-size: .95rem; line-height: 1.4;
    <?php if ($has_web_color): ?> color: var(--c-mid); <?php endif; ?>
  }

  /* Pager */
  .products-pager{
    margin-top: 16px;
    display: flex; justify-content: center; align-items: center; gap: 12px;
  }
  .pager-status{ color: var(--c-mid); font-size: .95rem; }
  .pager-btn{
    <?php if ($has_web_color): ?>
      background: var(--c-dark); color: var(--c-text-light);
    <?php endif; ?>
    padding: .55rem .9rem; border-radius: 10px; text-decoration: none;
    display: inline-flex; align-items: center; gap: 6px;
  }
  .pager-btn:hover{
    <?php if ($has_web_color): ?> background: color-mix(in oklab, var(--c-dark) 85%, black); <?php endif; ?>
  }
  .pager-btn.is-disabled{ opacity: .5; pointer-events: none; }
  .shop-layout-b-aboutus{
    display: flex;
    flex-direction: column;
    padding: 50px 20px;
  }
  .shop-layout-b-aboutus img, .shop-layout-b-materials img { width: 100%; height: auto; display: block; }
  .shop-layout-b-materials-text {
    padding: 15px;
    font-family: 'Nunito';
  }
  
  .contact_section{
      display: flex;
      flex-direction: column;
      text-align: center;
      padding: 50px;
      gap: 15px;
  }

  .contact_section h5{
    font-size: x-large;
  }
</style>

<section class="shop-layout-b">
  <div class="shop-layout-b-hero" >
    <?php if ($hero_title): ?>
      <h2 class="shop-layout-b-hero-title" data-aos="zoom-in"  data-aos-duration="2200"><?php echo esc_html($hero_title); ?></h2>
    <?php endif; ?>

    <?php if (!empty($hero_rows) && is_array($hero_rows)): ?>
      <div class="shop-layout-b-pricing-slider">
        <div class="swiper shop-layout-b-swiper">
          <div class="swiper-wrapper">
            <?php foreach ($hero_rows as $row):
              $name    = $row['tb_product_name_'] ?? '';
              $short   = $row['tb_short_description'] ?? '';
              $gallery = $row['tb_fotos'] ?? [];
              // First image as bg + thumb
              $img_url = '';
              if (!empty($gallery) && is_array($gallery)) {
                $first = reset($gallery);
                $img_url = tb_img_url($first, 'large');
              } else {
                $img_url = tb_img_url($gallery, 'large');
              }
            ?>
              <div class="swiper-slide" data-aos="zoom-in">
                <article   data-aos-duration="2200" class="bl-glass-card" style="--card-bg: url('<?php echo esc_url($img_url); ?>');">
                  <div class="bl-glass-card__bg" aria-hidden="true"></div>
                  <div class="bl-glass-card__overlay" aria-hidden="true"></div>
                  <div class="bl-glass-card__content">
                    <?php if ($img_url): ?>
                      <div class="bl-glass-card__thumb">
                        <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($name ?: ''); ?>" loading="lazy" decoding="async">
                      </div>
                    <?php endif; ?>
                    <?php if ($name): ?>
                      <h3 class="bl-glass-card__title"><?php echo esc_html($name); ?></h3>
                    <?php endif; ?>
                    <?php if ($short): ?>
                      <p class="bl-glass-card__text"><?php echo wp_kses_post($short); ?></p>
                    <?php endif; ?>
                  </div>
                </article>
              </div>
            <?php endforeach; ?>
          </div>
          <div class="swiper-pagination main-pagination"></div>
          <div class="swiper-button-prev" aria-label="Previous"></div>
          <div class="swiper-button-next" aria-label="Next"></div>
        </div>
      </div>
    <?php endif; ?>

    <?php if ($hero_desc):  ?>
      <div class="shop-layout-b-hero-description" data-aos="zoom-out"  data-aos-duration="2200">
        <?php echo wp_kses_post($hero_desc); ?>
      </div>
    <?php endif; ?>
  </div>

  <?php if (!empty($items)): ?>
    <section class="shop-layout-b-products" aria-label="Products">
      <h3 class="products-title">Best Products</h3>

      <div class="products-grid">
        <?php foreach ($items as $prod):
          $pname = $prod['tb_name_product'] ?? '';
          $pdesc = $prod['tb_description_product'] ?? '';
          $pimg  = tb_img_url($prod['tb_image_product'] ?? '', 'large');
        ?>
          <article class="prod-card">
            <?php if ($pimg): ?>
              <div class="prod-card__media">
                <img src="<?php echo $pimg; ?>" alt="<?php echo esc_attr($pname ?: ''); ?>" loading="lazy" decoding="async">
              </div>
            <?php endif; ?>

            <div class="prod-card__body">
              <?php if ($pname): ?>
                <h4 class="prod-card__title"><?php echo esc_html($pname); ?></h4>
              <?php endif; ?>
              <?php if ($pdesc): ?>
                <p class="prod-card__text"><?php echo wp_kses_post($pdesc); ?></p>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <?php if ($total_pages > 1): ?>
        <nav class="products-pager" aria-label="Products pagination">
          <a class="pager-btn<?php echo $page <= 1 ? ' is-disabled' : ''; ?>"
             href="<?php echo $page > 1 ? bl_page_url($page - 1) : '#'; ?>"
             aria-disabled="<?php echo $page <= 1 ? 'true' : 'false'; ?>">
            ‹ Indietro
          </a>

          <span class="pager-status">
            Pagina <?php echo $page; ?> di <?php echo $total_pages; ?>
          </span>

          <a class="pager-btn<?php echo $page >= $total_pages ? ' is-disabled' : ''; ?>"
             href="<?php echo $page < $total_pages ? bl_page_url($page + 1) : '#'; ?>"
             aria-disabled="<?php echo $page >= $total_pages ? 'true' : 'false'; ?>">
            Avanti ›
          </a>
        </nav>
      <?php endif; ?>
    </section>
  <?php endif; ?>
  
  <div class="shop-layout-b-aboutus-main">
  <!-- About Us -->
  <?php if ($about || $about_img): ?>
    <div class="shop-layout-b-aboutus">
      <div class="shop-layout-b-first-section" data-aos="zoom-in"  data-aos-duration="2200"> 
        <?php if ($about_img): ?>
          <img src="<?php echo tb_img_url($about_img, 'large'); ?>" alt="About Botanic Land" loading="lazy" decoding="async">
        <?php endif; ?>
      </div>
      <div class="shop-layout-b-second-section">
        <?php echo wp_kses_post($about); ?>
      </div>
    </div>
  <?php endif; ?>
  <!-- Materials -->
  <?php if ($materials || $materials_img): ?>
    <div class="shop-layout-b-materials">
      <div class="shop-layout-b-materials-img" data-aos="zoom-in"  data-aos-duration="2200">
        <?php if ($materials_img): ?>
          <img src="<?php echo tb_img_url($materials_img, 'large'); ?>" alt="Materials" loading="lazy" decoding="async">
        <?php endif; ?>
      </div>
      <div class="shop-layout-b-materials-text">
        <?php echo wp_kses_post($materials); ?>
      </div>
    </div>
  <?php endif; ?>

</div>

<?php $contacts = get_field('contact_shops'); ?>
  <?php if ( ! empty($contacts) ) : ?>
    <div class="contact_section">
      <h5>Contattaci</h5>
      <ul class="contact-list">
        <?php foreach ( $contacts as $row ) :
          $layout = $row['acf_fc_layout'] ?? '';
          $href  = '';
          $label = '';
          $icon  = '';

          switch ($layout) {
            case 'instagram':
              $username = trim($row['instagram'] ?? '');
              $url      = trim($row['instagram_url'] ?? '');
              $href     = $url ?: ($username ? 'https://www.instagram.com/' . ltrim($username, '@') : '');
              $label    = $username ? '@' . ltrim($username, '@') : 'Instagram';
              $icon     = 'fa-brands fa-instagram';
              break;

            case 'facebook':
              $page = trim($row['facebook'] ?? '');
              $url  = trim($row['facebook_url'] ?? $page);
              $href = $url;
              $label = $page ?: 'Facebook';
              $icon  = 'fa-brands fa-facebook';
              break;

            case 'tiktok':
              $handle = trim($row['tiktok'] ?? '');
              $url    = trim($row['tiktok_url'] ?? '');
              $href   = $url ?: ($handle ? 'https://www.tiktok.com/@' . ltrim($handle, '@') : '');
              $label  = $handle ? '@' . ltrim($handle, '@') : 'TikTok';
              $icon   = 'fa-brands fa-tiktok';
              break;

            case 'email':
              $email = trim($row['email'] ?? '');
              $href  = $email ? 'mailto:' . antispambot($email) : '';
              $label = $email ?: 'Email';
              $icon  = 'fa-solid fa-envelope';
              break;

            case 'phone':
            case 'telephone':
            case 'telefono':
              $telRaw = trim($row['telefone_number'] ?? $row['phone'] ?? $row['telephone'] ?? '');
              $tel    = preg_replace('/\s+/', '', $telRaw);
              $href   = $tel ? 'tel:' . esc_attr($tel) : '';
              $label  = $telRaw ?: 'Telefono';
              $icon   = 'fa-solid fa-phone';
              break;
          }

          if ( ! $href ) continue;
          $isExternal = (strpos($href, 'http') === 0);
          $targetRel  = $isExternal ? ' target="_blank" rel="noopener noreferrer"' : '';
        ?>
          <li class="contact-item">
            <i class="<?php echo esc_attr($icon); ?>"></i>
            <a href="<?php echo esc_url($href); ?>" aria-label="<?php echo esc_attr($label); ?>"<?php echo $targetRel; ?>>
              <span class="contact-text"><?php echo esc_html($label); ?></span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
      <?php endif; ?>
    </div>
 <?php
    $allowed_html = array(
      'iframe' => array(
        'src'             => true,
        'width'           => true,
        'height'          => true,
        'style'           => true,
        'allowfullscreen' => true,
        'loading'         => true,
        'referrerpolicy'  => true,
      ),
      'p' => array(), 
    );
    echo wp_kses( $place, $allowed_html );
?>

</section>

<?php get_footer(); ?>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const prefersReduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  const swiper = new Swiper(".shop-layout-b-swiper", {
    loop: true,
    centeredSlides: true,
    grabCursor: true,
    slidesPerView: 1.4,
    spaceBetween: 18,
    speed: 600,
    autoplay: prefersReduced ? false : {
      delay: 3000,
      disableOnInteraction: false,
      pauseOnMouseEnter: true,
    },
    pagination: {
      el: ".main-pagination",
      clickable: true,
    },
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    breakpoints: {
      640:  { slidesPerView: 1.4, spaceBetween: 18 },
      768:  { slidesPerView: 2.1, spaceBetween: 20 },
      1024: { slidesPerView: 3.1, spaceBetween: 22 },
    },
  });

  // Pause autoplay when slider not visible
  const sliderEl = document.querySelector(".shop-layout-b-swiper");
  if (sliderEl && swiper.autoplay) {
    const io = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) swiper.autoplay.start();
        else swiper.autoplay.stop();
      });
    }, { threshold: 0.2 });
    io.observe(sliderEl);
  }
});
</script> 


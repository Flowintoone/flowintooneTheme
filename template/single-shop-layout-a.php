<?php
/**
 * Template Name: Single Shop — Layout A
 * Template Post Type: shop
 */
get_header();

$ui_elements = get_field('ui_element');
$web_colors  = null;
if ($ui_elements) {
  foreach ($ui_elements as $el) {
    if (!empty($el['acf_fc_layout']) && $el['acf_fc_layout'] === 'web_color') {
      $web_colors = $el['web_color'] ?? null;
      break;
    }
  }
}

$ta_hero = get_field('ta_hero_section') ?: [];
$hero_title = $ta_hero['ta_hero_title'] ?? '';
$hero_desc  = $ta_hero['ta_description'] ?? '';
$hero_gallery_raw = $ta_hero['ta_image_gallery_hero'] ?? [];

$hero_gallery = [];
if ($hero_gallery_raw) {
  foreach ($hero_gallery_raw as $item) {
    if (is_array($item)) {
      // ACF gallery usually returns array with 'url' key
      if (!empty($item['url'])) {
        $hero_gallery[] = esc_url($item['url']);
      } else {
        // If it's an attachment ID inside an array
        $maybe_id = $item['ID'] ?? $item['id'] ?? null;
        if ($maybe_id) $hero_gallery[] = esc_url(wp_get_attachment_image_url($maybe_id, 'full'));
      }
    } elseif (is_numeric($item)) {
      // Attachment ID
      $hero_gallery[] = esc_url(wp_get_attachment_image_url(intval($item), 'full'));
    } elseif (is_string($item)) {
      // Raw URL (as in your JSON)
      $hero_gallery[] = esc_url($item);
    }
  }
}
$hero_first_bg = $hero_gallery[0] ?? '';
?>
<?php if ($web_colors): ?>
  <style>
    :root{
      --light-color: <?php echo esc_html($web_colors['light_color']); ?>;
      --intermediate-color: <?php echo esc_html($web_colors['intermediate_color']); ?>;
      --darkest-color: <?php echo esc_html($web_colors['darkest_color']); ?>;
      --darkest-text-color: <?php echo esc_html($web_colors['darkest_text_color']); ?>;
      --lightest-text-color: <?php echo esc_html($web_colors['lightes_text_color']); ?>;
    }
  </style>
<?php endif; ?>

<style>
/* ===== HERO (Template A) ===== */
.hero-template-a{
  position: relative;
  width: 100%;
  min-height: 80vh;
  display: grid;
  place-items: end center;
  padding: 48px 16px 64px;
  color: var(--lightest-text-color, #fff);
  background: <?php echo $hero_first_bg ? 'url('.esc_url($hero_first_bg).') center/cover no-repeat' : 'var(--intermediate-color, #e9eccf)'; ?>;
  isolation: isolate; /* so overlay sits “above” the bg */
}

/* soft overlay to make text legible */
.hero-template-a::before{
  content:"";
  position:absolute; inset:0;
  background: linear-gradient(180deg, rgba(0,0,0,.25) 0%, rgba(0,0,0,.45) 100%);
  z-index:-1;
}

.hero-inner{
  max-width: 980px;
  width: 100%;
  text-align: center;
}

/* Title size can be tied to your ACF font size later if you want */
.hero-title{
  margin: 0 0 10px;
  font-size: clamp(28px, 4.5vw, 56px);
  line-height: 1.08;
  font-weight: 800;
  color: var(--lightest-text-color, #fdf9e3);
  text-shadow: 0 2px 8px rgba(0,0,0,.35);
}

.hero-desc{
  margin: 0 auto;
  max-width: 760px;
  color: var(--lightest-text-color, #fdf9e3);
  font-size: clamp(16px, 1.4vw, 20px);
  line-height: 1.6;
  text-shadow: 0 1px 6px rgba(0,0,0,.35);
}

/* dots */
.hero-dots{
  display: inline-flex;
  gap: 8px;
  margin-top: 18px;
}
.hero-dot{
  width: 9px; height: 9px; border-radius: 999px;
  background: rgba(255,255,255,.55);
  outline: 2px solid rgba(0,0,0,.15);
  transition: transform .25s ease, background-color .25s ease;
}
.hero-dot.is-active{
  background: var(--lightest-text-color, #fff);
  transform: scale(1.2);
}

/* ===== GRID CONTAINER ===== */
.products-template-a{
  display: flex;
    margin: 10% 0px;
    flex-direction: column;
}
.products-grid{
  display:grid;
  grid-template-columns: repeat(2, 1fr);
  gap:20px; margin:16px; max-width:700px; align-items:stretch;
}
@media (min-width:768px){
  .products-grid{ grid-template-columns: repeat(3, 1fr); }
}

/* ===== PRODUCT CARD ===== */
.product-card{
  display:flex; flex-direction:column; overflow:hidden; border-radius:10px;
  background: var(--light-color, #f4f2ec);
  box-shadow:0 4px 12px rgba(0,0,0,.15);
  transition: transform .3s ease, box-shadow .3s ease; text-align:center;
}
.product-card:hover{ transform:translateY(-5px); box-shadow:0 8px 18px rgba(0,0,0,.25); }

/* ===== PRODUCT IMAGE TOP ===== */
.product-image{ width:100%; height:180px; overflow:hidden; border-bottom:1px solid rgba(0,0,0,.1); }
.product-image img{ width:100%; height:100%; object-fit:cover; display:block; transition: transform .3s ease; }
.product-card:hover .product-image img{ transform: scale(1.05); }

/* ===== PRODUCT INFO ===== */
.product-info{
  padding:12px 10px 16px; background: var(--light-color, #f4f2ec);
  flex-grow:1; display:flex; flex-direction:column; justify-content:flex-start;
}
.product-name{ font-size:1rem; font-weight:700; color: var(--darkest-text-color,#333); margin:0 0 6px; }
.product-desc{ font-size:.9rem; color: var(--darkest-text-color,#555); margin:0; line-height:1.4; }

/* ===== ABOUT US ===== */
.my-story-template-a {
    background: var(--darkest-color);
    padding: 40px 20px;
    display: flex;
    justify-content: center;
}

.about-container {
    display: flex;
    max-width: 900px;
    gap: 15px;
    align-items: center;
    padding: 20px;
    border-radius: 12px
}

.about-image {
  flex: 0 0 150px;
  width: 150px;
  height: 150px;
  border-radius: 25% 25% 25% 0%;
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: center;
  align-self: end;
  background: #fff;
}

.about-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.about-content {
  flex: 1;
}

.about-title {
    font-family: var(--font-Nunito);
    font-size: 1.6rem;
    color: var(--darkest-text-color);
    margin-bottom: 10px;
    justify-self: center;
}

.about-text p {
    font-size: medium;
    line-height: 1.6;
    color: var(--darkest-text-color);
    font-weight: 400;
    margin-bottom: 12px;
}
.about-content h4 {
    color: var(--darkest-text-color);
    font-family: var(--font-Nunito);
    font-weight: 600;
}

  ul.contact-list {
    display: flex;
    text-decoration: none;
    color: var(---c-text-dark);
    gap: 15px;
    align-self: anchor-center;
    flex-direction: column;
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

.contact-list a {
  text-decoration: none;
  color: var(---c-text-dark);
}

    .ta_footer {
  background-color: var(--darkest-color);
  padding: 12px;
}

/* Responsive */
@media (max-width: 768px) {
  .about-container {
    flex-direction: column;
  }
  
  .about-image {
    margin-bottom: 20px;
    box-shadow: 0 2px 4px #ccc;
  }
}
</style>

<?php
?>
<div class="hero-template-a" data-hero-gallery='<?php echo wp_json_encode($hero_gallery, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>'>
  <div class="hero-inner">
    <?php if ($hero_title): ?>
      <h1 class="hero-title"><?php echo esc_html($hero_title); ?></h1>
    <?php endif; ?>

    <?php if ($hero_desc): ?>
      <div class="hero-desc"><?php echo wp_kses_post($hero_desc); ?></div>
    <?php endif; ?>

    <?php if (count($hero_gallery) > 1): ?>
      <div class="hero-dots" aria-hidden="true">
        <?php foreach ($hero_gallery as $i => $_): ?>
          <span class="hero-dot<?php echo $i===0 ? ' is-active' : ''; ?>"></span>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<script>
(function(){
  const hero = document.querySelector('.hero-template-a');
  if(!hero) return;

  // Leggi la lista immagini dal data-attribute
  let imgs = [];
  try { imgs = JSON.parse(hero.getAttribute('data-hero-gallery')) || []; } catch(e){}
  if (imgs.length < 2) return;

  const dots = Array.from(hero.querySelectorAll('.hero-dot'));
  let i = 0;
  let timer = null;
  const AUTOPLAY_MS = 5000;

  // Preload immagini
  imgs.forEach(src => { const im = new Image(); im.src = src; });

  function setBG(idx, animate=true){
    i = (idx + imgs.length) % imgs.length;
    if (animate) hero.animate([{opacity:1},{opacity:.85},{opacity:1}], {duration:800, easing:'ease'});
    hero.style.backgroundImage = `url('${imgs[i]}')`;
    hero.style.backgroundSize = 'cover';
    hero.style.backgroundPosition = 'center';
    dots.forEach((d,k)=> d.classList.toggle('is-active', k===i));
  }

  function next(){ setBG(i+1); }
  function start(){ stop(); timer = setInterval(next, AUTOPLAY_MS); }
  function stop(){ if (timer) { clearInterval(timer); timer = null; } }

  // ---- Tap sui pallini (sono <span>, ma li rendiamo cliccabili) ----
  dots.forEach((dot, idx) => {
    dot.style.cursor = 'pointer';
    dot.addEventListener('click', () => {
      stop();
      setBG(idx, false);
      start();
    }, {passive:true});
  });

  // ---- Swipe su mobile (touch) ----
  let startX=0, startY=0, horiz=false;
  const THRESHOLD = 40; // pixel per considerare lo swipe

  hero.addEventListener('touchstart', (e)=>{
    if(!e.touches || e.touches.length!==1) return;
    const t = e.touches[0];
    startX = t.clientX; startY = t.clientY; horiz = false;
    stop(); // pausa autoplay mentre interagisci
  }, {passive:true});

  hero.addEventListener('touchmove', (e)=>{
    if(!e.touches || e.touches.length!==1) return;
    const t = e.touches[0];
    const dx = t.clientX - startX;
    const dy = t.clientY - startY;
    // consideriamo lo swipe solo se prevale l'orizzontale
    if (Math.abs(dx) > Math.abs(dy)) horiz = true;
  }, {passive:true});

  hero.addEventListener('touchend', (e)=>{
    if(!horiz) { start(); return; }
    const t = e.changedTouches && e.changedTouches[0];
    if(!t) { start(); return; }
    const dx = t.clientX - startX;
    if (dx > THRESHOLD) setBG(i-1);
    else if (dx < -THRESHOLD) setBG(i+1);
    start(); // riprendi autoplay
  }, {passive:true});

  // (Opzionale) trackpad/rotella orizzontale su desktop
  hero.addEventListener('wheel', (e)=>{
    // Solo quando il gesto è orizzontale
    if (Math.abs(e.deltaX) > Math.abs(e.deltaY) && Math.abs(e.deltaX) > 8){
      stop();
      if (e.deltaX > 0) next(); else setBG(i-1);
      start();
    }
  }, {passive:true});

  // Avvio
  setBG(0, false);
  start();
})();
</script>


<div class="products-template-a">
  <h3 style="font-family: var(--font-Nunito);
    font-size: x-large;
    color: var(--color-black); place-self: center; ">Best products</h3>
  <?php
  $products = get_field('ta_product');
  if ($products):
  ?>
    <div class="products-grid">
     <?php foreach ($products as $idx => $product):
          $name = $product['ta_name_product'] ?? '';
          $desc = $product['ta_description_product'] ?? '';
          $img  = $product['ta_image_product'] ?? '';
          $delay = ($idx % 6) * 100;
        ?>
          <div class="product-card" data-aos="fade-up" data-aos-delay="<?php echo esc_attr($delay); ?>">
            <div class="product-image">
              <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($name); ?>">
            </div>
            <div class="product-info">
              <h3 class="product-name"><?php echo esc_html($name); ?></h3>
              <div class="product-desc"><?php echo wp_kses_post($desc); ?></div>
            </div>
          </div>
        <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p>No products found.</p>
  <?php endif; ?>
</div>

<div class="my-story-template-a">
  <?php 
    $about_img = get_field('ta_about_us_img'); 
    $about_text = get_field('ta_about_us'); 
  ?>
  
  <?php if($about_img || $about_text): ?>
    <div class="about-container">
      
      <?php if($about_img): ?>
        <div class="about-image" data-aos="zoom-in" data-aos-duration="3000" >
          <img src="<?php echo esc_url($about_img[0]); ?>" alt="About Us">
        </div>
      <?php endif; ?>
      <div class="about-content">
        <h4>Chi siamo</h4>
        <div class="about-text">
          <?php echo wp_kses_post($about_text); ?>
        </div>
      </div>
    </div>
  <?php endif; ?>
</div>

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
  <div class="ta_footer">
    <?php 
      $Template_footer = get_field('ta_footer');
      echo wp_kses_post( $Template_footer );
    ?>
  </div>
 
<?php get_footer(); ?>

<script>
document.addEventListener("DOMContentLoaded", function() {
  AOS.init({
    duration: 2000, 
    easing: "ease-out", 
  });
});
</script>
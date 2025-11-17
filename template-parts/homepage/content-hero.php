<?php
// ACF fields (URLs + text)
$visitor_media  = get_field('for_visitor_media');   
$visitor_text   = get_field('for_visitor_text');    
$partner_media  = get_field('for_partner_media');   
$partner_text   = get_field('for_partner_text'); 

$visitor_cta_url = home_url('/explore/');
$partner_cta_url = home_url('/join-us/');

function fio_is_video($url){
  if (empty($url)) return false;
  $ft = wp_check_filetype($url);
  $mime = isset($ft['type']) ? $ft['type'] : '';
  return (strpos($mime, 'video/') === 0) || preg_match('/\.(mp4|webm|ogg)(\?.*)?$/i', $url);
}
?>

<div class="flow-hero-section  ">

  <div id="fio-card-hero" >
    <?php if (fio_is_video($visitor_media)) : ?>
      <video autoplay loop muted playsinline preload="metadata" data-aos="zoom-in" data-aos-duration="2000">
        <source src="<?php echo esc_url($visitor_media); ?>">
      </video>
    <?php elseif (!empty($visitor_media)) : ?>
      <img class="frame" src="<?php echo esc_url($visitor_media); ?>" alt="Visitor media" data-aos="zoom-in" data-aos-duration="2500">
    <?php endif; ?> 
    <div id="logo-circle">
      <?php the_custom_logo(); ?>
    </div>
  </div>
  
  <div class="hero-section">
      <div class="fio-content">
        
        <?php if (!empty($visitor_text)) : ?>
          <div  class="fio-copy" data-aos="zoom-in-up" data-aos-duration="2500" ><?php echo wp_kses_post($visitor_text); ?></div>
        <?php endif; ?>

        <div class="hero-btn-v" data-aos="zoom-in" data-aos-duration="2500">
          <a  class="hero-btn-v-a" href="<?php echo esc_url($visitor_cta_url); ?>">Esplora i negozi</a>
        </div>
      
      </div>
      
      <div class="fio-content fio-content-partner">
          <img class="fio-bubble-visitor" data-aos="fade-up"
            data-aos-duration="3000"
            src="<?php echo esc_url('https://www.flowintoone.it/wp-content/uploads/2025/08/Group-39.png'); ?>"
            alt="" aria-hidden="true" loading="lazy" decoding="async">
          <img class="fio-bubble-partner" data-aos="fade-down"
            data-aos-easing="linear"
            data-aos-duration="1500"
            src="<?php echo esc_url('https://www.flowintoone.it/wp-content/uploads/2025/08/Group-40.png'); ?>"
            alt="" aria-hidden="true" loading="lazy" decoding="async">
          
          <?php if (!empty($partner_text)) : ?>
            <div data-aos="zoom-in" data-aos-duration="3000" class="fio-copy"><?php echo wp_kses_post($partner_text); ?></div>
          <?php endif; ?>

          <div data-aos="zoom-in" data-aos-duration="1500" class="hero-btn-p" >
            <a  class="hero-btn-p-a" href='#partner'>Unisciti a noi</a>
        </div>
    </div>
  </div>

</div>
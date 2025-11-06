<?php

  $about_us_text        = get_field('about_us_text');
  $about_us_media       = get_field('about_us_media');   
  $be_our_partnertext   = get_field('be_our_partnertext');
  $be_our_partner_media = get_field('be_our_partner_media');
  function site_img($media, $classes = '', $alt_fallback = '') {
    if (is_array($media) && !empty($media['url'])) {
      $url = $media['url'];
      $alt = isset($media['alt']) && $media['alt'] !== '' ? $media['alt'] : $alt_fallback;
    } else {
      $url = $media;
      $alt = $alt_fallback;
    }
    if ($url) {
      echo '<img class="'.esc_attr($classes).'" src="'.esc_url($url).'" alt="'.esc_attr($alt).'">';
    }
  }
?>
<section  class="aboutus-section">
    <img class="aboutus-bubble-visitor" data-aos="fade-up"
        data-aos-duration="3000"
        src="<?php echo esc_url('https://www.flowintoone.it/wp-content/uploads/2025/08/Group-41.png'); ?>"
        alt="" aria-hidden="true" loading="lazy" decoding="async">
  <div class="aboutus-gradient aboutus-bubbles-about">
        <div class="aboutus-media">
            <?php if (!empty($about_us_media)) : ?>
                <?php site_img($about_us_media, 'frame', 'About image'); ?>
            <?php endif; ?>
        </div>
        <div class="aboutus-copy aboutus-copy-text">                
            <?php if ($about_us_text): ?>
                <?php echo wp_kses_post($about_us_text); ?>
            <?php endif; ?>
            <a class="aboutus-btn" href="/chi-siamo">Scoprire di più</a>
        </div>
  </div>

  <div id="partner" class="aboutus-cream aboutus-bubbles-partner">
    
    <div class="aboutus-wrap-partner">
      
      <img class="aboutus_partner_media" 
        src="<?php echo esc_url('https://www.flowintoone.it/wp-content/uploads/2025/09/Screenshot-2025-08-27-151159.png'); ?>"
        alt="" aria-hidden="true" loading="lazy" decoding="async"> 

      <img class="aboutus-bubble-joinus" data-aos="zoom-in-left"
        data-aos-duration="3000"
        src="<?php echo esc_url('https://www.flowintoone.it/wp-content/uploads/2025/08/Group-42.png'); ?>"
        alt="" aria-hidden="true" loading="lazy" decoding="async">
      
    </div>
    <div class=" aboutus-copy aboutus-copy-partnertext">
      <?php if ($be_our_partnertext): ?>
        <?php echo wp_kses_post($be_our_partnertext); ?>
      <?php endif; ?>
    </div>
  </div>
</section>

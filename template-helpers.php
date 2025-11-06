<?php
// Image URL normalizer: ID | ACF array | URL
if (!function_exists('tb_img_url')) {
  function tb_img_url($img, $size='large'){
    if (empty($img)) return '';
    if (is_numeric($img)) return esc_url(wp_get_attachment_image_url((int)$img, $size));
    if (is_array($img))  return esc_url($img['sizes'][$size] ?? $img['url'] ?? '');
    return esc_url($img);
  }
}

// Font size tokens → CSS values
if (!function_exists('tb_size_token')) {
  function tb_size_token($token, $fallback='1rem'){
    $map = [
      'small'=>'0.9rem','medium'=>'1rem','large'=>'1.125rem','x-large'=>'1.35rem',
      'xx-large'=>'clamp(1.8rem,3.5vw,2.6rem)','xxx-large'=>'clamp(2.2rem,5vw,3.4rem)'
    ];
    $key = is_string($token) ? strtolower($token) : '';
    return $map[$key] ?? $fallback;
  }
}

<?php
// Image URL normalizer: ID | ACF array | URL
if (!function_exists('tb_img_url')) {
  function tb_img_url($img, $size='large'){
    if (empty($img)) return '';
    if (is_numeric($img)) { $u = wp_get_attachment_image_url((int)$img, $size); return $u ? esc_url($u) : ''; }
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

// ACF gallery → array of URLs
if (!function_exists('fio_gallery_urls')) {
  function fio_gallery_urls($gallery, $size='large'){
    $out=[]; foreach((array)$gallery as $g){ $u = tb_img_url($g,$size); if($u) $out[]=$u; }
    return array_values(array_unique($out));
  }
}

// Print CSS vars from ACF colors + extra vars (scoped to .shop-layout-b)
if (!function_exists('fio_print_color_vars')) {
  function fio_print_color_vars($colors=null, $selector='.shop-layout-b', $extraVars=[]){
    if (empty($colors) && empty($extraVars)) return;
    $map = [
      'light_color'        => '--c-light',
      'intermediate_color' => '--c-mid',
      'darkest_color'      => '--c-dark',
      'darkest_text_color' => '--c-text-dark',
      'lightes_text_color' => '--c-text-light', // ACF key as-is
    ];
    $vars=[];
    if (is_array($colors)) {
      foreach($map as $k=>$css){ if(!empty($colors[$k])) $vars[] = sprintf('%s:%s',$css,$colors[$k]); }
    }
    foreach($extraVars as $k=>$v){ if($v!==null && $v!=='') $vars[] = sprintf('%s:%s',$k,$v); }
    if(!$vars) return;
    printf('<style>%s{%s}</style>', esc_html($selector), esc_html(implode(';',$vars)));
  }
}

// Variant-aware component loader: hero-a.php, hero-b.php, ...
if (!function_exists('fio_get_part')) {
  function fio_get_part(string $type, ?string $variant='a', array $args=[]){
    $variant = sanitize_title($variant ?: 'a');
    $base = "template-parts/shop/{$type}";
    foreach (["{$base}-{$variant}", $base] as $slug) {
      $file = locate_template("{$slug}.php", false, false);
      if ($file) { get_template_part($slug, null, $args); return; }
    }
  }
}

// Pager url helper (preserves query args)
if (!function_exists('bl_page_url')) {
  function bl_page_url($p){ return esc_url(add_query_arg('pg', max(1,(int)$p))); }
}

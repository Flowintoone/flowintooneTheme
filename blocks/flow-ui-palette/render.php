<?php
$rows = get_field('ui_element') ?: [];
$colors=[]; $has=false; $mobile='medium'; $head='xx-large';

foreach($rows as $r){
  if(($r['acf_fc_layout']??'')==='web_color'){ $colors=$r['web_color']??[]; $has=true; }
  if(($r['acf_fc_layout']??'')==='font_size'){
    $mobile = $r['mobile_text_size_'] ?: $mobile;
    $head   = $r['header_text'] ?: $head;
  }
}
?>
<style>
:root{
  --fs-body: <?php echo esc_attr(tb_size_token($mobile)); ?>;
  --fs-heading: <?php echo esc_attr(tb_size_token($head)); ?>;
  <?php if($has): ?>
  --c-light: <?php echo esc_attr($colors['light_color']??'#fff');?>;
  --c-mid: <?php echo esc_attr($colors['intermediate_color']??'#ccd');?>;
  --c-dark: <?php echo esc_attr($colors['darkest_color']??'#000');?>;
  --c-text-dark: <?php echo esc_attr($colors['darkest_text_color']??'#111');?>;
  --c-text-light: <?php echo esc_attr($colors['lightes_text_color']??'#fff');?>;
  <?php endif; ?>
}
</style>

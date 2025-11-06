<?php
$img = get_field('materials_img');
$txt = get_field('materials_richtext');
if(!$img && !$txt) return;
$src = tb_img_url($img,'large');
?>
<section class="fio-materials">
  <?php if($src): ?><div class="fio-materials__img"><img src="<?php echo esc_url($src); ?>" alt=""></div><?php endif; ?>
  <div class="fio-materials__text"><?php echo wp_kses_post($txt); ?></div>
</section>

<style>
.fio-materials{display:flex;flex-direction:column;gap:10px;padding:30px 20px}
.fio-materials__img img{width:100%;height:auto;display:block}
.fio-materials__text{font-family:'Nunito',system-ui}
</style>

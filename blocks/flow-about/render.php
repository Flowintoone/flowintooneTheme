<?php
$img  = get_field('about_img');
$text = get_field('about_text');
if(!$img && !$text) return;
$src = tb_img_url($img,'large');
?>
<section class="fio-about">
  <?php if($src): ?><div class="fio-about__img"><img src="<?php echo esc_url($src); ?>" alt=""></div><?php endif; ?>
  <div class="fio-about__body">
    <h4 class="fio-about__title">Chi siamo</h4>
    <?php echo wp_kses_post($text); ?>
  </div>
</section>

<style>
.fio-about{background:var(--c-dark,#223);padding:40px 20px;display:flex;justify-content:center}
.fio-about > *{max-width:900px}
.fio-about__img{flex:0 0 150px;width:150px;height:150px;border-radius:25% 25% 25% 0%;overflow:hidden;background:#fff;margin-right:15px;align-self:end}
.fio-about__img img{width:100%;height:100%;object-fit:cover}
.fio-about__body{flex:1}
.fio-about__title{font-family:var(--font-Nunito,inherit);font-size:1.6rem;color:var(--c-text-light,#fff);margin:0 0 10px}
.fio-about__body, .fio-about__body p{color:var(--c-text-light,#fff)}
@media(max-width:768px){.fio-about{flex-direction:column}.fio-about__img{margin:0 0 20px}}
</style>

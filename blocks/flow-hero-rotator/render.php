<?php
$ta = get_field('ta_hero_section') ?: [];
$title = $ta['ta_hero_title'] ?? '';
$desc  = $ta['ta_description'] ?? '';
$gal   = $ta['ta_image_gallery_hero'] ?? [];

$imgs = [];
foreach ($gal as $it) {
  if (is_array($it) && !empty($it['url'])) $imgs[] = esc_url($it['url']);
  elseif (is_numeric($it)) $imgs[] = esc_url(wp_get_attachment_image_url((int)$it,'full'));
  elseif (is_string($it)) $imgs[] = esc_url($it);
}
$bg = $imgs[0] ?? '';
?>
<section class="fio-hero-a" data-hero-gallery='<?php echo wp_json_encode($imgs); ?>'
  style="background: <?php echo $bg ? "url('".esc_url($bg)."') center/cover no-repeat" : 'var(--intermediate-color,#e9eccf)'; ?>">
  <div class="fio-hero-a__inner">
    <?php if ($title): ?><h1 class="fio-hero-a__title"><?php echo esc_html($title); ?></h1><?php endif; ?>
    <?php if ($desc):  ?><div class="fio-hero-a__desc"><?php echo wp_kses_post($desc); ?></div><?php endif; ?>
    <?php if (count($imgs) > 1): ?>
      <div class="fio-hero-a__dots"><?php foreach ($imgs as $i => $_): ?>
        <span class="dot<?php echo $i===0?' is-active':''; ?>"></span>
      <?php endforeach; ?></div>
    <?php endif; ?>
  </div>
</section>

<script>
(function(){
  const hero = document.currentScript.previousElementSibling;
  let imgs = []; try{ imgs = JSON.parse(hero.getAttribute('data-hero-gallery'))||[] }catch(e){}
  if (imgs.length < 2) return;
  const dots = hero.querySelectorAll('.dot'); let i=0;
  function setBG(k){ hero.style.backgroundImage=`url('${imgs[k]}')`; dots.forEach((d,idx)=>d.classList.toggle('is-active', idx===k)); }
  imgs.forEach(src=>{ const im=new Image(); im.src=src; });
  setInterval(()=>{ i=(i+1)%imgs.length; hero.animate([{opacity:1},{opacity:.85},{opacity:1}], {duration:900}); setBG(i); }, 5000);
})();
</script>

<style>
.fio-hero-a{position:relative;min-height:80vh;padding:48px 16px 64px;color:var(--lightest-text-color,#fff);display:grid;place-items:end center;isolation:isolate}
.fio-hero-a::before{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,.25),rgba(0,0,0,.45))}
.fio-hero-a__inner{max-width:980px;text-align:center}
.fio-hero-a__title{margin:0 0 10px;font-size:clamp(28px,4.5vw,56px);line-height:1.08;font-weight:800;text-shadow:0 2px 8px rgba(0,0,0,.35)}
.fio-hero-a__desc{max-width:760px;margin:0 auto;font-size:clamp(16px,1.4vw,20px);line-height:1.6;text-shadow:0 1px 6px rgba(0,0,0,.35)}
.fio-hero-a__dots{display:inline-flex;gap:8px;margin-top:18px}
.fio-hero-a__dots .dot{width:9px;height:9px;border-radius:999px;background:rgba(255,255,255,.55);outline:2px solid rgba(0,0,0,.15);transition:.25s}
.fio-hero-a__dots .dot.is-active{background:#fff;transform:scale(1.2)}
</style>

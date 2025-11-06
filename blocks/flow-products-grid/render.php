<?php
$id    = $block['id']; // unique per block instance
$title = get_field('title') ?: __('Best products','flowintoone');
$list  = get_field('products') ?: [];
$pp    = (int)(get_field('per_page') ?: 6);

// pagination key unique to this block (supports multiple grids)
$key   = 'pg_' . preg_replace('/[^a-z0-9_]/i','_', $id);
$page  = isset($_GET[$key]) ? max(1,(int)$_GET[$key]) : 1;

$total = count($list);
$pages = max(1, (int)ceil($total / $pp));
$offset= ($page-1)*$pp;
$items = array_slice($list, $offset, $pp);

function fio_pg_url($k,$p){ return esc_url(add_query_arg($k, max(1,(int)$p))); }
?>
<section class="fio-products" aria-label="<?php echo esc_attr($title); ?>">
  <h3 class="fio-products__title"><?php echo esc_html($title); ?></h3>

  <?php if ($items): ?>
  <div class="fio-products__grid">
    <?php foreach ($items as $prod):
      $name = $prod['name'] ?? '';
      $desc = $prod['description'] ?? '';
      $img  = tb_img_url($prod['image'] ?? '', 'large');
    ?>
      <article class="fio-prod">
        <?php if ($img): ?><div class="fio-prod__media"><img src="<?php echo $img; ?>" alt="<?php echo esc_attr($name); ?>" loading="lazy" decoding="async"></div><?php endif; ?>
        <div class="fio-prod__body">
          <?php if ($name): ?><h4 class="fio-prod__title"><?php echo esc_html($name); ?></h4><?php endif; ?>
          <?php if ($desc): ?><div class="fio-prod__text"><?php echo wp_kses_post($desc); ?></div><?php endif; ?>
        </div>
      </article>
    <?php endforeach; ?>
  </div>

  <?php if ($pages > 1): ?>
  <nav class="fio-pager" aria-label="Products pagination">
    <a class="btn<?php echo $page<=1?' is-disabled':''; ?>" href="<?php echo $page>1 ? fio_pg_url($key,$page-1) : '#'; ?>">‹</a>
    <span class="status"><?php printf(__('Page %d of %d','flowintoone'), $page, $pages); ?></span>
    <a class="btn<?php echo $page>=$pages?' is-disabled':''; ?>" href="<?php echo $page<$pages ? fio_pg_url($key,$page+1) : '#'; ?>">›</a>
  </nav>
  <?php endif; endif; ?>
</section>

<style>
  .fio-products{max-width:1200px;margin:40px auto;padding:0 20px}
  .fio-products__title{text-align:center;margin:0 0 16px;font-size:clamp(1.25rem,2.5vw,1.6rem);color:var(--c-dark,#111)}
  .fio-products__grid{display:grid;grid-template-columns:repeat(2,1fr);gap:15px}
  @media(min-width:768px){.fio-products__grid{grid-template-columns:repeat(3,1fr)}}
  .fio-prod{display:flex;flex-direction:column;background:var(--c-light,#fff);border:1px solid color-mix(in oklab, var(--c-mid,#89a) 30%, transparent);border-radius:14px;overflow:hidden;box-shadow:0 6px 16px rgba(0,0,0,.08)}
  .fio-prod__media img{width:100%;height:160px;object-fit:cover;display:block;border-bottom:1px solid color-mix(in oklab, var(--c-mid,#89a) 25%, transparent)}
  .fio-prod__body{padding:14px;display:grid;gap:6px}
  .fio-prod__title{margin:0;font-weight:700;color:var(--c-dark,#222)}
  .fio-prod__text{margin:0;font-size:.95rem;line-height:1.4;color:var(--c-mid,#555)}
  .fio-pager{margin-top:16px;display:flex;justify-content:center;gap:12px}
  .fio-pager .btn{background:var(--c-dark,#111);color:var(--c-text-light,#fff);padding:.55rem .9rem;border-radius:10px;text-decoration:none}
  .fio-pager .btn.is-disabled{opacity:.5;pointer-events:none}
  .status{align-self:center;color:var(--c-mid,#555)}
</style>


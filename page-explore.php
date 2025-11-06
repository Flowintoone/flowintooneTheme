<?php get_header(); ?>

<?php
$section_id = 'fioShopsCarousel_' . wp_generate_uuid4();

$q = new WP_Query([
  'post_type'      => 'shop',
  'posts_per_page' => 30,
  'orderby'        => 'date',
  'order'          => 'DESC',
  'no_found_rows'  => true,
]);
?>

<style>
section.fio-shops-carousel { margin-top: 15%; position: relative; }

/* header + search */
.fio-shops-carousel__header {
  display:flex; align-items:center; justify-content:space-between;
  gap:12px; padding:0 12px 12px;
}
.fio-shops-carousel_title {
  font-family: var(--font-Comfortaa);
  font-size: x-large; font-weight: 700; color: var(--color-purple);
}
.fio-search-wrap { flex:1; display:flex; justify-content:flex-end; }
.fio-search-input {
  height: 25px;
  width: min(400px, 100%);
  border:1px solid #ddd; border-radius: 10px; padding:10px 12px;
  font-size: 14px; outline: none; background-color: white;
}
.fio-search-input:focus { border-color: var(--color-purple); }

/* cards grid */
.fio-shop-cards {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 16px; padding: 0 12px;
}
@media (min-width: 640px){ .fio-shop-cards{ grid-template-columns: repeat(3, 1fr);} }

.fio-shop-card { position: relative; border-radius: 6px; overflow: hidden;
  box-shadow: 0 4px 10px rgba(0,0,0,0.15); background:#fff; display:flex; flex-direction:column;}
.fio-shop-card__thumb{ display:block; width:100%; height:100%; }
.fio-shop-card__img, .fio-shop-card__placeholder{
  width:100%; height:auto; aspect-ratio:3/4; object-fit:cover; display:block;
}
.fio-shop-card__placeholder{ background:#eee; }
.fio-shop-card__title,.fio-shop-card__cta{
  position:absolute; left:0; width:100%; padding:8px 10px; color:#fff; text-decoration:none; z-index:2;
}
.fio-shop-card__title{ bottom:28px; font-size:14px; font-weight:600; }
.fio-shop-card__cta{ bottom:6px; font-size:13px; opacity:.9; }
.fio-shop-card::after{
  content:""; position:absolute; left:0; right:0; bottom:0; height:40%;
  background:linear-gradient(to top, rgba(0,0,0,.6), rgba(0,0,0,0)); z-index:1;


}

/* removed full-height/pagination from old swiper */

/* search results container */
.fio-search-results { display:none; padding: 0 12px; }
.fio-search-results.is-visible { display:block; }
.fio-results-list {
  display:grid; grid-template-columns: repeat(2,1fr); gap:16px;
}
@media (min-width:640px){ .fio-results-list{ grid-template-columns: repeat(3,1fr);} }
.fio-results-empty { padding:16px; opacity:.7; }
.fio-sentinel { width:100%; height:24px; }
</style>

<section class="fio-shops-carousel" aria-labelledby="fio-shops-carousel-title-<?= esc_attr($section_id); ?>">
  <div class="fio-shops-carousel__header">
    <!-- search bar -->
    <div class="fio-search-wrap">
      <label class="screen-reader-text" for="fioSearchInput_<?= esc_attr($section_id); ?>">
        <?php esc_html_e('Search shops, suppliers, freelancers', 'flowintoone'); ?>
      </label>
      <input id="fioSearchInput_<?= esc_attr($section_id); ?>" class="fio-search-input"
             type="search" placeholder="<?php esc_attr_e('Search…', 'flowintoone'); ?>" />
    </div>
  </div>

  <!-- NORMAL SCROLLING GRID (no swiper) -->
  <?php if ( $q->have_posts() ) : ?>
    <div id="<?= esc_attr($section_id); ?>" class="fio-shop-cards" aria-roledescription="list">
      <?php $i = 0; while ( $q->have_posts() ) : $q->the_post(); $delay = $i * 100; ?>
        <article <?php post_class('fio-shop-card'); ?>
          data-aos="zoom-in" data-aos-delay="<?= esc_attr($delay); ?>" data-aos-duration="1500"
          data-aos-easing="ease-out">
          <a class="fio-shop-card__thumb" href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
            <?php if (has_post_thumbnail()):
              the_post_thumbnail('shop_card_240x360', ['class'=>'fio-shop-card__img','loading'=>'lazy','decoding'=>'async']);
            else: ?>
              <div class="fio-shop-card__placeholder" aria-hidden="true"></div>
            <?php endif; ?>
          </a>
          <a class="fio-shop-card__title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
          <a class="fio-shop-card__cta" href="<?php the_permalink(); ?>"><?php esc_html_e('View shop','flowintoone'); ?></a>
        </article>
      <?php $i++; endwhile; wp_reset_postdata(); ?>
    </div>
  <?php else: ?>
    <p><?php esc_html_e('No shops found.', 'flowintoone'); ?></p>
  <?php endif; ?>

  <!-- SEARCH RESULTS (infinite scroll) -->
  <div id="fioSearchResults_<?= esc_attr($section_id); ?>" class="fio-search-results" aria-live="polite">
    <div class="fio-results-list" id="fioResultsList_<?= esc_attr($section_id); ?>"></div>
    <div class="fio-results-empty" id="fioResultsEmpty_<?= esc_attr($section_id); ?>" style="display:none;"></div>
    <div class="fio-sentinel" id="fioSentinel_<?= esc_attr($section_id); ?>"></div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
  // --- NO SWIPER: keep references so search logic remains untouched ---
  const sliderEl  = document.getElementById('<?= esc_js($section_id); ?>');

  // Dummy swiper object to satisfy existing search toggles (start/stop no-ops)
  const swiper = { autoplay: { start(){}, stop(){} } };

  // --- SEARCH + INFINITE LOAD (unchanged) ---
  const input      = document.getElementById('fioSearchInput_<?= esc_js($section_id); ?>');
  const wrapResults= document.getElementById('fioSearchResults_<?= esc_js($section_id); ?>');
  const list       = document.getElementById('fioResultsList_<?= esc_js($section_id); ?>');
  const empty      = document.getElementById('fioResultsEmpty_<?= esc_js($section_id); ?>');
  const sentinel   = document.getElementById('fioSentinel_<?= esc_js($section_id); ?>');

  let page = 1, loading = false, hasMore = false, query = '';

  const showSlider = () => {
    sliderEl?.style.setProperty('display','grid'); // show the normal grid
    wrapResults.classList.remove('is-visible');
    swiper.autoplay?.start?.();
  };
  const showResults = () => {
    sliderEl?.style.setProperty('display','none');
    wrapResults.classList.add('is-visible');
    swiper.autoplay?.stop?.();
  };

  function renderHTML(html){ const t = document.createElement('template'); t.innerHTML = html.trim(); return t.content; }

  async function fetchPage() {
    if (loading || !query) return;
    loading = true;
    const form = new FormData();
    form.append('action','my_ajax_search');
    form.append('nonce', (window.MyAjax && MyAjax.nonce) || '');
    form.append('query', query);
    form.append('page', String(page));
    form.append('perPage', (window.MyAjax && MyAjax.perPage) || 8);
    try {
      const res = await fetch((window.MyAjax && MyAjax.ajaxurl) || '/wp-admin/admin-ajax.php',{ method:'POST', body: form });
      const json = await res.json();
      if (json.success) {
        if (page === 1) list.innerHTML = '';
        const frag = renderHTML(json.data.html);
        list.appendChild(frag);
        hasMore = !!json.data.has_more;
        const noResults = !list.children.length;
        empty.style.display = noResults ? 'block' : 'none';
        empty.textContent = noResults ? ('<?php echo esc_js(__('No results found.', 'flowintoone')); ?>') : '';
        page += 1;
      } else {
      
        console.warn(json.data?.message || 'Search error');
      }
    } catch(e){ console.error(e); }
    finally { loading = false; }
  }

  // Debounce input
  let tId = null;
  input.addEventListener('input', () => {
    const val = input.value.trim();
    window.clearTimeout(tId);
    tId = window.setTimeout(() => {
      if (val.length >= ((window.MyAjax && MyAjax.minLength) || 2)) {
        query = val; page = 1; hasMore = true;
        showResults();
        fetchPage();
      } else {
        query = ''; list.innerHTML = ''; hasMore = false;
        empty.style.display = 'none';
        showSlider();
      } 
    }, 250);
  });

  // Infinite scroll for results
  const io = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting && hasMore && !loading && query) {
        fetchPage();
      }
    });
  }, { rootMargin: '400px 0px' });
  io.observe(sentinel);
});
</script>

<?php get_footer(); ?>





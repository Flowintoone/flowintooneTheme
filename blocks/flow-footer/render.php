<?php if ($r = get_field('footer_richtext')): ?>
<section class="fio-footer-note">
  <?php echo wp_kses_post($r); ?>
</section>
<style>
.fio-footer-note{background-color:var(--c-dark,#222);color:var(--c-text-light,#fff);padding:12px}
</style>
<?php endif; ?>
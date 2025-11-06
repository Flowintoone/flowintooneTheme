<?php
$presentation = get_field('presentation_setion');
if (!$presentation) {
    $presentation = get_field('presentation_setion', 'option');
}

function acf_image_url($img, $size = 'full') {
    if (empty($img)) return '';
    if (is_array($img) && !empty($img['url'])) return $img['url'];          
    if (is_numeric($img)) return wp_get_attachment_image_url($img, $size);   
    if (is_string($img)) return $img;                                        
    return '';
}

$cards = [
    [
        'id'            => 'shops-card',
        'image'         => acf_image_url($presentation['img_shop'] ?? null),
        'title'         => 'Shops',
        'button'        => 'Shop',
        'link'          => '/shop',
        'aos-duration'  => '2000',
    ],
    [
        'id'            => 'freelancers-card',
        'image'         => acf_image_url($presentation['img_talents'] ?? null),
        'title'         => 'Freelancers',
        'button'        => 'Freelancer',
        'link'          => '/freelancer',
        'aos-duration'  => '2500',
    ],
    [
        'id'            => 'supplier-card',
        'image'         => acf_image_url($presentation['img_supplier'] ?? null),
        'title'         => 'Suppliers',
        'button'        => 'Supplier',
        'link'          => '/supplier',
        'aos-duration'  => '2300',
    ],
];
?>

<div class="main-categories">
  <p class="main-categories-title">Main categories</p>
  <div class="main-categories-wrapper">
    <?php foreach ($cards as $index => $card): ?>
      <?php $card_classes = 'category-card' . ($index === 1 ? ' offset' : ''); ?>
      <div class="<?php echo esc_attr($card_classes); ?>" data-aos="zoom-in" data-aos-duration="<?php echo esc_attr($card['aos-duration']); ?>">
        <?php if (!empty($card['image'])): ?>
          <img src="<?php echo esc_url($card['image']); ?>" alt="<?php echo esc_attr($card['title']); ?>" />
        <?php endif; ?>
        <a class="text-primary-orange-img" id="<?php echo esc_attr($card['id']); ?>" href="<?php echo esc_url(home_url($card['link'])); ?>">
          <?php echo esc_html($card['button']); ?>
        </a>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php
$contacts = get_field('contact_shops');
if (empty($contacts)) return;
?>
<section class="fio-contacts">
  <h5>Contattaci</h5>
  <ul class="contact-list">
  <?php foreach ($contacts as $row):
    $layout = $row['acf_fc_layout'] ?? '';
    $href=''; $label=''; $icon='';

    switch ($layout) {
      case 'instagram':
        $username = trim($row['instagram'] ?? '');
        $url      = trim($row['instagram_url'] ?? '');
        $href     = $url ?: ($username ? 'https://www.instagram.com/' . ltrim($username,'@') : '');
        $label    = $username ? '@' . ltrim($username,'@') : 'Instagram';
        $icon     = 'fab fa-instagram';
        break;
      case 'facebook':
        $page = trim($row['facebook'] ?? '');
        $url  = trim($row['facebook_url'] ?? $page);
        $href = $url; $label = $page ?: 'Facebook'; $icon='fab fa-facebook';
        break;
      case 'tiktok':
        $handle = trim($row['tiktok'] ?? ''); $url = trim($row['tiktok_url'] ?? '');
        $href = $url ?: ($handle ? 'https://www.tiktok.com/@' . ltrim($handle,'@') : '');
        $label = $handle ? '@'.ltrim($handle,'@') : 'TikTok'; $icon='fab fa-tiktok';
        break;
      case 'email':
        $email = trim($row['email'] ?? '');
        $href  = $email ? 'mailto:' . antispambot($email) : '';
        $label = $email ?: 'Email'; $icon='fas fa-envelope';
        break;
      case 'phone':
      case 'telephone':
      case 'telefono':
        $telRaw = trim($row['telefone_number'] ?? $row['phone'] ?? $row['telephone'] ?? '');
        $tel    = preg_replace('/\s+/', '', $telRaw);
        $href   = $tel ? 'tel:' . esc_attr($tel) : '';
        $label  = $telRaw ?: 'Telefono'; $icon='fas fa-phone';
        break;
    }
    if (!$href) continue;
    $isExternal = (strpos($href,'http') === 0);
    $targetRel  = $isExternal ? ' target="_blank" rel="noopener noreferrer"' : '';
  ?>
    <li class="contact-item">
      <i class="<?php echo esc_attr($icon); ?>"></i>
      <a href="<?php echo esc_url($href); ?>" aria-label="<?php echo esc_attr($label); ?>"<?php echo $targetRel; ?>>
        <span class="contact-text"><?php echo esc_html($label); ?></span>
      </a>
    </li>
  <?php endforeach; ?>
  </ul>
</section>

<style>
.fio-contacts{display:flex;flex-direction:column;align-items:center;text-align:center;padding:50px;gap:15px}
.fio-contacts h5{font-size:x-large}
.contact-list{display:flex;flex-direction:column;gap:12px;list-style:none;margin:0;padding:0}
.contact-list a{text-decoration:none}
</style>

<?php
/* Template Name: Custom Login */
get_header();

if ( is_user_logged_in() ) {
  echo '<p>Sei già loggata. <a href="'.esc_url( wp_logout_url( home_url() ) ).'">Logout</a></p>';
  get_footer(); exit;
}

$error = '';
if ( 'POST' === $_SERVER['REQUEST_METHOD'] && check_admin_referer('fio_login_nonce') ) {
  $creds = [
    'user_login'    => sanitize_text_field($_POST['log'] ?? ''),
    'user_password' => $_POST['pwd'] ?? '',
    'remember'      => !empty($_POST['rememberme']),
  ];
  $user = wp_signon($creds, false);
  if ( is_wp_error($user) ) {
    $error = $user->get_error_message();
  } else {
    wp_safe_redirect( home_url('/') ); exit;
  }
}
?>
<main class="login">
  <?php if ($error) echo '<div class="error">'.wp_kses_post($error).'</div>'; ?>
  <form method="post">
    <label>Username o Email
      <input type="text" name="log" required>
    </label>
    <label>Password
      <input type="password" name="pwd" required>
    </label>
    <label><input type="checkbox" name="rememberme"> Ricordami</label>
    <?php wp_nonce_field('fio_login_nonce'); ?>
    <button type="submit">Entra</button>
  </form>
</main>
<?php get_footer(); ?>



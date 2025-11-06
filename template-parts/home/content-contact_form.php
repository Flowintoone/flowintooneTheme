<div class="contract-form">

  <div class="container-form-text">  
    <video muted autoplay loop>
      <source src="https://www.flowintoone.it/wp-content/uploads/2025/08/We-a-part-of-us-1.mp4" type="video/mp4">
    </video>
  </div>
  <div class="fio-container">
    <p class="fio-heading">Hai altre domande?</p>
    <form id="contact-form" class="fio-contact" method="post" action="<?php echo esc_url( admin_url('admin-post.php') ); ?>">
      <!-- WP required -->
      <input type="hidden" name="action" value="fio_contact_submit">
      <?php if ( function_exists('wp_nonce_field') ) { wp_nonce_field('fio_contact_nonce','fio_contact_nonce_field'); } ?>

      <!-- Honeypot (hidden) -->
      <div class="fio-hp">
        <label for="website">Website</label>
        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
      </div>

      <div class="fio-field">
        <label for="name">Nome *</label>
        <input id="name" name="name" type="text" required autocomplete="name" />
      </div>

      <div class="fio-field">
        <label for="email">Email *</label>
        <input id="email" name="email" type="email" required autocomplete="email" />
      </div>

      <div class="fio-field">
        <label for="subject">Oggetto</label>
        <input id="subject" name="subject" type="text" />
      </div>

      <div class="fio-field">
        <label for="message">Messaggio *</label>
        <textarea id="message" name="message" rows="6" required></textarea>
      </div>

      <div class="fio-consent">
        <label>
          <input type="checkbox" id="consent" name="consent" required>
          I agree to the processing of my data for the purpose of handling this request. *
        </label>
      </div>

      <button type="submit" class="fio-btn">Invia</button>
      <p id="fio-status" class="fio-status" aria-live="polite"></p>
    </form>
  </div>
</div>

<div id="fio-success-modal" class="fio-modal" aria-hidden="true" role="dialog" aria-modal="true">

  <div class="fio-modal__dialog" role="document" tabindex="-1">
    <button class="fio-modal__close" type="button" aria-label="Close" data-fio-close>✕</button>
    <div class="fio-modal__icon" aria-hidden="true">✅</div>
    <h3 class="fio-modal__title">Thanks! Your message has been sent.</h3>
    <p class="fio-modal__text">We’ll get back to you as soon as possible.</p>
    <button class="fio-modal__button" type="button" data-fio-close>Great</button>
  </div>
</div>

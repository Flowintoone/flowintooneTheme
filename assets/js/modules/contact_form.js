
(function () {
  document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('contact-form');
    const status = document.getElementById('fio-status');

    if (!form) return; // il form non è in questa pagina

    form.addEventListener('submit', function (e) {
      // honeypot: se pieno, blocca
      const honeypot = form.querySelector('[name="website"]');
      if (honeypot && honeypot.value.trim() !== '') {
        e.preventDefault();
        if (status) status.textContent = 'Something went wrong. Please try again.';
        return;
      }
      // consenso
      const consent = form.querySelector('#consent');
      if (consent && !consent.checked) {
        e.preventDefault();
        if (status) status.textContent = 'Please accept data processing to continue.';
        return;
      }
      // UX
      if (status) status.textContent = 'Sending...';
      const btn = form.querySelector('.fio-btn');
      if (btn) btn.setAttribute('disabled', 'disabled');
    });
  });
})();

(function () {
  function openModal() {
    const modal = document.getElementById('fio-success-modal');
    if (!modal) return;
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');

    const dialog = modal.querySelector('.fio-modal__dialog');
    if (dialog) dialog.focus(); // assicurati che abbia tabindex="-1"
  }

  function closeModal() {
    const modal = document.getElementById('fio-success-modal');
    if (!modal) return;
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
  }

  document.addEventListener('DOMContentLoaded', function () {
    const url = new URL(window.location.href);
    if (url.searchParams.get('contact') === 'success') {
      openModal();
      url.searchParams.delete('contact');
      const newSearch = url.searchParams.toString();
      window.history.replaceState({}, '', url.pathname + (newSearch ? '?' + newSearch : '') + url.hash);
    }
  });

  document.addEventListener('click', function (e) {
    if (e.target.matches('[data-fio-close]')) closeModal();
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeModal();
  });
})();

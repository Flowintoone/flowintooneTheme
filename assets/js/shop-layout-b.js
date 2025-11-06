document.addEventListener('DOMContentLoaded', () => {
  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  document.querySelectorAll('.js-hero-swiper').forEach((el) => {
    const swiper = new Swiper(el, {
      loop: true,
      centeredSlides: true,
      grabCursor: true,
      slidesPerView: 1.4,
      spaceBetween: 18,
      speed: 600,
      autoplay: prefersReduced ? false : {
        delay: 3000,
        disableOnInteraction: false,
        pauseOnMouseEnter: true,
      },
      pagination: { el: el.querySelector('.main-pagination'), clickable: true },
      navigation: {
        nextEl: el.querySelector('.swiper-button-next'),
        prevEl: el.querySelector('.swiper-button-prev'),
      },
      breakpoints: {
        640:  { slidesPerView: 1.4, spaceBetween: 18 },
        768:  { slidesPerView: 2.1, spaceBetween: 20 },
        1024: { slidesPerView: 3.1, spaceBetween: 22 },
      },
    });

    const io = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (!swiper.autoplay) return;
        if (entry.isIntersecting) swiper.autoplay.start();
        else swiper.autoplay.stop();
      });
    }, { threshold: 0.2 });
    io.observe(el);
  });
});

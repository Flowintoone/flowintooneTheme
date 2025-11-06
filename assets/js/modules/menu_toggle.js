const navMenu = document.getElementById('nav_menu'),
      navToggle = document.getElementById('menu_open'),
      navClose = document.getElementById('menu_close'),
      header = document.getElementById('header');

let isMenuOpen = false; 

if (navToggle) {
  navToggle.addEventListener('click', () => {
    navMenu.classList.add('show-menu');
    header.classList.remove('show-header');
    isMenuOpen = true;
  });
}

if (navClose) {
  navClose.addEventListener('click', () => {
    navMenu.classList.remove('show-menu');
    isMenuOpen = false; 
    shadowHeader();
  });
}

const shadowHeader = () => {
  if (!isMenuOpen) {
    if (window.scrollY >= 50) {
      header.classList.add('show-header');
    } else {
      header.classList.remove('show-header');
    }
  } else {
    header.classList.remove('show-header');
  }
};

window.addEventListener('scroll', shadowHeader);

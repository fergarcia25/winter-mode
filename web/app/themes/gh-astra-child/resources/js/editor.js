import domReady from '@wordpress/dom-ready';

domReady(() => {
  
  const navbar = document.getElementById('mainNavbar');

  if (!navbar) return;

  window.addEventListener('scroll', function () {
    if (window.scrollY > 50) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }
  });






});

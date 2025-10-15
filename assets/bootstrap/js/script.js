// Efek fade in/out saat scroll
function checkFadeElements() {
  const elements = document.querySelectorAll('.fade-in');
  const triggerBottom = window.innerHeight * 0.8;

  elements.forEach(el => {
    const rect = el.getBoundingClientRect();
    const isVisible = rect.top < triggerBottom && rect.bottom > 0;

    if (isVisible) {
      el.classList.add('visible');
    } else {
      el.classList.remove('visible');
    }
  });
}

window.addEventListener('scroll', checkFadeElements);
window.addEventListener('load', checkFadeElements);

// Navbar berubah warna saat discroll
window.addEventListener('scroll', () => {
  const navbar = document.querySelector('.navbar');
  navbar.classList.toggle('scrolled', window.scrollY > 50);
});

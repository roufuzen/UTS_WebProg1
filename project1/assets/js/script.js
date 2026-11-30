// Navbar scroll effect
window.addEventListener('scroll', () => {
  document.querySelector('.site-nav')?.classList.toggle('scrolled', window.scrollY > 40);
});

/**
 * ThinkAI Builder — main.js
 * Core website interactions: Scroll Reveal, Smooth Scroll
 */
document.addEventListener('DOMContentLoaded', () => {
  // 1. Initialize Reveal Observer
  const revealCallback = (entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('revealed');
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      }
    });
  };

  const revealObserver = new IntersectionObserver(revealCallback, {
    root: null,
    rootMargin: '0px 0px -50px 0px',
    threshold: 0.15
  });

  // Watch singular reveal elements
  document.querySelectorAll('[data-reveal]').forEach(el => {
    revealObserver.observe(el);
  });

  // Watch staggered reveal containers
  document.querySelectorAll('[data-reveal-stagger]').forEach(container => {
    revealObserver.observe(container);
  });

  // 2. Smooth Scrolling for internal links
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      e.preventDefault();
      const targetId = this.getAttribute('href');
      if (targetId === '#') return;
      const target = document.querySelector(targetId);
      if (target) {
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  // 3. Header scroll class
  const header = document.querySelector('header');
  if (header) {
    window.addEventListener('scroll', () => {
      if (window.scrollY > 20) {
        header.classList.add('is-scrolled');
      } else {
        header.classList.remove('is-scrolled');
      }
    }, { passive: true });
  }
});
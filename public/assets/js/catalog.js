// Lightweight reveal-on-scroll and small UI interactions
(function () {
  'use strict';

  // Reveal elements when they enter the viewport
  const reveal = () => {
    const els = document.querySelectorAll('.reveal-on-scroll:not(.revealed)');
    if (!('IntersectionObserver' in window)) {
      // Fallback: reveal all
      els.forEach(e => e.classList.add('revealed'));
      return;
    }

    const io = new IntersectionObserver((entries, obs) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('revealed');
          obs.unobserve(entry.target);
        }
      });
    }, {threshold: 0.08});

    els.forEach(e => io.observe(e));
  };

  // Simple button ripple effect
  const addRipple = (btn) => {
    btn.addEventListener('click', function (e) {
      const rect = this.getBoundingClientRect();
      const circle = document.createElement('span');
      const size = Math.max(rect.width, rect.height);
      circle.style.width = circle.style.height = size + 'px';
      circle.style.left = (e.clientX - rect.left - size/2) + 'px';
      circle.style.top = (e.clientY - rect.top - size/2) + 'px';
      circle.className = 'ripple';
      this.appendChild(circle);
      setTimeout(() => circle.remove(), 700);
    });
  };

  // Init on DOM ready
  document.addEventListener('DOMContentLoaded', function () {
    reveal();

    // Attach ripple to CTA buttons
    document.querySelectorAll('.btn').forEach(btn => addRipple(btn));

    // Lazy-ish image reveal: add skeleton class then remove on load
    document.querySelectorAll('.product-card img').forEach(img => {
      const parent = img.closest('.product-card');
      if (parent) parent.classList.add('skeleton');
      if (img.complete) {
        if (parent) parent.classList.remove('skeleton');
      } else {
        img.addEventListener('load', () => {
          if (parent) parent.classList.remove('skeleton');
        });
      }
    });
    // Replace feather icons if available
    if (window.feather && typeof window.feather.replace === 'function') {
      try {
        window.feather.replace();
      } catch (e) {
        // ignore if something fails
        console.warn('feather.replace() failed', e);
      }
    }
  });
})();

/* Minimal ripple style injection so we don't require extra CSS file edits */
(() => {
  const css = `.ripple{position:absolute;border-radius:50%;transform:scale(0);background:rgba(255,255,255,0.35);animation:ripple .7s linear;pointer-events:none;z-index:9}
@keyframes ripple{to{transform:scale(2);opacity:0}}`;
  const s = document.createElement('style'); s.appendChild(document.createTextNode(css));
  document.head.appendChild(s);
})();

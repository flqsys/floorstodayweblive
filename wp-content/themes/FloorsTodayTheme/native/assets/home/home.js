/* Native homepage behaviour (replaces the homepage app's React interactions). Plain JS, no dependencies. */
(function () {
  'use strict';
  var root = document.documentElement;

  /* ---------- Header ---------- */
  function initHeader() {
    var header = document.querySelector('[data-ft-home-header]');
    if (!header) return;
    var slim = header.hasAttribute('data-slim');
    var toggle = header.querySelector('[data-ft-menu-toggle]');
    var menu = document.getElementById('ft-mobile-menu');
    var bar = header.querySelector('[data-ft-menu-bar]');
    var open = false;
    var saved = ['', ''];

    function place() {
      if (menu && slim && bar) menu.style.top = bar.getBoundingClientRect().bottom + 'px';
    }
    function set(v) {
      if (!toggle || !menu) return;
      open = v;
      menu.hidden = !v;
      toggle.setAttribute('aria-expanded', v ? 'true' : 'false');
      var i = toggle.querySelector('[data-ft-menu-icon]'), x = toggle.querySelector('[data-ft-menu-icon-x]');
      if (i) i.hidden = v;
      if (x) x.hidden = !v;
      var label = toggle.querySelector('.sr-only');
      if (label && label.hasAttribute('data-open-label')) label.textContent = v ? label.getAttribute('data-close-label') : label.getAttribute('data-open-label');
      if (slim) {
        // Open: round button turns into the active (blue) style, page behind doesn't scroll.
        toggle.classList.toggle('border-primary', v); toggle.classList.toggle('bg-primary/10', v); toggle.classList.toggle('text-primary', v);
        toggle.classList.toggle('border-gray-300', !v); toggle.classList.toggle('bg-card', !v); toggle.classList.toggle('text-gray-700', !v); toggle.classList.toggle('hover:border-gray-400', !v);
        toggle.style.borderColor = v ? 'var(--primary)' : '#d1d5db';
        if (v) {
          place();
          saved = [root.style.overflow, document.body.style.overflow];
          root.style.overflow = 'hidden';
          document.body.style.overflow = 'hidden';
        } else {
          root.style.overflow = saved[0];
          document.body.style.overflow = saved[1];
        }
      }
    }
    if (toggle) toggle.addEventListener('click', function () { set(!open); });
    header.querySelectorAll('[data-ft-menu-close]').forEach(function (a) { a.addEventListener('click', function () { set(false); }); });
    window.addEventListener('resize', function () { if (open) place(); });

    // On phones the header is fixed with a page offset; the slim header publishes its real height for that offset.
    if (slim && 'ResizeObserver' in window) {
      var upd = function () { if (!open) root.style.setProperty('--ft-mobile-header-h', header.offsetHeight + 'px'); };
      upd();
      new ResizeObserver(upd).observe(header);
    }
    var promo = header.querySelector('[data-ft-promo-bar]');
    if (promo && 'ResizeObserver' in window) {
      var up = function () { root.style.setProperty('--ft-promo-bar-h', promo.offsetHeight + 'px'); };
      up();
      new ResizeObserver(up).observe(promo);
    }
  }

  /* ---------- Hero: on phones every "#estimate" link opens the slide-up form ---------- */
  function initEstimateLinks() {
    var phone = window.matchMedia('(max-width: 639.98px)');
    function opener() { return document.querySelector('[data-ft-home-sheet-open]'); }
    document.addEventListener('click', function (e) {
      if (!phone.matches) return;
      var a = e.target.closest && e.target.closest('a[href]');
      if (!a || !/#estimate$/.test(a.getAttribute('href') || '')) return;
      var b = opener();
      if (!b) return;
      e.preventDefault();
      b.click();
    }, true);
    if (phone.matches && location.hash === '#estimate') {
      var b = opener();
      if (b) setTimeout(function () { b.click(); }, 0);
    }
  }

  function ready(fn) { if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', fn); else fn(); }
  ready(function () {
    initHeader();
    initEstimateLinks();
  });
})();

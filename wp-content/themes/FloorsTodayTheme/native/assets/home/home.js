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
    // Both heights are read first and written after (no read-after-write layout), and the observers use the size
    // they are handed instead of measuring the element again.
    var promo = header.querySelector('[data-ft-promo-bar]');
    var watchHeader = slim && 'ResizeObserver' in window;
    var watchPromo = !!promo && 'ResizeObserver' in window;
    var boxH = function (entry, el) {
      var b = entry && entry.borderBoxSize;
      b = b && (b[0] || b);
      return b && b.blockSize ? Math.round(b.blockSize) : el.offsetHeight;
    };
    var headerH = watchHeader ? header.offsetHeight : 0;
    var promoH = watchPromo ? promo.offsetHeight : 0;
    if (watchHeader && !open) root.style.setProperty('--ft-mobile-header-h', headerH + 'px');
    if (watchPromo) root.style.setProperty('--ft-promo-bar-h', promoH + 'px');
    if (watchHeader) new ResizeObserver(function (es) { if (!open) root.style.setProperty('--ft-mobile-header-h', boxH(es[0], header) + 'px'); }).observe(header);
    if (watchPromo) new ResizeObserver(function (es) { root.style.setProperty('--ft-promo-bar-h', boxH(es[0], promo) + 'px'); }).observe(promo);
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

  /* ---------- Reviews widget: its script goes inside its mount point (it renders next to its own tag) ----------
     It sits far below the fold, so it is only added once its box is within 600px of the screen; the space is
     reserved in home.css, and the site's third-party gate still holds the file until the visitor's first input
     (or 8 s). Browsers without IntersectionObserver add it straight away, as before. */
  function initReviews() {
    var box = document.getElementById('ft-reviews-embed');
    if (!box) return;
    var src = box.getAttribute('data-ft-embed-src'), id = box.getAttribute('data-ft-embed-id') || 'ft-embed-widget';
    if (!src || document.getElementById(id)) return;
    function add() {
      if (document.getElementById(id)) return;
      var sc = document.createElement('script');
      sc.src = src;
      sc.id = id;
      sc.defer = true;
      box.appendChild(sc);
    }
    if (!('IntersectionObserver' in window)) { add(); return; }
    var io = new IntersectionObserver(function (es) {
      if (es.some(function (e) { return e.isIntersecting; })) { io.disconnect(); add(); }
    }, { rootMargin: '600px 0px' });
    io.observe(box);
  }

  /* ---------- Pause the hero's endless animations while they can't be seen ----------
     A class (styled in home.css) pauses the element and its ::before/::after, only while it is off-screen or the
     tab is hidden. Nothing changes while it is visible. */
  function initAnimPause() {
    var els = [].slice.call(document.querySelectorAll('.ft-offer-card, .ft-floor-drift, .ft-floor-light'));
    if (!els.length || !('IntersectionObserver' in window) || !window.Map) return;
    var onScreen = new Map();
    function apply(el) { el.classList.toggle('ft-anim-paused', document.hidden || !onScreen.get(el)); }
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) { onScreen.set(e.target, e.isIntersecting); apply(e.target); });
    });
    els.forEach(function (el) { onScreen.set(el, true); io.observe(el); });
    document.addEventListener('visibilitychange', function () { els.forEach(apply); });
  }

  /* ---------- "#estimate" buttons scroll smoothly to the form (phones open the sheet instead) ---------- */
  function initScrollLinks() {
    document.addEventListener('click', function (e) {
      var a = e.target.closest && e.target.closest('a[data-ft-scroll-estimate]');
      if (!a || window.matchMedia('(max-width: 639.98px)').matches) return;
      var t = document.getElementById('estimate');
      if (!t) return;
      e.preventDefault();
      t.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  }

  /* ---------- Offer details popup ---------- */
  function initOfferModal() {
    var modal = document.querySelector('[data-ft-offer-modal]');
    if (!modal) return;
    // Same as the app: the popup sits on <body>, above everything else.
    document.body.appendChild(modal);
    var prev = null, saved = ['', ''];
    function close() {
      if (modal.hidden) return;
      modal.hidden = true;
      document.body.style.overflow = saved[0];
      document.body.style.paddingRight = saved[1];
      if (prev && prev.focus) prev.focus();
    }
    function open() {
      if (!modal.hidden) return;
      prev = document.activeElement;
      var sb = window.innerWidth - document.documentElement.clientWidth;
      saved = [document.body.style.overflow, document.body.style.paddingRight];
      document.body.style.overflow = 'hidden';
      if (sb > 0) document.body.style.paddingRight = sb + 'px';
      modal.hidden = false;
      var c = modal.querySelector('button[data-ft-offer-close]');
      if (c) c.focus();
    }
    document.addEventListener('click', function (e) {
      if (e.target.closest && e.target.closest('[data-ft-open-offer]')) { e.preventDefault(); open(); }
    });
    modal.addEventListener('mousedown', function (e) { if (e.target === modal) close(); });
    modal.querySelectorAll('[data-ft-offer-close]').forEach(function (b) { b.addEventListener('click', close); });
    window.addEventListener('ft:open-offer-details', open);
    document.addEventListener('keydown', function (e) {
      if (modal.hidden) return;
      if (e.key === 'Escape') { close(); return; }
      if (e.key !== 'Tab') return;
      var f = [].slice.call(modal.querySelectorAll('a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])'));
      if (!f.length) return;
      if (e.shiftKey && document.activeElement === f[0]) { e.preventDefault(); f[f.length - 1].focus(); }
      else if (!e.shiftKey && document.activeElement === f[f.length - 1]) { e.preventDefault(); f[0].focus(); }
    });
  }

  function ready(fn) { if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', fn); else fn(); }
  ready(function () {
    initHeader();
    initEstimateLinks();
    initReviews();
    initScrollLinks();
    initOfferModal();
    initAnimPause();
  });
})();

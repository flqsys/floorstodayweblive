/*
 * Floors Today Areas - shared script for /areas/ and /areas/{city}/.
 * Postal code checks use the router map printed on the page (window.FT_AREAS.router),
 * with the REST route /wp-json/ft-areas/v1/lookup as a fallback.
 */
(function () {
  'use strict';

  var CFG = window.FT_AREAS || {};
  var root = document.querySelector('[data-ft-areas]');
  if (!root) return;

  var ROUTER = CFG.router || null;
  var CURRENT = CFG.citySlug || '';
  var PHONE = CFG.phone || '(888) 772-7848';
  var FSA_RE = /^[ABCEGHJ-NPRSTVXY][0-9][ABCEGHJ-NPRSTV-Z]$/;
  var FULL_RE = /^([ABCEGHJ-NPRSTVXY][0-9][ABCEGHJ-NPRSTV-Z])[0-9][ABCEGHJ-NPRSTV-Z][0-9]$/;

  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }
  function tel(p) {
    var d = String(p).replace(/\D/g, '');
    if (d.length === 10) d = '1' + d;
    return 'tel:+' + d;
  }

  /* ---------------- Postal codes ---------------- */

  function parsePostal(raw) {
    var clean = String(raw || '').toUpperCase().replace(/[\s\-]+/g, '');
    if (!clean) return { status: 'empty' };
    if (clean.length === 3 && FSA_RE.test(clean)) return { status: 'valid', fsa: clean, display: clean };
    var m = FULL_RE.exec(clean);
    if (m) return { status: 'valid', fsa: m[1], display: clean.slice(0, 3) + ' ' + clean.slice(3) };
    return { status: 'invalid' };
  }

  /* Same rules as ft_areas_lookup() in router.php. */
  function lookupLocal(raw) {
    var p = parsePostal(raw);
    if (p.status !== 'valid') return p;
    var hit = ROUTER.fsa[p.fsa] || ROUTER.prefix[p.fsa.slice(0, 2)] || null;
    var out = { status: 'valid', postal: p.display, fsa: p.fsa, ontario: /^[KLMNP]/.test(p.fsa), covered: false, relation: 'none', match: null };
    if (!hit) return out;
    var c = ROUTER.cities[hit[0]];
    out.covered = true;
    out.match = { city: c.name, slug: c.slug, url: c.url, hasPage: !!c.page, neighbourhood: hit[1] || '', regionLabel: c.regionLabel };
    if (CURRENT && c.slug === CURRENT && c.page) out.relation = 'same';
    else if (c.page && c.url) out.relation = 'other_page';
    else out.relation = 'no_page';
    return out;
  }

  function lookup(raw) {
    if (ROUTER && ROUTER.cities) return Promise.resolve(lookupLocal(raw));
    var url = CFG.lookupUrl + (CFG.lookupUrl.indexOf('?') === -1 ? '?' : '&') + 'postal=' + encodeURIComponent(raw) + (CURRENT ? '&city=' + encodeURIComponent(CURRENT) : '');
    return fetch(url, { credentials: 'same-origin' }).then(function (r) { return r.json(); });
  }

  /* ---------------- Estimate form (the site's booking form, [floors_booking_form_light]) ---------------- */

  var card = root.querySelector('[data-ft-estimate]');
  var form = card ? card.querySelector('form') : null;

  function formField(name) { return form && form.elements ? form.elements[name] : null; }

  function visible(el) { return !!(el && el.offsetParent !== null); }

  function goToForm(focusPostal) {
    if (!card) return;
    card.scrollIntoView({ behavior: 'smooth', block: 'start' });
    if (focusPostal) {
      var f = formField('postalCode');
      if (visible(f)) setTimeout(function () { f.focus({ preventScroll: true }); }, 450);
    }
  }

  /* Fill the booking form from a checker result: postal code and city. */
  function setValue(el, value) {
    if (!el || !value) return;
    el.value = value;
    el.dispatchEvent(new Event('input', { bubbles: true }));
  }

  function prefill(postal, cityName) {
    if (!form) return;
    if (postal) setValue(formField('postalCode'), postal);
    if (cityName) setValue(formField('city'), cityName);
  }


  root.querySelectorAll('[data-ft-to-form]').forEach(function (a) {
    a.addEventListener('click', function (e) { e.preventDefault(); goToForm(true); });
  });

  /* Hub: cities without their own page open the form with that community chosen. */
  root.querySelectorAll('[data-ft-book-city]').forEach(function (b) {
    b.addEventListener('click', function () { prefill('', b.getAttribute('data-ft-book-city')); goToForm(true); });
  });

  /* ---------------- Hub: region tabs and city search ---------------- */

  var cardList = root.querySelector('[data-ft-cards]');
  if (cardList) {
    var cards = cardList.querySelectorAll('[data-ft-card]');
    var findInput = root.querySelector('[data-ft-find]');
    var emptyMsg = root.querySelector('[data-ft-cards-empty]');
    var region = 'all';
    var applyFilter = function () {
      var q = findInput ? findInput.value.trim().toLowerCase() : '';
      // A postal code (K1P, K1P 5G4) matches the card whose codes cover it; anything else matches the city name.
      var compact = q.replace(/\s+/g, '').toUpperCase();
      var fsa = /^[A-Z]\d[A-Z]/.test(compact) ? compact.slice(0, 3) : '';
      var shown = 0;
      var last = null;
      Array.prototype.forEach.call(cards, function (c) {
        var codes = ' ' + (c.getAttribute('data-codes') || '') + ' ';
        var hit = !q || c.getAttribute('data-name').indexOf(q) !== -1 ||
          (fsa ? (codes.indexOf(' ' + fsa + ' ') !== -1 || codes.indexOf(' ' + fsa.slice(0, 2) + ' ') !== -1) : false);
        var ok = (region === 'all' || c.getAttribute('data-region') === region) && hit;
        c.hidden = !ok;
        c.classList.remove('is-last-odd');
        if (ok) { shown++; last = c; }
      });
      // Phones show 2 cards per row: an odd last card spans the full row.
      if (last && shown % 2 === 1) last.classList.add('is-last-odd');
      if (emptyMsg) emptyMsg.hidden = shown > 0;
    };
    root.querySelectorAll('[data-ft-tab]').forEach(function (tab) {
      tab.addEventListener('click', function () {
        region = tab.getAttribute('data-ft-tab');
        root.querySelectorAll('[data-ft-tab]').forEach(function (t) {
          t.classList.toggle('is-active', t === tab);
          t.setAttribute('aria-pressed', t === tab ? 'true' : 'false');
        });
        applyFilter();
      });
    });
    if (findInput) findInput.addEventListener('input', applyFilter);
    applyFilter();
  }

  /* ---------------- Postal code checker ---------------- */

  function resultHtml(r) {
    var phoneLink = '<a href="' + esc(tel(PHONE)) + '">' + esc(PHONE) + '</a>';
    var hub = '<a href="' + esc(CFG.hubUrl || '/areas/') + '">all Ontario service areas</a>';
    if (r.status === 'empty') return box('error', '', 'Please enter your postal code (for example K1P 5G4, or just K1P).');
    if (r.status !== 'valid') return box('error', '', 'That doesn’t look like a Canadian postal code. Use the format A1A 1A1, or the first 3 characters.');

    var bookBtn = '<button type="button" class="ft-lp__btn ft-lp__btn--red" data-ft-result-book>Book my free estimate</button>';
    var m = r.match;
    if (!r.covered) {
      var outside = r.ontario
        ? esc(r.postal) + ' is outside the areas we list. Call ' + phoneLink + ' with your postal code and we’ll check whether we can visit.'
        : esc(r.postal) + ' is outside Ontario. Floors Today visits homes in Ontario only.';
      return box('info', 'Not in our listed areas', outside + (CURRENT ? ' You can also see ' + hub + '.' : ''));
    }
    var place = m.neighbourhood ? esc(m.neighbourhood) + ', ' + esc(m.city) : esc(m.city);
    if (r.relation === 'same') {
      return box('ok', 'Yes, we visit ' + place, esc(r.postal) + ' is in our ' + esc(m.city) + ' area. A specialist can bring samples to your home by appointment.', bookBtn);
    }
    if (r.relation === 'other_page') {
      var go = '<a class="ft-lp__btn ft-lp__btn--navy" href="' + esc(m.url) + '">See flooring in ' + esc(m.city) + '</a>';
      var intro = CURRENT ? esc(r.postal) + ' is in ' + place + ', not ' + esc(CFG.cityName) + '. We visit homes there too.' : esc(r.postal) + ' is in ' + place + '. We visit homes there by appointment.';
      return box('ok', 'Yes, we visit ' + esc(m.city), intro, go + bookBtn);
    }
    return box('ok', 'Yes, we visit ' + esc(m.city), esc(r.postal) + ' is in ' + esc(m.city) + '. Book your free in-home estimate and we’ll confirm a time with you.', bookBtn);
  }

  function box(kind, title, text, actions) {
    return '<div class="ft-lp__result ft-lp__result--' + kind + '">' +
      (title ? '<strong class="ft-lp__result-title">' + title + '</strong>' : '') +
      '<span>' + text + '</span>' +
      (actions ? '<div class="ft-lp__result-actions">' + actions + '</div>' : '') +
      '</div>';
  }

  root.querySelectorAll('[data-ft-checker]').forEach(function (checker) {
    var cform = checker.querySelector('[data-ft-checker-form]');
    var input = cform.elements.postal;
    var out = checker.querySelector('[data-ft-checker-result]');
    var last = null;

    cform.addEventListener('submit', function (e) {
      e.preventDefault();
      root.querySelectorAll('[data-ft-hood]').forEach(function (h) { h.classList.remove('is-active'); });
      lookup(input.value).then(function (r) {
        last = r;
        out.innerHTML = resultHtml(r);
        if (r.covered && (r.relation === 'same' || r.relation === 'no_page')) {
          prefill(r.postal, r.match.city);
        }
        if (r.relation === 'same' && r.match.neighbourhood) {
          root.querySelectorAll('[data-ft-hood]').forEach(function (h) {
            h.classList.toggle('is-active', h.getAttribute('data-ft-hood') === r.match.neighbourhood);
          });
        }
      }).catch(function () {
        out.innerHTML = box('info', '', 'We couldn’t check that just now. Call <a href="' + esc(tel(PHONE)) + '">' + esc(PHONE) + '</a> and we’ll check for you.');
      });
    });

    out.addEventListener('click', function (e) {
      if (!e.target.closest('[data-ft-result-book]')) return;
      if (last && last.status === 'valid') prefill(last.postal, last.match ? last.match.city : '');
      goToForm(false);
    });
  });

  /* Neighbourhood buttons on a city page */
  var hoodOut = root.querySelector('[data-ft-checker-result]');
  root.querySelectorAll('[data-ft-hood]').forEach(function (h) {
    h.addEventListener('click', function () {
      root.querySelectorAll('[data-ft-hood]').forEach(function (x) { x.classList.toggle('is-active', x === h); });
      if (!hoodOut) return;
      var codes = h.getAttribute('data-ft-hood-codes');
      hoodOut.innerHTML = box('ok', 'Yes, we visit ' + esc(h.getAttribute('data-ft-hood')),
        'Shop-at-home visits by appointment' + (codes ? ' for postal codes starting ' + esc(codes) : '') + '.',
        '<button type="button" class="ft-lp__btn ft-lp__btn--red" data-ft-result-book>Book my free estimate</button>');
    });
  });

  /* ---------------- FAQ accordion ---------------- */

  root.querySelectorAll('[data-ft-accordion]').forEach(function (acc) {
    acc.addEventListener('click', function (e) {
      var q = e.target.closest('.ft-lp__faq-q');
      if (!q) return;
      var item = q.closest('.ft-lp__faq');
      var open = !item.classList.contains('is-open');
      item.classList.toggle('is-open', open);
      q.setAttribute('aria-expanded', open ? 'true' : 'false');
      var panel = document.getElementById(q.getAttribute('aria-controls'));
      if (panel) panel.hidden = !open;
    });
  });

  /* ---------------- Coupon form ---------------- */

  root.querySelectorAll('[data-ft-coupon-form]').forEach(function (cf) {
    var msg = cf.querySelector('[data-ft-coupon-msg]');
    var btn = cf.querySelector('button[type=submit]');
    var setMsg = function (text, ok) { msg.textContent = text; msg.className = 'ft-lp__coupon-msg ' + (ok ? 'is-ok' : 'is-error'); };

    cf.addEventListener('submit', function (e) {
      e.preventDefault();
      var name = cf.elements.name.value.trim();
      var email = cf.elements.email.value.trim();
      var phone = cf.elements.phone.value.replace(/\D/g, '').replace(/^1(?=\d{10}$)/, '');
      if (!name) return setMsg('Please enter your full name.', false);
      if (phone.length !== 10) return setMsg('Please enter a 10-digit phone number.', false);
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email)) return setMsg('Please enter a valid email address.', false);
      if (!cf.elements.consent.checked) return setMsg('Please check the box to receive your coupon.', false);

      var city = cf.getAttribute('data-city') || '';
      var a = window.ftGetAttribution ? window.ftGetAttribution() : {};
      btn.disabled = true;
      fetch(CFG.couponUrl, {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          name: name, email: email, phone: phone, city: city,
          source: (CFG.couponSource || 'Areas page coupon form') + (city ? ' (' + city + ')' : ''),
          pageUrl: window.location.href, referrerUrl: document.referrer || '',
          utmSource: a.utmSource || new URL(window.location.href).searchParams.get('utm_source') || '',
          trafficSource: a.trafficSource || '',
          hp: cf.elements.hp.value
        })
      }).then(function (res) {
        return res.json().catch(function () { return null; }).then(function (data) {
          if (!res.ok) throw new Error(data && data.message ? data.message : 'We could not sign you up.');
        });
      }).then(function () {
        cf.reset();
        setMsg('Thank you. Your coupon is on its way to your inbox.', true);
      }).catch(function (err) {
        setMsg(((err && err.message) || 'We could not sign you up.') + ' Please try again.', false);
      }).then(function () { btn.disabled = false; });
    });
  });

  /* ---------------- Phone hero title: two lines, shrink to fit ---------------- */

  var h1 = root.querySelector('.ft-lp__hero h1');
  if (h1 && h1.querySelector('.ft-lp__hl')) {
    h1.classList.add('ft-lp__h1-fit');
    var phone = window.matchMedia('(max-width: 640px)');
    var fitH1 = function () {
      h1.style.fontSize = '';
      if (!phone.matches) return;
      var size = parseFloat(window.getComputedStyle(h1).fontSize);
      while (size > 20 && h1.scrollWidth > h1.clientWidth + 1) {
        size -= 1;
        h1.style.fontSize = size + 'px';
      }
    };
    fitH1();
    window.addEventListener('resize', fitH1);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(fitH1);
  }

  /* ---------------- Phone action bar ---------------- */

  var bar = root.querySelector('[data-ft-mobile-bar]');
  var hero = root.querySelector('.ft-lp__hero');
  if (bar && hero && 'IntersectionObserver' in window) {
    var heroGone = false, formSeen = false, couponSeen = false;
    var update = function () { bar.classList.toggle('is-visible', heroGone && !formSeen && !couponSeen); };
    new IntersectionObserver(function (en) { heroGone = !en[0].isIntersecting; update(); }).observe(hero);
    if (card) new IntersectionObserver(function (en) { formSeen = en[0].isIntersecting; update(); }).observe(card);
    var coupon = root.querySelector('.ft-lp__coupon');
    if (coupon) new IntersectionObserver(function (en) { couponSeen = en[0].isIntersecting; update(); }).observe(coupon);
  }
})();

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

  /* ---------------- Estimate form ---------------- */

  var card = root.querySelector('[data-ft-estimate]');
  var form = card ? card.querySelector('[data-ft-estimate-form]') : null;

  function formField(name) { return form ? form.elements[name] : null; }

  function goToForm(focusPostal) {
    if (!card) return;
    card.scrollIntoView({ behavior: 'smooth', block: 'start' });
    if (focusPostal) {
      var f = formField('postalCode');
      if (f && !f.closest('[hidden]')) setTimeout(function () { f.focus({ preventScroll: true }); }, 450);
    }
  }

  /* Fill the form from a checker result: postal code, and on the hub the community. */
  function prefill(postal, cityName) {
    if (!form) return;
    if (postal && formField('postalCode')) formField('postalCode').value = postal;
    var community = form.querySelector('[data-ft-community]');
    if (community && cityName) {
      var found = false;
      Array.prototype.forEach.call(community.options, function (o) {
        if (!found && o.value.toLowerCase() === cityName.toLowerCase()) { community.value = o.value; found = true; }
      });
    }
  }

  if (form) {
    var stepLabel = card.querySelector('[data-ft-step-label]');
    var steps = card.querySelectorAll('[data-ft-step]');
    var step1Err = card.querySelector('[data-ft-step1-error]');
    var formErr = card.querySelector('[data-ft-form-error]');
    var submitBtn = card.querySelector('[data-ft-submit]');
    var pending = false;

    var showStep = function (n) {
      Array.prototype.forEach.call(steps, function (s) {
        var on = s.getAttribute('data-ft-step') === String(n);
        s.hidden = !on;
        s.classList.toggle('is-active', on);
      });
      if (stepLabel) stepLabel.textContent = n === 3 ? 'Request sent' : 'Step ' + n + ' of 3';
      var first = card.querySelector('[data-ft-step="' + n + '"] input:not([type=hidden]), [data-ft-step="' + n + '"]');
      if (n === 3) {
        form.hidden = true;
        var done = card.querySelector('[data-ft-step="3"]');
        if (done) done.focus({ preventScroll: true });
      } else if (n === 2 && first && first.focus) {
        first.focus({ preventScroll: true });
      }
    };

    var showError = function (el, msg) {
      if (!el) return;
      el.innerHTML = msg;
      el.hidden = !msg;
    };

    card.querySelectorAll('[data-ft-choice]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        card.querySelectorAll('[data-ft-choice]').forEach(function (b) {
          b.classList.toggle('is-active', b === btn);
          b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
        });
        formField('flooringType').value = btn.getAttribute('data-ft-choice');
      });
    });

    card.querySelector('[data-ft-next]').addEventListener('click', function () {
      var postal = formField('postalCode');
      var p = parsePostal(postal.value);
      postal.classList.toggle('is-invalid', p.status !== 'valid');
      if (p.status !== 'valid') {
        showError(step1Err, p.status === 'empty' ? 'Please enter the postal code of the home.' : 'Please check the postal code. Use the format A1A 1A1.');
        postal.focus();
        return;
      }
      postal.value = p.display;
      showError(step1Err, '');
      // On the hub, fill the community from the postal code when it was left empty.
      var community = form.querySelector('[data-ft-community]');
      if (community && !community.value && ROUTER) {
        var r = lookupLocal(p.display);
        if (r.match) prefill('', r.match.city);
      }
      showStep(2);
    });

    card.querySelector('[data-ft-back]').addEventListener('click', function () { showStep(1); });

    var validate = function () {
      var name = formField('fullName').value.trim();
      var phone = formField('phone').value.replace(/\D/g, '').replace(/^1(?=\d{10}$)/, '');
      var email = formField('email').value.trim();
      var bad = [];
      formField('fullName').classList.toggle('is-invalid', name.split(/\s+/).filter(Boolean).length < 2);
      if (name.split(/\s+/).filter(Boolean).length < 2) bad.push('your first and last name');
      formField('phone').classList.toggle('is-invalid', phone.length !== 10);
      if (phone.length !== 10) bad.push('a 10-digit phone number');
      var emailOk = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email);
      formField('email').classList.toggle('is-invalid', !emailOk);
      if (!emailOk) bad.push('a valid email');
      var msgs = [];
      if (bad.length) msgs.push('Please enter ' + bad.join(', ') + '.');
      var consentsOk = ['privacyConsent', 'smsConsent', 'emailConsent'].every(function (k) { return formField(k).checked; });
      if (!consentsOk) msgs.push('Please check all three boxes to continue.');
      return { ok: !msgs.length, msg: msgs.join(' '), phone: phone };
    };

    var attribution = function () {
      var url = new URL(window.location.href);
      var a = window.ftGetAttribution ? window.ftGetAttribution() : {};
      var refHost = a.referrerHost || '';
      if (!refHost && document.referrer) { try { refHost = new URL(document.referrer).hostname.replace(/^www\./, ''); } catch (x) {} }
      var utmSource = a.utmSource || url.searchParams.get('hello_social') || url.searchParams.get('utm_source') || '';
      return {
        trafficSource: a.trafficSource || utmSource || refHost || 'Direct',
        referrerUrl: a.referrerUrl || document.referrer || '',
        utmSource: utmSource,
        utmMedium: a.utmMedium || url.searchParams.get('utm_medium') || '',
        utmCampaign: a.utmCampaign || url.searchParams.get('utm_campaign') || '',
        utmContent: a.utmContent || url.searchParams.get('utm_content') || '',
        utmTerm: a.utmTerm || url.searchParams.get('utm_term') || ''
      };
    };

    form.addEventListener('submit', function (ev) {
      ev.preventDefault();
      if (pending) return;
      var v = validate();
      if (!v.ok) { showError(formErr, esc(v.msg)); return; }
      showError(formErr, '');

      var fixedCity = formField('city').value;
      var community = form.querySelector('[data-ft-community]');
      var cityName = fixedCity || (community ? community.value : '');
      var postal = formField('postalCode').value;
      if (!cityName && ROUTER) {
        var r = lookupLocal(postal);
        if (r.match) cityName = r.match.city;
      }

      var payload = {
        fullName: formField('fullName').value.trim(),
        email: formField('email').value.trim(),
        phone: '+1 ' + v.phone,
        city: cityName === 'Other Ontario' ? '' : cityName,
        province: 'ON',
        postalCode: postal,
        address: [cityName === 'Other Ontario' ? '' : cityName, 'ON', postal, 'Canada'].filter(Boolean).join(', '),
        flooringType: formField('flooringType').value,
        propertyType: formField('propertyType').value,
        startTime: formField('startTime').value,
        message: formField('message').value.trim(),
        source: (CFG.leadSource || 'Areas page estimate form') + (CFG.cityName ? ' (' + CFG.cityName + ')' : ' (Areas hub)'),
        pageUrl: window.location.href,
        devicePlatform: /Mobi|Android|iPhone|iPad/i.test(navigator.userAgent) ? 'Mobile / Tablet' : 'Desktop',
        privacyConsent: formField('privacyConsent').checked,
        smsConsent: formField('smsConsent').checked,
        emailConsent: formField('emailConsent').checked,
        ftInboxTrap: formField('ftInboxTrap').value
      };
      var attr = attribution();
      Object.keys(attr).forEach(function (k) { payload[k] = attr[k]; });

      pending = true;
      submitBtn.disabled = true;
      var label = submitBtn.textContent;
      submitBtn.textContent = 'Sending…';

      fetch(CFG.leadUrl, {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      }).then(function (res) {
        return res.json().catch(function () { return null; }).then(function (data) {
          if (!res.ok) throw new Error(data && data.message ? data.message : 'We could not send your request.');
          return data;
        });
      }).then(function () {
        var title = card.querySelector('[data-ft-done-title]');
        if (title) title.textContent = 'Thank you, ' + payload.fullName.split(/\s+/)[0] + '. Your request is in.';
        showStep(3);
        if (window.XDTrack && window.XDTrack.lead) {
          window.XDTrack.lead({ formId: 'areas_estimate_form', formName: 'Areas Estimate Form', flooringType: payload.flooringType, leadSource: attr.trafficSource, utmSource: attr.utmSource });
        }
      }).catch(function (err) {
        showError(formErr, esc((err && err.message) || 'We could not send your request.') + ' Please try again, or call <a href="' + esc(tel(PHONE)) + '">' + esc(PHONE) + '</a>.');
        submitBtn.disabled = false;
        submitBtn.textContent = label;
      }).then(function () { pending = false; });
    });
  }

  root.querySelectorAll('[data-ft-to-form]').forEach(function (a) {
    a.addEventListener('click', function (e) { e.preventDefault(); goToForm(true); });
  });

  /* Hub: cities without their own page open the form with that community chosen. */
  root.querySelectorAll('[data-ft-book-city]').forEach(function (b) {
    b.addEventListener('click', function () { prefill('', b.getAttribute('data-ft-book-city')); goToForm(true); });
  });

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

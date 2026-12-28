/* ABI LAW FIRM, site behaviour: menu, popup, enquiry forms, conversion tracking
   v2 (Dec 2026): adds lead source tagging so the CRM can tell NRI USA from NRI Retarget.
   Same file works on both landing pages; it detects which page it is on by domain. */
(function () {
  var S = window.SITE || {};
  var track = function (sendTo) {
    if (S.live && typeof gtag === 'function') gtag('event', 'conversion', { send_to: sendTo, transport_type: 'beacon' });
  };

  // ---- Lead source tagging ----------------------------------------------
  // landing.  -> NRI USA campaign (Ref: US)
  // landing1. -> NRI Retarget campaign (Ref: RT)
  var host = location.hostname;
  var REF = /^landing1\./.test(host) ? 'RT' : (/^landing\./.test(host) ? 'US' : 'WEB');
  var SOURCE = REF === 'RT' ? 'NRI Retarget' : (REF === 'US' ? 'NRI USA' : 'Website');

  // Keep the Google click id (gclid) for 90 days so real leads can be uploaded back to Google Ads.
  var params = new URLSearchParams(location.search);
  var store = function (k, v) { try { localStorage.setItem(k, JSON.stringify({ v: v, t: Date.now() })); } catch (e) {} };
  var read = function (k) {
    try {
      var o = JSON.parse(localStorage.getItem(k) || 'null');
      if (o && Date.now() - o.t < 90 * 864e5) return o.v;
    } catch (e) {}
    return '';
  };
  ['gclid', 'gbraid', 'wbraid', 'utm_source', 'utm_campaign', 'utm_term'].forEach(function (k) {
    if (params.get(k)) store('abi_' + k, params.get(k));
  });
  var clickId = read('abi_gclid') || read('abi_gbraid') || read('abi_wbraid');
  var fromAd = !!clickId;

  // Add the Ref code to every WhatsApp message, e.g. "... in Tamil Nadu. (Ref: US)"
  document.querySelectorAll('a[href*="whatsapp.com"], a[href*="wa.me"]').forEach(function (a) {
    try {
      var u = new URL(a.href);
      var t = u.searchParams.get('text') || '';
      if (t.indexOf('(Ref:') === -1) {
        u.searchParams.set('text', (t ? t + ' ' : '') + '(Ref: ' + REF + (fromAd ? '-AD' : '') + ')');
        a.href = u.toString();
      }
    } catch (e) {}
  });

  // Google Ads conversions on call & WhatsApp clicks (the link still opens normally)
  document.querySelectorAll('a[href^="tel:"]').forEach(function (a) { a.addEventListener('click', function () { track(S.convCall); }); });
  document.querySelectorAll('a[href*="whatsapp.com"], a[href*="wa.me"]').forEach(function (a) { a.addEventListener('click', function () { track(S.convWa); }); });

  // Mobile menu
  var menu = document.getElementById('menu');
  var burger = document.querySelector('.burger');
  if (burger) burger.addEventListener('click', function () {
    var open = menu.classList.toggle('show');
    burger.setAttribute('aria-expanded', open);
  });
  document.querySelectorAll('.sub-toggle').forEach(function (b) {
    b.addEventListener('click', function () {
      var li = b.parentElement, open = li.classList.toggle('open');
      b.setAttribute('aria-expanded', open);
    });
  });
  document.querySelectorAll('#menu a').forEach(function (a) {
    a.addEventListener('click', function () { menu.classList.remove('show'); });
  });

  // Popup form: once per session, after 15 seconds
  var popup = document.getElementById('popup');
  if (popup) {
    var close = function () { popup.classList.remove('open'); };
    popup.addEventListener('click', function (e) { if (e.target === popup) close(); });
    popup.querySelector('.x').addEventListener('click', close);
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
    setTimeout(function () {
      var shown = false;
      try { shown = sessionStorage.getItem('popupShown'); sessionStorage.setItem('popupShown', '1'); } catch (e) {}
      if (!shown) popup.classList.add('open');
    }, 15000);
    // Any "#contact" link on a page without an inline form opens the popup
    if (!document.getElementById('contact')) {
      document.querySelectorAll('a[href="#contact"]').forEach(function (a) {
        a.addEventListener('click', function (e) { e.preventDefault(); popup.classList.add('open'); });
      });
    }
  }

  // Service buttons ("Discuss your divorce case" etc.): pre-select that service in every form,
  // then let the link scroll to the form as normal
  document.querySelectorAll('a[data-service]').forEach(function (a) {
    a.addEventListener('click', function () {
      var svc = a.getAttribute('data-service');
      document.querySelectorAll('.lead-form select[name="matter"]').forEach(function (sel) { sel.value = svc; });
      var form = document.querySelector('#contact .lead-form');
      if (form) setTimeout(function () { try { form.querySelector('[name="name"]').focus({ preventScroll: true }); } catch (e) {} }, 400);
    });
  });

  // Enquiry forms
  document.querySelectorAll('.lead-form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      form.querySelectorAll('.err').forEach(function (el) { el.textContent = ''; });
      form.querySelectorAll('input, select').forEach(function (el) { el.style.borderColor = ''; });

      var btn = form.querySelector('button[type="submit"]');
      var label = btn.textContent;
      btn.disabled = true; btn.textContent = 'Submitting...';

      var data = new FormData(form);
      // Source tag travels in the existing "page" field so it shows in the enquiry
      // without any server change, plus separate fields for future use.
      data.append('page', location.pathname + ' | ' + host + ' | Ref: ' + REF + (fromAd ? '-AD' : '') + (clickId ? ' | gclid: ' + clickId : ''));
      data.append('source', SOURCE);
      data.append('ref', REF);
      data.append('gclid', clickId);
      data.append('utm_campaign', read('abi_utm_campaign'));
      data.append('utm_term', read('abi_utm_term'));

      fetch('/ajax/contact-enquiry.php', { method: 'POST', body: data })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (res.status === 'success') { window.location = '/thank-you'; return; }   // Google Ads counts the lead from this page visit
          if (res.errors) {
            Object.keys(res.errors).forEach(function (f) {
              var input = form.querySelector('[name="' + f + '"]');
              if (input) {
                input.style.borderColor = '#d33';
                var err = input.parentElement.querySelector('.err');
                if (err) err.textContent = res.errors[f];
              }
            });
          } else if (res.message) { alert(res.message); }
          btn.disabled = false; btn.textContent = label;
        })
        .catch(function () {
          alert('Sorry, your enquiry could not be sent. Please try again or call us on ' + S.phone + '.');
          btn.disabled = false; btn.textContent = label;
        });
    });
  });
})();

/* Time-zone helper: shows our office hours (Mon–Sat, 9 am – 8 pm IST = 03:30–14:30 UTC) in the visitor's own time. */
(function () {
  try {
    var els = document.querySelectorAll('[data-tz-local]');
    if (!els.length) return;
    var tz = (Intl.DateTimeFormat().resolvedOptions().timeZone || '');
    if (tz === 'Asia/Kolkata' || tz === 'Asia/Calcutta') return;
    var now = new Date();
    var start = new Date(Date.UTC(now.getUTCFullYear(), now.getUTCMonth(), now.getUTCDate(), 3, 30));
    var end = new Date(Date.UTC(now.getUTCFullYear(), now.getUTCMonth(), now.getUTCDate(), 14, 30));
    var f = { hour: 'numeric', minute: '2-digit' };
    var range = start.toLocaleTimeString([], f) + ' – ' + end.toLocaleTimeString([], f);
    var place = tz ? ' (' + tz.split('/').pop().replace(/_/g, ' ') + ')' : '';
    els.forEach(function (el) {
      el.textContent = 'That is ';
      var b = document.createElement('strong');
      b.textContent = range + ' your time' + place;
      el.appendChild(b);
      el.appendChild(document.createTextNode('. Early or late calls can be arranged.'));
    });
  } catch (e) {}
})();

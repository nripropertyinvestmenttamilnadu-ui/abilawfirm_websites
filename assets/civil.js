/* civil.abilawfirm.in page script: conversions, menu, popup, service buttons, enquiry form */
(function () {
  var S = window.SITE || {};
  var fire = function (params) { if (S.live && typeof gtag === 'function') gtag('event', 'conversion', params); };

  // Google Ads conversions on call & WhatsApp clicks (link still opens normally). Same codes as before.
  document.querySelectorAll('a[href^="tel:"]').forEach(function (a) {
    a.addEventListener('click', function () { fire({ send_to: S.convCall, transport_type: 'beacon' }); });
  });
  document.querySelectorAll('a[href*="whatsapp.com"]').forEach(function (a) {
    a.addEventListener('click', function () { fire({ send_to: S.convWa, transport_type: 'beacon' }); });
  });
  // "Get directions" clicks: a GA4 event (not a Google Ads conversion)
  document.querySelectorAll('a[data-directions]').forEach(function (a) {
    a.addEventListener('click', function () {
      if (S.live && typeof gtag === 'function') gtag('event', 'get_directions', { transport_type: 'beacon' });
    });
  });

  // Mobile menu
  var menu = document.getElementById('menu'), burger = document.querySelector('.burger');
  if (burger) burger.addEventListener('click', function () {
    burger.setAttribute('aria-expanded', menu.classList.toggle('show'));
  });
  document.querySelectorAll('#menu a').forEach(function (a) {
    a.addEventListener('click', function () { menu.classList.remove('show'); });
  });

  // Popup form: after 10 seconds, once per session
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
    }, 10000);
  }

  // Service buttons ("Get your deed drafted" etc.): pre-select that service in every form
  document.querySelectorAll('a[data-service]').forEach(function (a) {
    a.addEventListener('click', function () {
      var svc = a.getAttribute('data-service');
      document.querySelectorAll('.lead-form select[name="matter"]').forEach(function (sel) { sel.value = svc; });
    });
  });

  // Enquiry forms
  document.querySelectorAll('.lead-form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      form.querySelectorAll('.err').forEach(function (el) { el.textContent = ''; });
      form.querySelectorAll('input').forEach(function (el) { el.style.borderColor = ''; });
      var btn = form.querySelector('button[type="submit"]'), label = btn.textContent;
      btn.disabled = true; btn.textContent = 'Submitting...';

      fetch(S.base + '/ajax/contact-enquiry.php', { method: 'POST', body: new FormData(form) })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (res.status === 'success') {
            // lets /thank-you fire the form conversion once (not on refresh or direct visits)
            try { sessionStorage.setItem('leadSent', '1'); } catch (err) {}
            window.location = S.base + '/thank-you';
            return;
          }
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

/*
 * FINWELL MORTGAGES – SITE SCRIPT
 * Menu, dropdowns, appointment form checks and sending. No external libraries.
 */
(function () {
  'use strict';

  var desktop = window.matchMedia('(min-width: 1080px)');

  /* ---------- Mobile menu ---------- */
  var toggle = document.querySelector('.nav-toggle');
  var nav = document.getElementById('site-nav');

  function setMenu(open) {
    if (!toggle || !nav) return;
    toggle.setAttribute('aria-expanded', String(open));
    nav.classList.toggle('is-open', open);
    toggle.querySelector('.nav-toggle-label').textContent = open ? 'Close' : 'Menu';
  }

  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      setMenu(toggle.getAttribute('aria-expanded') !== 'true');
    });
  }

  /* ---------- Dropdowns (disclosure pattern) ---------- */
  var dropdowns = Array.prototype.slice.call(document.querySelectorAll('.has-dropdown'));

  function setDropdown(item, open) {
    var trigger = item.querySelector('.nav-trigger');
    trigger.setAttribute('aria-expanded', String(open));
    item.classList.toggle('is-open', open);
  }

  function closeAll(except) {
    dropdowns.forEach(function (item) { if (item !== except) setDropdown(item, false); });
  }

  dropdowns.forEach(function (item) {
    var trigger = item.querySelector('.nav-trigger');
    var closeTimer;

    trigger.addEventListener('click', function () {
      var open = trigger.getAttribute('aria-expanded') !== 'true';
      if (desktop.matches) closeAll(item);
      setDropdown(item, open);
    });

    // Desktop: open on hover too, with a short delay before closing.
    item.addEventListener('mouseenter', function () {
      if (!desktop.matches) return;
      clearTimeout(closeTimer);
      closeAll(item);
      setDropdown(item, true);
    });
    item.addEventListener('mouseleave', function () {
      if (!desktop.matches) return;
      closeTimer = setTimeout(function () { setDropdown(item, false); }, 180);
    });

    // Close when keyboard focus leaves the dropdown (desktop).
    item.addEventListener('focusout', function (event) {
      if (desktop.matches && !item.contains(event.relatedTarget)) setDropdown(item, false);
    });
  });

  document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape') return;
    var openItem = dropdowns.filter(function (item) { return item.classList.contains('is-open'); })[0];
    if (openItem) {
      setDropdown(openItem, false);
      openItem.querySelector('.nav-trigger').focus();
    } else if (toggle && toggle.getAttribute('aria-expanded') === 'true') {
      setMenu(false);
      toggle.focus();
    }
  });

  document.addEventListener('click', function (event) {
    if (desktop.matches && !event.target.closest('.has-dropdown')) closeAll();
  });

  // Reset menus when switching between mobile and desktop layouts.
  var onLayoutChange = function () { closeAll(); setMenu(false); };
  if (desktop.addEventListener) desktop.addEventListener('change', onLayoutChange);
  else if (desktop.addListener) desktop.addListener(onLayoutChange);

  // Close the mobile menu after choosing a link on the same page (e.g. #appointment).
  if (nav) {
    nav.addEventListener('click', function (event) {
      var link = event.target.closest('a');
      if (link && !desktop.matches && link.hash && link.pathname === window.location.pathname) setMenu(false);
    });
  }

  /* ---------- Appointment form ---------- */
  var EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
  var PHONE_PATTERN = /^\+?[0-9 ()-]{9,20}$/;

  function fieldError(form, input, errorEl, message) {
    if (message) {
      errorEl.textContent = message;
      errorEl.hidden = false;
      if (input) {
        input.setAttribute('aria-invalid', 'true');
        input.setAttribute('aria-describedby', mergeIds(input.getAttribute('aria-describedby'), errorEl.id));
      }
    } else {
      errorEl.textContent = '';
      errorEl.hidden = true;
      if (input) input.removeAttribute('aria-invalid');
    }
  }

  function mergeIds(existing, id) {
    var ids = (existing || '').split(' ').filter(Boolean);
    if (ids.indexOf(id) === -1) ids.push(id);
    return ids.join(' ');
  }

  function validate(form) {
    var id = form.id;
    var get = function (name) { return form.elements[name]; };
    var errors = [];
    var method = (form.querySelector('input[name="contact_method"]:checked') || {}).value || '';
    var phone = get('phone').value.trim();
    var email = get('email').value.trim();
    var date = get('preferred_date').value;

    var checks = [
      { input: get('full_name'), el: id + '-name-error',
        msg: get('full_name').value.trim().length < 2 ? 'Enter your full name' : '' },
      { input: get('email'), el: id + '-email-error',
        msg: !email ? 'Enter your email address' : (!EMAIL_PATTERN.test(email) ? 'Enter an email address in the right format, like name@example.com' : '') },
      { input: get('phone'), el: id + '-phone-error',
        msg: (method === 'phone' || method === 'whatsapp') && !phone ? 'Enter your phone number so we can ' + (method === 'whatsapp' ? 'message you on WhatsApp' : 'call you')
          : (phone && !PHONE_PATTERN.test(phone) ? 'Enter a phone number, like 07700 900123' : '') },
      { input: get('service'), el: id + '-service-error',
        msg: !get('service').value ? 'Choose what you’d like help with' : '' },
      { input: form.querySelector('input[name="contact_method"]'), el: id + '-method-error',
        msg: !method ? 'Choose how you’d like us to contact you' : '' },
      { input: get('preferred_date'), el: id + '-date-error',
        msg: date && date < get('preferred_date').min ? 'Choose a date from today onwards' : '' },
      { input: get('message'), el: id + '-message-error',
        msg: get('message').value.trim().length > 2000 ? 'Your message must be 2,000 characters or fewer' : '' },
      { input: get('consent'), el: id + '-consent-error',
        msg: !get('consent').checked ? 'Tick the box to agree to us contacting you about your enquiry' : '' }
    ];

    checks.forEach(function (check) {
      var errorEl = document.getElementById(check.el);
      fieldError(form, check.input, errorEl, check.msg);
      if (check.msg) errors.push({ message: check.msg, target: check.input });
    });
    return errors;
  }

  function showSummary(form, errors) {
    var summary = form.querySelector('.form-errors');
    var list = summary.querySelector('ul');
    list.innerHTML = '';
    if (!errors.length) { summary.hidden = true; return; }
    errors.forEach(function (error) {
      var li = document.createElement('li');
      var a = document.createElement('a');
      a.href = '#' + error.target.id;
      a.textContent = error.message;
      a.addEventListener('click', function (event) { event.preventDefault(); error.target.focus(); });
      li.appendChild(a);
      list.appendChild(li);
    });
    summary.hidden = false;
    summary.focus();
  }

  function showStatus(form, type, title, text) {
    var status = form.querySelector('.form-status');
    status.className = 'form-status' + (type === 'error' ? ' is-error' : '');
    status.innerHTML = '';
    var h = document.createElement('h3');
    h.textContent = title;
    var p = document.createElement('p');
    p.textContent = text;
    status.appendChild(h);
    status.appendChild(p);
  }

  // Server field names → the id suffix of each field's error message.
  var SERVER_FIELDS = {
    full_name: 'name', email: 'email', phone: 'phone', service: 'service',
    contact_method: 'method', preferred_date: 'date', message: 'message', consent: 'consent'
  };
  var FALLBACK_TEXT = 'Please try again in a moment, or call or email us instead.';

  function setBusy(form, busy) {
    var button = form.querySelector('button[type="submit"]');
    if (!button.getAttribute('data-label')) button.setAttribute('data-label', button.textContent);
    button.disabled = busy;
    button.textContent = busy ? 'Sending…' : button.getAttribute('data-label');
    form.setAttribute('aria-busy', busy ? 'true' : 'false');
  }

  function focusStatus(form) {
    var status = form.querySelector('.form-status');
    status.focus();
    if (status.scrollIntoView) status.scrollIntoView({ block: 'nearest' });
  }

  function showServerErrors(form, fields) {
    var errors = [];
    Object.keys(fields || {}).forEach(function (name) {
      var suffix = SERVER_FIELDS[name];
      var errorEl = suffix && document.getElementById(form.id + '-' + suffix + '-error');
      if (!errorEl) return;
      var input = name === 'contact_method' ? form.querySelector('input[name="contact_method"]') : form.elements[name];
      fieldError(form, input, errorEl, String(fields[name]));
      errors.push({ message: String(fields[name]), target: input });
    });
    return errors;
  }

  function sendEnquiry(form, endpoint) {
    if (form.getAttribute('aria-busy') === 'true') return;
    var get = function (name) { return form.elements[name]; };
    var method = (form.querySelector('input[name="contact_method"]:checked') || {}).value || '';
    var payload = {
      full_name: get('full_name').value.trim(),
      email: get('email').value.trim(),
      phone: get('phone').value.trim(),
      service: get('service').value,
      contact_method: method,
      preferred_date: get('preferred_date').value,
      preferred_time: get('preferred_time').value,
      message: get('message').value.trim(),
      consent: get('consent').checked,
      consent_text: get('consent_text').value,
      source_page: window.location.pathname,
      website: get('website').value
    };

    var controller = window.AbortController ? new AbortController() : null;
    var timer = setTimeout(function () { if (controller) controller.abort(); }, 15000);
    var status = form.querySelector('.form-status');
    status.innerHTML = '';
    setBusy(form, true);

    fetch(endpoint, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload),
      credentials: 'omit',
      signal: controller ? controller.signal : undefined
    })
      .then(function (res) {
        return res.json().catch(function () { return {}; }).then(function (data) {
          return { status: res.status, data: data || {} };
        });
      })
      .then(function (result) {
        clearTimeout(timer);
        setBusy(form, false);
        var data = result.data;
        if (result.status === 200 && data.ok) {
          form.reset();
          showSummary(form, []);
          showStatus(form, 'success', 'Thank you – we’ve received your enquiry',
            'We’ll be in touch soon using the contact method you chose. You should also receive a confirmation email shortly – if you can’t see it, please check your junk folder.');
          focusStatus(form);
          return;
        }
        if (result.status === 400 && data.fields) {
          var errors = showServerErrors(form, data.fields);
          if (errors.length) { showSummary(form, errors); return; }
        }
        var title = result.status === 429 ? 'You’ve already sent us an enquiry' : 'Sorry, something went wrong';
        showStatus(form, 'error', title, data.message || FALLBACK_TEXT);
        focusStatus(form);
      })
      .catch(function () {
        clearTimeout(timer);
        setBusy(form, false);
        showStatus(form, 'error', 'We couldn’t send your enquiry',
          'Please check your internet connection and try again, or call or email us instead.');
        focusStatus(form);
      });
  }

  // Pre-select the service when arriving from a service page (e.g. /contact/?service=remortgage).
  var requestedService = null;
  try { requestedService = new URLSearchParams(window.location.search).get('service'); } catch (e) { /* older browsers */ }

  Array.prototype.forEach.call(document.querySelectorAll('.appointment-form'), function (form) {
    if (requestedService) {
      var option = form.elements.service.querySelector('option[value="' + requestedService.replace(/[^a-z-]/g, '') + '"]');
      if (option) form.elements.service.value = option.value;
    }

    // Make sure radio buttons have ids so error links can focus them.
    var firstRadio = form.querySelector('input[name="contact_method"]');
    if (firstRadio && !firstRadio.id) firstRadio.id = form.id + '-method-phone';

    form.addEventListener('submit', function (event) {
      event.preventDefault();
      var errors = validate(form);
      showSummary(form, errors);
      if (errors.length) return;

      // Spam trap: real visitors never fill this in.
      if (form.elements.website.value) return;

      var endpoint = form.getAttribute('data-endpoint');
      if (!endpoint || !window.fetch) {
        showStatus(form, 'error', 'This form isn’t connected yet',
          'Sorry – online booking isn’t available just yet. Please call or email us and we’ll be happy to help.');
        return;
      }
      sendEnquiry(form, endpoint);
    });

    // Clear a field's error as soon as it's corrected.
    form.addEventListener('change', function () {
      if (!form.querySelector('[aria-invalid="true"]')) return;
      var errors = validate(form);
      if (!errors.length) form.querySelector('.form-errors').hidden = true;
    });
  });
})();

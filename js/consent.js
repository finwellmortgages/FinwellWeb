/*
 * FINWELL MORTGAGES – CONSENT
 * Remembers the visitor's choice about optional content (in localStorage, which is
 * essential storage) and lets other scripts check it before loading anything optional.
 *
 *   FinwellConsent.get('reviews')   → true only if the visitor agreed
 *   FinwellConsent.set({ reviews: true })
 *   FinwellConsent.open()           → show the banner again (footer "Cookie settings")
 *   document 'finwell:consent' event fires whenever the choice changes.
 *
 * To add a category (e.g. analytics): add it to CATEGORIES, to the banner
 * (includes/cookie-banner.php) and to the Cookie Policy, and bump VERSION so
 * everyone is asked again.
 */
(function () {
  'use strict';

  var KEY = 'fw-consent';
  var VERSION = 1;
  var MAX_AGE_DAYS = 365;          // ask again after a year
  var CATEGORIES = ['reviews'];

  function read() {
    try {
      var data = JSON.parse(window.localStorage.getItem(KEY));
      if (!data || data.v !== VERSION || typeof data.c !== 'object') return null;
      if (Date.now() - data.t > MAX_AGE_DAYS * 86400000) return null;
      return data;
    } catch (e) { return null; }
  }

  var current = read();

  function save(choices) {
    current = { v: VERSION, t: Date.now(), c: choices };
    try { window.localStorage.setItem(KEY, JSON.stringify(current)); } catch (e) { /* storage blocked: choice lasts for this page only */ }
    var event;
    try { event = new CustomEvent('finwell:consent', { detail: choices }); } catch (e) {
      event = document.createEvent('CustomEvent');
      event.initCustomEvent('finwell:consent', false, false, choices);
    }
    document.dispatchEvent(event);
  }

  var banner, choicesForm, chooseButton, returnFocus;

  function updateOffset() {
    // Keep the banner from covering page content or focused elements (WCAG 2.4.11).
    var height = banner && !banner.hidden ? banner.offsetHeight : 0;
    document.body.style.paddingBottom = height ? height + 'px' : '';
    document.documentElement.style.scrollPaddingBottom = height ? (height + 16) + 'px' : '';
  }

  function setChoicesOpen(open) {
    choicesForm.hidden = !open;
    chooseButton.setAttribute('aria-expanded', open ? 'true' : 'false');
    if (open) {
      CATEGORIES.forEach(function (name) {
        if (choicesForm.elements[name]) choicesForm.elements[name].checked = api.get(name);
      });
    }
    updateOffset();
  }

  function show(withChoices) {
    if (!banner) return;
    banner.hidden = false;
    setChoicesOpen(!!withChoices);
  }

  function hide() {
    if (!banner) return;
    var hadFocus = banner.contains(document.activeElement);
    banner.hidden = true;
    updateOffset();
    if (hadFocus && returnFocus && document.body.contains(returnFocus)) returnFocus.focus();
    returnFocus = null;
  }

  var api = {
    get: function (name) { return !!(current && current.c && current.c[name] === true); },
    decided: function () { return !!current; },
    set: function (changes) {
      var choices = {};
      CATEGORIES.forEach(function (name) {
        choices[name] = Object.prototype.hasOwnProperty.call(changes, name) ? !!changes[name] : api.get(name);
      });
      save(choices);
      hide();
    },
    open: function (trigger) {
      returnFocus = trigger || document.activeElement;
      show(true);
      banner.focus();
    }
  };
  window.FinwellConsent = api;

  function all(value) {
    var choices = {};
    CATEGORIES.forEach(function (name) { choices[name] = value; });
    return choices;
  }

  function init() {
    banner = document.getElementById('cookie-banner');
    if (!banner) return;
    choicesForm = document.getElementById('cookie-choices');
    chooseButton = banner.querySelector('[data-consent="choose"]');

    banner.addEventListener('click', function (event) {
      var button = event.target.closest('[data-consent]');
      if (!button) return;
      var action = button.getAttribute('data-consent');
      if (action === 'accept') api.set(all(true));
      else if (action === 'reject') api.set(all(false));
      else if (action === 'choose') {
        setChoicesOpen(choicesForm.hidden);
        if (!choicesForm.hidden) choicesForm.querySelector('input').focus();
      }
    });

    choicesForm.addEventListener('submit', function (event) {
      event.preventDefault();
      var choices = {};
      CATEGORIES.forEach(function (name) { choices[name] = !!(choicesForm.elements[name] && choicesForm.elements[name].checked); });
      api.set(choices);
    });

    Array.prototype.forEach.call(document.querySelectorAll('[data-cookie-settings]'), function (button) {
      button.addEventListener('click', function () { api.open(button); });
    });

    window.addEventListener('resize', updateOffset);
    if (!api.decided()) show(false);
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();

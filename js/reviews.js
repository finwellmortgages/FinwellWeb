/*
 * FINWELL MORTGAGES – GOOGLE REVIEWS
 * Loads the rating and up to 5 reviews from the google-reviews Edge Function and
 * shows them exactly as Google provides them, with Google Maps and author attribution.
 * Nothing is requested until the visitor allows "Google reviews" (js/consent.js).
 * If anything goes wrong, the "Read our reviews on Google" link stays in place.
 * Everything from Google is inserted as text (never as HTML).
 */
(function () {
  'use strict';

  var NEW_TAB = ' (opens in a new tab)';

  function el(tag, className, text) {
    var node = document.createElement(tag);
    if (className) node.className = className;
    if (text != null) node.textContent = text;
    return node;
  }

  function hidden(text) { return el('span', 'visually-hidden', text); }

  function externalLink(href, text, className, extraHidden) {
    var a = el('a', className, text);
    a.href = href;
    a.target = '_blank';
    a.rel = 'noopener';
    a.appendChild(hidden((extraHidden || '') + NEW_TAB));
    return a;
  }

  function isGoogleUrl(value) {
    try {
      var url = new URL(value);
      var host = url.hostname.toLowerCase();
      return url.protocol === 'https:' && (host === 'google.com' || /\.google\.com$/.test(host) ||
        /\.googleusercontent\.com$/.test(host) || host === 'g.page' || host === 'goo.gl' || /\.goo\.gl$/.test(host));
    } catch (e) { return false; }
  }

  function safe(value) { return typeof value === 'string' && isGoogleUrl(value) ? value : null; }

  /** Stars drawn with CSS; the number is given as text for everyone. */
  function stars(rating, label) {
    var wrap = el('span', 'stars');
    wrap.setAttribute('role', 'img');
    wrap.setAttribute('aria-label', label);
    var fill = el('span', 'stars-fill');
    fill.style.width = Math.max(0, Math.min(100, (rating / 5) * 100)) + '%';
    wrap.appendChild(fill);
    return wrap;
  }

  function formatRating(n) { return (Math.round(n * 10) / 10).toFixed(1); }

  function renderReview(review, index) {
    var item = el('li', 'review');
    var article = el('article', 'review-card');
    article.setAttribute('aria-labelledby', 'review-author-' + index);

    var head = el('div', 'review-head');
    var photo = safe(review.authorPhotoUri);
    if (photo) {
      var img = el('img', 'review-avatar');
      img.src = photo;
      img.alt = '';
      img.width = 44;
      img.height = 44;
      img.loading = 'lazy';
      img.decoding = 'async';
      img.referrerPolicy = 'no-referrer';
      img.addEventListener('error', function () { img.replaceWith(initials(review.author)); });
      head.appendChild(img);
    } else {
      head.appendChild(initials(review.author));
    }

    var who = el('div', 'review-who');
    var nameWrap = el('p', 'review-author');
    nameWrap.id = 'review-author-' + index;
    var authorUri = safe(review.authorUri);
    if (authorUri) nameWrap.appendChild(externalLink(authorUri, review.author, null, ' – Google profile'));
    else nameWrap.textContent = review.author;
    who.appendChild(nameWrap);

    var meta = el('p', 'review-meta');
    if (typeof review.rating === 'number') {
      meta.appendChild(stars(review.rating, 'Rated ' + review.rating + ' out of 5'));
    }
    if (review.relativeTime) meta.appendChild(el('span', 'review-time', review.relativeTime));
    who.appendChild(meta);
    head.appendChild(who);
    article.appendChild(head);

    if (review.text) {
      var body = el('p', 'review-text', review.text);
      article.appendChild(body);
      if (review.translated && review.originalText) {
        var note = el('p', 'review-translated');
        note.appendChild(document.createTextNode('Translated by Google. '));
        var toggle = el('button', 'link-button', 'Show original');
        toggle.type = 'button';
        toggle.setAttribute('aria-pressed', 'false');
        toggle.addEventListener('click', function () {
          var showingOriginal = toggle.getAttribute('aria-pressed') === 'true';
          body.textContent = showingOriginal ? review.text : review.originalText;
          toggle.textContent = showingOriginal ? 'Show original' : 'Show translation';
          toggle.setAttribute('aria-pressed', showingOriginal ? 'false' : 'true');
        });
        note.appendChild(toggle);
        article.appendChild(note);
      }
    }

    var links = el('p', 'review-links');
    var mapsUri = safe(review.mapsUri);
    var flagUri = safe(review.flagUri);
    if (mapsUri) links.appendChild(externalLink(mapsUri, 'View on Google Maps', null, ' – review by ' + review.author));
    if (flagUri) links.appendChild(externalLink(flagUri, 'Report review', null, ' by ' + review.author));
    if (links.childNodes.length) article.appendChild(links);

    item.appendChild(article);
    return item;
  }

  function initials(name) {
    var span = el('span', 'review-avatar review-initial', (name || '?').trim().charAt(0).toUpperCase());
    span.setAttribute('aria-hidden', 'true');
    return span;
  }

  function render(container, data) {
    var place = data.place || {};
    var reviews = Array.isArray(data.reviews) ? data.reviews : [];
    var hasRating = typeof place.rating === 'number' && typeof place.userRatingCount === 'number' && place.userRatingCount > 0;
    if (!reviews.length && !hasRating) return false;

    var allUrl = safe(place.reviewsUri) || safe(place.mapsUri) || container.getAttribute('data-profile-url') || null;
    var wrap = el('div', 'reviews-live');

    var summary = el('div', 'reviews-summary');
    if (hasRating) {
      var score = el('p', 'reviews-score');
      score.appendChild(el('span', 'reviews-score-number', formatRating(place.rating)));
      score.appendChild(stars(place.rating, 'Rated ' + formatRating(place.rating) + ' out of 5'));
      var count = place.userRatingCount === 1 ? '1 Google review' : place.userRatingCount + ' Google reviews';
      score.appendChild(el('span', 'reviews-count', 'Based on ' + count));
      summary.appendChild(score);
    }
    var actions = el('p', 'reviews-actions');
    if (allUrl) actions.appendChild(externalLink(allUrl, 'Read all our reviews on Google', 'btn btn-outline'));
    var writeUri = safe(place.writeReviewUri);
    if (writeUri) actions.appendChild(externalLink(writeUri, 'Leave a review', 'reviews-write'));
    if (actions.childNodes.length) summary.appendChild(actions);
    wrap.appendChild(summary);

    if (reviews.length) {
      var list = el('ul', 'review-list');
      reviews.forEach(function (review, i) { list.appendChild(renderReview(review, i)); });
      wrap.appendChild(list);
    }

    var notes = el('div', 'reviews-notes');
    var source = el('p', 'reviews-source');
    source.appendChild(document.createTextNode('Reviews from '));
    source.appendChild(el('span', 'google-attribution', 'Google Maps'));
    source.appendChild(document.createTextNode('. ' + (data.ordering ||
      'Shown in the order Google provides (most relevant first). We don’t choose, edit or filter them.')));
    notes.appendChild(source);
    notes.appendChild(el('p', null, 'Reviews aren’t verified by Google, but Google checks for and removes fake content when it’s identified.'));
    wrap.appendChild(notes);

    container.innerHTML = '';
    container.appendChild(wrap);
    container.classList.add('is-loaded');
    return true;
  }

  function load(container) {
    var endpoint = container.getAttribute('data-endpoint');
    if (!endpoint || !window.fetch || !window.URL) return;
    var controller = window.AbortController ? new AbortController() : null;
    var timer = setTimeout(function () { if (controller) controller.abort(); }, 8000);

    fetch(endpoint, { credentials: 'omit', signal: controller ? controller.signal : undefined })
      .then(function (res) { return res.ok ? res.json() : null; })
      .then(function (data) {
        clearTimeout(timer);
        if (data && data.ok) render(container, data);
      })
      .catch(function () { clearTimeout(timer); /* keep the fallback link */ });
  }

  function hasConsent() {
    return !!(window.FinwellConsent && window.FinwellConsent.get('reviews'));
  }

  function loadWhenNear(container) {
    if (container.getAttribute('data-started')) return;
    container.setAttribute('data-started', 'true');
    var gate = container.querySelector('.reviews-consent');
    if (gate) gate.remove();
    if (!('IntersectionObserver' in window)) { load(container); return; }
    // Only call Google when the section is close to being seen.
    var observer = new IntersectionObserver(function (entries) {
      if (entries.some(function (e) { return e.isIntersecting; })) { observer.disconnect(); load(container); }
    }, { rootMargin: '400px 0px' });
    observer.observe(container);
  }

  /** Without consent: keep the Google link and offer to show the reviews here. */
  function addConsentGate(container) {
    if (container.querySelector('.reviews-consent') || !window.FinwellConsent) return;
    var gate = el('div', 'reviews-consent');
    gate.appendChild(el('p', null, 'To see our Google reviews on this page, allow Google content. Google will receive your IP address and may use its own cookies.'));
    var button = el('button', 'btn btn-outline', 'Show Google reviews');
    button.type = 'button';
    button.addEventListener('click', function () {
      window.FinwellConsent.set({ reviews: true });
      var heading = document.getElementById(container.getAttribute('data-heading') || '');
      if (heading) { heading.setAttribute('tabindex', '-1'); heading.focus(); }
    });
    gate.appendChild(button);
    container.appendChild(gate);
  }

  function start() {
    var containers = Array.prototype.filter.call(document.querySelectorAll('.reviews[data-endpoint]'), function (c) {
      return c.getAttribute('data-endpoint');
    });
    containers.forEach(function (container) {
      if (hasConsent()) loadWhenNear(container);
      else addConsentGate(container);
    });
    document.addEventListener('finwell:consent', function () {
      if (hasConsent()) containers.forEach(loadWhenNear);
    });
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start);
  else start();
})();

<?php
/*
 * Cookie and third-party content banner (js/consent.js shows and controls it).
 *
 * Optional categories must be listed here, in js/consent.js (CATEGORIES) and in the
 * Cookie Policy. Nothing optional loads until the visitor agrees.
 * "Accept" and "Reject" have equal weight, as the ICO expects.
 *
 * COMPLIANCE: wording to be approved by Winstree Financial Services' compliance team.
 */
?>
<section class="cookie-banner" id="cookie-banner" aria-labelledby="cookie-banner-title" tabindex="-1" hidden>
  <div class="container cookie-banner-inner">
    <div class="cookie-banner-text">
      <p class="cookie-banner-title" id="cookie-banner-title">Cookies and Google content</p>
      <p>We only use essential storage, to remember your choice. With your permission, we’ll also show our Google reviews. This loads content from Google, which means Google receives your IP address and may use its own cookies. <a href="/legal/cookies/">Read our Cookie Policy</a></p>
    </div>

    <form class="cookie-choices" id="cookie-choices" hidden>
      <fieldset>
        <legend>Choose which optional content to allow</legend>
        <label class="choice cookie-choice">
          <input type="checkbox" name="reviews">
          <span><strong>Google reviews</strong><br><span class="field-note">Shows our reviews from Google Maps on this site.</span></span>
        </label>
      </fieldset>
      <button class="btn btn-primary" type="submit">Save my choices</button>
    </form>

    <div class="cookie-actions">
      <button class="btn btn-primary" type="button" data-consent="accept">Accept all</button>
      <button class="btn btn-primary" type="button" data-consent="reject">Reject optional</button>
      <button class="btn btn-outline" type="button" data-consent="choose" aria-expanded="false" aria-controls="cookie-choices">Choose</button>
    </div>
  </div>
</section>

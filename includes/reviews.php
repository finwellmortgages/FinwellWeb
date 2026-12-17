<?php
/*
 * Google reviews section (Home page, and reusable elsewhere).
 *
 * js/reviews.js loads real reviews from the `google-reviews` Edge Function
 * (config: reviews_endpoint). Until that works – or if Google can't be reached –
 * visitors see the "Read our reviews on Google" link below.
 *
 * NEVER add sample, invented or copied reviews here. Reviews must come from Google,
 * unedited, with Google Maps and author attribution (shown by js/reviews.js).
 */
$reviews_heading_id = $reviews_heading_id ?? 'reviews-heading';
$has_profile = !is_placeholder($site['google_profile_url']) && $site['google_profile_url'] !== '';
?>
<div class="reviews" data-endpoint="<?= e($site['reviews_endpoint']) ?>"
     data-profile-url="<?= e($has_profile ? $site['google_profile_url'] : '') ?>"
     data-heading="<?= e($reviews_heading_id) ?>">
  <div class="reviews-fallback">
    <p>Read what our clients say about us on our Google Business Profile.</p>
    <?php if ($has_profile): ?>
      <a class="btn btn-outline" href="<?= e($site['google_profile_url']) ?>" target="_blank" rel="noopener">Read our reviews on Google<span class="visually-hidden"> (opens in a new tab)</span></a>
    <?php else: ?>
      <p><span class="placeholder">[GOOGLE PROFILE LINK]</span></p>
    <?php endif; ?>
  </div>
</div>
<script src="<?= e(asset('js/reviews.js')) ?>" defer></script>

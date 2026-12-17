<?php
/*
 * COOKIE POLICY (template)
 * COMPLIANCE: The content of this page must be approved by Winstree Financial
 * Services' compliance team before going live.
 * Keep this page in step with js/consent.js and includes/cookie-banner.php:
 * if you add analytics or any other optional tool, list it here first.
 */
require __DIR__ . '/../../includes/bootstrap.php';

$legal = [
    'path'             => '/legal/cookies/',
    'title'            => 'Cookie Policy',
    'meta_title'       => 'Cookie Policy | Finwell Mortgages',
    'meta_description' => 'The cookies and similar technologies used on the Finwell Mortgages website, and how to change your choices at any time.',
    'lead'             => 'What we store on your device, what’s optional, and how to change your choices.',
    'updated'          => '[DATE]',
];

ob_start(); ?>
<h2>What cookies are</h2>
<p>Cookies are small files that websites save on your device. Similar technologies, such as your browser’s local storage, work in a similar way. In this policy, “cookies” covers both.</p>

<h2>Our approach</h2>
<p>We keep this to a minimum. We don’t use advertising cookies and we don’t currently use analytics. Optional content only loads if you agree to it, and you can say no without it affecting how the rest of the site works.</p>

<h2>Essential storage</h2>
<p>This is needed for the site to work and doesn’t need your consent.</p>
<table>
  <caption class="visually-hidden">Essential storage used on this website</caption>
  <thead><tr><th scope="col">Name</th><th scope="col">Type</th><th scope="col">Purpose</th><th scope="col">How long</th></tr></thead>
  <tbody>
    <tr><td><code>fw-consent</code></td><td>Local storage</td><td>Remembers your choices about optional content, so we don’t ask on every page</td><td>12 months, or until you clear your browser data</td></tr>
  </tbody>
</table>

<h2>Optional content (only with your consent)</h2>
<table>
  <caption class="visually-hidden">Optional content used on this website</caption>
  <thead><tr><th scope="col">Name</th><th scope="col">Provided by</th><th scope="col">Purpose</th></tr></thead>
  <tbody>
    <tr><td>Google reviews</td><td>Google</td><td>Shows our Google rating and reviews, including reviewers’ names and profile photos. When this loads, Google receives your IP address and may set or read its own cookies, under <a href="https://policies.google.com/privacy" target="_blank" rel="noopener">Google’s privacy policy<span class="visually-hidden"> (opens in a new tab)</span></a>.</td></tr>
  </tbody>
</table>
<p>If you don’t allow Google content, you can still read our reviews on Google’s own website using the link on our pages.</p>

<h2>Changing your choices</h2>
<p>You can change your mind at any time.</p>
<p class="js-only"><button class="btn btn-outline" type="button" data-cookie-settings>Change cookie settings</button></p>
<p>You can also use the “Cookie settings” link at the bottom of every page, or clear cookies and site data in your browser’s settings.</p>

<h2>Other websites</h2>
<p>Our pages link to other websites, such as the FCA register and Google Maps. Those sites have their own cookie policies.</p>

<h2>More information</h2>
<p>See our <a href="/legal/privacy/">Privacy Policy</a>, or contact us at <?= text_or_placeholder($site['email'], '[EMAIL]') ?>.</p>
<?php
$legal_body = ob_get_clean();
require SITE_ROOT . '/includes/legal-page.php';

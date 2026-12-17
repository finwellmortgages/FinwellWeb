<?php
/*
 * ACCESSIBILITY STATEMENT (template)
 * COMPLIANCE: The content of this page must be approved by Winstree Financial
 * Services' compliance team before going live.
 * Update this page whenever the site is re-tested or a known issue is fixed.
 */
require __DIR__ . '/../../includes/bootstrap.php';

$legal = [
    'path'             => '/legal/accessibility/',
    'title'            => 'Accessibility',
    'meta_title'       => 'Accessibility Statement | Finwell Mortgages',
    'meta_description' => 'How we make the Finwell Mortgages website accessible, the standards we aim for, any known issues and how to contact us if something doesn’t work for you.',
    'lead'             => 'We want everyone to be able to use this website, whatever device or technology they use.',
    'updated'          => '[DATE]',
];

ob_start(); ?>
<h2>Our aim</h2>
<p>We aim to meet the Web Content Accessibility Guidelines (WCAG) 2.2 at level AA. You should be able to:</p>
<ul>
  <li>use the whole site with a keyboard alone</li>
  <li>use a screen reader or voice control</li>
  <li>zoom in up to 400% without text spilling off the screen</li>
  <li>change colours, fonts and text size in your browser settings</li>
  <li>turn off animations using your device’s “reduce motion” setting</li>
</ul>

<h2>What we’ve done</h2>
<ul>
  <li>Text and buttons meet the WCAG contrast requirements</li>
  <li>Every form field has a label, and errors are explained in words, next to the field and in a summary</li>
  <li>Pages use clear headings and landmarks, with a “Skip to main content” link</li>
  <li>The menu, tabs and accordions work with a keyboard and are announced properly by screen readers</li>
  <li>Calculator results are announced to screen readers, and the repayment chart also has a table version</li>
  <li>Links that open in a new tab say so</li>
</ul>

<h2>Known issues</h2>
<ul>
  <li>Reviews shown from Google are written by reviewers. We can’t change their wording or add descriptions to their profile photos.</li>
  <li><?= ph('LIST ANY ISSUES FOUND IN TESTING, or remove this line') ?></li>
</ul>

<h2>Tell us if something doesn’t work</h2>
<p>If you have trouble using any part of this website, or you need information in a different format, please tell us and we’ll do our best to help:</p>
<ul>
  <li>Phone: <?= text_or_placeholder($site['phone_display'], '[PHONE]') ?></li>
  <li>Email: <?= text_or_placeholder($site['email'], '[EMAIL]') ?></li>
</ul>
<p>We’re also happy to talk things through by phone if you’d prefer not to use the website.</p>

<h2>How we tested</h2>
<p>This website was last tested on <?= ph('DATE') ?> using automated checks, keyboard-only use, and mobile and desktop screen sizes. <?= ph('ADD ANY OTHER TESTING – e.g. with a screen reader') ?></p>
<?php
$legal_body = ob_get_clean();
require SITE_ROOT . '/includes/legal-page.php';

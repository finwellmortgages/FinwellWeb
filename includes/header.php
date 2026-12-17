<?php
/*
 * Shared page header: <head>, top bar, sticky header and menu.
 * Each page sets $page (title, description, path) before including this file.
 */
$page = array_merge([
    'title'       => $site['name'],
    'description' => $site['description'],
    'path'        => '/',
    'og_image'    => '/assets/img/og-image.png',
    'body_class'  => '',
    'head_extra'  => '',   // extra tags for <head>, e.g. calculator scripts
    'noindex'     => false, // true = ask search engines not to list this page (e.g. 404)
    'schema'      => [],    // schema.org data (arrays) printed as JSON-LD
], $page ?? []);
$canonical = absolute_url($page['path']);
?>
<!doctype html>
<html lang="en-GB" class="no-js">
<head>
  <!-- COMPLIANCE: The content of this page must be approved by Winstree Financial Services' compliance team before going live. -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($page['title']) ?></title>
  <meta name="description" content="<?= e($page['description']) ?>">
  <?php if ($page['noindex']): ?>
  <meta name="robots" content="noindex">
  <?php else: ?>
  <link rel="canonical" href="<?= e($canonical) ?>">
  <?php endif; ?>
  <meta name="theme-color" content="#092B55">

  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= e($site['name']) ?>">
  <meta property="og:locale" content="en_GB">
  <meta property="og:title" content="<?= e($page['title']) ?>">
  <meta property="og:description" content="<?= e($page['description']) ?>">
  <meta property="og:url" content="<?= e($canonical) ?>">
  <meta property="og:image" content="<?= e(absolute_url($page['og_image'])) ?>">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta name="twitter:card" content="summary_large_image">

  <link rel="icon" href="/favicon.svg" type="image/svg+xml">
  <link rel="icon" href="/assets/img/favicon-32.png" sizes="32x32" type="image/png">
  <link rel="apple-touch-icon" href="/assets/img/apple-touch-icon.png">

  <link rel="preload" href="/assets/fonts/inter-latin.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="<?= e(asset('css/brand.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/site.css')) ?>">
  <script>document.documentElement.classList.replace('no-js', 'js');</script>
  <script src="<?= e(asset('js/consent.js')) ?>" defer></script>
  <script src="<?= e(asset('js/site.js')) ?>" defer></script>
  <?= $page['head_extra'] ?>
  <?php foreach ($page['schema'] as $schema) { echo json_ld($schema), "\n"; } ?>
</head>
<body class="<?= e($page['body_class']) ?>">
  <a class="skip-link" href="#main">Skip to main content</a>
  <?php require SITE_ROOT . '/includes/cookie-banner.php'; ?>

  <div class="topbar">
    <div class="container topbar-inner">
      <p class="topbar-note">Mortgage &amp; protection advice across the UK</p>
      <ul class="topbar-links" aria-label="Contact us">
        <li><?= contact_link('phone') ?></li>
        <li><?= contact_link('email') ?></li>
        <li><?= contact_link('whatsapp') ?></li>
      </ul>
    </div>
  </div>

  <header class="site-header">
    <div class="container header-inner">
      <a class="brand" href="/" aria-label="Finwell Mortgages – home"><?= logo() ?></a>

      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">
        <span class="nav-toggle-bars" aria-hidden="true"></span>
        <span class="nav-toggle-label">Menu</span>
      </button>

      <nav id="site-nav" class="site-nav" aria-label="Main">
        <ul class="nav-list">
          <li><a class="nav-link" href="/"<?= current_attr('/') ?>>Home</a></li>

          <li class="has-dropdown<?= is_current('/services/') ? ' is-section' : '' ?>">
            <button class="nav-link nav-trigger" type="button" aria-expanded="false" aria-controls="menu-services">
              Services <svg class="chevron" viewBox="0 0 12 8" width="12" height="8" aria-hidden="true" focusable="false"><path d="M1 1.5 6 6.5l5-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
            <div class="dropdown dropdown-wide" id="menu-services">
              <?php foreach ($services as $group): ?>
                <div class="dropdown-group">
                  <p class="dropdown-heading"><a href="<?= e($group['url']) ?>"<?= current_attr($group['url']) ?>><?= e($group['title']) ?></a></p>
                  <ul>
                    <?php foreach ($group['items'] as $item): ?>
                      <li><a href="<?= e($item['url']) ?>"<?= current_attr($item['url']) ?>><?= e($item['title']) ?></a></li>
                    <?php endforeach; ?>
                  </ul>
                </div>
              <?php endforeach; ?>
            </div>
          </li>

          <li class="has-dropdown<?= is_current('/calculators/') ? ' is-section' : '' ?>">
            <button class="nav-link nav-trigger" type="button" aria-expanded="false" aria-controls="menu-calculators">
              Calculators <svg class="chevron" viewBox="0 0 12 8" width="12" height="8" aria-hidden="true" focusable="false"><path d="M1 1.5 6 6.5l5-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
            <div class="dropdown" id="menu-calculators">
              <ul>
                <?php foreach ($calculators as $calc): ?>
                  <li><a href="<?= e($calc['url']) ?>"<?= current_attr($calc['url']) ?>><?= e($calc['title']) ?></a></li>
                <?php endforeach; ?>
              </ul>
            </div>
          </li>

          <li><a class="nav-link" href="/about/"<?= current_attr('/about/') ?>>About Us</a></li>
          <li><a class="nav-link" href="/contact/"<?= current_attr('/contact/') ?>>Contact Us</a></li>
        </ul>

        <div class="nav-mobile-actions">
          <?php if (phone_href() !== ''): ?>
            <a class="btn btn-outline" href="<?= e(phone_href()) ?>">Call us</a>
          <?php endif; ?>
          <?php if (email_href() !== ''): ?>
            <a class="btn btn-outline" href="<?= e(email_href()) ?>">Email us</a>
          <?php endif; ?>
          <a class="btn btn-primary" href="/contact/#appointment">Book an appointment</a>
        </div>
      </nav>

      <a class="btn btn-primary header-cta" href="/contact/#appointment">Book an appointment</a>
    </div>
  </header>

  <main id="main" tabindex="-1">

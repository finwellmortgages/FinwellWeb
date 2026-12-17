<?php
/*
 * PAGE NOT FOUND (404)
 * COMPLIANCE: The content of this page must be approved by Winstree Financial
 * Services' compliance team before going live.
 * Used by the server for missing pages (see .htaccess: ErrorDocument 404 /404.php).
 */
require __DIR__ . '/includes/bootstrap.php';
http_response_code(404);

$page = [
    'title'       => 'Page not found | Finwell Mortgages',
    'description' => 'Sorry, we couldn’t find that page.',
    'path'        => '/404.php',
    'body_class'  => 'page-404',
    'noindex'     => true,
];

require SITE_ROOT . '/includes/header.php';
?>

<section class="page-hero not-found" aria-labelledby="page-heading">
  <div class="container overview-intro">
    <p class="eyebrow">Error 404</p>
    <h1 id="page-heading">Sorry, we can’t find <span class="accent">that page.</span></h1>
    <p class="lead">If you typed the address, check it’s spelled correctly. If you followed a link, it may be out of date.</p>
    <div class="button-row">
      <a class="btn btn-primary" href="/">Go to the home page</a>
      <a class="btn btn-outline" href="/contact/">Contact us</a>
    </div>
  </div>
</section>

<section class="section" aria-labelledby="popular-heading">
  <div class="container">
    <h2 id="popular-heading" class="h3">Popular pages</h2>
    <ul class="card-grid card-grid-3 not-found-links">
      <li class="card">
        <h3 class="card-title"><a class="card-link" href="/services/mortgages/">Mortgages</a></h3>
        <p>Buying, remortgaging, moving home, buy-to-let and more.</p>
      </li>
      <li class="card">
        <h3 class="card-title"><a class="card-link" href="/services/protection/">Insurance &amp; protection</a></h3>
        <p>Life insurance, critical illness cover, income protection and more.</p>
      </li>
      <li class="card">
        <h3 class="card-title"><a class="card-link" href="/calculators/">Mortgage calculators</a></h3>
        <p>Affordability, repayments and stamp duty.</p>
      </li>
    </ul>
  </div>
</section>

<?php require SITE_ROOT . '/includes/footer.php'; ?>

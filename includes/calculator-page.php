<?php
/*
 * CALCULATOR PAGE TEMPLATE
 * Each calculator page sets $calc_page and then includes this file.
 *   key   – 'affordability', 'repayment', 'stamp-duty' or 'all' (tabs)
 *   path, meta_title, meta_description, h1 [line 1, line 2 in teal], intro
 */
require_once SITE_ROOT . '/includes/calculators.php';

$page = [
    'title'       => $calc_page['meta_title'],
    'description' => $calc_page['meta_description'],
    'path'        => $calc_page['path'],
    'body_class'  => 'page-calculator',
    'head_extra'  => calculator_scripts(),
];

require SITE_ROOT . '/includes/header.php';
?>

<section class="page-hero page-hero-compact" aria-labelledby="page-heading">
  <div class="container">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <ol>
        <li><a href="/">Home</a></li>
        <?php if ($calc_page['key'] !== 'all'): ?>
          <li><a href="/calculators/">Calculators</a></li>
        <?php endif; ?>
        <li><span aria-current="page"><?= e($calc_page['crumb']) ?></span></li>
      </ol>
    </nav>
    <div class="overview-intro">
      <p class="eyebrow">Mortgage calculators</p>
      <h1 id="page-heading"><?= e($calc_page['h1'][0]) ?> <span class="accent"><?= e($calc_page['h1'][1]) ?></span></h1>
      <p class="lead"><?= e($calc_page['intro']) ?></p>
    </div>
  </div>
</section>

<section class="section section-calc" aria-label="Calculator">
  <div class="container">
    <?php if ($calc_page['key'] === 'all'): ?>
      <h2 class="visually-hidden">Choose a calculator</h2>
      <?= calculator_tabs('calc') ?>
    <?php else: ?>
      <div class="calc-standalone"><?= calculator_panel($calc_page['key'], 'calc', 2) ?></div>
    <?php endif; ?>

    <?php if ($calc_page['key'] !== 'all'): ?>
      <nav class="other-calcs" aria-labelledby="other-calcs-heading">
        <h2 id="other-calcs-heading" class="h3">Other calculators</h2>
        <ul class="card-grid card-grid-3">
          <?php foreach ($calculators as $other): if ($other['url'] === $calc_page['path']) continue; ?>
            <li class="card">
              <h3 class="card-title"><a class="card-link" href="<?= e($other['url']) ?>"><?= e($other['title']) ?> calculator</a></h3>
              <p><?= e($other['summary']) ?></p>
              <span class="card-more" aria-hidden="true">Open calculator →</span>
            </li>
          <?php endforeach; ?>
        </ul>
      </nav>
    <?php endif; ?>
  </div>
</section>

<section class="cta-band" aria-labelledby="cta-heading">
  <div class="container cta-band-inner">
    <div>
      <h2 id="cta-heading">Want the real numbers? <span class="accent-light">Let’s talk.</span></h2>
      <p>Calculators give a rough idea. We’ll look at your actual circumstances and what lenders would offer – your first conversation is free and there’s no obligation.</p>
    </div>
    <div class="button-row">
      <a class="btn btn-teal btn-lg" href="/contact/?service=not-sure#appointment">Book an appointment</a>
    </div>
  </div>
</section>

<?php require SITE_ROOT . '/includes/footer.php'; ?>

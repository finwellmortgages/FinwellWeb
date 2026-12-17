<?php
/*
 * OVERVIEW PAGE TEMPLATE (Services, Mortgages, Insurance & Protection)
 * Each overview page sets $overview and then includes this file.
 *
 * $overview keys:
 *   path, meta_title, meta_description
 *   eyebrow, h1 [first line, second line in teal], intro
 *   groups   – which service groups to list: ['mortgages'], ['protection'] or both
 *   warnings – risk warnings to show
 */
$page = [
    'title'       => $overview['meta_title'],
    'description' => $overview['meta_description'],
    'path'        => $overview['path'],
    'body_class'  => 'page-overview',
];
$single_group = count($overview['groups']) === 1;

require SITE_ROOT . '/includes/header.php';
?>

<section class="page-hero" aria-labelledby="page-heading">
  <div class="container">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <ol>
        <li><a href="/">Home</a></li>
        <?php if ($single_group): ?>
          <li><a href="/services/">Services</a></li>
        <?php endif; ?>
        <li><span aria-current="page"><?= e($overview['eyebrow']) ?></span></li>
      </ol>
    </nav>
    <div class="overview-intro">
      <p class="eyebrow"><?= e($overview['eyebrow']) ?></p>
      <h1 id="page-heading"><?= e($overview['h1'][0]) ?> <span class="accent"><?= e($overview['h1'][1]) ?></span></h1>
      <p class="lead"><?= e($overview['intro']) ?></p>
      <div class="button-row">
        <a class="btn btn-primary btn-lg" href="/contact/#appointment">Book an appointment</a>
        <a class="btn btn-outline btn-lg" href="/#how-it-works">How it works</a>
      </div>
    </div>
    <?php if (!empty($overview['warnings'])): ?>
      <div class="risk-box" role="note" aria-label="Important information">
        <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path d="M12 3 2 20h20L12 3z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M12 10v4m0 3v.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        <div>
          <?php foreach ($overview['warnings'] as $warning): ?>
            <p><strong><?= e($warning) ?></strong></p>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="section" aria-label="Services">
  <div class="container">
    <?php foreach ($overview['groups'] as $key): $ov_group = $services[$key]; ?>
      <div class="service-group">
        <div class="service-group-head">
          <h2 class="h3"><?= e($ov_group['title']) ?></h2>
          <?php if (!$single_group): ?>
            <a class="text-link" href="<?= e($ov_group['url']) ?>">About our <?= e(strtolower($ov_group['title'])) ?> advice<span aria-hidden="true"> →</span></a>
          <?php endif; ?>
        </div>
        <ul class="card-grid">
          <?php foreach ($ov_group['items'] as $ov_item): ?>
            <li class="card service-card">
              <h3 class="card-title"><a class="card-link" href="<?= e($ov_item['url']) ?>"><?= e($ov_item['title']) ?></a></h3>
              <p><?= e($ov_item['summary']) ?></p>
              <span class="card-more" aria-hidden="true">Find out more →</span>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="cta-band" aria-labelledby="cta-heading">
  <div class="container cta-band-inner">
    <div>
      <h2 id="cta-heading">Not sure where <span class="accent-light">to start?</span></h2>
      <p>That’s completely normal. Tell us a little about your plans and we’ll point you in the right direction – your first conversation is free and there’s no obligation.</p>
    </div>
    <div class="button-row">
      <a class="btn btn-teal btn-lg" href="/contact/?service=not-sure#appointment">Book an appointment</a>
    </div>
  </div>
</section>

<?php require SITE_ROOT . '/includes/footer.php'; ?>

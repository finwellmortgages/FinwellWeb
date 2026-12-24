<?php
/*
 * SERVICE PAGE TEMPLATE
 * Each service page sets $service (its words) and then includes this file.
 * You don't need to edit this file to change a page's content.
 *
 * $service keys:
 *   key        – matches a 'value' in $services (config.php)
 *   group      – 'mortgages' or 'protection'
 *   meta_title, meta_description
 *   h1         – [first line, second line in teal]
 *   intro      – short intro paragraph
 *   who        – list: who this is for
 *   help       – list of [title, text]: how we can help (3–5)
 *   consider   – list of balanced points to think about
 *   faqs       – list of [question, answer] (4–6)
 *   warnings   – risk warnings shown in a box near the top and again lower down
 *   arranged   – optional "How this is arranged" text (e.g. referral to a specialist colleague)
 *   note       – optional placeholder note, shown highlighted
 */

// Named svc_* because the shared header and footer use $group and $item in their menu loops.
$svc_group = $services[$service['group']];
$svc_item = null;
foreach ($svc_group['items'] as $svc_candidate) {
    if ($svc_candidate['value'] === $service['key']) {
        $svc_item = $svc_candidate;
    }
}

$page = [
    'title'       => $service['meta_title'],
    'description' => $service['meta_description'],
    'path'        => $svc_item['url'],
    'body_class'  => 'page-service',
];
$book_url = '/contact/?service=' . rawurlencode($service['key']) . '#appointment';

require SITE_ROOT . '/includes/header.php';
?>

<section class="page-hero" aria-labelledby="page-heading">
  <div class="container">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <ol>
        <li><a href="/">Home</a></li>
        <li><a href="<?= e($svc_group['url']) ?>"><?= e($svc_group['title']) ?></a></li>
        <li><span aria-current="page"><?= e($svc_item['title']) ?></span></li>
      </ol>
    </nav>
    <div class="page-hero-grid">
      <div>
        <p class="eyebrow"><?= e($svc_group['title']) ?></p>
        <h1 id="page-heading"><?= e($service['h1'][0]) ?> <span class="accent"><?= e($service['h1'][1]) ?></span></h1>
        <p class="lead"><?= e($service['intro']) ?></p>
        <div class="button-row">
          <a class="btn btn-primary btn-lg" href="<?= e($book_url) ?>">Book an appointment</a>
          <?php if (phone_href() !== ''): ?>
            <a class="btn btn-outline btn-lg" href="<?= e(phone_href()) ?>">Call <?= e($site['phone_display']) ?></a>
          <?php endif; ?>
        </div>
      </div>
      <aside class="who-card" aria-labelledby="who-heading">
        <h2 id="who-heading">Who it’s for</h2>
        <ul class="tick-list">
          <?php foreach ($service['who'] as $who): ?>
            <li><?= e($who) ?></li>
          <?php endforeach; ?>
        </ul>
      </aside>
    </div>

    <div class="risk-box" role="note" aria-label="Important information">
      <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path d="M12 3 2 20h20L12 3z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M12 10v4m0 3v.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
      <div>
        <?php foreach ($service['warnings'] as $warning): ?>
          <p><strong><?= e($warning) ?></strong></p>
        <?php endforeach; ?>
      </div>
    </div>

    <?php if (!empty($service['arranged'])): ?>
      <div class="arranged-box">
        <h2 class="arranged-title">How this is arranged</h2>
        <p><?= e($service['arranged']) ?></p>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php if (!empty($service['note'])): ?>
  <div class="container">
    <p class="service-note"><span class="placeholder"><?= e($service['note']) ?></span></p>
  </div>
<?php endif; ?>

<section class="section" aria-labelledby="help-heading">
  <div class="container">
    <div class="section-head">
      <p class="eyebrow">How we can help</p>
      <h2 id="help-heading">What we’ll do <span class="accent">for you.</span></h2>
    </div>
    <ol class="help-grid">
      <?php foreach ($service['help'] as $i => $help): ?>
        <li class="help-item">
          <span class="help-number" aria-hidden="true"><?= $i + 1 ?></span>
          <h3><?= e($help[0]) ?></h3>
          <p><?= text_or_placeholder($help[1]) ?></p>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<section class="section section-tint" aria-labelledby="consider-heading">
  <div class="container consider-grid">
    <div class="section-head">
      <p class="eyebrow">Things to consider</p>
      <h2 id="consider-heading">Before <span class="accent">you decide.</span></h2>
      <p class="section-intro">Every situation is different. These are some of the points we’ll talk through with you, so you can weigh up the pros and cons.</p>
    </div>
    <ul class="consider-list">
      <?php foreach ($service['consider'] as $point): ?>
        <li><?= e($point) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="section" aria-labelledby="faq-heading">
  <div class="container faq-wrap">
    <div class="section-head">
      <p class="eyebrow">Questions</p>
      <h2 id="faq-heading">Frequently asked <span class="accent">questions.</span></h2>
    </div>
    <div class="faq-list">
      <?php foreach ($service['faqs'] as $faq): ?>
        <details class="faq">
          <summary><span><?= e($faq[0]) ?></span><svg class="faq-icon" viewBox="0 0 16 16" width="16" height="16" aria-hidden="true" focusable="false"><path d="M3 6l5 5 5-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></summary>
          <div class="faq-answer"><p><?= e($faq[1]) ?></p></div>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-tight" aria-labelledby="warning-heading">
  <div class="container">
    <div class="risk-panel">
      <h2 id="warning-heading">Important information</h2>
      <?php foreach ($service['warnings'] as $warning): ?>
        <p><?= e($warning) ?></p>
      <?php endforeach; ?>
      <p>The information on this page is general and isn’t personal advice. We’ll only make a recommendation after we’ve understood your circumstances and needs.</p>
    </div>
  </div>
</section>

<section class="cta-band" aria-labelledby="cta-heading">
  <div class="container cta-band-inner">
    <div>
      <h2 id="cta-heading">Talk it through <span class="accent-light">with Vijay.</span></h2>
      <p>Your first conversation is free and there’s no obligation. We’ll explain your options in plain English.</p>
    </div>
    <div class="button-row">
      <a class="btn btn-teal btn-lg" href="<?= e($book_url) ?>">Book an appointment</a>
      <?php if (phone_href() !== ''): ?>
        <a class="btn btn-ghost btn-lg" href="<?= e(phone_href()) ?>">Call <?= e($site['phone_display']) ?></a>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="section" aria-labelledby="related-heading">
  <div class="container">
    <div class="service-group-head">
      <h2 id="related-heading" class="h3">Other <?= e(strtolower($svc_group['title'])) ?> services</h2>
      <a class="text-link" href="<?= e($svc_group['url']) ?>">See all<span aria-hidden="true"> →</span></a>
    </div>
    <ul class="card-grid">
      <?php
      // The next three services in this group (wrapping round), so every page links onwards.
      $all = $svc_group['items'];
      $position = array_search($service['key'], array_column($all, 'value'));
      $related = [];
      for ($step = 1; $step <= 3 && $step < count($all); $step++) {
          $related[] = $all[($position + $step) % count($all)];
      }
      foreach ($related as $other):
      ?>
        <li class="card service-card">
          <h3 class="card-title"><a class="card-link" href="<?= e($other['url']) ?>"><?= e($other['title']) ?></a></h3>
          <p><?= e($other['summary']) ?></p>
          <span class="card-more" aria-hidden="true">Find out more →</span>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<?php require SITE_ROOT . '/includes/footer.php'; ?>

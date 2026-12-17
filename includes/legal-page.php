<?php
/*
 * LEGAL PAGE TEMPLATE
 * Each legal page sets $legal and captures its body HTML in $legal_body, then includes this file.
 *   path, title (page name), meta_title, meta_description, lead, updated
 *
 * COMPLIANCE: Legal pages are TEMPLATES. They must be completed, checked (ideally by
 * a legal/data-protection professional) and approved by Winstree Financial Services'
 * compliance team before going live. Remove the draft notice once approved.
 */
$page = [
    'title'       => $legal['meta_title'],
    'description' => $legal['meta_description'],
    'path'        => $legal['path'],
    'body_class'  => 'page-legal',
];

require SITE_ROOT . '/includes/header.php';

echo page_hero([['Home', '/'], [$legal['title'], null]], 'Legal', $legal['title'], '', $legal['lead']);
?>

<section class="section section-legal" aria-label="<?= e($legal['title']) ?>">
  <div class="container legal-layout">
    <div class="prose">
      <p class="draft-notice"><?= ph('DRAFT TEMPLATE – complete the placeholders and get this page approved by Winstree Financial Services’ compliance team before going live. Remove this notice once approved.') ?></p>
      <p class="legal-updated">Last updated: <?= text_or_placeholder($legal['updated'], '[DATE]') ?></p>
      <?= $legal_body ?>
    </div>
    <nav class="legal-nav" aria-labelledby="legal-nav-heading">
      <h2 id="legal-nav-heading" class="legal-nav-title">Legal information</h2>
      <ul>
        <?php foreach ($legal_pages as $item): ?>
          <li><a href="<?= e($item['url']) ?>"<?= $item['url'] === $legal['path'] ? ' aria-current="page"' : '' ?>><?= e($item['title']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>
  </div>
</section>

<?php require SITE_ROOT . '/includes/footer.php'; ?>

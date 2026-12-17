<?php
/*
 * Shared page footer: regulatory information (every page), then the site footer.
 * Regulatory wording comes from includes/config.php and must not be changed
 * without approval from Winstree Financial Services' compliance team.
 */
$social_labels = ['facebook' => 'Facebook', 'instagram' => 'Instagram', 'linkedin' => 'LinkedIn'];
$social_icons = [
    'facebook'  => '<path d="M14 8h3V4h-3a4 4 0 0 0-4 4v2H8v4h2v8h4v-8h3l1-4h-4V8z" fill="currentColor"/>',
    'instagram' => '<path d="M12 7.3A4.7 4.7 0 1 0 16.7 12 4.7 4.7 0 0 0 12 7.3zm0 7.7a3 3 0 1 1 3-3 3 3 0 0 1-3 3zm6-7.9a1.1 1.1 0 1 1-1.1-1.1A1.1 1.1 0 0 1 18 7.1zM21 7.2a5.4 5.4 0 0 0-1.5-3.8A5.4 5.4 0 0 0 15.8 2C14.3 2 9.7 2 8.2 2a5.4 5.4 0 0 0-3.8 1.4A5.4 5.4 0 0 0 3 7.2C2.9 8.7 2.9 15.3 3 16.8a5.4 5.4 0 0 0 1.4 3.8A5.4 5.4 0 0 0 8.2 22c1.5.1 6.1.1 7.6 0a5.4 5.4 0 0 0 3.8-1.4 5.4 5.4 0 0 0 1.4-3.8c.1-1.5.1-8.1 0-9.6z" fill="currentColor"/>',
    'linkedin'  => '<path d="M6.9 21H3.2V9h3.7zM5 7.4a2.1 2.1 0 1 1 2.2-2.1A2.1 2.1 0 0 1 5 7.4zM21 21h-3.7v-5.8c0-1.4 0-3.2-2-3.2s-2.2 1.5-2.2 3.1V21H9.4V9h3.5v1.6a3.9 3.9 0 0 1 3.5-1.9c3.7 0 4.4 2.5 4.4 5.6z" fill="currentColor"/>',
];
$active_social = array_filter($site['social']);
?>
  </main>

  <section class="regulatory" aria-labelledby="regulatory-heading">
    <div class="container">
      <h2 id="regulatory-heading" class="visually-hidden">Regulatory information</h2>
      <p class="regulatory-warning"><strong><?= e($regulatory['risk_warning']) ?></strong></p>
      <p><?= e($regulatory['ar_statement']) ?></p>
      <p><?= e($regulatory['fca_intro']) ?>
        <a href="<?= e($regulatory['fca_url']) ?>" target="_blank" rel="noopener"><?= e($regulatory['fca_link_text']) ?><span class="visually-hidden"> (opens in a new tab)</span></a></p>
      <p><?= e($regulatory['company']) ?></p>
      <p><?= e($regulatory['uk_only']) ?></p>
    </div>
  </section>

  <footer class="site-footer">
    <div class="container footer-grid">
      <div class="footer-about">
        <a class="brand brand-on-dark" href="/" aria-label="Finwell Mortgages – home"><?= logo() ?></a>
        <p><?= e($site['description']) ?></p>
        <?php if ($active_social): ?>
          <ul class="social-links" aria-label="Finwell Mortgages on social media">
            <?php foreach ($active_social as $network => $url): ?>
              <li><a href="<?= e($url) ?>" target="_blank" rel="noopener">
                <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false"><?= $social_icons[$network] ?></svg>
                <span class="visually-hidden"><?= e($social_labels[$network]) ?> (opens in a new tab)</span>
              </a></li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <p class="footer-small"><span class="placeholder">[SOCIAL MEDIA LINKS]</span></p>
        <?php endif; ?>
      </div>

      <nav class="footer-col" aria-labelledby="footer-quick">
        <h2 id="footer-quick" class="footer-heading">Quick links</h2>
        <ul>
          <li><a href="/">Home</a></li>
          <li><a href="/services/mortgages/">Mortgages</a></li>
          <li><a href="/services/protection/">Insurance &amp; Protection</a></li>
          <li><a href="/calculators/">Calculators</a></li>
          <li><a href="/about/">About Us</a></li>
          <li><a href="/contact/">Contact Us</a></li>
        </ul>
      </nav>

      <?php foreach ($services as $key => $group): ?>
        <nav class="footer-col" aria-labelledby="footer-<?= e($key) ?>">
          <h2 id="footer-<?= e($key) ?>" class="footer-heading"><?= e($group['title']) ?></h2>
          <ul>
            <?php foreach ($group['items'] as $item): ?>
              <li><a href="<?= e($item['url']) ?>"><?= e($item['title']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </nav>
      <?php endforeach; ?>

      <div class="footer-col">
        <h2 class="footer-heading">Get in touch</h2>
        <ul class="footer-contact">
          <li><?= contact_link('phone') ?></li>
          <li><?= contact_link('email') ?></li>
          <li><?= contact_link('whatsapp') ?></li>
          <li><span class="footer-small">Office hours: <?= text_or_placeholder($site['hours'], '[HOURS]') ?></span></li>
          <li><span class="footer-small">Based in <?= text_or_placeholder($site['area'], '[TOWN / AREA]') ?>, helping clients across the UK</span></li>
        </ul>
        <a class="btn btn-teal" href="/contact/#appointment">Book an appointment</a>
      </div>
    </div>

    <div class="container footer-bottom">
      <ul class="legal-links">
        <?php foreach ($legal_pages as $legal): ?>
          <li><a href="<?= e($legal['url']) ?>"><?= e($legal['title']) ?></a></li>
        <?php endforeach; ?>
        <li class="js-only"><button class="link-button footer-link-button" type="button" data-cookie-settings>Cookie settings</button></li>
      </ul>
      <p>&copy; <?= date('Y') ?> Finwell Mortgages. All rights reserved.</p>
    </div>
  </footer>
</body>
</html>

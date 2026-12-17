<?php
/*
 * HOME PAGE
 * COMPLIANCE: The content of this page must be approved by Winstree Financial
 * Services' compliance team before going live.
 */
require __DIR__ . '/includes/bootstrap.php';

$page = [
    'title'       => 'Mortgage & Protection Adviser in ' . $site['area'] . ' | Finwell Mortgages',
    'description' => 'Plain-English mortgage and protection advice from Finwell Mortgages in ' . $site['area'] . ', helping first-time buyers, home movers, landlords and business owners across the UK.',
    'path'        => '/',
    'body_class'  => 'page-home',
];

$steps = [
    ['title' => 'Free chat',                      'text' => 'We start with a no-obligation conversation about your plans, your circumstances and what matters to you.'],
    ['title' => 'We search the market',           'text' => 'We research suitable options from the lenders and providers available to us, based on what you’ve told us.'],
    ['title' => 'Recommendation & application',   'text' => 'We explain our recommendation in plain English, then help you with the application and paperwork.'],
    ['title' => 'Completion and aftercare',       'text' => 'We keep you updated through to completion, and stay in touch to review your mortgage and cover in future.'],
];

require SITE_ROOT . '/includes/header.php';
?>

<section class="hero" aria-labelledby="hero-heading">
  <div class="container hero-grid">
    <div class="hero-copy">
      <p class="badge"><span class="pulse" aria-hidden="true"></span> Mortgage &amp; protection advice</p>
      <h1 id="hero-heading">A clearer path to <span class="accent">your next home.</span></h1>
      <p class="lead">Friendly, plain-English advice for first-time buyers, home movers, landlords and business owners – from your first question to the day you get the keys, and beyond.</p>
      <div class="button-row">
        <a class="btn btn-primary btn-lg" href="#appointment">Book an appointment</a>
        <a class="btn btn-outline btn-lg" href="#calculators">Try our calculators</a>
      </div>
      <p class="hero-note">Based in <?= text_or_placeholder($site['area'], '[TOWN / AREA]') ?>, helping clients across the UK.</p>
    </div>

    <div class="hero-visual" aria-hidden="true">
      <div class="floating floating-one">A home for your plans<span>Mortgage guidance, made clearer</span></div>
      <div class="visual-card">
        <svg class="house" viewBox="0 0 360 300" fill="none" focusable="false">
          <path d="M38 142 180 28l142 114" stroke="#12C6AD" stroke-width="17" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M75 132v132h210V132" stroke="white" stroke-width="13" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M145 264v-91h70v91" stroke="#12C6AD" stroke-width="12" stroke-linejoin="round"/>
          <path d="M102 170h38v38h-38zM220 170h38v38h-38z" fill="white" opacity=".92"/>
          <path d="M102 226h25" stroke="white" stroke-width="8" stroke-linecap="round"/>
          <path d="M235 226h23" stroke="white" stroke-width="8" stroke-linecap="round"/>
        </svg>
      </div>
      <div class="floating floating-two">Your next chapter<span>Starts with a conversation</span></div>
    </div>
  </div>
</section>

<section class="section" id="services" aria-labelledby="services-heading">
  <div class="container">
    <div class="section-head">
      <p class="eyebrow">Our services</p>
      <h2 id="services-heading">Advice for every step <span class="accent">of your journey.</span></h2>
      <p class="section-intro">Whether you’re buying your first home, moving, remortgaging or protecting your family and business, we’ll explain your options clearly so you can decide what’s right for you.</p>
    </div>

    <?php foreach ($services as $key => $group): ?>
      <div class="service-group">
        <div class="service-group-head">
          <h3><?= e($group['title']) ?></h3>
          <a class="text-link" href="<?= e($group['url']) ?>">All <?= e(strtolower($group['title'])) ?> services<span aria-hidden="true"> →</span></a>
        </div>
        <ul class="card-grid">
          <?php foreach ($group['items'] as $item): ?>
            <li class="card service-card">
              <span class="card-icon card-icon-<?= e($key) ?>" aria-hidden="true">
                <?php if ($key === 'mortgages'): ?>
                  <svg viewBox="0 0 24 24" width="22" height="22" focusable="false"><path d="M3 11 12 4l9 7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M6 10v10h12V10" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <?php else: ?>
                  <svg viewBox="0 0 24 24" width="22" height="22" focusable="false"><path d="M12 3 5 6v5c0 4.5 3 8.3 7 10 4-1.7 7-5.5 7-10V6z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="m9 12 2 2 4-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <?php endif; ?>
              </span>
              <h4 class="card-title"><a class="card-link" href="<?= e($item['url']) ?>"><?= e($item['title']) ?></a></h4>
              <p><?= e($item['summary']) ?></p>
              <span class="card-more" aria-hidden="true">Find out more →</span>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="section section-tint" id="how-it-works" aria-labelledby="how-heading">
  <div class="container">
    <div class="section-head">
      <p class="eyebrow">How it works</p>
      <h2 id="how-heading">Four simple steps, <span class="accent">explained as we go.</span></h2>
    </div>
    <ol class="steps">
      <?php foreach ($steps as $i => $step): ?>
        <li class="step">
          <span class="step-number" aria-hidden="true"><?= $i + 1 ?></span>
          <h3><?= e($step['title']) ?></h3>
          <p><?= e($step['text']) ?></p>
        </li>
      <?php endforeach; ?>
    </ol>
    <p class="fee-note"><strong>Fees:</strong> <?= text_or_placeholder($site['fee_wording'], '[FEE WORDING]') ?></p>
  </div>
</section>

<section class="section" id="calculators" aria-labelledby="calculators-heading">
  <div class="container">
    <div class="section-head">
      <p class="eyebrow">Mortgage calculators</p>
      <h2 id="calculators-heading">Get a feel for <span class="accent">the numbers.</span></h2>
      <p class="section-intro">Quick estimates to help you plan. We’ll go through your real figures with you when we talk.</p>
    </div>
    <!-- PHASE 3: replace these cards with the tabbed calculators. -->
    <ul class="card-grid card-grid-3">
      <?php foreach ($calculators as $calc): ?>
        <li class="card calc-card">
          <h3 class="card-title"><a class="card-link" href="<?= e($calc['url']) ?>"><?= e($calc['title']) ?> calculator</a></h3>
          <p><?= e($calc['summary']) ?></p>
          <span class="card-more" aria-hidden="true">Open calculator →</span>
        </li>
      <?php endforeach; ?>
    </ul>
    <p class="disclaimer">These calculators are for illustration only and are not a mortgage offer or advice. Results depend on your circumstances and lender criteria.</p>
  </div>
</section>

<section class="section section-tint" id="adviser" aria-labelledby="adviser-heading">
  <div class="container adviser-grid">
    <div class="adviser-photo">
      <!-- Replace with: <img src="/assets/img/vijay.jpg" alt="Premananth (Vijay) Vijayakumar, Mortgage & Protection Adviser" width="480" height="560"> -->
      <div class="photo-placeholder" role="img" aria-label="Photo of Vijay to be added">
        <?= logo_mark('photo-placeholder-mark') ?>
        <span class="placeholder">[ADVISER PHOTO]</span>
      </div>
    </div>
    <div class="adviser-copy">
      <p class="eyebrow">Meet your adviser</p>
      <h2 id="adviser-heading">Hello, I’m <span class="accent">Vijay.</span></h2>
      <p class="adviser-role"><?= e($site['adviser_name']) ?> · <?= e($site['adviser_role']) ?></p>
      <p>Buying a home or protecting your family are big decisions, and the process can feel complicated. My job is to make it clearer. I’ll take the time to understand your situation, explain your options in plain English, and keep you updated at every stage – with no pressure and no jargon.</p>
      <p><span class="placeholder">[ADD A SHORT PERSONAL BIO – e.g. your background and why you became an adviser]</span></p>
      <div class="button-row">
        <a class="btn btn-primary" href="#appointment">Book an appointment</a>
        <a class="btn btn-outline" href="/about/">More about us</a>
      </div>
    </div>
  </div>
</section>

<section class="section" id="reviews" aria-labelledby="reviews-heading">
  <div class="container">
    <div class="section-head">
      <p class="eyebrow">Google reviews</p>
      <h2 id="reviews-heading">What our clients <span class="accent">say.</span></h2>
    </div>
    <!-- PHASE 5: real Google reviews load here (only after cookie consent). Never add sample reviews. -->
    <div class="reviews" data-endpoint="<?= e($site['reviews_endpoint']) ?>">
      <div class="reviews-fallback">
        <p>Read what our clients say about us on our Google Business Profile.</p>
        <?php if (!is_placeholder($site['google_profile_url'])): ?>
          <a class="btn btn-outline" href="<?= e($site['google_profile_url']) ?>" target="_blank" rel="noopener">Read our reviews on Google<span class="visually-hidden"> (opens in a new tab)</span></a>
        <?php else: ?>
          <p><span class="placeholder">[GOOGLE PROFILE LINK]</span></p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<section class="section section-tint" id="appointment" aria-labelledby="appointment-heading" tabindex="-1">
  <div class="container appointment-grid">
    <div class="appointment-copy">
      <p class="eyebrow">Book an appointment</p>
      <h2 id="appointment-heading">Let’s talk about <span class="accent">your plans.</span></h2>
      <p>Tell us a little about what you’re looking for and when suits you, and we’ll be in touch to arrange a time. Your first conversation is free and there’s no obligation.</p>
      <ul class="contact-list">
        <li><?= contact_link('phone') ?></li>
        <li><?= contact_link('email') ?></li>
        <li><?= contact_link('whatsapp') ?></li>
        <li class="contact-hours">Office hours: <?= text_or_placeholder($site['hours'], '[HOURS]') ?></li>
      </ul>
    </div>
    <div class="form-card">
      <?php $form_id = 'home-appointment'; require SITE_ROOT . '/includes/appointment-form.php'; ?>
    </div>
  </div>
</section>

<?php require SITE_ROOT . '/includes/footer.php'; ?>

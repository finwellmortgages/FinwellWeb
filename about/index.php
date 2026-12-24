<?php
/*
 * ABOUT US
 * COMPLIANCE: The content of this page must be approved by Winstree Financial
 * Services' compliance team before going live.
 * Do not add statistics, awards, lender numbers, years of experience or
 * testimonials unless they are true, can be evidenced and have been approved.
 */
require __DIR__ . '/../includes/bootstrap.php';

$page = [
    'title'       => 'About Finwell Mortgages | Mortgage & Protection Adviser in ' . $site['area'],
    'description' => 'Meet Vijay, the adviser behind Finwell Mortgages. Find out how we work, how we’re regulated and what to expect when you get in touch.',
    'path'        => '/about/',
    'body_class'  => 'page-about',
    'schema'      => [business_schema()],
];

$values = [
    ['Plain English', 'We explain your options clearly, without jargon, and we’re happy to go over anything as many times as you need.'],
    ['No pressure', 'Your first conversation is free and there’s no obligation. You decide if and when you want to go ahead.'],
    ['Your circumstances first', 'Our recommendations are based on what you tell us about your situation, your plans and what matters to you.'],
    ['Kept in the loop', 'We keep you updated at each stage, and we’re here to review your mortgage and cover when things change.'],
];

require SITE_ROOT . '/includes/header.php';
?>

<?= page_hero([['Home', '/'], ['About Us', null]], 'About us', 'A clearer path to', 'your next home.',
    'Finwell Mortgages offers friendly, plain-English mortgage and protection advice for homeowners, first-time buyers, landlords and business owners.') ?>

<section class="section" id="adviser" aria-labelledby="adviser-heading">
  <div class="container adviser-grid">
    <div class="adviser-photo">
      <img src="/assets/img/vijay.jpg" alt="Premananth (Vijay) Vijayakumar, Mortgage & Protection Adviser" width="360" height="360">
    </div>
    <div class="adviser-copy">
      <p class="eyebrow">Meet your adviser</p>
      <h2 id="adviser-heading">Hello, I’m <span class="accent">Vijay.</span></h2>
      <p class="adviser-role"><?= e($site['adviser_name']) ?> · <?= e($site['adviser_role']) ?></p>
      <p>Buying a home or protecting your family are big decisions, and the process can feel complicated. My job is to make it clearer. I’ll take the time to understand your situation, explain your options in plain English, and keep you updated at every stage – with no pressure and no jargon.</p>
      <p>I'm Vijay, a CeMAP-qualified mortgage and protection adviser at Finwell Mortgages. With a background managing projects in the financial sector, I bring an organised, detail-focused approach to every case. I help first-time buyers, home movers, remortgagers, landlords and business owners, with residential and buy-to-let mortgages, and I can introduce you to a trusted, authorised specialist colleague for second charge, commercial and equity release mortgages. I also help protect what matters most with life insurance, critical illness cover and income protection. Every client's situation is different, and finding the right solution for each one is what I enjoy most.</p>      
      <div class="button-row">
        <a class="btn btn-primary" href="/contact/#appointment">Book an appointment</a>
      </div>
    </div>
  </div>
</section>

<section class="section section-tint" aria-labelledby="values-heading">
  <div class="container">
    <div class="section-head">
      <p class="eyebrow">How we work</p>
      <h2 id="values-heading">Straightforward advice, <span class="accent">at your pace.</span></h2>
    </div>
    <ul class="value-grid">
      <?php foreach ($values as $value): ?>
        <li class="value-card">
          <h3><?= e($value[0]) ?></h3>
          <p><?= e($value[1]) ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="section" aria-labelledby="regulated-heading">
  <div class="container prose-grid">
    <div>
      <p class="eyebrow">Who we are</p>
      <h2 id="regulated-heading">How we’re <span class="accent">regulated.</span></h2>
    </div>
    <div class="prose">
      <p>Finwell Mortgages is an appointed representative of Winstree Financial Services Ltd, an independent mortgage firm authorised and regulated by the Financial Conduct Authority (FCA register number 810624). This means Winstree is responsible for the advice we give you.</p>
      <p>You can check both Winstree and Vijay on the FCA’s register.</p>
      <p><a href="https://register.fca.org.uk/s/individual?id=003Sk00000l6yRXIAY" target="_blank" rel="noopener">View my FCA register entry<span class="visually-hidden"> (opens in a new tab)</span></a></p>
      <h3>Mortgages: whole-of-market advice</h3>
      <p>We search the whole of the mortgage market to find the deal that suits you best. We aren't tied to any single lender, so our recommendation is based only on your needs and circumstances.</p>
      <p>We compare mortgages from high-street banks, building societies and specialist lenders, including many deals that are only available through a mortgage adviser. That means we can help with straightforward cases and with more complex ones, such as self-employed income, past credit problems and buy-to-let. For second charge, commercial and equity release mortgages, we introduce you to a trusted, authorised specialist colleague.</p>
      <p>A small number of lenders only offer deals directly to customers. We'll always tell you if we think one of those may be worth considering.</p>
      <h3>Protection: a range of carefully selected insurers</h3>
      <p>For life insurance, critical illness cover and income protection, we recommend policies from a range of leading UK insurers. We compare cover, price, definitions and claims support across these providers to recommend the policy that fits your needs and budget.</p>
      <p>We don't search the whole protection market, and we'll always tell you which insurers we've compared before you decide.</p>
      <h3>General insurance: a range of providers</h3>
      <p>For buildings and contents insurance and landlord insurance, we work with a range of insurers to find suitable cover for your home or rental property. We'll explain what's covered, any excesses and any important exclusions, so you know exactly what you're getting.</p>
      <h3>Fees</h3>
      <p><?= text_or_placeholder($site['fee_wording'], '[FEE WORDING]') ?></p>
      <p>Before we start work, we’ll give you our Terms of Business, which explain our service, how we’re paid and what to do if you’re unhappy.</p>
      <h3>Where we work</h3>
      <p>We’re based in <?= text_or_placeholder($site['area'], '[TOWN / AREA]') ?> and help clients across the UK. </p>
      <p>We meet clients however suits them best: over the phone, by video call or in person at their home, workplace or another convenient location. Appointments are flexible, including evenings and weekends by arrangement. Documents can be shared securely, and we keep you updated at every stage. If you need extra support, or would like someone with you, just let us know.</p>
    </div>
  </div>
</section>

<section class="section section-tint" id="reviews" aria-labelledby="reviews-heading">
  <div class="container">
    <div class="section-head">
      <p class="eyebrow">Google reviews</p>
      <h2 id="reviews-heading">What our clients <span class="accent">say.</span></h2>
    </div>
    <?php require SITE_ROOT . '/includes/reviews.php'; ?>
  </div>
</section>

<section class="cta-band" aria-labelledby="cta-heading">
  <div class="container cta-band-inner">
    <div>
      <h2 id="cta-heading">Ready to talk? <span class="accent-light">We’re here to help.</span></h2>
      <p>Tell us a little about your plans and we’ll arrange a time that suits you. Your first conversation is free and there’s no obligation.</p>
    </div>
    <div class="button-row">
      <a class="btn btn-teal btn-lg" href="/contact/#appointment">Book an appointment</a>
    </div>
  </div>
</section>

<?php require SITE_ROOT . '/includes/footer.php'; ?>

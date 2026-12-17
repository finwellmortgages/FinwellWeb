<?php
/*
 * CONTACT US
 * COMPLIANCE: The content of this page must be approved by Winstree Financial
 * Services' compliance team before going live.
 */
require __DIR__ . '/../includes/bootstrap.php';

$page = [
    'title'       => 'Contact Finwell Mortgages | Book a Free Mortgage Appointment',
    'description' => 'Book a free, no-obligation chat about your mortgage or protection. Call, email, message us on WhatsApp or send us your details and we’ll be in touch.',
    'path'        => '/contact/',
    'body_class'  => 'page-contact',
    'schema'      => [business_schema()],
];

require SITE_ROOT . '/includes/header.php';
?>

<?= page_hero([['Home', '/'], ['Contact Us', null]], 'Contact us', 'Let’s talk about', 'your plans.',
    'Your first conversation is free and there’s no obligation. Get in touch whichever way suits you, or send us your details and we’ll arrange a time.') ?>

<section class="section section-tint" id="appointment" aria-labelledby="appointment-heading" tabindex="-1">
  <div class="container appointment-grid">
    <div class="appointment-copy">
      <h2 id="appointment-heading" class="h3">Get in touch</h2>
      <ul class="contact-list contact-list-large">
        <li><?= contact_link('phone') ?></li>
        <li><?= contact_link('email') ?></li>
        <li><?= contact_link('whatsapp', '', 'Message us on WhatsApp') ?></li>
      </ul>
      <dl class="contact-details">
        <div>
          <dt>Office hours</dt>
          <dd><?= text_or_placeholder($site['hours'], '[HOURS]') ?></dd>
        </div>
        <div>
          <dt>Where we work</dt>
          <dd><?= text_or_placeholder($site['area'], '[TOWN / AREA]') ?>, and across the UK</dd>
        </div>
        <div>
          <dt>What happens next</dt>
          <dd>We’ll contact you <?= ph('RESPONSE TIME – e.g. within one working day') ?> to arrange a time to talk.</dd>
        </div>
      </dl>
      <p class="contact-note">Please don’t send bank details, passwords or copies of documents through this form or by email. We’ll explain how to share documents safely when we speak.</p>
    </div>
    <div class="form-card">
      <h2 class="h3 form-card-title">Request an appointment</h2>
      <?php $form_id = 'contact-appointment'; require SITE_ROOT . '/includes/appointment-form.php'; ?>
    </div>
  </div>
</section>

<?php require SITE_ROOT . '/includes/footer.php'; ?>

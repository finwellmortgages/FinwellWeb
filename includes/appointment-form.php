<?php
/*
 * Appointment / enquiry form. Used on the Home and Contact pages.
 * Field names match the Supabase `public.enquiries` table.
 * js/site.js sends it to the Supabase Edge Function `submit-enquiry`
 * (URL set in config.php as enquiry_endpoint).
 */
$form_id = $form_id ?? 'appointment-form';
$min_date = date('Y-m-d');
?>
<form class="appointment-form" id="<?= e($form_id) ?>" method="post" action="#" novalidate
      data-endpoint="<?= e($site['enquiry_endpoint']) ?>">

  <div class="form-errors" role="alert" tabindex="-1" hidden>
    <h3 class="form-errors-title">Please check the following:</h3>
    <ul></ul>
  </div>

  <div class="form-grid">
    <div class="field">
      <label for="<?= e($form_id) ?>-name">Full name</label>
      <input id="<?= e($form_id) ?>-name" name="full_name" type="text" autocomplete="name" required maxlength="120">
      <p class="field-error" id="<?= e($form_id) ?>-name-error" hidden></p>
    </div>

    <div class="field">
      <label for="<?= e($form_id) ?>-email">Email address</label>
      <input id="<?= e($form_id) ?>-email" name="email" type="email" autocomplete="email" required maxlength="254" spellcheck="false">
      <p class="field-error" id="<?= e($form_id) ?>-email-error" hidden></p>
    </div>

    <div class="field">
      <label for="<?= e($form_id) ?>-phone">Phone number <span class="field-note">(for calls or WhatsApp)</span></label>
      <input id="<?= e($form_id) ?>-phone" name="phone" type="tel" autocomplete="tel" maxlength="30">
      <p class="field-error" id="<?= e($form_id) ?>-phone-error" hidden></p>
    </div>

    <div class="field">
      <label for="<?= e($form_id) ?>-service">What can we help with?</label>
      <select id="<?= e($form_id) ?>-service" name="service" required>
        <option value="">Choose a service</option>
        <?php foreach ($services as $group): ?>
          <optgroup label="<?= e($group['title']) ?>">
            <?php foreach ($group['items'] as $item): ?>
              <option value="<?= e($item['value']) ?>"><?= e($item['title']) ?></option>
            <?php endforeach; ?>
          </optgroup>
        <?php endforeach; ?>
        <option value="not-sure">I’m not sure yet</option>
      </select>
      <p class="field-error" id="<?= e($form_id) ?>-service-error" hidden></p>
    </div>

    <fieldset class="field field-full">
      <legend>How would you like us to contact you?</legend>
      <div class="choice-row">
        <label class="choice"><input type="radio" name="contact_method" value="phone" required> Phone call</label>
        <label class="choice"><input type="radio" name="contact_method" value="email"> Email</label>
        <label class="choice"><input type="radio" name="contact_method" value="whatsapp"> WhatsApp</label>
      </div>
      <p class="field-error" id="<?= e($form_id) ?>-method-error" hidden></p>
    </fieldset>

    <div class="field">
      <label for="<?= e($form_id) ?>-date">Preferred date <span class="field-note">(optional)</span></label>
      <input id="<?= e($form_id) ?>-date" name="preferred_date" type="date" min="<?= e($min_date) ?>">
      <p class="field-error" id="<?= e($form_id) ?>-date-error" hidden></p>
    </div>

    <div class="field">
      <label for="<?= e($form_id) ?>-time">Preferred time of day</label>
      <select id="<?= e($form_id) ?>-time" name="preferred_time">
        <option value="any">Any time</option>
        <option value="morning">Morning</option>
        <option value="afternoon">Afternoon</option>
        <option value="evening">Evening</option>
      </select>
    </div>

    <div class="field field-full">
      <label for="<?= e($form_id) ?>-message">Anything you'd like us to know? <span class="field-note">(optional)</span></label>
      <textarea id="<?= e($form_id) ?>-message" name="message" rows="4" maxlength="2000"
                aria-describedby="<?= e($form_id) ?>-message-hint"></textarea>
      <p class="field-hint" id="<?= e($form_id) ?>-message-hint">Please don’t include bank details or other sensitive financial information.</p>
      <p class="field-error" id="<?= e($form_id) ?>-message-error" hidden></p>
    </div>

    <!-- Spam trap: hidden from people, left empty by real visitors. -->
    <div class="hp-field" aria-hidden="true">
      <label for="<?= e($form_id) ?>-website">Leave this field empty</label>
      <input id="<?= e($form_id) ?>-website" name="website" type="text" tabindex="-1" autocomplete="off">
    </div>

    <div class="field field-full">
      <label class="choice choice-consent">
        <input type="checkbox" id="<?= e($form_id) ?>-consent" name="consent" value="true" required aria-describedby="<?= e($form_id) ?>-consent-error">
        <span><?= str_replace('Privacy Policy', '<a href="/legal/privacy/">Privacy Policy</a>', e($consent_text)) ?>.</span>
      </label>
      <input type="hidden" name="consent_text" value="<?= e($consent_text) ?>">
      <p class="field-error" id="<?= e($form_id) ?>-consent-error" hidden></p>
    </div>
  </div>

  <div class="form-actions">
    <button class="btn btn-primary btn-lg" type="submit">Request an appointment</button>
    <p class="form-small">We’ll only use your details to respond to your enquiry.</p>
  </div>

  <div class="form-status" role="status" aria-live="polite" tabindex="-1"></div>
</form>

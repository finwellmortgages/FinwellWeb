<?php
/*
 * PRIVACY POLICY (template)
 * COMPLIANCE: The content of this page must be approved by Winstree Financial
 * Services' compliance team before going live. Have it checked against your
 * actual data use, your Winstree agreement and your ICO registration.
 */
require __DIR__ . '/../../includes/bootstrap.php';

$legal = [
    'path'             => '/legal/privacy/',
    'title'            => 'Privacy Policy',
    'meta_title'       => 'Privacy Policy | Finwell Mortgages',
    'meta_description' => 'How Finwell Mortgages collects, uses and protects your personal information when you use our website or ask us for advice.',
    'lead'             => 'How we collect, use and protect your personal information, and the rights you have over it.',
    'updated'          => '[DATE]',
];

ob_start(); ?>
<h2>Who we are</h2>
<p>This policy explains how Finwell Mortgages (“we”, “us”) uses personal information when you visit this website or contact us. Finwell Mortgages is an appointed representative of Winstree Financial Services Ltd, which is authorised and regulated by the Financial Conduct Authority (FCA register number 810624).</p>
<p>The data controller for your information is <?= ph('DATA CONTROLLER – confirm whether this is Finwell Mortgages, Winstree Financial Services Ltd, or both as joint controllers') ?>. ICO registration number: <?= ph('ICO REGISTRATION NUMBER') ?>.</p>
<p>If you have any questions about this policy or your information, contact us at <?= text_or_placeholder($site['email'], '[EMAIL]') ?> or <?= ph('POSTAL ADDRESS') ?>.</p>

<h2>Information we collect</h2>
<h3>When you use our appointment form</h3>
<ul>
  <li>Your name, email address and phone number</li>
  <li>The service you’re interested in, how you’d like us to contact you and when</li>
  <li>Anything you write in the message box</li>
  <li>Your agreement to us contacting you, and the wording you agreed to</li>
  <li>The page you sent the form from and your browser type</li>
  <li>A scrambled (“hashed”) version of your IP address, which we use to stop spam and repeated submissions. We don’t store your actual IP address.</li>
</ul>
<h3>When you become a client</h3>
<p>To give you advice, we’ll need more detailed information, which may include your income, outgoings, credit history, employment, family circumstances and, for protection, your health. We’ll explain this at the time. <?= ph('CONFIRM how client information is collected and stored – e.g. Winstree’s systems – and link to Winstree’s privacy notice if it applies') ?></p>
<h3>When you use our calculators</h3>
<p>Our calculators work entirely in your browser. We don’t store or see the figures you enter.</p>

<h2>How we use your information, and our lawful basis</h2>
<table>
  <caption class="visually-hidden">How we use your information and the lawful basis for each use</caption>
  <thead><tr><th scope="col">What we do</th><th scope="col">Lawful basis</th></tr></thead>
  <tbody>
    <tr><td>Reply to your enquiry and arrange an appointment</td><td>Taking steps at your request before entering into a contract, and our legitimate interest in responding to enquiries</td></tr>
    <tr><td>Give you mortgage and protection advice and arrange products</td><td>Performing our contract with you; legal obligations. For health information needed for protection: your explicit consent <?= ph('CONFIRM') ?></td></tr>
    <tr><td>Keep records required by the FCA and other regulators</td><td>Legal obligation</td></tr>
    <tr><td>Prevent spam and misuse of our website</td><td>Our legitimate interest in keeping our website secure</td></tr>
    <tr><td>Show our Google reviews (only if you allow it)</td><td>Your consent, which you can withdraw at any time using “Cookie settings”</td></tr>
  </tbody>
</table>
<p>We don’t sell your information, and we won’t send you marketing unless you’ve agreed to it.</p>

<h2>Who we share it with</h2>
<p>We only share your information where we need to, and with organisations that protect it properly:</p>
<ul>
  <li><strong>Winstree Financial Services Ltd</strong>, our principal firm, which oversees our advice and our compliance with FCA rules</li>
  <li><strong>Lenders, insurers and other product providers</strong> – only when you ask us to apply for a product on your behalf</li>
  <li><strong>Service providers</strong> that help us run our website and business:
    <ul>
      <li>Hostinger – website hosting</li>
      <li>Supabase – secure storage of enquiries from our website <?= ph('DATA REGION – e.g. London (eu-west-2)') ?></li>
      <li>Resend – sending emails about your enquiry</li>
      <li>Google – showing our reviews, only if you allow Google content</li>
      <li><?= ph('OTHER PROVIDERS – e.g. email provider, CRM, sourcing systems') ?></li>
    </ul>
  </li>
  <li><strong>Regulators, law enforcement or others</strong> where the law requires it</li>
</ul>
<p>Some of these providers may process information outside the UK. Where they do, we make sure appropriate safeguards are in place, such as the UK International Data Transfer Agreement or the UK Addendum to the EU Standard Contractual Clauses. <?= ph('CONFIRM for each provider') ?></p>

<h2>How long we keep it</h2>
<ul>
  <li>Website enquiries that don’t lead to advice: <?= ph('PERIOD – e.g. 12 months') ?></li>
  <li>Client records: <?= ph('PERIOD – as required by FCA rules and Winstree’s policy') ?></li>
</ul>

<h2>Your rights</h2>
<p>You have the right to:</p>
<ul>
  <li>ask for a copy of the information we hold about you</li>
  <li>ask us to correct information that’s wrong or incomplete</li>
  <li>ask us to delete your information, or restrict how we use it</li>
  <li>object to us using your information based on our legitimate interests</li>
  <li>ask us to transfer information you gave us to another organisation</li>
  <li>withdraw your consent at any time, where we rely on it</li>
</ul>
<p>Some rights have limits – for example, we may need to keep records for regulatory reasons. To use any of these rights, contact us using the details above. We’ll respond within one month.</p>

<h2>Keeping your information safe</h2>
<p>We use secure, encrypted connections and limit access to people who need it. Please don’t send bank details, passwords or copies of documents through our website form or by email – we’ll explain how to share documents safely when we speak.</p>

<h2>Cookies</h2>
<p>See our <a href="/legal/cookies/">Cookie Policy</a> for how we use cookies and similar technologies.</p>

<h2>Complaints</h2>
<p>If you’re unhappy with how we’ve used your information, please contact us first so we can try to put it right. You also have the right to complain to the Information Commissioner’s Office (ICO): visit <a href="https://ico.org.uk/make-a-complaint/" target="_blank" rel="noopener">ico.org.uk/make-a-complaint<span class="visually-hidden"> (opens in a new tab)</span></a> or call 0303 123 1113.</p>

<h2>Changes to this policy</h2>
<p>We may update this policy from time to time. The date at the top shows when it was last changed.</p>
<?php
$legal_body = ob_get_clean();
require SITE_ROOT . '/includes/legal-page.php';

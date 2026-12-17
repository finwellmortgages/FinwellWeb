<?php
/*
 * COMPLAINTS (template)
 * COMPLIANCE: The content of this page must be approved by Winstree Financial
 * Services' compliance team before going live. Use Winstree's complaints
 * procedure and contact details – as principal firm, Winstree handles complaints.
 */
require __DIR__ . '/../../includes/bootstrap.php';

$legal = [
    'path'             => '/legal/complaints/',
    'title'            => 'Complaints',
    'meta_title'       => 'Complaints | Finwell Mortgages',
    'meta_description' => 'How to make a complaint about Finwell Mortgages, what happens next, and your right to refer your complaint to the Financial Ombudsman Service.',
    'lead'             => 'We want to get things right. If you’re unhappy, here’s how to tell us and what happens next.',
    'updated'          => '[DATE]',
];

ob_start(); ?>
<h2>How to complain</h2>
<p>If you’re unhappy with any part of our service, please tell us. You can complain by phone, by email, in writing or in person, and it won’t affect how we treat you.</p>
<ul>
  <li>Email: <?= ph('COMPLAINTS EMAIL – e.g. Winstree’s complaints address') ?></li>
  <li>Phone: <?= ph('COMPLAINTS PHONE') ?></li>
  <li>Post: <?= ph('COMPLAINTS ADDRESS – e.g. Compliance Department, Winstree Financial Services Ltd, Wellington House, 90/92 Butt Road, Colchester, Essex CO3 3DA – please confirm') ?></li>
</ul>
<p>Finwell Mortgages is an appointed representative of Winstree Financial Services Ltd, which is responsible for handling complaints about our advice.</p>
<p>It helps if you tell us your name and contact details, what went wrong, and what you’d like us to do to put it right.</p>

<h2>What happens next</h2>
<ol>
  <li>We’ll acknowledge your complaint promptly and tell you who is dealing with it.</li>
  <li>We’ll look into it fairly and keep you updated.</li>
  <li>We’ll send you our final response in writing within 8 weeks of receiving your complaint. If we can’t, we’ll write to explain why and tell you when we expect to respond.</li>
</ol>
<p><?= ph('CONFIRM timescales and steps against Winstree’s complaints procedure') ?></p>

<h2>The Financial Ombudsman Service</h2>
<p>If you’re not happy with our final response, or we haven’t sent it within 8 weeks, you can refer your complaint to the Financial Ombudsman Service. It’s free and independent. You normally need to contact them within 6 months of the date of our final response.</p>
<ul>
  <li>Website: <a href="https://www.financial-ombudsman.org.uk" target="_blank" rel="noopener">financial-ombudsman.org.uk<span class="visually-hidden"> (opens in a new tab)</span></a></li>
  <li>Phone: 0800 023 4567</li>
  <li>Post: Financial Ombudsman Service, Exchange Tower, London E14 9SR</li>
</ul>
<p>The Ombudsman can’t look at every type of complaint. Our final response will tell you whether you can refer your complaint to them.</p>
<?php
$legal_body = ob_get_clean();
require SITE_ROOT . '/includes/legal-page.php';

<?php
/*
 * TERMS OF BUSINESS (template)
 * COMPLIANCE: The content of this page must be approved by Winstree Financial
 * Services' compliance team before going live. Ideally publish Winstree's own
 * approved Terms of Business / initial disclosure wording here instead.
 */
require __DIR__ . '/../../includes/bootstrap.php';

$legal = [
    'path'             => '/legal/terms-of-business/',
    'title'            => 'Terms of Business',
    'meta_title'       => 'Terms of Business | Finwell Mortgages',
    'meta_description' => 'The terms on which Finwell Mortgages provides mortgage and protection advice, including our regulatory status, services, fees and how we are paid.',
    'lead'             => 'The basis on which we provide our services. We’ll also give you a copy before we start work for you.',
    'updated'          => '[DATE]',
];

ob_start(); ?>
<p><?= ph('Replace this template with the Terms of Business / client agreement approved by Winstree Financial Services Ltd, if available') ?></p>

<h2>About us</h2>
<p>Finwell Mortgages is an appointed representative of Winstree Financial Services Ltd, an independent mortgage firm authorised and regulated by the Financial Conduct Authority (FCA register number 810624). You can check this on the <a href="https://register.fca.org.uk/" target="_blank" rel="noopener">FCA register<span class="visually-hidden"> (opens in a new tab)</span></a>.</p>
<p><?= ph('COMPANY DETAILS – the legal name, company number and registered office of Finwell Mortgages, if different from the details in the footer') ?></p>

<h2>Our services</h2>
<h3>Mortgages</h3>
<p><?= ph('RANGE – e.g. “We offer advice on mortgages from the whole of the market” or “from a panel of lenders”, and any exclusions such as direct-only deals') ?></p>
<p>Not all the mortgages we can help with are regulated by the FCA. Most buy-to-let mortgages and commercial mortgages are not regulated, and we’ll tell you if this applies to you.</p>
<h3>Protection and insurance</h3>
<p><?= ph('RANGE – e.g. whether we advise on products from a range of insurers or a single insurer, and whether general insurance such as buildings & contents and landlord insurance is arranged by us or by referral to another firm') ?></p>

<h2>Fees and how we are paid</h2>
<p><?= text_or_placeholder($site['fee_wording'], '[FEE WORDING]') ?></p>
<p><?= ph('WHEN FEES ARE PAYABLE AND WHETHER THEY ARE REFUNDABLE') ?></p>
<p>We usually also receive commission from the lender or insurer when a product goes ahead. We’ll tell you about any fees and commission before you commit. <?= ph('CONFIRM') ?></p>

<h2>Cancelling</h2>
<p><?= ph('CANCELLATION RIGHTS – for our service and for products, e.g. 30-day cancellation period for protection policies') ?></p>

<h2>Complaints</h2>
<p>If you’re unhappy with our service, please see our <a href="/legal/complaints/">complaints procedure</a>. You may be able to refer your complaint to the Financial Ombudsman Service.</p>

<h2>Financial Services Compensation Scheme (FSCS)</h2>
<p><?= ph('FSCS WORDING – confirm with Winstree, e.g. the cover for mortgage advice and arranging, and for insurance advice') ?> More information is available at <a href="https://www.fscs.org.uk" target="_blank" rel="noopener">fscs.org.uk<span class="visually-hidden"> (opens in a new tab)</span></a>.</p>

<h2>Your information</h2>
<p>We use your personal information as described in our <a href="/legal/privacy/">Privacy Policy</a>.</p>

<h2>Using this website</h2>
<p>The information on this website is general guidance, not personal advice. Our calculators are for illustration only and are not a mortgage offer or advice. Results depend on your circumstances and lender criteria.</p>
<p>The guidance and/or information contained within the website is subject to UK regulatory regime and is therefore targeted at consumers based in the UK.</p>

<h2>Law</h2>
<p>These terms are governed by the law of England and Wales. <?= ph('CONFIRM') ?></p>
<?php
$legal_body = ob_get_clean();
require SITE_ROOT . '/includes/legal-page.php';

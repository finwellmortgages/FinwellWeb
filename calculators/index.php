<?php
/*
 * CALCULATORS (all three, in tabs)
 * COMPLIANCE: The content of this page must be approved by Winstree Financial
 * Services' compliance team before going live.
 */
require __DIR__ . '/../includes/bootstrap.php';
$calc_page = [
    'key'              => 'all',
    'path'             => '/calculators/',
    'crumb'            => 'Calculators',
    'meta_title'       => 'Mortgage Calculators: Affordability, Repayments & Stamp Duty | Finwell Mortgages',
    'meta_description' => 'Free mortgage calculators: estimate how much you could borrow, your monthly repayments, and stamp duty in England & NI, Scotland or Wales.',
    'h1'               => ['Get a feel for', 'the numbers.'],
    'intro'            => 'Quick estimates to help you plan. They’re for illustration only – we’ll go through your real figures with you when we talk.',
];

require SITE_ROOT . '/includes/calculator-page.php';
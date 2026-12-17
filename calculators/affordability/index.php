<?php
/*
 * AFFORDABILITY CALCULATOR
 * COMPLIANCE: The content of this page must be approved by Winstree Financial
 * Services' compliance team before going live.
 */
require __DIR__ . '/../../includes/bootstrap.php';
$calc_page = [
    'key'              => 'affordability',
    'path'             => '/calculators/affordability/',
    'crumb'            => 'Affordability',
    'meta_title'       => 'Mortgage Affordability Calculator | How Much Could I Borrow? | Finwell Mortgages',
    'meta_description' => 'Get a rough idea of how much you might be able to borrow for a mortgage, based on your income and regular commitments.',
    'h1'               => ['How much could', 'you borrow?'],
    'intro'            => 'Enter your income and regular commitments for a rough estimate. Lenders each work things out differently, so we’ll give you a clearer picture when we talk.',
];

require SITE_ROOT . '/includes/calculator-page.php';
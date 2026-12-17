<?php
/*
 * REPAYMENT CALCULATOR
 * COMPLIANCE: The content of this page must be approved by Winstree Financial
 * Services' compliance team before going live.
 */
require __DIR__ . '/../../includes/bootstrap.php';
$calc_page = [
    'key'              => 'repayment',
    'path'             => '/calculators/repayment/',
    'crumb'            => 'Repayment',
    'meta_title'       => 'Mortgage Repayment Calculator | Monthly Payments | Finwell Mortgages',
    'meta_description' => 'Work out your monthly mortgage payments, total interest and total amount repayable, for repayment or interest-only mortgages.',
    'h1'               => ['What could your', 'payments be?'],
    'intro'            => 'See an estimate of your monthly payments, the total interest and how your balance would come down over time.',
];

require SITE_ROOT . '/includes/calculator-page.php';
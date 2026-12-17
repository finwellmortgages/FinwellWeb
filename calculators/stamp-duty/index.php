<?php
/*
 * STAMP DUTY CALCULATOR (SDLT, LBTT, LTT)
 * COMPLIANCE: The content of this page must be approved by Winstree Financial
 * Services' compliance team before going live.
 */
require __DIR__ . '/../../includes/bootstrap.php';
$calc_page = [
    'key'              => 'stamp-duty',
    'path'             => '/calculators/stamp-duty/',
    'crumb'            => 'Stamp Duty',
    'meta_title'       => 'Stamp Duty Calculator for England, NI, Scotland & Wales | Finwell Mortgages',
    'meta_description' => 'Estimate Stamp Duty (SDLT) in England & Northern Ireland, LBTT in Scotland or LTT in Wales, for first-time buyers, home movers and additional properties.',
    'h1'               => ['Stamp duty,', 'worked out.'],
    'intro'            => 'Estimate the property tax on a home in England and Northern Ireland, Scotland or Wales, with a band-by-band breakdown.',
];

require SITE_ROOT . '/includes/calculator-page.php';
<?php
/*
 * MORTGAGES OVERVIEW
 * COMPLIANCE: The content of this page must be approved by Winstree Financial
 * Services' compliance team before going live.
 */
require __DIR__ . '/../../includes/bootstrap.php';

$overview = [
    'path'             => '/services/mortgages/',
    'meta_title'       => 'Mortgage Advice in ' . $site['area'] . ' | Finwell Mortgages',
    'meta_description' => 'Mortgage advice for first-time buyers, home movers, remortgages, landlords, business owners and later life, explained in plain English.',
    'eyebrow'          => 'Mortgages',
    'h1'               => ['Mortgage advice,', 'made clearer.'],
    'intro'            => 'From your first home to later life, we’ll help you understand your mortgage options, explain the costs and risks in plain English, and support you all the way to completion.',
    'groups'           => ['mortgages'],
    'warnings'         => [$warnings['repossession']],
];

require SITE_ROOT . '/includes/overview-page.php';

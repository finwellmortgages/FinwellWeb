<?php
/*
 * ALL SERVICES
 * COMPLIANCE: The content of this page must be approved by Winstree Financial
 * Services' compliance team before going live.
 */
require __DIR__ . '/../includes/bootstrap.php';

$overview = [
    'path'             => '/services/',
    'meta_title'       => 'Our Services | Mortgage & Protection Advice | Finwell Mortgages',
    'meta_description' => 'All our mortgage and protection services in one place, from first-time buyer mortgages to life insurance and business protection.',
    'eyebrow'          => 'Services',
    'h1'               => ['Advice for every step', 'of your journey.'],
    'intro'            => 'Whether you’re buying, moving, remortgaging, investing or protecting your family and business, we’ll explain your options clearly so you can decide what’s right for you.',
    'groups'           => ['mortgages', 'protection'],
    'warnings'         => [$warnings['repossession']],
];

require SITE_ROOT . '/includes/overview-page.php';

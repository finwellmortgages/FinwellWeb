<?php
/*
 * INSURANCE & PROTECTION OVERVIEW
 * COMPLIANCE: The content of this page must be approved by Winstree Financial
 * Services' compliance team before going live.
 */
require __DIR__ . '/../../includes/bootstrap.php';

$overview = [
    'path'             => '/services/protection/',
    'meta_title'       => 'Insurance & Protection Advice in ' . $site['area'] . ' | Finwell Mortgages',
    'meta_description' => 'Life insurance, critical illness cover, income protection and business protection, explained in plain English so you can protect what matters.',
    'eyebrow'          => 'Insurance & Protection',
    'h1'               => ['Protect your home,', 'family and business.'],
    'intro'            => 'The right cover can help you and your family keep your home and your plans on track if the unexpected happens. We’ll help you work out what you need, what it costs and what it does and doesn’t cover.',
    'groups'           => ['protection'],
    'warnings'         => [$warnings['protection']],
];

require SITE_ROOT . '/includes/overview-page.php';

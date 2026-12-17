<?php
/*
 * COMMERCIAL MORTGAGES
 * COMPLIANCE: The content of this page must be approved by Winstree Financial
 * Services' compliance team before going live.
 * CONFIRM: whether commercial mortgages are arranged directly or referred to a specialist.
 */
require __DIR__ . '/../../../includes/bootstrap.php';

$service = [
    'key'   => 'commercial',
    'group' => 'mortgages',
    'meta_title'       => 'Commercial Mortgages in ' . $site['area'] . ' | Finwell Mortgages',
    'meta_description' => 'Finance for business premises and commercial property, for owner-occupiers and investors. Plain-English guidance on what lenders look for.',
    'h1'    => ['Commercial mortgages', 'for your business.'],
    'intro' => 'Whether you’re buying premises for your own business or investing in commercial property, we’ll help you understand your finance options and what lenders will look for.',
    'who'   => [
        'Business owners buying their own premises',
        'Investors in commercial property',
        'Buyers of mixed-use property, such as a shop with a flat above',
        'Owners refinancing existing commercial property',
    ],
    'help'  => [
        ['Understand your business and plans', 'We start by understanding your business, the property and what you want to achieve.'],
        ['Prepare a clear proposal', 'We help you pull together the accounts, projections and property details lenders will want to see.'],
        ['Research suitable lenders', 'We look at lenders whose criteria fit your business and the property.'],
        ['Support you to completion', 'We keep things moving through the valuation and legal work.'],
    ],
    'consider' => [
        'Lenders usually want a larger deposit, often 25% to 40%, and will look closely at your business accounts and trading history.',
        'Interest rates and fees can be higher than for residential mortgages, and terms are often shorter.',
        'You may be asked to give a personal guarantee, which means you could be personally responsible if the business can’t repay.',
        'Commercial mortgages are not regulated by the Financial Conduct Authority, so some of the protections that apply to regulated mortgages won’t apply.',
        'Commercial property values and rental demand can fall as well as rise.',
    ],
    'faqs' => [
        ['What counts as commercial property?', 'Offices, shops, warehouses, workshops, pubs and restaurants, and mixed-use buildings such as a shop with a flat above.'],
        ['How much deposit will I need?', 'Typically 25% to 40% of the property’s value, depending on the lender, the property and your business.'],
        ['Can a new business get a commercial mortgage?', 'It’s harder, but some lenders will consider it, especially if you have relevant experience or a larger deposit.'],
        ['What’s the difference between owner-occupier and investment?', 'Owner-occupier means your own business uses the premises. Investment means you let the property to tenants, so lenders focus on the rent.'],
        ['Are commercial mortgages regulated?', 'No. Commercial mortgages are not regulated by the Financial Conduct Authority.'],
    ],
    'warnings' => [$warnings['commercial'], $warnings['repossession']],
    'note'     => '[CONFIRM: Does Vijay arrange commercial mortgages directly, or refer clients to a specialist? Update this page to match.]',
];

require SITE_ROOT . '/includes/service-page.php';

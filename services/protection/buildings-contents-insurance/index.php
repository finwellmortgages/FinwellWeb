<?php
/*
 * BUILDINGS & CONTENTS INSURANCE (general insurance)
 * COMPLIANCE: The content of this page must be approved by Winstree Financial
 * Services' compliance team before going live.
 * CONFIRM: whether buildings & contents insurance is arranged directly or referred to a partner.
 */
require __DIR__ . '/../../../includes/bootstrap.php';

$service = [
    'key'   => 'buildings-contents',
    'group' => 'protection',
    'meta_title'       => 'Buildings & Contents Insurance in ' . $site['area'] . ' | Finwell Mortgages',
    'meta_description' => 'Buildings and contents insurance explained in plain English, including what your mortgage lender needs and how to avoid being underinsured.',
    'h1'    => ['Buildings & contents', 'insurance for your home.'],
    'intro' => 'Buildings insurance covers the structure of your home, and contents insurance covers your belongings. If you have a mortgage, your lender will usually require buildings insurance from the day you exchange contracts.',
    'who'   => [
        'People buying a home',
        'Homeowners whose insurance is due for renewal',
        'Homeowners remortgaging to a new lender',
        'Anyone who wants to check they’re properly covered',
    ],
    'help'  => [
        ['Work out the cover you need', 'We help you think about the rebuild cost of your home, the value of your belongings and any high-value items.'],
        ['Meet your lender’s requirements', 'We make sure buildings cover is in place from exchange of contracts, as most lenders require.'],
        ['Arrange or refer', '[CONFIRM: describe whether we arrange this cover directly or introduce you to a partner, and who that partner is].'],
        ['Review it each year', 'We remind you to check your cover still fits when your policy is due for renewal.'],
    ],
    'consider' => [
        'Buildings cover should be based on the cost of rebuilding your home, which can be different from its market value.',
        'If your contents are insured for less than they’re worth, a claim could be reduced.',
        'Check the excess, whether accidental damage is included, and the limits for valuable items.',
        'The lowest price doesn’t always mean the right cover. Compare what’s included, not just the premium.',
    ],
    'faqs' => [
        ['Do I need buildings insurance?', 'If you have a mortgage, your lender will almost always require it. If you own a leasehold flat, the building may already be insured by the freeholder – check your lease.'],
        ['When should my cover start?', 'Usually from the day you exchange contracts, because from then you’re normally responsible for the property.'],
        ['What’s the difference between buildings and contents insurance?', 'Buildings insurance covers the structure, such as walls, roof and fitted kitchen. Contents insurance covers your belongings, such as furniture, electronics and clothes.'],
        ['How much contents cover do I need?', 'Enough to replace everything you own with new items. Going room by room is a good way to estimate it.'],
        ['Is accidental damage included?', 'Not always. It’s often an optional extra, so check your policy.'],
    ],
    'warnings' => [$warnings['general_insurance']],
    'note'     => '[CONFIRM: Do you arrange buildings and contents insurance directly, or refer clients to a partner? If a partner, name them and explain how the referral works.]',
];

require SITE_ROOT . '/includes/service-page.php';

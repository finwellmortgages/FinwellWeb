<?php
/*
 * LANDLORD INSURANCE (general insurance)
 * COMPLIANCE: The content of this page must be approved by Winstree Financial
 * Services' compliance team before going live.
 * CONFIRM: whether landlord insurance is arranged directly or referred to a partner.
 */
require __DIR__ . '/../../../includes/bootstrap.php';

$service = [
    'key'   => 'landlord-insurance',
    'group' => 'protection',
    'meta_title'       => 'Landlord Insurance in ' . $site['area'] . ' | Finwell Mortgages',
    'meta_description' => 'Landlord insurance explained: buildings, liability, contents and loss of rent cover for rental properties, in plain English.',
    'h1'    => ['Landlord insurance', 'for your rental property.'],
    'intro' => 'Landlord insurance can protect your rental property and the income from it, with cover for the building, your liability to tenants and visitors, and optional extras such as loss of rent.',
    'who'   => [
        'Buy-to-let landlords',
        'Homeowners letting out a former home',
        'Portfolio landlords',
        'Landlords of furnished and unfurnished properties',
    ],
    'help'  => [
        ['Understand what you need', 'We talk through buildings cover, landlord’s contents, liability, loss of rent and legal expenses, so you know what each one does.'],
        ['Check your lender’s requirements', 'Most buy-to-let lenders require buildings insurance. We make sure your cover meets their conditions.'],
        ['Arrange or refer', '[CONFIRM: describe whether we arrange this cover directly or introduce you to a partner, and who that partner is].'],
        ['Review it each year', 'We remind you to check your cover still fits when your policy is due for renewal.'],
    ],
    'consider' => [
        'Standard home insurance usually won’t cover a property you let out, so make sure your insurer knows the property is let.',
        'Check the excess, limits and exclusions. For example, cover may be restricted if the property is empty for a long time.',
        'Buildings cover should be based on the cost of rebuilding the property, which can be different from its market value.',
        'Optional extras such as rent guarantee and legal expenses add to the cost. Think about whether you need them.',
    ],
    'faqs' => [
        ['Is landlord insurance a legal requirement?', 'Not by law, but buy-to-let lenders usually require buildings insurance as a condition of the mortgage.'],
        ['Does it cover my tenants’ belongings?', 'No. Tenants need their own contents insurance for their belongings.'],
        ['What if the property is empty between tenants?', 'Most policies have conditions for empty properties, such as regular inspections, and cover may be reduced after a set period. Check your policy.'],
        ['What is loss of rent cover?', 'It can pay the rent you lose if the property can’t be lived in after an insured event, such as a fire or flood.'],
    ],
    'warnings' => [$warnings['general_insurance']],
    'note'     => '[CONFIRM: Do you arrange landlord insurance directly, or refer clients to a partner? If a partner, name them and explain how the referral works.]',
];

require SITE_ROOT . '/includes/service-page.php';
